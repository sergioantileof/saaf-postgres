<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UniversoMandato extends Model
{
    protected $fillable = [
        'categoria',
        'banco_concentrador',
        'banco_debitador',
        'tipo',
        'convenio',
        'identificador',
        'cuenta',
        'fecha_expira',
        'codigo_comision',
        'tipo_accion',
        'estado',
        'fecha_activacion',
        'estado_proceso',
        'novedades',
        'created_at',
        'updated_at',
    ];
}
