<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grafico extends Model
{
    use HasFactory;

    public $fillable = [
        'titulo',
        'tipo',
        'colores',
        'alto',
        'espacio',
        'tituloX',
        'tituloY',
        'limite_registros',
        'columnable_id',
        'columnable_type',
        'estado_id',
        'created_at',
        'updated_at'
    ];

    //Relación uno a uno    
    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }
}
