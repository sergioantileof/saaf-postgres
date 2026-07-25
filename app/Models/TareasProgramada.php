<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TareasProgramada extends Model
{

    protected $table = 'tareas_programadas';

    protected $fillable = [
	    'comando',
	    'cron',
	    'periodicidad',
		'segundo_plano',
	    'grupo',
	    'descripcion',
	    'estado_id',
	    'created_at',
	    'updated_at',
    ];

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }    
}
