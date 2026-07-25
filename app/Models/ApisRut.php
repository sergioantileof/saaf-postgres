<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApisRut extends Model
{

    protected $table = 'apis_ruts';

    public $timestamps = false;

    protected $fillable = [
        'rut',
        'dv',
        'estado',
        'fecha'
    ];
}
