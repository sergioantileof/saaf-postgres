<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RendicionCierre extends Model
{
    use HasFactory;

    protected $fillable = [
	    'periodo',
	    'tipo',
	    'documento',
	    'titulo',
	    'cantidad',
	    'total',
	    'cuadrada_cantidad',
	    'cuadrada_pesos',
	    'no_cuadrada_cantidad',
	    'no_cuadrada_pesos',
	    'historico_cantidad',
	    'historico_pesos',
	    'estado_id',
	    'created_at',
	    'updated_at'
    ];

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }    
}
