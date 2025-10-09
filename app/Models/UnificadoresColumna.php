<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UnificadoresColumna extends Model
{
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
    ];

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
}
