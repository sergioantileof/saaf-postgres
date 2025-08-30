<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ColumnaInformeFiltro extends Model
{
    use HasFactory;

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
    ];

    public function informe(){
        return $this->hasOne(ColumnaInforme::class, "columna_informe_id", "id");
    }

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function columna(){
        return $this->hasOne(Columna::class, "id", "columna_id");
    }

    protected function getRequerido(): Attribute
    {
        return Attribute::make(
            get: fn() => ($this->requerido == 0) ? 'Si' : 'No'
        );
    }

    public static function getColumnaFiltrosRendiciones($rendicionRecaudadorId)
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
