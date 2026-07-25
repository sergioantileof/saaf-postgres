<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class SaldoCliente extends Model
{
    use HasFactory;

    protected $table = 'saldo_clientes';

    protected $fillable = [
        'rut',
        'dv',
        'tipo_cliente',
        'contrato',
        'numero_contrato_relacion',
        'producto',
        'rut_titular',
        'nombres_titular',
        'apellidos_titular',
        'email_titular',
        'fecha_apertura',
        'fecha_cambio_estado',
        'hora_ultimo_cambio_estado',
        'disponible_total_pesos',
        'tarifa_contrato',
        'numero_compras_ciclo',
        'monto_compras_ciclo_pesos',
        'numero_abonos_ciclo',
        'monto_total_abonos_ciclo',
        'numero_giros_ciclo',
        'monto_giros_ciclo_pesos',
        'numero_transacciones_internacionales_ciclo',
        'monto_transacciones_internacionales_ciclo',
        'numero_compras_anio',
        'monto_total_compra_anio',
        'numero_giros_anio',
        'monto_total_giro_anio',
        'numero_transacciones_internacionales_anio',
        'monto_transacciones_internacionales_anio',
        'fecha_ultimo_abono',
        'cantidad_tarjetas_cuenta',
        'estado_contrato_cuenta',
        'sucursal_despacho',
        'saldo_cuenta',
        'direccion_particular',
        'comuna_particular',
        'ciudad_particular',
        'region_particupar',
        'telefono_particupar',
        'created_at',
        'updated_at',
        'empresa_id',
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('saldo_clientes.empresa_id', '=', $empresaId);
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
