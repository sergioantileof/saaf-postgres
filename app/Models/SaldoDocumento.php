<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class SaldoDocumento extends Model
{
    use HasFactory;

    protected $table = 'saldo_documentos';

    protected $fillable = [
        'rut',
        'dv',
        'contrato',
        'nro_documento',
        'fecha_apertura',
        'condicion_tarjeta',
        'fecha_activacion',
        'estado_tarjeta',
        'fecha_cambio_estado',
        'hora_cambio_estado',
        'subproducto',
        'nombres_tarjeta_habiente',
        'apellidos_tarjeta_habiente',
        'fecha_expiracion',
        'codigo_pin_ofset',
        'marca_chip_emv',
        'limite_uso_mensual',
        'disponible_pesos',
        'id_tipo_plastico',
        'ultimo_evento_produccion',
        'created_at',
        'updated_at',
        'empresa_id',
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('saldo_documentos.empresa_id', '=', $empresaId);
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
