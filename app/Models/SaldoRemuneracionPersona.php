<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaldoRemuneracionPersona extends Model
{
    use HasFactory;

    protected $fillable = [
        'tipo_registro',
        'codigo_transaccion',
        'identificador_ifr',
        'digito_verificador',
        'numero_cuenta_receptor',
        'monto',
        'rut_receptor',
        'dv_receptor',
        'nombre_receptor',
        'codigo_opcional_entrada',
        'indicador_registro_addenda',
        'identificador_unico_entrada',
        'rut_empresa_originadora',
        'dv_empresa_originadora',
        'nombre_empresa_originadora',
        'codigo_referencia',
        'numero_de_lote',
        'archivo_carga',
        'created_at',
        'updated_at',
    ];
}
