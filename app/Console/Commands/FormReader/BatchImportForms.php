<?php

namespace App\Console\Commands\FormReader;

use App\Enums\FormBatchStatus;
use App\Enums\FormDocumentStatus;
use App\Jobs\FormReader\GenerateFormJsonJob;
use App\Jobs\FormReader\ImportRemoteFileJob;
use App\Models\FormBatch;
use App\Models\FormDocument;
use App\Models\FormImportFile;
use Illuminate\Bus\Batch;
use Illuminate\Console\Command;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Throwable;

/**
 * Proceso batch: toma masivamente archivos TIFF desde SFTP / S3 y los agenda para transcripción.
 * Pensado para ejecutarse cada 5 minutos desde el scheduler (ver routes/console.php).
 *
 * Esta ejecución es RÁPIDA a propósito: sólo lista, reclama (mueve a "en-proceso") y encola.
 * La descarga, validación y transcripción ocurren en los workers de la cola, en paralelo.
 *
 *   php artisan form-reader:batch-import                 # todos los orígenes
 *   php artisan form-reader:batch-import --source=principal
 *   php artisan form-reader:batch-import --dry-run       # sólo muestra lo que tomaría
 */
class BatchImportForms extends Command
{
    protected $signature = 'form-reader:batch-import
        {--source= : Procesar sólo el origen con este nombre}
        {--dry-run : Listar los archivos que se tomarían, sin mover ni encolar nada}';

    protected $description = 'Importa masivamente TIFF desde SFTP/S3 y los agenda para transcripción (ejecutar cada 5 minutos)';

    public function handle(): int
    {
        $cfg = config('form_reader.batch_import', []);

        if (! ($cfg['enabled'] ?? false)) {
            $this->line('Importación batch deshabilitada (FORM_READER_BATCH_ENABLED=false).');

            return self::SUCCESS;
        }

        // Bloqueo propio (además de withoutOverlapping del scheduler) por si se ejecuta a mano.
        $lock = Cache::lock('form-reader:batch-import', 900);
        if (! $lock->get())
        {

            $this->warn('Ya hay una importación batch en ejecución; se omite esta.');
            return self::SUCCESS;
        }

        try{

            if (!$this->option('dry-run'))
            {
                $this->recoverStaleImports((int) ($cfg['stale_after_minutes'] ?? 120));
            }

            // Control de carga: no tomar más archivos si la cola de transcripción está llena.
            $pending = FormDocument::whereIn('status', [FormDocumentStatus::Pendiente, FormDocumentStatus::Procesando])->count();

            $maxPending = (int) ($cfg['max_pending_documents'] ?? 1000);

            if ($pending >= $maxPending)
            {

                $this->warn("Hay {$pending} documentos esperando transcripción (máximo {$maxPending}). No se toman archivos nuevos en esta ejecución.");
                Log::info('[FormReader] Importación batch pospuesta por control de carga', ['pendientes' => $pending]);

                return self::SUCCESS;
            }

            $sources = collect($cfg['sources'] ?? [])->when($this->option('source'), fn ($c, $name) => $c->where('name', $name));

            if ($sources->isEmpty())
            {

                $this->error('No hay orígenes configurados'.($this->option('source') ? " con el nombre '{$this->option('source')}'" : '').'.');

                return self::FAILURE;
            }

            $exitCode = self::SUCCESS;

            foreach ($sources as $source)
            {
                if (!$this->importSource($source, $cfg))
                {
                    $exitCode = self::FAILURE;
                }
            }

            return $exitCode;

        } finally {
            
            $lock->release();

        }
    }

    /**
     * Procesa un origen. Devuelve false si hubo un error que impidió revisarlo.
     */
    private function importSource(array $source, array $cfg): bool
    {

        $name = $source['name'] ?? 'sin-nombre';

        // Revisión previa del disco: mensajes claros en vez de errores internos del driver.
        if ($problema = $this->diskConfigProblem((string) ($source['disk'] ?? '')))
        {

            $this->error("[{$name}] {$problema}");
            Log::error('[FormReader] Disco de importación batch mal configurado', ['source' => $name, 'problema' => $problema]);

            return false;
        }

        try{

            $disk = Storage::disk($source['disk']);
            $files = $this->findNewFiles($disk, $source, (int) ($cfg['max_files_per_run'] ?? 300), (int) ($cfg['min_file_age_seconds'] ?? 120));

        }catch(Throwable $e)
        {

            $this->error("[{$name}] No se pudo listar '{$source['path']}' en el disco '{$source['disk']}': {$e->getMessage()}");
            Log::error('[FormReader] Error listando origen de importación batch', ['source' => $name, 'error' => $e->getMessage()]);

            return false;

        }

        if ($files === [])
        {

            $this->line("[{$name}] Sin archivos nuevos.");

            return true;
        }

        if ($this->option('dry-run'))
        {

            $this->info("[{$name}] Se tomarían ".count($files).' archivo(s):');
            foreach ($files as $f)
            {
                $this->line("  - {$f['path']} (".round($f['size'] / 1024).' KB)');
            }

            return true;
        }

        // Un lote por origen y ejecución.
        $batch = FormBatch::create([
            'name'         => "{$name} ".now()->format('Y-m-d H:i'),
            'source'       => 'batch_import',
            'status'       => FormBatchStatus::EnCola,
            'submitted_at' => now(),
        ]);

        // Reclamar: mover cada archivo a en-proceso/{lote}/... para que nadie más lo tome.
        $records = [];
        foreach ($files as $file)
        {
            $relative = ltrim(substr($file['path'], strlen(trim($source['path'], '/'))), '/');
            $claimed = trim($source['processing_path'], '/')."/{$batch->uuid}/{$relative}";

            $record = FormImportFile::create([
                'form_batch_id' => $batch->id,
                'source_name'   => $name,
                'disk'          => $source['disk'],
                'source_path'   => $file['path'],
                'relative_path' => $relative,
                'claimed_path'  => $claimed,
                'size_bytes'    => $file['size'],
                'status'        => FormImportFile::PENDIENTE,
            ]);

            try{
                // Si el disco no tiene 'throw' => true, move() devuelve false en vez de lanzar
                // una excepción: por eso se revisa el resultado y que el archivo exista en destino.
                $moved = $disk->move($file['path'], $claimed);

                if ($moved === false || ! $disk->exists($claimed)) {
                    throw new \RuntimeException("no se pudo mover a {$claimed} (revise permisos del usuario para crear carpetas y renombrar archivos)");
                }

                $records[] = $record;
            } catch (Throwable $e)
            {
                // El archivo queda en la carpeta de entrada y se reintentará en la próxima ejecución.
                $record->delete();
                $this->warn("[{$name}] No se pudo reclamar {$file['path']}: {$e->getMessage()}");
                Log::warning('[FormReader] No se pudo reclamar archivo', ['path' => $file['path'], 'error' => $e->getMessage()]);
            }
        }

        if ($records === []) {
            $batch->delete();
            $this->warn("[{$name}] No se pudo reclamar ningún archivo.");

            return true;
        }

        // Encolar: un job de importación por archivo; cada uno agrega su transcripción al mismo lote.
        try {
            $batchId = $batch->id;
            $queue = config('form_reader.queue');

            $bus = Bus::batch(array_map(fn (FormImportFile $r) => new ImportRemoteFileJob($r->id), $records))
                ->name("Importación batch {$name} {$batch->uuid}")
                ->allowFailures()
                ->onConnection($queue['connection'])
                ->onQueue($queue['name'])
                ->finally(function (Batch $bus) use ($batchId) {
                    GenerateFormJsonJob::dispatch(batchId: $batchId);
                })
                ->dispatch();

            $batch->update(['bus_batch_id' => $bus->id]);
        } catch (Throwable $e) {
            // Los archivos quedan en en-proceso con registro "pendiente": la recuperación los volverá a encolar.
            $this->error("[{$name}] Archivos reclamados pero no se pudo encolar: {$e->getMessage()}");
            Log::error('[FormReader] Error encolando importación batch', ['batch' => $batch->uuid, 'error' => $e->getMessage()]);

            return false;
        }

        $this->info("[{$name}] Lote {$batch->uuid}: ".count($records).' archivo(s) agendados para transcripción.');
        Log::info('[FormReader] Importación batch encolada', ['source' => $name, 'batch' => $batch->uuid, 'archivos' => count($records)]);

        return true;
    }

    /**
     * Lista los archivos candidatos con la API estándar de Laravel (files/allFiles),
     * que devuelve rutas como texto y funciona igual con cualquier versión de los drivers
     * SFTP y S3. El tamaño y la fecha se consultan sólo para los candidatos (TIFF), y la
     * búsqueda se detiene al llegar al límite de archivos por ejecución.
     *
     * @return array<int, array{path:string, size:int}>
     */
    private function findNewFiles(FilesystemAdapter $disk, array $source, int $limit, int $minAge): array
    {

        $root = trim((string) ($source['path'] ?? ''), '/');
        $extensions = array_map('strtolower', $source['extensions'] ?? ['tif', 'tiff']);
        $maxModified = now()->getTimestamp() - $minAge;

        // Carpetas internas que nunca deben leerse como entrada (por si quedan dentro de "path").
        $excluded = array_values(array_filter(array_map(fn ($p) => trim((string) $p, '/').'/', [
            $source['processing_path'] ?? null, $source['done_path'] ?? null, $source['error_path'] ?? null,
        ]), fn ($p) => $p !== '/'));

        $paths = ($source['recursive'] ?? true) ? $disk->allFiles($root) : $disk->files($root);

        $found = [];

        foreach ($paths as $path)
        {

            $path = (string) $path;
            $base = basename($path);

            // 1) Filtros baratos (sin consultar al servidor).
            if (str_starts_with($base, '.')
                || ! in_array(strtolower(pathinfo($path, PATHINFO_EXTENSION)), $extensions, true)) {
                continue;
            }
            foreach ($excluded as $folder)
            {
                if (str_starts_with($path, $folder))
                {
                    continue 2;
                }
            }

            // 2) Tamaño y fecha: sólo para los candidatos.
            try{

                $size = (int) $disk->size($path);
                $modified = (int) $disk->lastModified($path);
            
            }catch(Throwable $e)
            {
                continue; // el archivo desapareció o no se pudo leer: se intentará en la próxima ejecución
            }

            if ($size === 0 || $modified > $maxModified) {
                continue; // vacío o todavía subiéndose
            }

            $found[] = ['path' => $path, 'size' => $size];

            if (count($found) >= $limit) {
                break;
            }
        }

        return $found;
    }

    /**
     * Valida que el disco exista en config/filesystems.php y tenga sus datos mínimos.
     * Devuelve el problema encontrado o null si está todo bien.
     */
    private function diskConfigProblem(string $diskName): ?string
    {
        
        $cfg = config("filesystems.disks.{$diskName}");

        if (! is_array($cfg))
        {
            return "El disco '{$diskName}' no existe en config/filesystems.php. Agréguelo (ver stubs/filesystems-disks.php) o cambie FORM_READER_BATCH_DISK.";
        }

        $required = match ($cfg['driver'] ?? null)
        {
            'sftp'  => ['host' => 'SFTP_HOST', 'username' => 'SFTP_USERNAME'],
            's3'    => ['bucket' => 'AWS_BUCKET', 'region' => 'AWS_DEFAULT_REGION'],
            default => [],
        };

        $missing = array_values(array_filter($required, fn ($env, $key) => blank($cfg[$key] ?? null), ARRAY_FILTER_USE_BOTH));

        if ($missing !== [])
        {
            return "El disco '{$diskName}' ({$cfg['driver']}) no tiene configurado: ".implode(', ', $missing)
                .'. Complete el .env y ejecute php artisan config:clear.';
        }

        if (($cfg['driver'] ?? null) === 'sftp' && blank($cfg['password'] ?? null) && blank($cfg['privateKey'] ?? null))
        {
            return "El disco '{$diskName}' (sftp) necesita SFTP_PASSWORD o SFTP_PRIVATE_KEY.";
        }

        return null;
    }

    /**
     * Recuperación: importaciones que quedaron "pendiente" mucho tiempo (por ejemplo, si el servidor
     * se reinició entre el reclamo y el encolado) se vuelven a encolar. El job es idempotente.
     */
    private function recoverStaleImports(int $minutes): void
    {
        $stale = FormImportFile::where('status', FormImportFile::PENDIENTE)
            ->where('updated_at', '<', now()->subMinutes($minutes))
            ->limit(500)
            ->get();

        foreach ($stale as $record) 
        {

            $record->touch(); // evita re-encolarlo en la próxima ejecución si sigue en cola
            ImportRemoteFileJob::dispatch($record->id);

        }

        if ($stale->isNotEmpty()) 
        {

            $this->warn("Se volvieron a encolar {$stale->count()} importación(es) interrumpida(s).");
            Log::warning('[FormReader] Importaciones interrumpidas re-encoladas', ['cantidad' => $stale->count()]);

        }
    }
}
