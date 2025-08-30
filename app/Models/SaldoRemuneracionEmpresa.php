<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaldoRemuneracionEmpresa extends Model
{
    use HasFactory;

    protected $fillable = [
        'tipo_registro',
        'codigo_clase_servicio',
        'nombre_empresa_originadora',
        'numero_cuenta_originador',
        'rut_empresa_originadora',
        'dv_empresa_originadora',
        'clase_estandar_entrada',
        'descripcion_operacion',
        'fecha_descriptiva',
        'fecha_efectiva',
        'fecha_settlement',
        'estatus_ifo',
        'identificador_ifo',
        'codigo_referencia',
        'numero_de_lote',
        'archivo_carga',
        'created_at',
        'updated_at',
    ];    
}
