<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class CartolasSucursal extends Model
{
    
    protected $table = 'cartolas_sucursales';

    protected $fillable = [
        'cartola_id',
        'sucursal_id',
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
                $builder->where('cartolas_sucursales.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }

    public function cartola()
    {
        return $this->hasOne(Cartola::class, "id", "cartola_id");
    }

    public function sucursal()
    {
        return $this->hasOne(Sucursal::class, "id", "sucursal_id");
    }

    public function estado()
    {
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function empresa(){
        return $this->hasOne(Empresa::class, 'id', 'empresa_id');
    }    

}
