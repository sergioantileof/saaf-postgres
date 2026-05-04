<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class MallasDetalle extends Model
{
    protected $fillable = [
        'secuencia',
        'periodicidad',
        'estado_id',
        'malla_proceso_id',
        'malla_encabezado_id',
	    'created_at',
	    'updated_at',
    ];

    public function estado()
    {
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function mallaEncabezado()
    {
        return $this->hasOne(MallasEncabezado::class, "id", "malla_encabezado_id");
    }
    
    public function mallaProceso()
    {
        return $this->hasOne(MallasProceso::class, "id", "malla_proceso_id");
    }

    protected function periodicidadTitulo(): Attribute
    {
        $matriz = ['D' => 'Diario', 'Q' => 'Quincenal', 'S' => 'Semanal', 'M' => 'Mensual', 'A' => 'Anual', 'O' => 'OnDemand'];
        return Attribute::make(
            get: fn() => $matriz[$this->periodicidad] ?? 'Desconocido',
        );
    }    
}
