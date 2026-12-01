<?php

namespace App\Jobs\FormReader;

use App\Models\FormDocument;
use App\Models\FormImportFile;
use App\Services\FormReader\Exceptions\FormReaderException;
use App\Services\FormReader\Exceptions\InvalidDocumentException;
use App\Services\FormReader\FormIngestService;
use App\Services\FormReader\FormStorage;
use Illuminate\Bus\Batchable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\Middleware\WithoutOverlapping;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Throwable;

/**
 * Importa UN archivo reclamado por form-reader:batch-import:
 *   1. lo descarga desde el disco de origen (SFTP / S3);
 *   2. omite duplicados (mismo sha256) si el origen lo indica;
 *   3. lo registra con FormIngestService (sube el original al almacenamiento del módulo);
 *   4. agrega el ProcessFormDocumentJob (transcripción) al mismo lote de colas;
 *   5. mueve el archivo de origen a done_path, o a error_path si no es válido.
 *
 * Es idempotente: si el registro ya no está "pendiente", no hace nada.
 */
class ImportRemoteFileJob implements ShouldQueue
{
    use Batchable, Queueable;

    public int $tries = 3;
    public int $timeout = 300;

    /**
     * @param  bool  $ignoreDuplicates  true al reintentar manualmente un "duplicado":
     *                                  se importa aunque ya exista un archivo idéntico.
     */
    public function __construct(
        public readonly int $importFileId,
        public readonly bool $ignoreDuplicates = false,
    ) {
        $this->onConnection(config('form_reader.queue.connection'));
        $this->onQueue(config('form_reader.queue.name'));
    }

    public function backoff(): array
    {
        return [60, 300];
    }

    /** Nunca dos ejecuciones del mismo archivo en paralelo (por ejemplo, tras una recuperación). */
    public function middleware(): array
    {
        return [(new WithoutOverlapping('form-import-file-'.$this->importFileId))->releaseAfter(60)->expireAfter($this->timeout + 60)];
    }

    public function handle(FormStorage $storage, FormIngestService $ingest): void
    {
        if ($this->batch()?->cancelled()) {
            return;
        }

        $record = FormImportFile::with('batch')->find($this->importFileId);
        if (! $record || $record->status !== FormImportFile::PENDIENTE) {
            return; // ya procesado (reintento o recuperación)
        }

        $record->increment('attempts');
        $source = $record->sourceConfig() ?? [];

        try {
            // Si un intento anterior ya registró el documento (y falló después, por ejemplo al mover
            // el archivo), no se vuelve a registrar: sólo se completa el paso pendiente.
            if (! $record->form_document_id) {
                $this->ensureClaimedFile($record);
                $local = $storage->downloadToTemp($record->claimed_path, $record->disk, pathinfo($record->claimed_path, PATHINFO_EXTENSION));
                $checksum = hash_file('sha256', $local);

                // 2) Duplicados
                if (! $this->ignoreDuplicates
                    && ($source['duplicates'] ?? 'skip') === 'skip'
                    && ($existing = FormDocument::where('checksum', $checksum)->first())) {
                    $final = $this->moveTo($record, ($source['error_path'] ?? 'errores').'/duplicados');
                    $record->update([
                        'status'     => FormImportFile::DUPLICADO,
                        'final_path' => $final,
                        'message'    => "Archivo idéntico ya importado (documento {$existing->uuid}).",
                    ]);
                    $record->batch?->refreshProgress();

                    return;
                }

                // 3) Registro en el módulo (valida formato real, tamaño, etc.)
                $document = $ingest->addFile($record->batch, $local, basename($record->relative_path), $record->relative_path);
                $record->update(['form_document_id' => $document->id]);

                // 4) Transcripción: se agrega al mismo lote para que el JSON del lote se genere al final de todo.
                $process = new ProcessFormDocumentJob($document->id);
                if ($this->batch()) {
                    $this->batch()->add([$process]);
                } else {
                    dispatch($process);
                }
            }

            // 5) Archivo de origen a "procesados/AAAA/MM/DD/..."
            $final = $this->moveTo($record, ($source['done_path'] ?? 'procesados').'/'.now()->format('Y/m/d'));
            $record->update([
                'status'     => FormImportFile::IMPORTADO,
                'final_path' => $final,
                'message'    => null,
            ]);
            $record->batch?->refreshProgress();
        } catch (InvalidDocumentException $e) {
            // Archivo no válido (corrupto, formato incorrecto...): no se reintenta.
            $this->sendToErrors($record, FormImportFile::INVALIDO, $e->getMessage(), $source);
        } catch (Throwable $e) {
            Log::warning("[FormReader] Error importando {$record->claimed_path} (intento {$this->attempts()})", [
                'error' => $e->getMessage(),
            ]);
            $record->update(['message' => 'Reintentando: '.mb_substr($e->getMessage(), 0, 900)]);
            throw $e; // reintento automático
        } finally {
            $storage->cleanup();
        }
    }

    /** Falla definitiva después de todos los reintentos. */
    public function failed(?Throwable $exception): void
    {
        try {
            $record = FormImportFile::find($this->importFileId);
            if ($record && $record->status === FormImportFile::PENDIENTE && $record->form_document_id) {
                // El documento sí quedó registrado y en transcripción; sólo falló mover el archivo de origen.
                $record->update([
                    'status'  => FormImportFile::IMPORTADO,
                    'message' => 'Importado, pero no se pudo mover el archivo de origen: '.mb_substr($exception?->getMessage() ?? '', 0, 1500),
                ]);
            } elseif ($record && $record->status === FormImportFile::PENDIENTE) {
                $this->sendToErrors($record, FormImportFile::ERROR, $exception?->getMessage() ?? 'Error desconocido', $record->sourceConfig() ?? []);
            }
        } catch (Throwable $e) {
            Log::error('[FormReader] Error registrando la falla de importación', ['error' => $e->getMessage()]);
        }
    }

    /* ---------------------------------------------------------------- */

    /**
     * Mueve el archivo reclamado a una carpeta destino, conservando su ruta relativa.
     * Si ya existe un archivo con ese nombre, agrega un sufijo para no sobrescribirlo.
     */
    private function moveTo(FormImportFile $record, string $folder): string
    {
        $disk = Storage::disk($record->disk);
        $target = trim($folder, '/').'/'.ltrim($record->relative_path, '/');

        if ($disk->exists($target)) {
            $info = pathinfo($target);
            $target = ($info['dirname'] !== '.' ? $info['dirname'].'/' : '')
                .$info['filename'].'_'.now()->format('His').'_'.$record->id.'.'.($info['extension'] ?? 'tif');
        }

        if ($disk->move($record->claimed_path, $target) === false || ! $disk->exists($target)) {
            throw new FormReaderException("No se pudo mover {$record->claimed_path} a {$target} en el disco {$record->disk}.");
        }

        // Si el archivo venía de la carpeta de errores (reintento manual), se elimina su .error.txt.
        try {
            if ($disk->exists($record->claimed_path.'.error.txt')) {
                $disk->delete($record->claimed_path.'.error.txt');
            }
        } catch (Throwable) {
            // no es crítico
        }

        return $target;
    }

    /**
     * Verifica que el archivo esté en la carpeta "en-proceso". Si no está (por ejemplo, porque
     * el reclamo falló sin lanzar error), lo busca en su ruta original y lo vuelve a reclamar.
     *
     * @throws InvalidDocumentException si el archivo ya no existe en ninguna de las dos rutas
     */
    private function ensureClaimedFile(FormImportFile $record): void
    {
        $disk = Storage::disk($record->disk);

        if ($disk->exists($record->claimed_path)) {
            return;
        }

        if ($disk->exists($record->source_path)) {
            // Se intenta reclamar de nuevo; si no se puede mover, se lee desde la ruta original.
            $moved = false;
            try {
                $moved = $disk->move($record->source_path, $record->claimed_path) !== false
                    && $disk->exists($record->claimed_path);
            } catch (Throwable) {
                $moved = false;
            }

            if (! $moved) {
                $record->update(['claimed_path' => $record->source_path]);
            }

            return;
        }

        // No existe en ningún lado: no tiene sentido reintentar.
        throw new InvalidDocumentException(
            "El archivo ya no existe en {$record->claimed_path} ni en {$record->source_path} (disco {$record->disk})."
        );
    }

    /** Mueve el archivo a error_path y deja un .txt con el motivo al lado. */
    private function sendToErrors(FormImportFile $record, string $status, string $message, array $source): void
    {
        $final = null;

        try {
            $final = $this->moveTo($record, $source['error_path'] ?? 'errores');
            Storage::disk($record->disk)->put($final.'.error.txt', now()->toDateTimeString()."\n".$message."\n");
        } catch (Throwable $e) {
            $message .= ' | No se pudo mover a la carpeta de errores: '.$e->getMessage();
        }

        $record->update([
            'status'     => $status,
            'final_path' => $final,
            'message'    => mb_substr($message, 0, 2000),
        ]);

        $record->batch?->refreshProgress();
    }
}
