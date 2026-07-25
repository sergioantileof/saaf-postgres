<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class RendicionCuadratura extends Model
{
    use HasFactory;

	protected $table = 'rendicion_cuadraturas';

    protected $fillable = [
	    'deuda_id',
	    'rendicion_id',
	    'rendicion_encabezado_id',
        'rendicion_recaudador_id',
	    'periodo',
	    'created_at',
	    'updated_at',
		'empresa_id',
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('rendicion_cuadraturas.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }
		
    public function rendicion(){
        return $this->hasOne(Rendicion::class, "id", "rendicion_id");
    }

    public function rendicionEncabezado(){
        return $this->hasOne(RendicionEncabezado::class, "id", "rendicion_encabezado_id");
    }
	
    public function rendicionRecaudador(){
        return $this->hasOne(RendicionRecaudador::class, "id", "rendicion_recaudador_id");
    }
	
    public function empresa(){
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }

}
