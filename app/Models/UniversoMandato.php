<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class UniversoMandato extends Model
{

    protected $table = 'universo_mandatos';

    protected $fillable = [
        'categoria',
        'banco_concentrador',
        'banco_debitador',
        'tipo',
        'convenio',
        'identificador',
        'cuenta',
        'fecha_expira',
        'codigo_comision',
        'tipo_accion',
        'estado',
        'fecha_activacion',
        'estado_proceso',
        'novedades',
        'created_at',
        'updated_at',
        'empresa_id',
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('universo_mandatos.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }

    public function empresa(){
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }    
        
}
