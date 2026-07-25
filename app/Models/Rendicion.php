<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Rendicion extends Model
{
    use HasFactory;

    protected $table = 'rendiciones';

    protected $fillable = [
        'key',
        'key_cuadratura',
        'codigo_banco',
        'cta_cte',
        'cta_cte_cartola',
        'fecha',
        'fecha_cartola',
        'fecha_rendicion',
        'nro_deposito',
        'monto',
        'monto_rendicion',
        'tipo_deposito',
        'tipo_registro',
        'codigo_personal',
        'observacion',
        'proceso_carga',
        'sucursal',
        'codigo_entrega',
        'codigo_recaudador',
        'id_cliente',
        'respuesta_1',
        'respuesta_2',
        'clasificacion',
        'categoria',
        'creditos',
        'credito_id',
        'nombre',
        'rut',
        'dv',
        'nombre_2',
        'rut_2',
        'dv_2',
        'contrato',
        'archivo',
        'comentario',
        'proceso',
        'imagen',
        'fecha_carga',
        'fecha_conciliacion',
        'sla',
        'dividida',
        'codigo_banco_destino',
        'codigo_autorizacion',
        'estado',
        'fecha_expira',
        'fecha_validada',
        'pago_hora',
        'pago_fecha',
        'recaudador_codigo',
        'recaudador_orden_id',
        'transaccion_codigo',
        'transaccion_codigo_2',
        'transaccion_id',
        'uuid',
        'rendicion_recaudador_id',
        'rendicion_encabezado_id',
        'encabezado_id',
        'estado_id',
        'user_id',
        'created_at',
        'updated_at',
        'empresa_id',
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('rendiciones.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }

    protected $casts = [
        'fecha_conciliacion' => 'datetime',
    ];

    public function user(){
        return $this->hasOne(User::class, "id", "user_id");
    }

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function empresa(){
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }

    public static function createRendicion(array $matrizBitacora)
    {
        $rendicion = Rendicion::create($matrizBitacora);
        return $rendicion->id;
    }

    public static function updateEstadoRendicion(int $idRendicion, int $estado, int $userId)
    {
        $est = Rendicion::where('id', $idRendicion)->update(['estado_id' => $estado, 'user_id' => $userId, 'updated_at' => now()]);
        return $est;
    }

    public static function updateCreditoIdRendicion(int $idRendicion, int $creditoId)
    {
        $est = Rendicion::where('id', $idRendicion)->update(['credito_id' => $creditoId, 'updated_at' => now()]);
        return $est;
    }

    
}
