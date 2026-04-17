<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Builder;

class Codigo extends Model
{

    public $autoincrement = false;

    // 1. Desactivar el autoincremento (fundamental)
    public $incrementing = false;

    // 2. Definir el tipo de dato de la clave primaria (si no es int)
    protected $keyType = 'string'; // Por ejemplo, si usas UUID

    // 3. Si la tabla no tiene una columna 'id' como primary key,
    // puedes establecer $primaryKey a null o a la columna que funcione como tal.
    protected $primaryKey = 'codigo'; // O 'tu_columna_unica'

    // 4. Opcional: Desactivar los timestamps si tampoco existen
    public $timestamps = false;

    protected $fillable = [
        'codigo',
        'titulo',
        'grupo',
        'final'
    ];

    protected static function booted()
    {
        static::addGlobalScope('default_order', function (Builder $builder) {
            $builder->orderBy('grupo', 'asc')->orderBy('codigo', 'asc');
        });
    }
        
    protected function final(): Attribute
    {
        return Attribute::make(
            get: fn(string $value) => ($value == true) ? 'Si' : 'No',
            set: fn(string $value) => ($value == 'Si') ? true : false
        );
    }

}
