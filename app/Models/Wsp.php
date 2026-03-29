<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wsp extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'numero',
        'payload'
    ];
}
