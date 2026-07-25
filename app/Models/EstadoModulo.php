<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EstadoModulo extends Model
{
    use HasFactory;

    protected $table = 'estado_modulos';

    protected $fillable = [
        'estado_id',
        'modulo',
        'color',
    ];

    //Relación uno a muchos
    public function estados(){
        return $this->hasMany(Estado::class, "id", "estado_id");
    }

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    static public function getEstadosModulos($modulo)
    {
        $sql = EstadoModulo::leftJoin("estados", "estados.id", "=", "estado_modulos.estado_id")
                        ->select("estados.titulo", "estados.id", "estado_modulos.color")
                        ->where("estado_modulos.modulo", "=", $modulo)
                        ->orderBy("estados.titulo", "asc")
                        ->get();
        return $sql;
    }
}
