<?php

namespace App\Helpers;

use App\Models\ColumnaNomina;
use Illuminate\Support\Facades\DB;

class Columnas
{

    public static function getColumnasArchivo($cobroId, $categoria, $tipo, $columnable_id = NULL)
    {
        $contador = 1;
        $string = NULL;
        $campoTitulos = array();
        $agrupa_select = array();
        $agrupa_query = array();

        $ColumnaInformeDetalles = ColumnaNomina::leftJoin('columnas', 'columnas.id', 'columna_nominas.columna_id')
                                                ->select(
                                                    'columna_nominas.indice',
                                                    'columna_nominas.titulo',
                                                    'columna_nominas.formato',
                                                    'columna_nominas.origen',
                                                    'columna_nominas.valor_fijo',
                                                    'columna_nominas.ancho',
                                                    'columna_nominas.key',
                                                    'columnas.nombre'
                                                )
                                                ->where('cobro_id', $cobroId)
                                                ->where('categoria', $categoria)
                                                ->when(!empty($columnable_id), fn($query, $columnable_id) => 
                                                    $query->where("columna_nominas.columnable_id", "=", $columnable_id)
                                                )
                                                ->where('tipo', $tipo)
                                                ->where('estado_id', 1)
                                                ->get();

            foreach ($ColumnaInformeDetalles as $ColumnaInformeDetalle) {
                
                if( !empty($ColumnaInformeDetalle->formato) )
                {
                    
                        $string .= str_replace(array('[valor]', '[largo]'), array($ColumnaInformeDetalle->nombre, $ColumnaInformeDetalle->ancho), $ColumnaInformeDetalle->formato) . " as " . $ColumnaInformeDetalle->nombre;

                        array_push($campoTitulos, $ColumnaInformeDetalle->nombre);

                        if( (strpos($ColumnaInformeDetalle->nombre, "SUM") === false) && (strpos($ColumnaInformeDetalle->nombre, "COUNT") === false))
                        {
                            array_push($agrupa_select, DB::Raw("ROUND(".$string.", 0)"));
                            array_push($agrupa_query, DB::Raw($string));
                        }else{
                            array_push($agrupa_select, DB::Raw($string));
                        }

                }else{

                    if( $ColumnaInformeDetalle->nombre == 'default' )
                    {

                        $string .=  "'".$ColumnaInformeDetalle->valor_fijo . "' as " . $ColumnaInformeDetalle->titulo;
                        
                        array_push($campoTitulos, $ColumnaInformeDetalle->titulo);

                        if( (strpos($ColumnaInformeDetalle->nombre, "SUM") === false) && (strpos($ColumnaInformeDetalle->nombre, "COUNT") === false))
                        {
                            array_push($agrupa_select, DB::Raw("ROUND(".$string.", 0)"));
                            array_push($agrupa_query, DB::Raw($string));
                        }else{
                            array_push($agrupa_select, DB::Raw($string));
                        }

                    }else{

                        $string .= "'".$ColumnaInformeDetalle->nombre . "' as " . $ColumnaInformeDetalle->titulo;

                        array_push($campoTitulos, $ColumnaInformeDetalle->titulo);
                        
                        if( (strpos($ColumnaInformeDetalle->nombre, "SUM") === false) && (strpos($ColumnaInformeDetalle->nombre, "COUNT") === false))
                        {
                            array_push($agrupa_select, DB::Raw($ColumnaInformeDetalle->nombre));
                            array_push($agrupa_query, $ColumnaInformeDetalle->nombre);
                        }else{
                            array_push($agrupa_select, DB::Raw("ROUND(".$ColumnaInformeDetalle->nombre.", 0)"));
                        }

                    }

                }
                
                if( $contador < $ColumnaInformeDetalles->count() ){
                    $string .= ", ";
                }

                $contador++;
            }
        
        return [
                'agrupa_select' => $agrupa_select,
                'agrupa_query' => $agrupa_query,
                'campoTitulos' => $campoTitulos
        ];

    }

    public static function getMatrizColumnas($cobro_id, $categoria, $tipo)  
    {

        $string = NULL;
        $contador = 0;
        $campoTitulos = array();
        $agrupa_select = array();
        $agrupa_query = array();

        $ColumnaInformeDetalles = ColumnaNomina::leftJoin('columnas', 'columnas.id', 'columna_nominas.columna_id')
                                                    ->select(
                                                        'columna_nominas.indice',
                                                        'columna_nominas.titulo',
                                                        'columna_nominas.formato',
                                                        'columna_nominas.origen',
                                                        'columna_nominas.valor_fijo',
                                                        'columna_nominas.ancho',
                                                        'columna_nominas.key',
                                                        'columnas.nombre'
                                                    )
                                                    ->where('cobro_id', $cobro_id)
                                                    ->where('tipo', $tipo)
                                                    ->where('categoria', $categoria)
                                                    ->where('estado_id', 1)
                                                    ->get();

        foreach ($ColumnaInformeDetalles as $ColumnaInformeDetalle) {

            $formato = $ColumnaInformeDetalle->formato;
            $nombre = $ColumnaInformeDetalle->nombre;
            $ancho = $ColumnaInformeDetalle->ancho;
            $valor_fijo = $ColumnaInformeDetalle->valor_fijo;
            $titulo = $ColumnaInformeDetalle->titulo;

            if( !empty($formato) )
            {

                $string .= str_replace(array('[valor]', '[largo]'), array($nombre, $ColumnaInformeDetalle->ancho), $formato) . " as " . $nombre;

                array_push($campoTitulos, $nombre);

                if( (strpos($nombre, "SUM") === false) && (strpos($nombre, "COUNT") === false))
                {
                array_push($agrupa_select, DB::Raw("ROUND(".$string.", 0)"));
                array_push($agrupa_query, DB::Raw($string));
                }else{
                array_push($agrupa_select, DB::Raw($string));
                }

            }else{

                if( $nombre == 'default' )
                {

                    $string .=  "'".$valor_fijo . "' as " . $titulo;

                    array_push($campoTitulos, $titulo);

                    if( (strpos($nombre, "SUM") === false) && (strpos($nombre, "COUNT") === false))
                    {
                        array_push($agrupa_select, DB::Raw("ROUND(".$string.", 0)"));
                        array_push($agrupa_query, DB::Raw($string));
                    }else{
                        array_push($agrupa_select, DB::Raw($string));
                    }

                }else{

                    $string .= "'".$nombre . "' as " . $titulo;

                    array_push($campoTitulos, $titulo);

                    if( (strpos($nombre, "SUM") === false) && (strpos($nombre, "COUNT") === false))
                    {
                    array_push($agrupa_select, DB::Raw($nombre));
                    array_push($agrupa_query, $nombre);
                    }else{
                    array_push($agrupa_select, DB::Raw("ROUND(".$nombre.", 0) as $titulo"));
                    }

                }

            }

            if( $contador < $ColumnaInformeDetalles->count() ){
                $string .= ", ";
            }

            $contador++;
        }                

        return [
                'campoTitulos' => $campoTitulos, 
                'agrupa_select' => $agrupa_select, 
                'agrupa_query' => $agrupa_query
            ];

    }

    public static function getMatrizEstadoColumna($cobro_id, $tipo)
    {
        $matrizFinal = [];
        $columnaEstado = ColumnaNomina::getColunaMatrizEstado($cobro_id, $tipo);
        $datos = explode(',', $columnaEstado->valor_matriz);

        foreach ($datos as $i => $valores) {

            $valor = explode('=', $valores);
            $matrizFinal[$i]['indice'] = $valor[0];
            $matrizFinal[$i]['titulo'] = $valor[1];

        }
        
        sort($matrizFinal);

        return $matrizFinal;

    }
}