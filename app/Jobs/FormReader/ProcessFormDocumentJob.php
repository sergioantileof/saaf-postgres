<?php

namespace App\Jobs\FormReader;

use App\Enums\FormDocumentStatus;
use App\Models\FormDocument;
use App\Models\FormDocumentPage;
use App\Services\FormReader\ClaudeFormExtractor;
use App\Services\FormReader\Exceptions\ClaudeApiException;
use App\Services\FormReader\Exceptions\InvalidDocumentException;
use App\Services\FormReader\Catalogos\FormCatalogResolver;
use App\Services\FormReader\FormFieldMatcher;
use App\Services\FormReader\FormStorage;
use App\Services\FormReader\PageRasterizer;
use Illuminate\Bus\Batchable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\Middleware\WithoutOverlapping;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;
use App\Services\FormReader\Catalogos\IndiceEmpresa;

/**
 * Procesa un documento completo en segundo plano:
 *   1. Descarga el original desde S3/SFTP.
 *   2. Rasteriza cada página a JPEG (Imagick) y la sube al disco.
 *   3. Envía las páginas a Claude y guarda los pares clave/valor.
 *   4. Dispara la generación del JSON de salida del documento.
 *
 * Reintentos: errores transitorios (red, 429, 5xx, 529) se reintentan con espera
 * creciente. Errores definitivos (archivo corrupto, API key inválida) fallan de inmediato.
 *
 * IMPORTANTE: en config/queue.php la conexión "database" debe tener
 * retry_after MAYOR que $timeout (ver README).
 */
class ProcessFormDocumentJob implements ShouldQueue
{
    use Batchable, Queueable;

    public int $tries = 4;
    public int $timeout = 600;
    public bool $failOnTimeout = true;

    public function __construct(public readonly int $documentId)
    {
        $this->onConnection(config('form_reader.queue.connection'));
        $this->onQueue(config('form_reader.queue.name'));
    }

    /** Espera entre reintentos (segundos). */
    public function backoff(): array
    {
        return [60, 180, 600];
    }

    /** Evita que el mismo documento se procese dos veces en paralelo. */
    public function middleware(): array
    {
        return [(new WithoutOverlapping('form-document-'.$this->documentId))->releaseAfter(60)->expireAfter($this->timeout + 60)];
    }

    public function handle(FormStorage $storage, PageRasterizer $rasterizer, ClaudeFormExtractor $extractor): void
    {
        if ($this->batch()?->cancelled()) {
            return;
        }

        $document = FormDocument::with('batch')->find($this->documentId);
        if (! $document) {
            Log::warning("[FormReader] Documento {$this->documentId} no existe; se omite.");

            return;
        }

        $document->forceFill([
            'status'        => FormDocumentStatus::Procesando,
            'attempts'      => $document->attempts + 1,
            'error_message' => null,
        ])->save();
        $document->batch?->refreshProgress();

        try {
            // 1-2) Rasterizado (sólo si aún no existen las páginas, para no repetirlo en reintentos).
            if (! FormDocumentPage::where('form_document_id', $document->id)->exists()) {
                $this->rasterize($document, $storage, $rasterizer);
            }

            // 3) Lectura con Claude.
            $result = $extractor->extract($document);

            DB::transaction(function () use ($document, $result) {
                $document->fields()->delete();

                $now = now();
                $matcher = app(FormFieldMatcher::class);
                $catalogos = app(FormCatalogResolver::class);
                // insert() no dispara eventos del modelo: las columnas de búsqueda y de
                // catálogo (ID en la tabla auxiliares) se calculan aquí.
                $rows = array_map(fn (array $f) => $matcher->searchColumns($f['key'], $f['value'])
                    + $catalogos->columnas($f['key'], $f['value']) + [
                    'form_document_id' => $document->id,
                    'page_number'      => $f['page_number'],
                    'position'         => $f['position'],
                    'key'              => $f['key'],
                    'value'            => $f['value'],
                    'original_key'     => $f['key'],
                    'original_value'   => $f['value'],
                    'confidence'       => $f['confidence'],
                    'legible'          => $f['legible'],
                    'notes'            => $f['notes'],
                    'created_at'       => $now,
                    'updated_at'       => $now,
                ], $result->fields);

                // Insert por bloques para formularios con muchos campos.
                foreach (array_chunk($rows, 500) as $chunk) {
                    DB::table('form_fields')->insert($chunk);
                }

                // Campo adicional "Indice Empresa" (índice del empleador en via_cobro).
                app(IndiceEmpresa::class)->asegurar($document);

                $document->forceFill([
                    'form_title'       => $result->title,
                    'extraction_notes' => $result->notes,
                    'model'            => $result->model,
                    'input_tokens'     => $result->inputTokens,
                    'output_tokens'    => $result->outputTokens,
                    'processed_at'     => now(),
                ])->save();

                $document->refreshConfidenceStats();

                $document->forceFill([
                    'status' => $document->low_confidence_count > 0 || $document->fields_count === 0
                        ? FormDocumentStatus::RequiereRevision
                        : FormDocumentStatus::Transcrito,
                ])->save();
            });

            // 4) JSON de salida del documento (job independiente).
            GenerateFormJsonJob::dispatch(documentId: $document->id);

            $document->batch?->refreshProgress();
        } catch (InvalidDocumentException $e) {
            // Error definitivo: el archivo no sirve, no tiene sentido reintentar.
            $this->fail($e);
        } catch (ClaudeApiException $e) {
            if (! $e->retryable) {
                $this->fail($e);

                return;
            }
            $this->markForRetry($document, $e);
            throw $e;
        } catch (Throwable $e) {
            $this->markForRetry($document, $e);
            throw $e;
        } finally {
            $storage->cleanup();
        }
    }

    /**
     * Descarga el original, genera las imágenes por página y las sube al disco.
     */
    private function rasterize(FormDocument $document, FormStorage $storage, PageRasterizer $rasterizer): void
    {
        $local = $storage->downloadToTemp($document->storage_path, $document->disk, $document->extension);
        $pages = $rasterizer->rasterize($local, $document->extension);

        $uploaded = [];

        try {
            foreach ($pages as $number => $page) {
                $path = $storage->pagePath($document, $number);
                $storage->putLocalFile($page['path'], $path, $document->disk);
                $uploaded[] = $path;

                FormDocumentPage::updateOrCreate(
                    ['form_document_id' => $document->id, 'page_number' => $number],
                    ['disk' => $document->disk, 'path' => $path, 'width' => $page['width'], 'height' => $page['height']],
                );
            }

            $document->forceFill(['page_count' => count($pages)])->save();
        } catch (Throwable $e) {
            // Rasterizado parcial: se limpia para que el reintento parta de cero.
            $document->pages()->delete();
            $storage->delete($uploaded, $document->disk);
            throw $e;
        }
    }

    private function markForRetry(FormDocument $document, Throwable $e): void
    {
        Log::warning("[FormReader] Error procesando documento {$document->uuid} (intento {$this->attempts()})", [
            'error' => $e->getMessage(),
        ]);

        // Vuelve a "pendiente" mientras espera el reintento.
        $document->forceFill([
            'status'        => FormDocumentStatus::Pendiente,
            'error_message' => 'Reintentando: '.mb_substr($e->getMessage(), 0, 900),
        ])->save();
    }

    /**
     * Se ejecuta cuando el job falla definitivamente (sin más reintentos).
     */
    public function failed(?Throwable $exception): void
    {
        try {
            $document = FormDocument::with('batch')->find($this->documentId);
            if (! $document) {
                return;
            }

            $document->forceFill([
                'status'        => FormDocumentStatus::Error,
                'error_message' => mb_substr($exception?->getMessage() ?? 'Error desconocido', 0, 1000),
            ])->save();

            $document->batch?->refreshProgress();

            Log::error("[FormReader] Documento {$document->uuid} falló definitivamente", [
                'error' => $exception?->getMessage(),
            ]);
        } catch (Throwable $e) {
            Log::error('[FormReader] Error registrando la falla del job', ['error' => $e->getMessage()]);
        }
    }
}
