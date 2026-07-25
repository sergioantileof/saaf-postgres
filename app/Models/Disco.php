<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Disco extends Model
{
    use HasFactory;

    protected $table = 'discos';

    protected $fillable = [
        'proceso_id',
        'cobro_id',
        'driver',
        'ruta',
        'key',
        'clave',
        'nombre',
        'region',
        'url',
        'puerto',
        'tiempo',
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
                $builder->where('discos.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }
        
    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }
    
    public function proceso(){
        return $this->hasOne(Proceso::class, "id", "proceso_id");
    }

    public function empresa() {
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }    
}
