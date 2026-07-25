<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class SaldoRemuneracionEmpresa extends Model
{
    use HasFactory;

    protected $table = 'saldo_remuneracion_empresas';

    protected $fillable = [
        'tipo_registro',
        'codigo_clase_servicio',
        'nombre_empresa_originadora',
        'numero_cuenta_originador',
        'rut_empresa_originadora',
        'dv_empresa_originadora',
        'clase_estandar_entrada',
        'descripcion_operacion',
        'fecha_descriptiva',
        'fecha_efectiva',
        'fecha_settlement',
        'estatus_ifo',
        'identificador_ifo',
        'codigo_referencia',
        'numero_de_lote',
        'archivo_carga',
        'created_at',
        'updated_at',
        'empresa_id',
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('saldo_remuneracion_empresas.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }

    public function empresa(){
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }
    
}
