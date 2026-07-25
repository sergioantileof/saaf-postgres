<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class SaldoRemuneracionPersona extends Model
{
    use HasFactory;

    protected $table = 'saldo_remuneracion_personas';

    protected $fillable = [
        'tipo_registro',
        'codigo_transaccion',
        'identificador_ifr',
        'digito_verificador',
        'numero_cuenta_receptor',
        'monto',
        'rut_receptor',
        'dv_receptor',
        'nombre_receptor',
        'codigo_opcional_entrada',
        'indicador_registro_addenda',
        'identificador_unico_entrada',
        'rut_empresa_originadora',
        'dv_empresa_originadora',
        'nombre_empresa_originadora',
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
                $builder->where('saldo_remuneracion_personas.empresa_id', '=', $empresaId);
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
