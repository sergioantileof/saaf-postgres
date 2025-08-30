<?php

namespace App\Models;

use App\Models\Visita;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Visita extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'route',
        'uri',
        'query',
        'ip',
        'navegador',
        'navegador_version',
        'dispositivo',
        'sistema_operativo',
        'created_at',
        'updated_at'
    ];

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    static public function getVisitas()
    {
        $sql = Visita::select("visitas.uri")->distinct("visitas.uri")->where("visitas.user_id", Auth::user()->id)->orderBy("visitas.created_at", "DESC")->limit(4)->get();
        return $sql;
    }
}
