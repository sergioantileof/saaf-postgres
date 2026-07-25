<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Base extends Model
{
    use HasFactory;

    protected $table = 'bases';

    protected $fillable = [
        'titulo',
        'proceso',
        'archivo_default',
        'var_fecha',
        'var_hora',
        'var_archivo',
        'var_periodo',
        'var_fecha_entrega',
        'var_parametro1',
        'var_parametro2',
        'var_parametro3',
        'var_user_asigna_id',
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
                $builder->where('bases.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }

    //Relación uno a uno
    public function empresa(){
        return $this->hasMany(Empresa::class, 'id', 'empresa_id');
    }
}
