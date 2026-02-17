<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuscripcionesDeudasToken extends Model
{
    protected $fillable = [
	    'codigo_respuesta',
	    'user_tbk',
	    'codigo_autorizacion',
	    'tarjeta_numero',
	    'tarjeta_tipo',
	    'token',
	    'cliente_id',
        'deuda_id',
        'empresa_id',
	    'estado_id',
	    'created_at',
	    'updated_at',
    ];

    public function cliente(){
        return $this->hasOne(Cliente::class, "id", "cliente_id");
    }

    public function deuda(){
        return $this->hasOne(Deuda::class, "id", "deuda_id");
    }

    public function empresa(){
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

}
