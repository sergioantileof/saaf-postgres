<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UnificadoresCliente extends Model
{
    protected $fillable = [
        'titulo',
        'user_id',
        'cobro_id',
        'created_at',
        'updated_at',
    ];

    //Relaciones uno a uno
    public function user(){
        return $this->hasOne(User::class, "id", "user_id");
    }

    public function nomina(){
        return $this->hasOne(Cobro::class, "id", "cobro_id");
    }    

}
