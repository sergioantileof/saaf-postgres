<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Poliza extends Model
{
    use HasFactory;

    protected $table = 'polizas';

    protected $fillable = [
        'codigo',
        'contratante_rut',
        'contratante_dv', 
        'contratante_nombre',
        'contratante_apellido',
        'contratante_holding',
        'intermediario_rut',
        'intermediario_dv', 
        'intermediario_nombre',
        'tipo', 
        'poliza_origen', 
        'segmento_1',
	    'segmento_2',
	    'tipo_cobro',
	    'tipo_facturacion',
        'periodicidad',
        'orden_compra',
        'dia_frontera',
        'medio_pago',
        'forma_pago',
        'vigente',
        'estado',
        'grupo_principal',
        'fecha_inicio',
        'fecha_activacion',
        'fecha_termino',
        'fecha_cambio_estado',
        'hora_cambio_estado',
        'edad_ingreso',
        'edad_permanencia',
        'edad_permanencia_dias',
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
                $builder->where('polizas.empresa_id', '=', $empresaId);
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
