<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PolizaGrupo extends Model
{
    use HasFactory;

    protected $fillable = [
        'poliza_id',
        'codigo',
        'plan',
        'grupo',
        'cobertura_codigo',
        'cobertura_titulo',
        'capital',
        'prima',
        'prorrateo',
        'prorrateo_matriz',
        'edad_hijo_maxima',
        'edad_ingreso',
        'edad_permanencia',
        'edad_permanencia_dias',        
        'subgrupo',
        'estado_id',
        'cobro_id',
        'created_at',
        'updated_at',
    ];

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function nomina(){
        return $this->hasOne(Cobro::class, "id", "cobro_id");
    }
}
