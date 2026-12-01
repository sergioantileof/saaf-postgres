<?php

namespace App\Console\Commands\FormReader;

use App\Models\FormDocument;
use App\Services\FormReader\Exceptions\InvalidDocumentException;
use App\Services\FormReader\FormIngestService;
use App\Services\FormReader\FormStorage;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Throwable;

/**
 * Importa todos los formularios de una carpeta de S3 o SFTP y los envía a procesar.
 *
 * Ejemplos:
 *   php artisan form-reader:import entrada/2026-11 --recursive
 *   php artisan form-reader:import entrada --disk=sftp --move-to=procesados --skip-duplicates
 *
 * Puede programarse en routes/console.php para revisar una carpeta periódicamente.
 */
class ImportFormsFromDisk extends Command
{
    protected $signature = 'form-reader:import
        {path : Carpeta dentro del disco de importación}
        {--disk= : Disco a usar (por defecto FORM_READER_IMPORT_DISK)}
        {--recursive : Incluir subcarpetas}
        {--move-to= : Mover los archivos importados a esta carpeta para no reimportarlos}
        {--skip-duplicates : Omitir archivos cuyo contenido (sha256) ya fue importado}
        {--name= : Nombre del lote (por defecto, el nombre de la carpeta)}';

    protected $description = 'Importa formularios (PNG, JPG, TIFF, PDF) desde una carpeta de S3/SFTP y los envía a lectura';

    public function handle(FormIngestService $ingest, FormStorage $storage): int
    {
        $diskName = $this->option('disk') ?: config('form_reader.import_disk');
        $path = trim((string) $this->argument('path'), '/');
        $allowed = config('form_reader.allowed_extensions');

        try {
            $disk = Storage::disk($diskName);
            $files = $this->option('recursive') ? $disk->allFiles($path) : $disk->files($path);
        } catch (Throwable $e) {
            $this->error("No se pudo listar la carpeta '{$path}' en el disco '{$diskName}': {$e->getMessage()}");

            return self::FAILURE;
        }

        $files = array_values(array_filter(
            $files,
            fn (string $f) => in_array(strtolower(pathinfo($f, PATHINFO_EXTENSION)), $allowed, true)
        ));

        if ($files === []) {
            $this->info('No hay archivos compatibles para importar.');

            return self::SUCCESS;
        }

        $batch = $ingest->createBatch(null, $this->option('name') ?: basename($path) ?: 'Importación', 'folder_import');
        $this->info("Lote {$batch->uuid}: ".count($files).' archivo(s) encontrados.');

        $ok = 0;
        $skipped = 0;
        $failed = 0;
        $bar = $this->output->createProgressBar(count($files));

        foreach ($files as $file) {
            try {
                $local = $storage->downloadToTemp($file, $diskName, pathinfo($file, PATHINFO_EXTENSION));

                if ($this->option('skip-duplicates')
                    && FormDocument::where('checksum', hash_file('sha256', $local))->exists()) {
                    $skipped++;
                    continue; // el bloque finally avanza la barra
                }

                $relative = ltrim(substr($file, strlen($path)), '/');
                $ingest->addFile($batch, $local, basename($file), $relative);
                $ok++;

                if ($moveTo = $this->option('move-to')) {
                    $disk->move($file, trim($moveTo, '/').'/'.$relative);
                }
            } catch (InvalidDocumentException $e) {
                $failed++;
                $this->newLine();
                $this->warn("Omitido: {$e->getMessage()}");
            } catch (Throwable $e) {
                $failed++;
                $this->newLine();
                $this->error("Error con {$file}: {$e->getMessage()}");
            } finally {
                $storage->cleanup();
                $bar->advance();
            }
        }

        $bar->finish();
        $this->newLine(2);

        if ($ok === 0) {
            $batch->delete();
            $this->warn("No se importó ningún archivo (omitidos: {$skipped}, con error: {$failed}).");

            return $failed > 0 ? self::FAILURE : self::SUCCESS;
        }

        try {
            $ingest->submit($batch);
        } catch (Throwable $e) {
            $this->error('Los archivos se cargaron pero no se pudo encolar el lote: '.$e->getMessage());

            return self::FAILURE;
        }

        $this->info("Importados: {$ok} | Duplicados omitidos: {$skipped} | Con error: {$failed}");

        return self::SUCCESS;
    }
}
