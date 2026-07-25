<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class MallasEncabezado extends Model
{

    protected $table = 'mallas_encabezados';

    protected $fillable = [
        'titulo',
        'estado_id',
	    'created_at',
	    'updated_at',
        'empresa_id',
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('mallas_encabezados.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }
        
    public function estado()
    {
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function empresa(){
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }
        
    public function mallasDetalles()
    {
        return $this->hasMany(MallasDetalle::class, "malla_encabezado_id", "id");
    }
}
