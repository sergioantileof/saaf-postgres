<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class CartolaFrecuencia extends Model
{
    use HasFactory;

    protected $table = 'cartola_frecuencias';

    protected $fillable = [    
        'id',
        'posicion',
        'dia_semana',
        'repeticion',
        'hora_inicio',
        'cartola_id',
        'empresa_id',
        'created_at',
        'updated_at',
   ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('cartola_frecuencias.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }

    //Relación uno a muchos
    public function cartola(){
        return $this->hasMany(Cartola::class, 'id', 'cartola_id');
    }

    public function empresa(){
        return $this->hasMany(Empresa::class, 'id', 'empresa_id');
    }

}
