<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MedioPago extends Model
{
    use HasFactory;

    protected $table = 'medio_pagos';

    protected $fillable = [
        'titulo',
        'tipo_proceso',
        'imagen',
        'cobros',
        'flujo_pago',
        'flujo_inscripcion',
        'estado_id',
    ];

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }
        
}
