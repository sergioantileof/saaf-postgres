<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RendicionCuadratura extends Model
{
    use HasFactory;

    protected $fillable = [
	    'deuda_id',
	    'rendicion_id',
	    'rendicion_encabezado_id',
        'rendicion_recaudador_id',
	    'periodo',
	    'created_at',
	    'updated_at',
    ];
}
