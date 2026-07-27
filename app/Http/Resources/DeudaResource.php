<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DeudaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'poliza' => $this->poliza,
            'grupo' => $this->grupo,
            'rutPagador' => $this->rut,
            'dvPagador' => $this->dv,
            'pagador' => $this->razon_social,
            'rutAsegurado' => $this->rut_2,
            'dvAsegurado' => $this->dv_2,
            'asegurado' => $this->nombres.' '.$this->apellidos_1.' '.$this->apellidos_2,
            'total' => $this->total,
            'abono' => $this->abono,
            'estadoTitulo' => $this->estadoTitulo->titulo,
            // 'nominas' => NominasResource::collection($this->whenLoaded('nominas')),
        ];
    }
}
