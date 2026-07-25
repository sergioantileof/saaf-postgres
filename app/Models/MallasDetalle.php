<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class MallasDetalle extends Model
{

    protected $table = 'mallas_detalles';

    protected $fillable = [
        'secuencia',
        'periodicidad',
        'estado_id',
        'malla_proceso_id',
        'malla_encabezado_id',
	    'created_at',
	    'updated_at',
        'empresa_id',
    ];

    protected static function booted(): void
    {
        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $builder->where('mallas_detalles.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function mallaEncabezado(){
        return $this->hasOne(MallasEncabezado::class, "id", "malla_encabezado_id");
    }

    public function empresa(){
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }    
    
    public function mallaProceso(){
        return $this->hasOne(MallasProceso::class, "id", "malla_proceso_id");
    }

    protected function periodicidadTitulo(): Attribute
    {
        $matriz = ['D' => 'Diario', 'Q' => 'Quincenal', 'S' => 'Semanal', 'M' => 'Mensual', 'A' => 'Anual', 'O' => 'OnDemand'];
        return Attribute::make(
            get: fn() => $matriz[$this->periodicidad] ?? 'Desconocido',
        );
    }    
}
