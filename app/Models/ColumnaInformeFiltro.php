<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ColumnaInformeFiltro extends Model
{
    use HasFactory;

    protected $table = 'columna_informe_filtros';

    public $fillable = [
        'columna_informe_id',
        'rendicion_recaudador_id',
        'columna_id',
        'titulo',
        'operador',
        'valor',
        'tipo',
        'requerido',
        'accion',
        'tipo_filtro',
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
                $builder->where('columna_informe_filtros.empresa_id', '=', $empresaId);
            });

            static::creating(function (Model $model) use($empresaId) {
                $model->empresa_id = $empresaId;
            });
        }
    }
        
    public function informe(){
        return $this->hasOne(ColumnaInforme::class, "columna_informe_id", "id");
    }

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function columna(){
        return $this->hasOne(Columna::class, "id", "columna_id");
    }

    public function empresa() {
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }
        
    protected function getRequerido(): Attribute
    {
        return Attribute::make(
            get: fn() => ($this->requerido == 0) ? 'Si' : 'No'
        );
    }

    public static function getColumnaFiltrosRendiciones(int $rendicionRecaudadorId)
    {
        $sql = ColumnaInformeFiltro::leftJoin('columnas', 'columnas.id', 'columna_informe_filtros.columna_id')
                                ->select(
                                    'columnas.nombre',
                                    'columnas.modulo',
                                    'columna_informe_filtros.columna_id',
                                    'columna_informe_filtros.titulo',
                                    'columna_informe_filtros.operador',
                                    'columna_informe_filtros.valor'
                                )
                                ->where('columna_informe_filtros.rendicion_recaudador_id', '=', $rendicionRecaudadorId)
                                ->where('columna_informe_filtros.estado_id', '=', 1)
                                ->get();
        return $sql;
    }        
}
