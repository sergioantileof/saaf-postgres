<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Importador extends Model
{
    use HasFactory;

    protected $table = 'importadors';

    protected $fillable = [
        'titulo',
        'frecuencia',
        'ejecucion',
        'formato',
        'modulo',
        'descripcion',
        'campo_cuenta',
        'disco_id',
        'estado_id',
        'user_id',
        'empresa_id',
        'created_at',
        'updated_at'
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('importadors.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }
        
    public function disco(){
        return $this->hasOne(Disco::class, "id", "disco_id");
    }

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function user(){
        return $this->hasOne(User::class, "id", "user_id");
    }

    public function empresa(){
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }    
}