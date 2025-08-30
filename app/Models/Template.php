<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Template extends Model
{
    use HasFactory;

    protected $fillable = [
        'tipo_nomina',
        'nombre',
        'observacion',
        'origen_contenido',
        'texto',
        'cobro_id',
        'estado_id',
        'user_id',
        'created_at',
        'updated_at',
    ];

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function nomina(){
        return $this->hasOne(Cobro::class, "id", "cobro_id");
    }
}
