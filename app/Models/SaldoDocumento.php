<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaldoDocumento extends Model
{
    use HasFactory;

    protected $fillable = [
        'rut',
        'dv',
        'contrato',
        'nro_documento',
        'fecha_apertura',
        'condicion_tarjeta',
        'fecha_activacion',
        'estado_tarjeta',
        'fecha_cambio_estado',
        'hora_cambio_estado',
        'subproducto',
        'nombres_tarjeta_habiente',
        'apellidos_tarjeta_habiente',
        'fecha_expiracion',
        'codigo_pin_ofset',
        'marca_chip_emv',
        'limite_uso_mensual',
        'disponible_pesos',
        'id_tipo_plastico',
        'ultimo_evento_produccion',
        'created_at',
        'updated_at',
    ];

}
