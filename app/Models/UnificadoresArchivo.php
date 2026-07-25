<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;

class UnificadoresArchivo extends Model
{

    protected $table = 'unificadores_archivos';

    protected $fillable = [
        'titulo',
        'nombre',
        'validacion',
        'formato',
        'delimitador',
        'unificador_clientes_id',
        'disco_id',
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
                $builder->where('unificadores_archivos.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }
        
    //Relaciones uno a uno
    public function user(){
        return $this->hasOne(User::class, "id", "user_id");
    }

    public function disco(){
        return $this->hasOne(Disco::class, "id", "disco_id");
    }

    public function unificadorCliente(){
        return $this->hasOne(UnificadoresCliente::class, "id", "unificador_clientes_id");
    }

    public function empresa(){
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }

    //Relación uno a muchos
    public function columnas(): HasMany
    {
        return $this->hasMany(UnificadoresColumna::class, "unificador_archivos_id", "id");
    }
}
