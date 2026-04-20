<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClienteParametrosCodigo extends Model
{

    protected $fillable = [
        'cliente_id',
        'codigo_matriz',
        'codigo_asociado',
        'estado_id',
        'cobro_id',
        'user_id',
        'created_at',
        'updated_at',
    ];

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function nomina(){
        return $this->hasOne(Cobro::class, "id", "cobro_id");
    }

    public function user(){
        return $this->hasOne(User::class, "id", "user_id");
    }

}
