<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserCliente extends Model
{
    protected $table = 'user_clientes';

    protected $fillable = [
        'user_id',
        'cliente_id',
        'estado_id',
        'created_at',
        'updated_at',
    ];

}
