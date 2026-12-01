<?php

namespace App\Http\Resources\FormReader;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Campo transcrito (clave/valor) para la API.
 *
 * @mixin \App\Models\FormField
 */
class FormFieldResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'clave'          => $this->key,
            'valor'          => $this->value,
            'pagina'         => $this->page_number,
            'orden'          => $this->position,
            'confianza'      => $this->confidence,
            'legible'        => $this->legible,
            'alerta'         => $this->alertLevel(), // ok | warning | danger
            'observacion'    => $this->notes,
            'editado'        => $this->is_edited,
            'agregado_manual' => $this->is_manual,
            'valor_original' => $this->when($this->is_edited && ! $this->is_manual, $this->original_value),
            'catalogo'       => $this->catalogo ? [
                'nombre' => $this->catalogo,
                'id'     => $this->catalogo_id,
                'glosa'  => $this->catalogo_glosa,
                'metodo' => $this->catalogo_metodo,
            ] : null,
        ];
    }
}
