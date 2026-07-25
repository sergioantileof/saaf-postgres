<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AgendaProcesoDetalle extends Model
{
    use HasFactory;

    protected $table = 'agenda_proceso_detalles';

    protected $fillable = [
        'agenda_id',
        'estado_id',
        'titulo',
        'mensaje',
        'categoria',
        'created_at',
        'updated_at',
    ];

    public function estado(){
        return $this->hasOne(Estado::class, 'id', 'estado_id');
    }

    public function agenda_proceso(){
        return $this->hasOne(AgendaProceso::class, 'id', 'agenda_id');
    }

}
