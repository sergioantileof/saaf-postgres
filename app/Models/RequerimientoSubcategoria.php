<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class RequerimientoSubcategoria extends Model
{
    use HasFactory;

    protected $table = 'requerimiento_subcategorias';

    protected $fillable = [
        'titulo',
        'sla_tipo',
        'sla_valor',
        'boton',
        'requerimiento_categoria_id',
        'estado_id',
        'empresa_id',
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('requerimiento_subcategorias.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function categoria(){
        return $this->hasOne(RequerimientoCategoria::class, "id", "requerimiento_categoria_id");
    }

    public function empresa(){
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }    

}
