<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class ComprobanteConceptosGrupo extends Model
{

    public $autoincrement = false;

    // 1. Desactivar el autoincremento (fundamental)
    public $incrementing = false;

    // 2. Definir el tipo de dato de la clave primaria (si no es int)
    protected $keyType = 'string'; // Por ejemplo, si usas UUID

    // 3. Si la tabla no tiene una columna 'id' como primary key,
    // puedes establecer $primaryKey a null o a la columna que funcione como tal.
    protected $primaryKey = 'titulo'; // O 'tu_columna_unica'

    // 4. Opcional: Desactivar los timestamps si tampoco existen
    public $timestamps = false;

    protected $fillable = 
    [
        'concepto_id',
        'titulo',
        'estado_id'
    ];

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    protected static function booted()
    {
        static::addGlobalScope('default_order', function (Builder $builder) {
            $builder->orderBy('concepto_id', 'asc')->orderBy('titulo', 'asc');
        });
    }    
}
