<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ColumnaInformeHoja extends Model
{
    use HasFactory;

    protected $table = 'columna_informe_hojas';

    public $fillable = [
        'columna_informe_id',
        'titulo',
        'fila_inicio',
        'relleno_celda',
        'logo',
        'union',
        'estado_id',
        'created_at',
        'updated_at',
        'empresa_id',
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('columna_informe_hojas.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }
        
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

    public function empresa() {
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }    

}
