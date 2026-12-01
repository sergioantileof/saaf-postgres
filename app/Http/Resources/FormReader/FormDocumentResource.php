<?php

namespace App\Http\Resources\FormReader;

use App\Services\FormReader\FormJsonExporter;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Representación pública (API) de un documento leído.
 * Los campos y páginas se incluyen sólo cuando la relación está cargada (detalle).
 *
 * @mixin \App\Models\FormDocument
 */
class FormDocumentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                 => $this->uuid,
            'lote_id'            => $this->whenLoaded('batch', fn () => $this->batch?->uuid),
            'archivo'            => $this->original_name,
            'ruta_relativa'      => $this->relative_path,
            'tipo'               => $this->extension,
            'mime'               => $this->mime_type,
            'tamano_bytes'       => (int) $this->size_bytes,
            'sha256'             => $this->checksum,
            'paginas_total'      => $this->page_count,
            'estado'             => $this->status->value,
            'estado_label'       => $this->status->label(),
            'titulo_formulario'  => $this->form_title,
            'campos_total'       => $this->fields_count,
            'campos_con_alerta'  => $this->low_confidence_count,
            'confianza_minima'   => $this->min_confidence,
            'observaciones'      => $this->extraction_notes,
            'error'              => $this->error_message,
            'cargado_en'         => $this->created_at?->toIso8601String(),
            'procesado_en'       => $this->processed_at?->toIso8601String(),
            'revisado_en'        => $this->reviewed_at?->toIso8601String(),
            'revisiones'         => [
                'requeridas' => $this->revisionesRequeridas(),
                'cerradas'   => (int) $this->revisiones_cerradas,
                'finalizado' => $this->estaBloqueado(),
            ],
            'actualizado_en'     => $this->updated_at?->toIso8601String(),

            // Detalle
            'datos' => $this->whenLoaded('fields', fn () => app(FormJsonExporter::class)->keyValueMap($this->fields)),
            'campos' => FormFieldResource::collection($this->whenLoaded('fields')),
            'paginas' => $this->whenLoaded('pages', fn () => $this->pages->map(fn ($p) => [
                'numero'     => $p->page_number,
                'ancho'      => $p->width,
                'alto'       => $p->height,
                'imagen_url' => route('api.form-reader.documents.page-image', [$this->uuid, $p->page_number]),
            ])),

            'enlaces' => [
                'detalle'  => route('api.form-reader.documents.show', $this->uuid),
                'original' => route('api.form-reader.documents.original', $this->uuid),
                'json'     => route('api.form-reader.documents.json', $this->uuid),
            ],
        ];
    }
}
