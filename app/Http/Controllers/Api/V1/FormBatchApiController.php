<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\FormReader\FormDocumentResource;
use App\Models\FormBatch;
use App\Services\FormReader\FormStorage;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/**
 * API de lotes.
 *
 * GET /api/v1/form-batches/{id}       estado del lote y resumen de sus documentos
 * GET /api/v1/form-batches/{id}/json  JSON consolidado generado por el proceso en segundo plano
 */
class FormBatchApiController extends Controller
{
    public function show(FormBatch $batch): JsonResponse
    {
        try {
            $documents = $batch->documents()->orderBy('id')->get();

            return response()->json([
                'data' => [
                    'id'            => $batch->uuid,
                    'nombre'        => $batch->name,
                    'origen'        => $batch->source,
                    'estado'        => $batch->status->value,
                    'total'         => $batch->total_documents,
                    'procesados'    => $batch->processed_documents,
                    'con_error'     => $batch->failed_documents,
                    'enviado_en'    => $batch->submitted_at?->toIso8601String(),
                    'terminado_en'  => $batch->finished_at?->toIso8601String(),
                    'json_listo'    => (bool) $batch->json_path,
                    'documentos'    => FormDocumentResource::collection($documents),
                ],
            ], 200, [], JSON_UNESCAPED_UNICODE);
        } catch (Throwable $e) {
            Log::error('[FormReader API] Error obteniendo lote', ['error' => $e->getMessage()]);

            return response()->json(['message' => 'No se pudo obtener el lote.'], 500);
        }
    }

    public function json(FormBatch $batch, FormStorage $storage): Response
    {
        if (! $batch->json_path) {
            return response()->json([
                'message' => 'El JSON del lote aún no se genera (el lote sigue en proceso).',
                'estado'  => $batch->status->value,
            ], 409);
        }

        try {
            return $storage->streamResponse($batch->json_path, 'application/json', null, $storage->outputDiskName());
        } catch (Throwable $e) {
            Log::error('[FormReader API] Error entregando JSON del lote', ['error' => $e->getMessage()]);

            return response()->json(['message' => 'No se pudo obtener el archivo.'], 503);
        }
    }
}
