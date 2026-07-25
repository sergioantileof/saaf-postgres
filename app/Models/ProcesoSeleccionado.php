<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ProcesoSeleccionado extends Model
{
    use HasFactory;

    protected $table = 'proceso_seleccionados';

    protected $fillable = [
        'modulo',
        'cobro_id',
        'proceso_id',
        'indice',
        'titulo',
        'procesable_id',
        'procesable_type',
        'estado_id',
        'empresa_id',
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('proceso_seleccionados.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }

    public function proceso(){
        return $this->hasOne(Proceso::class, "id", "proceso_id");
    }

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function empresa(){
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }

    public function configuraciones(){
    	return $this->hasMany(Configuracion::class, 'proceso_id', 'proceso_id');
    }
        
}
