<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CartolaUser extends Model
{
    use HasFactory;

    protected $fillable = [
        'metodo',
        'cartola_id',
        'user_id',
        'empresa_id',
        'created_at',
        'updated_at'
    ];
}
