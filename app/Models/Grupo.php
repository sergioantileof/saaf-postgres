<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grupo extends Model
{
    use HasFactory;

    protected $table = 'grupos';

    public $fillable = [
	    'titulo',
	    'grupo',
	    'estado_id',
	    'created_at',
	    'updated_at',
    ];


}
