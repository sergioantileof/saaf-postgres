<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UniversoTemporalMandato extends Model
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
        'created_at',
        'updated_at',
    ];
}
