<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class TipoPersona extends Model
{
    use HasFactory;

    protected $table = 'tipo_personas';

    protected $fillable = [
        'titulo',
        'empresa_id',
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('tipo_personas.empresa_id', '=', $empresaId);
                $builder->orWhereNull('tipo_personas.empresa_id');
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
