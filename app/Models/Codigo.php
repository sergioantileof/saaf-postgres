<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Codigo extends Model
{

    public $autoincrement = false;
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'codigo',
        'titulo',
        'grupo',
        'final'
    ];

}
