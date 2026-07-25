<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class UnificadoresColumna extends Model
{

    protected $table = 'unificadores_columnas';

    protected $fillable = [
        'columna_id',
        'columna_nomina_id',
        'titulo',
        'tipo_dato',
        'indice',
        'formateo_entrada',
        'formateo_salida',
        'inicio',
        'ancho',
        'campo_modelo',
        'unificador_archivos_id',
        'user_id',
        'created_at',
        'updated_at',
        'empresa_id',
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('unificadores_columnas.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }

    //Relaciones uno a uno
    public function columna(){
        return $this->hasOne(Columna::class, "id", "columna_id");
    }

    public function user(){
        return $this->hasOne(User::class, "id", "user_id");
    }

    public function unificadorArchivo(){
        return $this->hasOne(UnificadoresArchivo::class, "id", "unificador_archivos_id");
    }  

    public function empresa(){
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }

}
