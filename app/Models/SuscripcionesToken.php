<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class SuscripcionesToken extends Model
{

    protected $table = 'suscripciones_tokens';

    protected $fillable = [
	    'codigo_respuesta',
	    'user_tbk',
	    'codigo_autorizacion',
	    'tarjeta_numero',
	    'tarjeta_tipo',
	    'token',
	    'suscripcion_medio_pago_id',
	    'empresa_id',
	    'user_id',
	    'estado_id',
	    'created_at',
	    'updated_at',
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('suscripciones_tokens.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }   

    public function suscripcionMedioPago(){
        return $this->hasOne(SuscripcionesMediosPago::class, "id", "suscripcion_medio_pago_id");
    }

    public function user(){
        return $this->hasOne(User::class, "id", "user_id");
    }

    public function empresa(){
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }
}
