<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recaudador extends Model
{
    use HasFactory;

    protected $table = 'recaudadores';

    protected $fillable = [
        'rut',
        'dv',
        'razon_social',
        'tamano',
        'region',
        'ciudad',
        'comuna',
        'calle',
        'numero',
        'estado_id',
        'created_at',
        'updated_at',
    ];

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }
}
