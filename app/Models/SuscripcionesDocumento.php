<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuscripcionesDocumento extends Model
{
    protected $fillable = [
        'titulo',
        'ruta',
        'url',
        'tipo',
        'suscripcion_id',
        'estado_id',
        'created_at',
        'updated_at',
    ];

    public function suscripcion(){
        return $this->hasOne(Suscripcion::class, "id", "suscripcion_id");
    }

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }
}
