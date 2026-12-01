<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\FormDocumentStatus;
use App\Http\Controllers\Controller;
use App\Http\Resources\FormReader\FormDocumentResource;
use App\Http\Resources\FormReader\FormFieldResource;
use App\Models\FormDocument;
use App\Services\FormReader\Cotizacion\CotizacionJsonBuilder;
use App\Services\FormReader\FormJsonExporter;
use App\Services\FormReader\FormStorage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Throwable;

/**
 * API de documentos leídos para sistemas externos (protegida con Passport).
 *
 * GET /api/v1/form-documents                          listado paginado con filtros
 * GET /api/v1/form-documents/{id}                     detalle con datos y páginas
 * GET /api/v1/form-documents/{id}/fields              sólo los campos
 * GET /api/v1/form-documents/{id}/pages/{n}/image     imagen JPEG de la página n
 * GET /api/v1/form-documents/{id}/original            archivo original
 * GET /api/v1/form-documents/{id}/json                JSON de salida
 */
class FormDocumentApiController extends Controller
{
    public function __construct(private readonly FormStorage $storage)
    {
    }

    /**
     * Filtros: estado, lote_id, desde, hasta, actualizado_desde (sincronización incremental),
     * buscar, solo_con_alertas, per_page.
     */
    public function index(Request $request): AnonymousResourceCollection|JsonResponse
    {
        $data = $request->validate([
            'estado'            => ['nullable', Rule::enum(FormDocumentStatus::class)],
            'lote_id'           => ['nullable', 'uuid'],
            'desde'             => ['nullable', 'date'],
            'hasta'             => ['nullable', 'date'],
            'actualizado_desde' => ['nullable', 'date'],
            'buscar'            => ['nullable', 'string', 'max:100'],
            'solo_con_alertas'  => ['nullable', 'boolean'],
            'per_page'          => ['nullable', 'integer', 'min:1', 'max:'.config('form_reader.api.per_page_max', 100)],
        ]);

        try {
            $documents = FormDocument::query()
                ->with('batch:id,uuid')
                ->search($data['buscar'] ?? null)
                ->when($data['estado'] ?? null, fn ($q, $v) => $q->where('status', $v))
                ->when($data['lote_id'] ?? null, fn ($q, $v) => $q->whereHas('batch', fn ($b) => $b->where('uuid', $v)))
                ->when($data['desde'] ?? null, fn ($q, $v) => $q->whereDate('created_at', '>=', $v))
                ->when($data['hasta'] ?? null, fn ($q, $v) => $q->whereDate('created_at', '<=', $v))
                ->when($data['actualizado_desde'] ?? null, fn ($q, $v) => $q->where('updated_at', '>=', $v))
                ->when($request->boolean('solo_con_alertas'), fn ($q) => $q->where('low_confidence_count', '>', 0))
                ->orderByDesc('id')
                ->paginate($data['per_page'] ?? 25)
                ->withQueryString();

            return FormDocumentResource::collection($documents);
        } catch (Throwable $e) {
            return $this->serverError('listar documentos', $e);
        }
    }

    public function show(FormDocument $document): FormDocumentResource|JsonResponse
    {
        try {
            return new FormDocumentResource($document->load(['batch', 'fields', 'pages']));
        } catch (Throwable $e) {
            return $this->serverError('obtener el documento', $e);
        }
    }

    public function fields(FormDocument $document): AnonymousResourceCollection|JsonResponse
    {
        try {
            return FormFieldResource::collection($document->fields()->get())
                ->additional(['documento_id' => $document->uuid, 'estado' => $document->status->value]);
        } catch (Throwable $e) {
            return $this->serverError('obtener los campos', $e);
        }
    }

    public function pageImage(FormDocument $document, int $page): Response
    {
        $record = $document->pages()->where('page_number', $page)->first();
        if (! $record) {
            return response()->json(['message' => "La página {$page} no existe."], 404);
        }

        return $this->stream(fn () => $this->storage->streamResponse(
            $record->path, 'image/jpeg', null, $record->disk
        ));
    }

    public function original(FormDocument $document): Response
    {
        return $this->stream(fn () => $this->storage->streamResponse(
            $document->storage_path,
            $document->mime_type ?: 'application/octet-stream',
            $document->original_name,
            $document->disk,
        ));
    }

    /** JSON con la estructura del modelo de cotización OCR (IDs de catálogo). */
    public function cotizacion(FormDocument $document, CotizacionJsonBuilder $builder): JsonResponse
    {
        if (! $document->status->hasData()) {
            return response()->json([
                'message' => 'El documento aún no tiene datos transcritos.',
                'estado'  => $document->status->value,
            ], 409);
        }

        try {
            return response()->json($builder->build($document), 200, [], JSON_UNESCAPED_UNICODE);
        } catch (Throwable $e) {
            return $this->serverError('generar el JSON de cotización', $e);
        }
    }

    public function json(FormDocument $document, FormJsonExporter $exporter): Response
    {
        if (! $document->status->hasData()) {
            return response()->json([
                'message' => 'El documento aún no tiene datos transcritos.',
                'estado'  => $document->status->value,
            ], 409);
        }

        try {
            // Siempre se entrega la versión vigente (incluye correcciones recientes).
            return response()->json($exporter->documentPayload($document), 200, [], JSON_UNESCAPED_UNICODE);
        } catch (Throwable $e) {
            return $this->serverError('generar el JSON', $e);
        }
    }

    /* ---------------------------------------------------------------- */

    private function stream(callable $callback): Response
    {
        try {
            return $callback();
        } catch (HttpException $e) {
            return response()->json(['message' => $e->getMessage() ?: 'No encontrado.'], $e->getStatusCode());
        } catch (Throwable $e) {
            return $this->serverError('obtener el archivo', $e, 503);
        }
    }

    private function serverError(string $accion, Throwable $e, int $status = 500): JsonResponse
    {
        Log::error("[FormReader API] Error al {$accion}", ['error' => $e->getMessage()]);

        return response()->json(['message' => "No se pudo {$accion}. Intente nuevamente."], $status);
    }
}
