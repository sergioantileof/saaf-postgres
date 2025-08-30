<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeudaAuditoria extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'categoria',
        'clasificacion',
        'rut',
        'nombres',
        'poliza',
        'periodo',
        'total_subanterior',
        'total_anterior',
        'total_actual',
        'porcentaje',
        'subnomina_id',
        'cobro_id',
        'empresa_id'
    ];
}
