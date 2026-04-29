<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Comunicacion extends Model
{

    public $timestamps = false;

    protected $table = 'comunicaciones';

    protected $fillable = [
        'cobro_id',
        'titulo',
        'tipo',
        'periodicidad',
        'accion',
        'estado_id'
    ];

    // uno a muchos intervo
    public function nomina()
    {
        return $this->hasOne(Cobro::class, "id", "cobro_id");
    }
    
    public function estado()
    {
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function ciclos(): HasMany
    {
        return $this->hasMany(ComunicacionesCiclo::class, "comunicacion_id", "id");
    }    
}
