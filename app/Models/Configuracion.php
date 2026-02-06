<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Configuracion extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'configuraciones';

    protected $fillable = [
        'tipo_dato',
        'grupo',
        'subgrupo',
        'atributo',
        'valor',
    ];

}
