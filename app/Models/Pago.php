<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pago extends Model
{
    use HasFactory;

    protected $fillable = [
        'persona', //VARCHAR(25) NULL DEFAULT NULL COLLATE 'utf8mb4_unicode_ci' COMMENT 'jurídico ; natural',
        'medio_pago', //BIGINT(3) UNSIGNED NOT NULL COMMENT '1 = webpay ; 2 = transferencia; 3 = one click',
        'total', //DOUBLE(20, 0) NOT NULL,
        'rut', //BIGINT(20) UNSIGNED NOT NULL,
        'contrato', //VARCHAR(30) NOT NULL COLLATE 'utf8mb4_unicode_ci' COMMENT 'póliza, contrato, número socio',
        'documento', //BIGINT(20) NULL DEFAULT NULL COLLATE 'utf8mb4_unicode_ci' COMMENT 'factura, boleta, nota de cobro, comprobante, etc',
        'periodo', //DATE NULL DEFAULT NULL,
        'token', //VARCHAR(250) NULL DEFAULT NULL COLLATE 'utf8mb4_unicode_ci' COMMENT 'token de algún medio de pago',
        'tarjeta', //VARCHAR(20) NULL DEFAULT NULL COLLATE 'utf8mb4_unicode_ci' COMMENT 'últimos 4 dígitos',
        'tipo_tarjeta', //VARCHAR(20) NULL DEFAULT NULL COLLATE 'utf8mb4_unicode_ci' COMMENT 'visa, master, etc',
        'user_id', //BIGINT(20) UNSIGNED NOT NULL,
        'empresa_id', //BIGINT(20) UNSIGNED NOT NULL,
        'cobro_id', //BIGINT(20) UNSIGNED NOT NULL,
        'estado_id', //BIGINT(20) UNSIGNED NOT NULL DEFAULT '1',
        'created_at', //TIMESTAMP NULL DEFAULT NULL,
        'updated_at', //TIMESTAMP NULL DEFAULT NULL,
    ];
}
