<?php

namespace App\Services\FormReader;

use App\Enums\FormBatchStatus;
use App\Enums\FormDocumentStatus;
use App\Jobs\FormReader\GenerateFormJsonJob;
use App\Jobs\FormReader\ProcessFormDocumentJob;
use App\Models\FormBatch;
use App\Models\FormDocument;
use App\Services\FormReader\Exceptions\FormReaderException;
use App\Services\FormReader\Exceptions\InvalidDocumentException;
use Illuminate\Bus\Batch;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

/**
 * Recepción de archivos y envío a la cola de procesamiento.
 *
 * Flujo:
 *   1. createBatch()  -> lote en estado "borrador".
 *   2. addFile()      -> valida, sube el original a S3/SFTP y crea el FormDocument.
 *   3. submit()       -> despacha un ProcessFormDocumentJob por documento (Bus::batch)
 *                        y, al terminar todos, genera el JSON consolidado del lote.
 */
class FormIngestService
{
    public function __construct(private readonly FormStorage $storage)
    {
    }

    public function createBatch(?int $userId, ?string $name = null, string $source = 'web'): FormBatch
    {
        return FormBatch::create([
            'name'    => $name ? Str::limit($name, 250, '') : null,
            'source'  => $source,
            'status'  => FormBatchStatus::Borrador,
            'user_id' => $userId,
        ]);
    }

    /**
     * Valida un archivo local y lo agrega al lote.
     *
     * @param  string  $localPath     ruta del archivo en el servidor (temporal de Livewire o descargado)
     * @param  string  $originalName  nombre original del archivo
     * @param  string|null  $relativePath  ruta dentro de la carpeta cargada (ej. "Octubre/form-01.pdf")
     *
     * @throws InvalidDocumentException  si el archivo no es válido
     * @throws FormReaderException       si falla el almacenamiento
     */
    public function addFile(FormBatch $batch, string $localPath, string $originalName, ?string $relativePath = null): FormDocument
    {
        $extension = $this->validate($localPath, $originalName);
        $uuid = (string) Str::uuid();
        $destination = $this->storage->originalPath($batch, $uuid, $extension);

        // 1) Primero se sube el archivo; si falla no queda un registro huérfano.
        $this->storage->putLocalFile($localPath, $destination);

        try {
            $document = FormDocument::create([
                'uuid'          => $uuid,
                'form_batch_id' => $batch->id,
                'original_name' => Str::limit(basename($originalName), 250, ''),
                'relative_path' => $relativePath ? Str::limit($relativePath, 250, '') : null,
                'disk'          => $this->storage->storageDiskName(),
                'storage_path'  => $destination,
                'mime_type'     => $this->detectMime($localPath),
                'extension'     => $extension,
                'size_bytes'    => (int) filesize($localPath),
                'checksum'      => hash_file('sha256', $localPath),
                'status'        => FormDocumentStatus::Pendiente,
            ]);
        } catch (Throwable $e) {
            // 2) Si falla la BD, se elimina el archivo subido para no dejar basura.
            $this->storage->delete($destination);
            throw new FormReaderException('No se pudo registrar el documento: '.$e->getMessage(), previous: $e);
        }

        $batch->increment('total_documents');
        $batch->touch();

        return $document;
    }

    /**
     * Envía el lote a la cola.
     *
     * @throws FormReaderException
     */
    public function submit(FormBatch $batch): FormBatch
    {
        $documentIds = $batch->documents()->where('status', FormDocumentStatus::Pendiente)->pluck('id');

        if ($documentIds->isEmpty()) {
            throw new FormReaderException('El lote no tiene documentos para procesar.');
        }

        $queue = config('form_reader.queue');
        $batchId = $batch->id;

        try {
            $busBatch = Bus::batch(
                $documentIds->map(fn (int $id) => new ProcessFormDocumentJob($id))->all()
            )
                ->name('Lectura formularios lote '.$batch->uuid)
                ->allowFailures() // un documento fallido no cancela al resto
                ->onConnection($queue['connection'])
                ->onQueue($queue['name'])
                ->finally(function (Batch $bus) use ($batchId) {
                    // Al terminar todos los documentos: JSON consolidado del lote.
                    GenerateFormJsonJob::dispatch(batchId: $batchId);
                })
                ->dispatch();

            $batch->forceFill([
                'status'       => FormBatchStatus::EnCola,
                'bus_batch_id' => $busBatch->id,
                'submitted_at' => now(),
            ])->save();

            $batch->refreshProgress();

            return $batch;
        } catch (Throwable $e) {
            Log::error('[FormReader] No se pudo encolar el lote '.$batch->uuid, ['error' => $e->getMessage()]);
            throw new FormReaderException('No se pudo enviar el lote a la cola: '.$e->getMessage(), previous: $e);
        }
    }

    /**
     * Vuelve a procesar un documento (por ejemplo, luego de un error o para releer con otro modelo).
     * Las ediciones manuales se pierden: los campos se reemplazan por la nueva lectura.
     */
    public function reprocess(FormDocument $document): void
    {
        if ($document->estaBloqueado()) {
            throw new FormReaderException('El documento completó sus revisiones y está bloqueado; no se puede volver a leer.');
        }

        DB::transaction(function () use ($document) {
            // Los datos cambiarán: las revisiones ya cerradas quedan anuladas.
            app(\App\Services\FormReader\Revisiones\FormReviewWorkflow::class)->reiniciar($document);

            $document->forceFill([
                'status'        => FormDocumentStatus::Pendiente,
                'error_message' => null,
                'reviewed_at'   => null,
                'reviewed_by'   => null,
            ])->save();
        });

        $queue = config('form_reader.queue');

        ProcessFormDocumentJob::dispatch($document->id)
            ->onConnection($queue['connection'])
            ->onQueue($queue['name']);

        $document->batch?->refreshProgress();
    }

    /**
     * Elimina un lote en borrador con todos sus archivos.
     */
    public function discardDraft(FormBatch $batch): void
    {
        if ($batch->status !== FormBatchStatus::Borrador) {
            throw new FormReaderException('Sólo se pueden descartar lotes en borrador.');
        }

        $this->storage->deleteBatchFiles($batch);
        $batch->delete();
    }

    /* ---------------------------------------------------------------- */
    /* Validación                                                        */
    /* ---------------------------------------------------------------- */

    /**
     * Valida extensión, tipo MIME real y tamaño. Devuelve la extensión normalizada.
     *
     * @throws InvalidDocumentException
     */
    public function validate(string $localPath, string $originalName): string
    {
        if (! is_file($localPath) || ! is_readable($localPath)) {
            throw new InvalidDocumentException("No se pudo leer el archivo {$originalName}.");
        }

        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $allowed = config('form_reader.allowed_extensions');

        if (! in_array($extension, $allowed, true)) {
            throw new InvalidDocumentException(
                "{$originalName}: formato .{$extension} no permitido. Formatos aceptados: ".implode(', ', $allowed).'.'
            );
        }

        // Se valida el contenido real del archivo, no sólo su extensión.
        $mime = $this->detectMime($localPath);
        if (! in_array($mime, config('form_reader.allowed_mimes'), true)) {
            throw new InvalidDocumentException("{$originalName}: el contenido ({$mime}) no corresponde a una imagen o PDF válido.");
        }

        $maxBytes = (int) config('form_reader.max_file_kb') * 1024;
        if (filesize($localPath) > $maxBytes) {
            throw new InvalidDocumentException("{$originalName}: supera el tamaño máximo de ".round($maxBytes / 1048576).' MB.');
        }

        if (filesize($localPath) === 0) {
            throw new InvalidDocumentException("{$originalName}: el archivo está vacío.");
        }

        return $extension === 'jpeg' ? 'jpg' : ($extension === 'tif' ? 'tiff' : $extension);
    }

    private function detectMime(string $localPath): string
    {
        $finfo = new \finfo(FILEINFO_MIME_TYPE);

        return (string) $finfo->file($localPath);
    }
}
