<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProcesoSeleccionado extends Model
{
    use HasFactory;

    protected $fillable = [
        'modulo',
        'cobro_id',
        'proceso_id',
        'indice',
        'titulo',
        'procesable_id',
        'procesable_type',
        'estado_id',
    ];

    public function proceso(){
        return $this->hasOne(Proceso::class, "id", "proceso_id");
    }

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function configuraciones(){
    	return $this->hasMany(Configuracion::class, 'proceso_id', 'proceso_id');
    }
        
}
