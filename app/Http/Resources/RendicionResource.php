<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RendicionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "id" => $this->id,
            "codigo_banco" => $this->codigo_banco,
            "cta_cte" => $this->cta_cte,
            "fecha" => $this->fecha,
            "nro_deposito" => $this->nro_deposito,
            "monto" => $this->monto,
            "tipo_deposito" => $this->tipo_deposito,
            "archivo" => $this->archivo,
            "fecha_conciliacion" => $this->fecha_conciliacion,
            "estado_id" => $this->estado_id,
            "user_id" => $this->user_id,
        ];
    }
}
