<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class ComprobanteConceptosGrupo extends Model
{

    protected $table = 'comprobante_conceptos_grupos';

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
        'estado_id',
        'empresa_id',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope('default_order', function (Builder $builder) {
            $builder->orderBy('comprobante_conceptos_grupos.titulo', 'asc');
        });

        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('comprobante_conceptos_grupos.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }
}
