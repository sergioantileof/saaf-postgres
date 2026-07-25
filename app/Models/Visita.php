<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Visita extends Model
{
    use HasFactory;

    protected $table = 'visitas';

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
        'updated_at',
        'empresa_id',
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('visitas.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }

    public function empresa(){
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    } 

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    static public function getVisitas()
    {
        $sql = Visita::select("visitas.uri")->distinct("visitas.uri")->where("visitas.user_id", Auth::user()->id)->orderBy("visitas.created_at", "DESC")->limit(4)->get();
        return $sql;
    }
}
