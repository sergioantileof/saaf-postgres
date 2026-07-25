<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class CartolaClasificacione extends Model
{
    use HasFactory;

    protected $table = 'cartola_clasificaciones';

    protected $fillable = [
        'metodo',
        'valor',
        'clasificar',
        'created_at',
        'updated_at',
        'empresa_id',
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('cartola_clasificaciones.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }  

    public function empresa(){
        return $this->hasMany(Empresa::class, 'id', 'empresa_id');
    }    
}
