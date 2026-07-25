<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class SuscripcionesDeudasToken extends Model
{

    protected $table = 'suscripciones_deudas_tokens'; 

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

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('suscripciones_deudas_tokens.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }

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
