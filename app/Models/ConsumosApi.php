<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConsumosApi extends Model
{
    
    protected $table = 'consumos_apis';

    public $autoincrement = false;

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'cliente',
        'nombre',
        'codigo_1',
        'codigo_2',
        'codigo_3',
        'endpoint',
        'fecha',
        'resultado_estado',
        'resultado_texto',
    ];

}
