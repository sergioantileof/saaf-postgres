<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Columna extends Model
{
    use HasFactory;

    protected $table = 'columnas';

    protected $fillable = [
        'id',
        'modulo',
        'indice',
        'titulo',
        'nombre',
        'posicion',
        'nulo',
        'tipo_dato',
        'largo',
        'matriz',
        'formato',
        'origen',
        'valor_fijo',
        'ancho'
    ];

    public $timestamps = false;

}
