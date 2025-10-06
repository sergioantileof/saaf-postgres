<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApisRut extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'rut',
        'dv',
        'estado',
        'fecha'
    ];
}
