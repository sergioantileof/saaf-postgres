<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brevo extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_webhook',
        'email',
        'mensaje_id',
        'date',
        'tag',
        'evento',
        'asunto',
        'ip_envio',
        'ts',
        'ts_epoch',
        'ts_event',
        'link',
        'mirror_link',
        'reason',
        'email_envio',
        'navegador',
        'dispositivo',
        'created_at',
        'updated_at',
    ];
}
