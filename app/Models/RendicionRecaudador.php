<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RendicionRecaudador extends Model
{
    use HasFactory;
    protected $table = 'rendicion_recaudadores';

    protected $fillable = [
        'recaudador_id',
        'disco_id',
        'formato',
        'delimitador',
        'fila_inicio',
        'union',
        'titulo',
        'archivo',
        'validacion',
        'observacion',
        'key_agenda_proceso',
        'genera_rendicion',
        'estado_id',
        'user_id',
        'cobro_id',
        'created_at',
        'updated_at',
    ];

    public function recaudador(){
        return $this->hasOne(Recaudador::class, "id", "recaudador_id");
    }

    public function disco(){
        return $this->hasOne(Disco::class, "id", "disco_id");
    }

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function user(){
        return $this->hasOne(User::class, "id", "user_id");
    }
}
