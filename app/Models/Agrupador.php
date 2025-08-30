<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agrupador extends Model
{
    use HasFactory;

    protected $table = 'agrupadores'; 

    protected $fillable = [
        'titulo',
        'key',
        'modulo',
        'user_id',
        'estado_id',
    ];

    public function user(){
        return $this->hasOne(User::class, "id", "user_id");
    }

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }
}
