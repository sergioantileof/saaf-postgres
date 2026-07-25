<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class RendicionCierre extends Model
{
    use HasFactory;

	protected $table = 'rendicion_cierres';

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
	    'updated_at',
		'empresa_id',
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('rendicion_cierres.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

	public function empresa(){
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }
}
