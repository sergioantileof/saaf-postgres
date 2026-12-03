<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class DocumentoComprobante extends Model
{
    use HasFactory;

    protected $table = 'documento_comprobantes'; // CORRECCIÓN: antes 'documento_cComprobantes' (tabla inexistente)

    protected $fillable = [
        'id',
        'rut',
        'codigo',
        'cliente',
        'holding',
        'intermediario',
        'vencimiento',
        'tasa_cambio_fecha',
        'tasa_cambio_pesos',
        'codigo_convenio',
        'codigo_documento',
        'afecto',
        'exento',
        'iva',
        'neto',
        'bruto',
        'ufs',
        'pago_banco',
        'pago_fecha',
        'pago_monto',
        'pago_emision',
        'modulo',
        'modulo_id',
        'modulo_type',
        'user_id',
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
                $builder->where('documento_cComprobantes.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }    

    public function user(){
        return $this->hasOne(User::class, "id", "user_id");
    }

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }
    
    public function nomina(){
        return $this->hasOne(Cobro::class, "id", "cobro_id");
    }

    public function empresa() {
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }

}
