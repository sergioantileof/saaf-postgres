<?php

namespace App\Jobs\FormReader;

use App\Models\FormBatch;
use App\Models\FormDocument;
use App\Services\FormReader\FormJsonExporter;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;
use Throwable;

/**
 * Genera el archivo JSON de salida en segundo plano.
 *
 *  - Con $documentId: JSON del documento + regenera el JSON del lote si ya terminó.
 *  - Con $batchId   : JSON consolidado del lote.
 *
 * Se despacha automáticamente al terminar la lectura y cada vez que un usuario
 * guarda correcciones en la vista de detalle.
 */
class GenerateFormJsonJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;
    public int $timeout = 300;

    public function __construct(
        public readonly ?int $documentId = null,
        public readonly ?int $batchId = null,
    ) {
        if ($documentId === null && $batchId === null) {
            throw new InvalidArgumentException('Debe indicar documentId o batchId.');
        }

        $this->onConnection(config('form_reader.queue.connection'));
        $this->onQueue(config('form_reader.queue.name'));
    }

    public function backoff(): array
    {
        return [30, 120];
    }

    public function handle(FormJsonExporter $exporter): void
    {
        try {
            if ($this->documentId !== null) {
                $document = FormDocument::with('batch')->find($this->documentId);
                if (! $document || ! $document->status->hasData()) {
                    return;
                }

                $exporter->exportDocument($document);

                // Si el lote ya había terminado, se mantiene actualizado su JSON consolidado.
                if ($document->batch && $document->batch->finished_at) {
                    $exporter->exportBatch($document->batch->fresh());
                }

                return;
            }

            $batch = FormBatch::find($this->batchId);
            if ($batch) {
                $batch->refreshProgress();
                $exporter->exportBatch($batch);
            }
        } catch (Throwable $e) {
            Log::error('[FormReader] Error generando JSON de salida', [
                'document_id' => $this->documentId,
                'batch_id'    => $this->batchId,
                'error'       => $e->getMessage(),
            ]);
            throw $e; // permite el reintento automático
        }
    }
}
