<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Flujo extends Model
{

    protected $table = 'flujos';

    protected $fillable = [
        'titulo',
        'ciclo',
        'user_id',
        'estado_id',
        'created_at',
        'updated_at'
    ];

    //Relación uno a uno    
    public function user(){
        return $this->hasOne(User::class, "id", "user_id");
    }

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }    
}
