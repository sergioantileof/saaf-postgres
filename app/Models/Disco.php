<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Disco extends Model
{
    use HasFactory;

    protected $fillable = [
        'proceso_id',
        'cobro_id',
        'driver',
        'ruta',
        'key',
        'clave',
        'nombre',
        'region',
        'url',
        'puerto',
        'tiempo',
        'estado_id',
        'created_at',
        'updated_at'
    ];

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }
    
    public function proceso(){
        return $this->hasOne(Proceso::class, "id", "proceso_id");
    }
}
