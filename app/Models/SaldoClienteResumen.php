<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class SaldoClienteResumen extends Model
{
    use HasFactory;

    protected $table = 'saldo_cliente_resumenes';

    protected $fillable = [
        'disponible_total_pesos',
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
        'cantidad_tarjetas_cuenta',
        'periodo',
        'archivo',
        'created_at',
        'updated_at',
        'empresa_id',
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('saldo_cliente_resumenes.empresa_id', '=', $empresaId);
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
