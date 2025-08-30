<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GraficoColumna extends Model
{
    use HasFactory;

    public $fillable = [
        'modulo',
        'grafico_id',
        'columna_id',
        'titulo',
        'indice',
        'categoria',
        'estado_id',
        'created_at',
        'updated_at'
    ];

    //Relación uno a uno    
    public function grafico(){
        return $this->hasOne(Grafico::class, "id", "grafico_id");
    }

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public static function getColunaGrafico($Id, $Modulo)
    {
        $sql = GraficoColumna::leftJoin('columnas', 'columnas.id', 'grafico_columnas.columna_id')
                                ->select(
                                    'grafico_columnas.id',
                                    'grafico_columnas.modulo',
                                    'grafico_columnas.grafico_id',
                                    'grafico_columnas.columna_id',
                                    'grafico_columnas.titulo',
                                    'grafico_columnas.indice',
                                    'grafico_columnas.categoria',
                                    'grafico_columnas.estado_id',
                                    'columnas.nombre',
                                    'columnas.nulo',
                                    'columnas.tipo_dato'
                                )
                                ->where('grafico_columnas.grafico_id', $Id)
                                ->where('grafico_columnas.modulo', $Modulo)
                                ->where('grafico_columnas.estado_id', 1)//1=activo
                                ->orderBy("grafico_columnas.id", "ASC")
                                ->get();
        return $sql;
    }

}
