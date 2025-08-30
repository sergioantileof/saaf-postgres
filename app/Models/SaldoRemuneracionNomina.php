<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaldoRemuneracionNomina extends Model
{
    use HasFactory;

    protected $fillable = [
        'tipo_registro',
        'codigo_prioridad',
        'destino',
        'origen',
        'fecha_creacion_archivo',
        'hora_creacion_archivo',
        'modificador_identificador_archivo',
        'tamano_registro',
        'registros_por_bloque',
        'codigo_formato',
        'nombre_destino',
        'nombre_origen',
        'codigo_referencia',
        'archivo_carga',
        'created_at',
        'updated_at',
    ];
}
