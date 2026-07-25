<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ProcesoParametro extends Model
{
    use HasFactory;

    protected $table = 'proceso_parametros';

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
        'empresa_id',
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('proceso_parametros.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }
        
    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function nomina(){
        return $this->hasOne(Cobro::class, "id", "cobro_id");
    }

    public function empresa(){
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }
        
}
