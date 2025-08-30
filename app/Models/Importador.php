<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Importador extends Model
{
    use HasFactory;

    protected $fillable = [
        'titulo',
        'frecuencia',
        'ejecucion',
        'formato',
        'modulo',
        'descripcion',
        'campo_cuenta',
        'estado_id',
        'user_id',
        'empresa_id',
        'created_at',
        'updated_at'
    ];


}
