<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UnificadoresArchivo extends Model
{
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
    ];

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

    //Relación uno a muchos
    public function columnas(): HasMany
    {
        return $this->hasMany(UnificadoresColumna::class, "unificador_archivos_id", "id");
    }
}
