<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ColumnaInformeHoja extends Model
{
    use HasFactory;

    public $fillable = [
        'columna_informe_id',
        'titulo',
        'fila_inicio',
        'relleno_celda',
        'logo',
        'union',
        'estado_id',
        'created_at',
        'updated_at'
    ];

    protected function unionGet(): Attribute
    {
        return Attribute::make(
            get: fn() => ($this->union == 0) ? 'No' : 'Si'
        );
    }

    public function informe(){
        return $this->hasOne(ColumnaInforme::class, "columna_informe_id", "id");
    }

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

}
