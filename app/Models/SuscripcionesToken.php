<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuscripcionesToken extends Model
{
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
