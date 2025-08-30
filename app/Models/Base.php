<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Base extends Model
{
    use HasFactory;

    protected $fillable = [
        'titulo',
        'proceso',
        'archivo_default',
        'var_fecha',
        'var_hora',
        'var_archivo',
        'var_periodo',
        'var_fecha_entrega',
        'var_parametro1',
        'var_parametro2',
        'var_parametro3',
        'var_user_asigna_id',
        'estado_id',
        'created_at',
        'updated_at',
    ];

    //Relación uno a uno
    public function estado(){
        return $this->hasOne(Estado::class, 'id', 'estado_id');
    }
}
