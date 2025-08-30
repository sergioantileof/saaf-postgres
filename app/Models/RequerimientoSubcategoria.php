<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequerimientoSubcategoria extends Model
{
    use HasFactory;

    protected $fillable = [
        'titulo',
        'sla_tipo',
        'sla_valor',
        'boton',
        'requerimiento_categoria_id',
        'estado_id'
    ];

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function categoria(){
        return $this->hasOne(RequerimientoCategoria::class, "id", "requerimiento_categoria_id");
    }

}
