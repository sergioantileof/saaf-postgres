<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Subnomina extends Model
{
    use HasFactory;

    protected $table = 'subnominas';

    protected $fillable = [
        'periodo',
        'archivo',
        'cantidad',
        'total',
        'asegurados',
        'empresas',
        'user_id',
        'cobro_id',
        'empresa_id',
        'created_at',
        'updated_at'
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('subnominas.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }

    public function user(){
        return $this->hasOne(User::class, "id", "user_id");
    }

    public function nomina(){
        return $this->hasOne(Cobro::class, "id", "cobro_id");
    }

    public function empresa(){
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    //Relación uno a muchos
    public function nominasDetalles()
    {
        return $this->hasMany(Deuda::class, "subnomina_id", "id");
    }

    public function debitosDetalles()
    {
        return $this->hasMany(Debito::class, "subnomina_id", "id");
    }    
}
