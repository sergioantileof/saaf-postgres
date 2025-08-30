<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EnvioEmailSeguimiento extends Model
{
    use HasFactory;

    protected $fillable = [
        'envio_email_id',
        'email',
        'mensaje_id',
        'evento',
        'ide',
        'fecha',
        'ts',
        'ts_evento',
        'ts_epoch',
        'asunto',
        'link',
        'tag',
        'tags',
        'ip_envio',
        'ip',
        'navegador',
        'dispositivo',
        'cobro_id',
        'subnomina_id',
        'created_at',
        'updated_at'
    ];
}
