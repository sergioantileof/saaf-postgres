<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;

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
        'estado_id',
        'empresa_id',
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('comunicaciones.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }

    // uno a muchos intervo
    public function nomina()
    {
        return $this->hasOne(Cobro::class, "id", "cobro_id");
    }
    
    public function estado()
    {
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function empresa(){
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }

    public function ciclos(): HasMany
    {
        return $this->hasMany(ComunicacionesCiclo::class, "comunicacion_id", "id");
    }    
}
