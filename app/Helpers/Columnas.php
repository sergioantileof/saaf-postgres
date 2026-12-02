<?php

namespace App\Helpers;

use App\Models\ColumnaNomina;
use Illuminate\Support\Facades\DB;

class Columnas
{

    public static function getColumnasArchivo_V1($cobroId, $categoria, $tipo, $columnable_id = NULL)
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

    public static function getColumnasArchivo($cobroId, $categoria, $tipo)
    {
        $Titulos = array();
        $Select = [];
        $GroupBy = array();

        $ColumnaInformeDetalles = ColumnaNomina::leftJoin('columnas', 'columnas.id', 'columna_nominas.columna_id')
                                                ->select(
                                                    'columna_nominas.indice',
                                                    'columna_nominas.titulo',
                                                    'columna_nominas.formato',
                                                    'columna_nominas.origen',
                                                    'columna_nominas.valor_fijo',
                                                    'columna_nominas.ancho',
                                                    'columna_nominas.key',
                                                    'columna_nominas.formateo_salida',
                                                    'columnas.nombre'
                                                )
                                                ->where('columna_nominas.cobro_id', '=', $cobroId)
                                                ->where('columna_nominas.categoria', '=', $categoria)
                                                ->where('columna_nominas.tipo', '=', $tipo)
                                                ->where('columna_nominas.estado_id', '=', 1)
                                                ->orderBy('columna_nominas.indice', 'asc')
                                                ->get();

            foreach ($ColumnaInformeDetalles as $ColumnaInformeDetalle)
            {
                
                $stringSelect = NULL;
                $indice = $ColumnaInformeDetalle->indice;
                $titulo = $ColumnaInformeDetalle->titulo;
                $formato = $ColumnaInformeDetalle->formato;
                $origen = $ColumnaInformeDetalle->origen;
                $valor_fijo = $ColumnaInformeDetalle->valor_fijo;
                $ancho = $ColumnaInformeDetalle->ancho;
                $key = $ColumnaInformeDetalle->key;
                $formateo_salida = $ColumnaInformeDetalle->formateo_salida;
                $nombre = $ColumnaInformeDetalle->nombre;

                if($nombre === 'default')
                {

                    $tituloA = str_replace([" "], [""], strtolower($titulo));
                    $stringSelect = DB::Raw("'$valor_fijo' as $tituloA");

                }elseif($formateo_salida === 'Mayúscula')
                {

                    if($formato === 'RellenoDerecha')
                    {
                        list($longitud, $relleno) = explode(":", $valor_fijo);
                        $stringSelect = DB::Raw("RPAD(UPPER($nombre), $longitud, '$relleno') as $nombre");  
                    }elseif($formato === 'RellenoIzquierda')
                    {
                        list($longitud, $relleno) = explode(":", $valor_fijo);
                        $stringSelect = DB::Raw("LPAD(UPPER($nombre), $longitud, '$relleno') as $nombre");  
                    }else
                    {
                        $stringSelect = DB::Raw("UPPER($nombre) as $nombre");
                    }

                }elseif($formateo_salida === 'Minúscula')
                {
                    
                    if($formato === 'RellenoDerecha')
                    {
                        list($longitud, $relleno) = explode(":", $valor_fijo);
                        $stringSelect = DB::Raw("RPAD(LOWER($nombre), $longitud, '$relleno') as $nombre");  
                    }elseif($formato === 'RellenoIzquierda')
                    {
                        list($longitud, $relleno) = explode(":", $valor_fijo);
                        $stringSelect = DB::Raw("LPAD(LOWER($nombre), $longitud, '$relleno') as $nombre");  
                    }else
                    {
                        $stringSelect = DB::Raw("LOWER($nombre) as $nombre");
                    }                    

                }elseif($formateo_salida === 'Primeras-Mayúsculas')
                {
                    
                    if($formato === 'RellenoDerecha')
                    {
                        list($longitud, $relleno) = explode(":", $valor_fijo);
                        $stringSelect = DB::Raw("RPAD(INITCAP($nombre), $longitud, '$relleno') as $nombre");  
                    }elseif($formato === 'RellenoIzquierda')
                    {
                        list($longitud, $relleno) = explode(":", $valor_fijo);
                        $stringSelect = DB::Raw("LPAD(INITCAP($nombre), $longitud, '$relleno') as $nombre");  
                    }else
                    {
                        $stringSelect = DB::Raw("INITCAP($nombre) as $nombre");
                    }                      

                }elseif($formateo_salida === '9999999999')
                {
                    
                    if($formato === 'RellenoDerecha')
                    {
                        list($longitud, $relleno) = explode(":", $valor_fijo);
                        $stringSelect = DB::Raw("RPAD((".\App\Support\SqlCompat::texto($nombre)."), $longitud, '$relleno') as $nombre");  
                    }elseif($formato === 'RellenoIzquierda')
                    {
                        list($longitud, $relleno) = explode(":", $valor_fijo);
                        $stringSelect = DB::Raw("LPAD((".\App\Support\SqlCompat::texto($nombre)."), $longitud, '$relleno') as $nombre");  
                    }else
                    {
                        $stringSelect = DB::Raw("CEIL($nombre) as $nombre");
                    }                      

                }elseif($formateo_salida === '99.999.999')
                {
                    
                    if($formato === 'RellenoDerecha')
                    {
                        list($longitud, $relleno) = explode(":", $valor_fijo);

                        if(\App\Support\SqlCompat::driver() === 'mysql')
                        {
                            $stringSelect = DB::Raw("RPAD($nombre, $longitud, '$relleno') as $nombre");
                        }elseif(\App\Support\SqlCompat::driver() === 'pgsql')
                        {
                            $stringSelect = DB::Raw("RPAD(TO_CHAR($nombre, 'FM999G999G999'), $longitud, '$relleno') as $nombre");             
                        }

                    }elseif($formato === 'RellenoIzquierda')
                    {
                        list($longitud, $relleno) = explode(":", $valor_fijo);
                        if(\App\Support\SqlCompat::driver() === 'mysql')
                        {
                            $stringSelect = DB::Raw("LPAD($nombre, $longitud, '$relleno') as $nombre");
                        }elseif(\App\Support\SqlCompat::driver() === 'pgsql')
                        {
                            $stringSelect = DB::Raw("LPAD(TO_CHAR($nombre, 'FM999G999G999'), $longitud, '$relleno') as $nombre");
                        }                        
                    }else
                    {
                        if(\App\Support\SqlCompat::driver() === 'mysql')
                        {
                            $stringSelect = DB::Raw("$nombre as $nombre");
                        }elseif(\App\Support\SqlCompat::driver() === 'pgsql')
                        {
                            $stringSelect = DB::Raw("TO_CHAR($nombre, 'FM999G999G999') as $nombre");
                        }
                    }

                }elseif($formateo_salida === 'Decimal')
                {
                    
                    if($formato === 'RellenoDerecha')
                    {
                        list($longitud, $relleno) = explode(":", $valor_fijo);
                        $stringSelect = DB::Raw("RPAD(ROUND(".\App\Support\SqlCompat::decimal($nombre).", $valor_fijo), $longitud, '$relleno') as $nombre");  
                    }elseif($formato === 'RellenoIzquierda')
                    {
                        list($longitud, $relleno) = explode(":", $valor_fijo);
                        $stringSelect = DB::Raw("LPAD(ROUND(".\App\Support\SqlCompat::decimal($nombre).", $valor_fijo), $longitud, '$relleno') as $nombre");  
                    }else
                    {
                        $stringSelect = DB::Raw("ROUND(".\App\Support\SqlCompat::decimal($nombre).", $valor_fijo) as $nombre");
                    }

                }elseif($formateo_salida === 'AutoIncremento')
                {
                    
                    $tituloA = str_replace([" "], [""], strtolower($titulo));                 
                    $stringSelect = DB::Raw("ROW_NUMBER() OVER() AS fila_id, as $tituloA");   

                }elseif($formateo_salida === 'DDMMAAAA' || $formateo_salida === 'DD/MM/AAAA' || $formateo_salida === 'DD-MM-AAAA' || $formateo_salida === 'AAAAMMDD' || $formateo_salida === 'AAAA/MM/DD' || $formateo_salida === 'AAAA-MM-DD')
                {
                    switch($formateo_salida)
                    {
                        case 'DDMMAAAA':
                            $format = 'DDMMYYYY';
                            break;
                        case 'DD/MM/AAAA':
                            $format = 'DD/MM/YYYY';
                            break;
                        case 'DD-MM-AAAA':
                            $format = 'DD-MM-YYYY';
                            break;                            
                        case 'AAAAMMDD':
                            $format = 'YYYYMMDD';
                            break;
                        case 'AAAA/MM/DD':
                            $format = 'YYYY/MM/DD';
                            break;
                        case 'AAAA-MM-DD':
                            $format = 'YYYY-MM-DD';
                            break;                                                        
                    }
                    
                    if(\App\Support\SqlCompat::driver() === 'mysql')
                    {
                        $stringSelect = DB::Raw("$nombre as $nombre");
                    }elseif(\App\Support\SqlCompat::driver() === 'pgsql')
                    {
                        $stringSelect = DB::Raw("TO_CHAR($nombre, '$format') as $nombre");
                    }

                    if($formato === 'RellenoDerecha')
                    {
                        list($longitud, $relleno) = explode(":", $valor_fijo);

                        if(\App\Support\SqlCompat::driver() === 'mysql')
                        {
                            $stringSelect = DB::Raw("RPAD($nombre, $longitud, '$relleno') as $nombre");
                        }elseif(\App\Support\SqlCompat::driver() === 'pgsql')
                        {
                            $stringSelect = DB::Raw("RPAD(TO_CHAR($nombre, '$format'), $longitud, '$relleno') as $nombre");
                        }
                        
                    }elseif($formato === 'RellenoIzquierda')
                    {
                        list($longitud, $relleno) = explode(":", $valor_fijo);
                        if(\App\Support\SqlCompat::driver() === 'mysql')
                        {
                            $stringSelect = DB::Raw("LPAD($nombre, $longitud, '$relleno') as $nombre");
                        }elseif(\App\Support\SqlCompat::driver() === 'pgsql')
                        {
                            $stringSelect = DB::Raw("LPAD(TO_CHAR($nombre, '$format'), $longitud, '$relleno') as $nombre");
                        }

                    }else
                    {
                        if(\App\Support\SqlCompat::driver() === 'mysql')
                        {
                            $stringSelect = DB::Raw("$nombre as $nombre");
                        }elseif(\App\Support\SqlCompat::driver() === 'pgsql')
                        {
                            $stringSelect = DB::Raw("TO_CHAR($nombre, '$format') as $nombre");
                        }
                    }                    

                }elseif($formateo_salida === '9999999-0' || $formateo_salida === '99999990')
                {

                    if($nombre === 'rut')
                    {
                        $dv = 'dv';   
                    }elseif($nombre === 'rut_2')
                    {
                        $dv = 'dv_2';
                    }elseif($nombre === 'rut_3')
                    {
                        $dv = 'dv_3';                        
                    }

                    if($formateo_salida === '9999999-0')
                    {

                        if($formato === 'RellenoDerecha')
                        {
                            list($longitud, $relleno) = explode(":", $valor_fijo);
                            $stringSelect = DB::Raw("RPAD(CONCAT($nombre,'-',UPPER(".$dv.")), $longitud, '$relleno') as $nombre");  
                        }elseif($formato === 'RellenoIzquierda')
                        {
                            list($longitud, $relleno) = explode(":", $valor_fijo);
                            $stringSelect = DB::Raw("LPAD(CONCAT($nombre,'-',UPPER(".$dv.")), $longitud, '$relleno') as $nombre");  
                        }else
                        {
                            $stringSelect = DB::Raw("CONCAT($nombre,'-',UPPER(".$dv.")) as $nombre");
                        }
                        
                        array_push($GroupBy, DB::Raw("CONCAT($nombre,'-',UPPER(".$dv."))"));

                    }elseif($formateo_salida === '99999990')
                    {

                        if($formato === 'RellenoDerecha')
                        {
                            list($longitud, $relleno) = explode(":", $valor_fijo);
                            $stringSelect = DB::Raw("RPAD(CONCAT($nombre,UPPER(".$dv.")), $longitud, '$relleno') as $nombre");  
                        }elseif($formato === 'RellenoIzquierda')
                        {
                            list($longitud, $relleno) = explode(":", $valor_fijo);
                            $stringSelect = DB::Raw("LPAD(CONCAT($nombre,UPPER(".$dv.")), $longitud, '$relleno') as $nombre");  
                        }else
                        {
                            $stringSelect = DB::Raw("CONCAT($nombre,UPPER(".$dv.")) as $nombre");
                        }

                        array_push($GroupBy, DB::Raw("CONCAT($nombre,UPPER(".$dv."))"));
                    }
                
                }else
                {
                    $stringSelect = DB::Raw($nombre);
                }

                array_push($Select, $stringSelect);
                
                if(isset($tituloA) && !empty($tituloA))
                {

                    array_push($Titulos, $tituloA);
                    unset($tituloA);

                }else
                {

                    if( (strpos(strtolower($nombre), "sum") === 0) || (strpos(strtolower($nombre), "count") === 0) || (strpos(strtolower($nombre), "avg") === 0) )
                    {

                        
                    }else{
                            
                        array_push($GroupBy, $nombre);

                    }

                    array_push($Titulos, $titulo);
                
                }

            }
        
        return [
            'agrupa_select' => $Select,
            'agrupa_query' => $GroupBy,
            'campoTitulos' => $Titulos
        ];

    }    

    public static function getColumnasArchivoClienteById($cobroId, $categoria, $tipo, $cliente_id)
    {
        $Titulos = array();
        $Select = [];
        $GroupBy = array();

        $ColumnaInformeDetalles = ColumnaNomina::leftJoin('columnas', 'columnas.id', 'columna_nominas.columna_id')
                                                ->select(
                                                    'columna_nominas.indice',
                                                    'columna_nominas.titulo',
                                                    'columna_nominas.formato',
                                                    'columna_nominas.origen',
                                                    'columna_nominas.valor_fijo',
                                                    'columna_nominas.ancho',
                                                    'columna_nominas.key',
                                                    'columna_nominas.formateo_salida',
                                                    'columnas.nombre'
                                                )
                                                ->where('columna_nominas.cobro_id', '=', $cobroId)
                                                ->where('columna_nominas.categoria', '=', $categoria)
                                                ->where('columna_nominas.columnable_id', '=', $cliente_id)
                                                ->where('columna_nominas.tipo', '=', $tipo)
                                                ->where('columna_nominas.estado_id', '=', 1)
                                                ->orderBy('columna_nominas.indice', 'asc')
                                                ->get();

            foreach ($ColumnaInformeDetalles as $ColumnaInformeDetalle)
            {
                
                $stringSelect = NULL;
                $indice = $ColumnaInformeDetalle->indice;
                $titulo = $ColumnaInformeDetalle->titulo;
                $formato = $ColumnaInformeDetalle->formato;
                $origen = $ColumnaInformeDetalle->origen;
                $valor_fijo = $ColumnaInformeDetalle->valor_fijo;
                $ancho = $ColumnaInformeDetalle->ancho;
                $key = $ColumnaInformeDetalle->key;
                $formateo_salida = $ColumnaInformeDetalle->formateo_salida;
                $nombre = $ColumnaInformeDetalle->nombre;

                if($nombre === 'default')
                {

                    $tituloA = str_replace([" "], [""], strtolower($titulo));
                    $stringSelect = DB::Raw("'$valor_fijo' as $tituloA");

                }elseif($formateo_salida === 'Mayúscula')
                {

                    if($formato === 'RellenoDerecha')
                    {
                        list($longitud, $relleno) = explode(":", $valor_fijo);
                        $stringSelect = DB::Raw("RPAD(UPPER($nombre), $longitud, '$relleno') as $nombre");  
                    }elseif($formato === 'RellenoIzquierda')
                    {
                        list($longitud, $relleno) = explode(":", $valor_fijo);
                        $stringSelect = DB::Raw("LPAD(UPPER($nombre), $longitud, '$relleno') as $nombre");  
                    }else
                    {
                        $stringSelect = DB::Raw("UPPER($nombre) as $nombre");
                    }

                }elseif($formateo_salida === 'Minúscula')
                {
                    
                    if($formato === 'RellenoDerecha')
                    {
                        list($longitud, $relleno) = explode(":", $valor_fijo);
                        $stringSelect = DB::Raw("RPAD(LOWER($nombre), $longitud, '$relleno') as $nombre");  
                    }elseif($formato === 'RellenoIzquierda')
                    {
                        list($longitud, $relleno) = explode(":", $valor_fijo);
                        $stringSelect = DB::Raw("LPAD(LOWER($nombre), $longitud, '$relleno') as $nombre");  
                    }else
                    {
                        $stringSelect = DB::Raw("LOWER($nombre) as $nombre");
                    }                    

                }elseif($formateo_salida === 'Primeras-Mayúsculas')
                {
                    
                    if($formato === 'RellenoDerecha')
                    {
                        list($longitud, $relleno) = explode(":", $valor_fijo);
                        $stringSelect = DB::Raw("RPAD(INITCAP($nombre), $longitud, '$relleno') as $nombre");  
                    }elseif($formato === 'RellenoIzquierda')
                    {
                        list($longitud, $relleno) = explode(":", $valor_fijo);
                        $stringSelect = DB::Raw("LPAD(INITCAP($nombre), $longitud, '$relleno') as $nombre");  
                    }else
                    {
                        $stringSelect = DB::Raw("INITCAP($nombre) as $nombre");
                    }                      

                }elseif($formateo_salida === '9999999999')
                {
                    
                    if($formato === 'RellenoDerecha')
                    {
                        list($longitud, $relleno) = explode(":", $valor_fijo);
                        $stringSelect = DB::Raw("RPAD((".\App\Support\SqlCompat::texto($nombre)."), $longitud, '$relleno') as $nombre");  
                    }elseif($formato === 'RellenoIzquierda')
                    {
                        list($longitud, $relleno) = explode(":", $valor_fijo);
                        $stringSelect = DB::Raw("LPAD((".\App\Support\SqlCompat::texto($nombre)."), $longitud, '$relleno') as $nombre");  
                    }else
                    {
                        $stringSelect = DB::Raw("CEIL($nombre) as $nombre");
                    }                      

                }elseif($formateo_salida === '99.999.999')
                {
                    
                    if($formato === 'RellenoDerecha')
                    {
                        list($longitud, $relleno) = explode(":", $valor_fijo);
                        if(\App\Support\SqlCompat::driver() === 'mysql')
                        {
                            $stringSelect = DB::Raw("RPAD($nombre, $longitud, '$relleno') as $nombre");
                        }elseif(\App\Support\SqlCompat::driver() === 'pgsql')
                        {
                            $stringSelect = DB::Raw("RPAD(TO_CHAR($nombre, 'FM999G999G999'), $longitud, '$relleno') as $nombre");
                        }
                    }elseif($formato === 'RellenoIzquierda')
                    {
                        list($longitud, $relleno) = explode(":", $valor_fijo);
                        if(\App\Support\SqlCompat::driver() === 'mysql')
                        {
                            $stringSelect = DB::Raw("LPAD($nombre, $longitud, '$relleno') as $nombre");
                        }elseif(\App\Support\SqlCompat::driver() === 'pgsql')
                        {
                            $stringSelect = DB::Raw("LPAD(TO_CHAR($nombre, 'FM999G999G999'), $longitud, '$relleno') as $nombre");
                        }
                    }else
                    {
                        if(\App\Support\SqlCompat::driver() === 'mysql')
                        {
                            $stringSelect = DB::Raw("$nombre as $nombre");
                        }elseif(\App\Support\SqlCompat::driver() === 'pgsql')
                        {
                            $stringSelect = DB::Raw("TO_CHAR($nombre, 'FM999G999G999') as $nombre");
                        }                        
                    }

                }elseif($formateo_salida === 'Decimal')
                {
                    
                    if($formato === 'RellenoDerecha')
                    {
                        list($longitud, $relleno) = explode(":", $valor_fijo);
                        if(\App\Support\SqlCompat::driver() === 'mysql')
                        {
                            $stringSelect = DB::Raw("RPAD(ROUND($nombre, $valor_fijo), $longitud, '$relleno') as $nombre");
                        }elseif(\App\Support\SqlCompat::driver() === 'pgsql')
                        {
                            $stringSelect = DB::Raw("RPAD(ROUND(".\App\Support\SqlCompat::decimal($nombre).", $valor_fijo), $longitud, '$relleno') as $nombre");
                        }
                    }elseif($formato === 'RellenoIzquierda')
                    {
                        list($longitud, $relleno) = explode(":", $valor_fijo);
                        if(\App\Support\SqlCompat::driver() === 'mysql')
                        {
                            $stringSelect = DB::Raw("LPAD(ROUND($nombre, $valor_fijo), $longitud, '$relleno') as $nombre");
                        }elseif(\App\Support\SqlCompat::driver() === 'pgsql')
                        {
                            $stringSelect = DB::Raw("LPAD(ROUND(".\App\Support\SqlCompat::decimal($nombre).", $valor_fijo), $longitud, '$relleno') as $nombre");
                        }
                    }else
                    {
                        if(\App\Support\SqlCompat::driver() === 'mysql')
                        {
                            $stringSelect = DB::Raw("ROUND($nombre, $valor_fijo) as $nombre");
                        }elseif(\App\Support\SqlCompat::driver() === 'pgsql')
                        {
                            $stringSelect = DB::Raw("ROUND(".\App\Support\SqlCompat::decimal($nombre).", $valor_fijo) as $nombre");
                        }
                    }

                }elseif($formateo_salida === 'AutoIncremento')
                {
                    
                    $tituloA = str_replace([" "], [""], strtolower($titulo));                 
                    $stringSelect = DB::Raw("ROW_NUMBER() OVER() AS fila_id, as $tituloA");   

                }elseif($formateo_salida === 'DDMMAAAA' || $formateo_salida === 'DD/MM/AAAA' || $formateo_salida === 'DD-MM-AAAA' || $formateo_salida === 'AAAAMMDD' || $formateo_salida === 'AAAA/MM/DD' || $formateo_salida === 'AAAA-MM-DD')
                {
                    switch($formateo_salida)
                    {
                        case 'DDMMAAAA':
                            $format = 'DDMMYYYY';
                            break;
                        case 'DD/MM/AAAA':
                            $format = 'DD/MM/YYYY';
                            break;
                        case 'DD-MM-AAAA':
                            $format = 'DD-MM-YYYY';
                            break;                            
                        case 'AAAAMMDD':
                            $format = 'YYYYMMDD';
                            break;
                        case 'AAAA/MM/DD':
                            $format = 'YYYY/MM/DD';
                            break;
                        case 'AAAA-MM-DD':
                            $format = 'YYYY-MM-DD';
                            break;                                                        
                    }
                    
                    if(\App\Support\SqlCompat::driver() === 'mysql')
                    {
                        $stringSelect = DB::Raw("$nombre as $nombre");
                    }elseif(\App\Support\SqlCompat::driver() === 'pgsql')
                    {
                        $stringSelect = DB::Raw("TO_CHAR($nombre, '$format') as $nombre");
                    }

                    if($formato === 'RellenoDerecha')
                    {
                        list($longitud, $relleno) = explode(":", $valor_fijo);
                        if(\App\Support\SqlCompat::driver() === 'mysql')
                        {
                            $stringSelect = DB::Raw("RPAD($nombre, $longitud, '$relleno') as $nombre");
                        }elseif(\App\Support\SqlCompat::driver() === 'pgsql')
                        {
                            $stringSelect = DB::Raw("RPAD(TO_CHAR($nombre, '$format'), $longitud, '$relleno') as $nombre");
                        }
                    }elseif($formato === 'RellenoIzquierda')
                    {
                        list($longitud, $relleno) = explode(":", $valor_fijo);
                        if(\App\Support\SqlCompat::driver() === 'mysql')
                        {
                            $stringSelect = DB::Raw("LPAD($nombre, $longitud, '$relleno') as $nombre");
                        }elseif(\App\Support\SqlCompat::driver() === 'pgsql')
                        {
                            $stringSelect = DB::Raw("LPAD(TO_CHAR($nombre, '$format'), $longitud, '$relleno') as $nombre");
                        }
                    }else
                    {
                        if(\App\Support\SqlCompat::driver() === 'mysql')
                        {
                            $stringSelect = DB::Raw("$nombre as $nombre");
                        }elseif(\App\Support\SqlCompat::driver() === 'pgsql')
                        {
                            $stringSelect = DB::Raw("TO_CHAR($nombre, '$format') as $nombre");
                        }
                    }

                }elseif($formateo_salida === '9999999-0' || $formateo_salida === '99999990')
                {

                    if($nombre === 'rut')
                    {
                        $dv = 'dv';   
                    }elseif($nombre === 'rut_2')
                    {
                        $dv = 'dv_2';
                    }elseif($nombre === 'rut_3')
                    {
                        $dv = 'dv_3';                        
                    }

                    if($formateo_salida === '9999999-0')
                    {

                        if($formato === 'RellenoDerecha')
                        {
                            list($longitud, $relleno) = explode(":", $valor_fijo);
                            $stringSelect = DB::Raw("RPAD(CONCAT($nombre,'-',UPPER(".$dv.")), $longitud, '$relleno') as $nombre");  
                        }elseif($formato === 'RellenoIzquierda')
                        {
                            list($longitud, $relleno) = explode(":", $valor_fijo);
                            $stringSelect = DB::Raw("LPAD(CONCAT($nombre,'-',UPPER(".$dv.")), $longitud, '$relleno') as $nombre");  
                        }else
                        {
                            $stringSelect = DB::Raw("CONCAT($nombre,'-',UPPER(".$dv.")) as $nombre");
                        }
                        
                        array_push($GroupBy, DB::Raw("CONCAT($nombre,'-',UPPER(".$dv."))"));

                    }elseif($formateo_salida === '99999990')
                    {

                        if($formato === 'RellenoDerecha')
                        {
                            list($longitud, $relleno) = explode(":", $valor_fijo);
                            $stringSelect = DB::Raw("RPAD(CONCAT($nombre,UPPER(".$dv.")), $longitud, '$relleno') as $nombre");  
                        }elseif($formato === 'RellenoIzquierda')
                        {
                            list($longitud, $relleno) = explode(":", $valor_fijo);
                            $stringSelect = DB::Raw("LPAD(CONCAT($nombre,UPPER(".$dv.")), $longitud, '$relleno') as $nombre");  
                        }else
                        {
                            $stringSelect = DB::Raw("CONCAT($nombre,UPPER(".$dv.")) as $nombre");
                        }

                        array_push($GroupBy, DB::Raw("CONCAT($nombre,UPPER(".$dv."))"));
                    }
                
                }else
                {
                    $stringSelect = DB::Raw($nombre);
                }

                array_push($Select, $stringSelect);
                
                if(isset($tituloA) && !empty($tituloA))
                {

                    array_push($Titulos, $tituloA);
                    unset($tituloA);

                }else
                {

                    if( (strpos(strtolower($nombre), "sum") === 0) || (strpos(strtolower($nombre), "count") === 0) || (strpos(strtolower($nombre), "avg") === 0) )
                    {

                        
                    }else{
                            
                        array_push($GroupBy, $nombre);

                    }

                    array_push($Titulos, $titulo);
                
                }

            }
        
        return [
            'agrupa_select' => $Select,
            'agrupa_query' => $GroupBy,
            'campoTitulos' => $Titulos
        ];

    }    

    public static function getColumnasArchivoClienteById_V1($cobroId, $categoria, $tipo, $cliente_id)
    {
        $contador = 1;
        $string = NULL;
        $campoTitulos = array();
        $agrupa_select = array();
        $agrupa_query = array();
        $formateos_salidas = array();

        $ColumnaInformeDetalles = ColumnaNomina::leftJoin('columnas', 'columnas.id', 'columna_nominas.columna_id')
                                                ->select(
                                                    'columna_nominas.indice',
                                                    'columna_nominas.titulo',
                                                    'columna_nominas.formato',
                                                    'columna_nominas.origen',
                                                    'columna_nominas.valor_fijo',
                                                    'columna_nominas.ancho',
                                                    'columna_nominas.key',
                                                    'columna_nominas.formateo_salida',
                                                    'columnas.nombre'
                                                )
                                                ->where('cobro_id', '=', $cobroId)
                                                ->where('categoria', '=', $categoria)
                                                ->where('columna_nominas.columnable_id', '=', $cliente_id)
                                                ->where('tipo', '=', $tipo)
                                                ->where('estado_id', '=', 1)
                                                ->get();

            foreach ($ColumnaInformeDetalles as $ColumnaInformeDetalle) {
                
                $formateo_salida = $ColumnaInformeDetalle->formateo_salida;
                $titulo = $ColumnaInformeDetalle->titulo;
                $nombre = $ColumnaInformeDetalle->nombre;

                array_push($formateos_salidas, $ColumnaInformeDetalle->formateo_salida);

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

                }elseif(!empty($formateo_salida)){

                    array_push($campoTitulos, $ColumnaInformeDetalle->titulo);

                    if($formateo_salida == 'Mayúscula')
                    {
                        $sele = DB::Raw("UPPER($nombre) as $titulo");
                        
                    }else
                    {
                        $sele = DB::Raw($nombre);
                    } 

                    array_push($agrupa_query, $sele);
                    array_push($agrupa_select, DB::Raw($string));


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
                    //$string .= ", ";
                }

                $contador++;
            }
        
        return [
                'agrupa_select' => $agrupa_select,
                'agrupa_query' => $agrupa_query,
                'campoTitulos' => $campoTitulos,
                'formateos_salidas' => $formateos_salidas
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