<?php

namespace App\Class;

use Illuminate\Support\Facades\Log;

class TipoDato 
{

    static public function fecha($valor, $FormateoEntrada, $LargoCampo = NULL, $ValorMatriz = NULL)
    {
        $valorFinal = NULL;
        $fechaNacimientoMinima = "1900-01-01 00:00:00";
        $valorMatriz = (empty($ValorMatriz)) ? [] : explode(":", $ValorMatriz);
        $valorMatrizKey = (empty($ValorMatriz)) ? NULL : $valorMatriz[0]; 

        if( !empty($valor) )
        {
            $v = str_split($valor);
            $existeT = str_contains($valor, 't');

            if($FormateoEntrada == 'DDMMAAAA' && (count($v) == 8)){

                $valorFinal = $v[7].$v[6].$v[5].$v[4] . '-' . $v[3].$v[2] . '-' . $v[1].$v[0];
            
            }elseif($FormateoEntrada == 'AAAAMMDD' && (count($v) == 8)){

                $valorFinal = $valor;

            }elseif($FormateoEntrada == 'AAAA-MM-DD' && (count($v) == 10)){

                $valorFinal = $valor;

            }elseif($FormateoEntrada == 'AAAA/MM/DD' && (count($v) == 10)){

                $valorFinal = str_replace("/", "-", $valor);

            }elseif($FormateoEntrada == 'DD-MM-AAAA' && (count($v) == 10)){

                $valorFinal = $v[6].$v[7].$v[8].$v[9] . '-' . $v[3].$v[4] . '-' . $v[0].$v[1];

            }elseif($FormateoEntrada == 'DD/MM/AAAA' && (count($v) == 10)){

                $valorFinal = $v[6].$v[7].$v[8].$v[9] . '-' . $v[3].$v[4] . '-' . $v[0].$v[1];

            }elseif($FormateoEntrada == 'Excel' && (count($v) == 5)){

                $valorFinal = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($valor);

            }elseif($FormateoEntrada == 'FechaHora'){

                $valorFinal = $v[0].$v[1].$v[2].$v[3] . '-' . $v[4].$v[5] . '-' . $v[6].$v[7] . ' ' . $v[9].$v[10]. ':' . $v[12].$v[13]. ':' . $v[15].$v[16];

            }elseif($FormateoEntrada == 'FechaHora2'){

                $valorFinal = $v[4].$v[5].$v[6].$v[7] . '-' . $v[2].$v[3] . '-' . $v[0].$v[1] . ' ' . $v[9].$v[10]. ':' . $v[12].$v[13]. ':' . $v[15].$v[16];                
                
            }

            if(($valorMatrizKey == 'nacimiento'))
            {
                $edadMinima = (!isset($valorMatriz[1])) ? 0 : $valorMatriz[1];
                $edadMaxima = (!isset($valorMatriz[2])) ? 120 : $valorMatriz[2];
                $valorFinal1 = \Carbon\Carbon::parse($valorFinal)->format("Y-m-d");
                $tiempo = strtotime($valorFinal1);
                $ahora = time(); 
                $edad = ($ahora-$tiempo)/(60*60*24*365.25); 
                if(($edad < $edadMinima) || ($edad > $edadMaxima))
                {
                    $valorFinal = NULL;
                }
            }

        }

        //Log::info($valor. ' | ' . $valorFinal . ' | ' . $fechaNacimientoMinima . ' | ' . $edad . ' | ' . $edadRedondeada);
        return $valorFinal;
    }

    static public function rut($valor, $FormateoEntrada, $LargoCampo = NULL)
    {
        
        $valorFinal = NULL;
        $valor = str_replace([",", ".", "-"], ["", "", ""], strtolower(trim($valor)));

        if(!empty($valor))
        {
            if($FormateoEntrada == '9999999')
            {
                if( is_numeric($valor) ){
                    $valorFinal = $valor;
                }
            }elseif($FormateoEntrada == '9999999-0')
            {
                $valorFinal = substr($valor, 0, (strlen($valor)-1));
            }elseif($FormateoEntrada == '99999990')
            {
                $valorFinal = substr($valor, 0, (strlen($valor)-1));                
            }
        }

        return $valorFinal;
    }

    static public function texto($valor, $FormateoEntrada, $LargoCampo = NULL): string
    {
        $valorFinal = NULL;
        $valorFinal = str_replace([], [], strtolower(trim($valor)));
        if(!empty($valor))
        {
            $valorFinal = substr($valor, 0, $LargoCampo);
        }
        return $valorFinal;
    }

    static public function textoSepararNombre($valor, $FormateoEntrada, $LargoCampo = NULL)
    {
        $valorFinal = [];
        $valor = str_replace([], [], strtolower(trim($valor)));
        $Nombre = NULL;
        $iMat = 0;
        $iPat = 0;
        $Cantidad = 0;
        $valorFinal['apellido_pat'] = NULL;
        $valorFinal['apellido_mat'] = NULL;
        if(!empty($valor))
        {
            $Nombres = explode(' ', $valor);
            $Cantidad = count($Nombres);
            $iMat = $Cantidad-1;
            $iPat = $iMat-1;
            if($Cantidad > 2)
            {
                for($iNom = 0 ; $iNom < $iPat ; $iNom++)
                {
                    $Nombre .= $Nombres[$iNom] . ' ';
                }
                $valorFinal['nombre'] = strtolower(trim($Nombre));
                $valorFinal['apellido_pat'] = strtolower($Nombres[$iPat]);
                $valorFinal['apellido_mat'] = strtolower($Nombres[$iMat]);
            }elseif($Cantidad == 2){
                $valorFinal['nombre'] = strtolower($Nombres[0]);
                $valorFinal['apellido_pat'] = strtolower($Nombres[1]);
            }elseif($Cantidad == 1){
                $valorFinal['nombre'] = strtolower($Nombres[0]);
                
            }

        }

        return $valorFinal;
    }

    static public function numero($valor, $FormateoEntrada, $LargoCampo = NULL, $ValorFijo = NULL, $ufs = [])
    {
        $valorFinal = NULL;
        $valor = str_replace([".", ","], ["", ""], strtolower(trim($valor)));
        if(!empty($valor))
        {
            if($FormateoEntrada == 'Division100')
            {
                $valorFinal = ceil($valor/100);
            
            }elseif($FormateoEntrada == 'Entero')
            {
                $valorFinal = round($valor, 0);

            }elseif($FormateoEntrada == 'ConvertirUF')
            {
                $fecha = date("Y-m-".$ValorFijo);
                $valorUF = $ufs[$fecha];
                $valor = $valor / $valorUF;
                $valorFinal = round($valor, 4);
            }else{
            
                $valorFinal = $valor;
            
            }
        }
        return $valorFinal;
    }

    static public function decimal($valor, $FormateoEntrada, $LargoCampo = NULL, $ValorFijo = NULL, $ufs = [])
    {
        $valorFinal = NULL;
        $valor = str_replace([','], ['.'], strtolower(trim($valor)));
        if(!empty($valor))
        {
            //$valorFinal = number_format($valor, 4);
            if($FormateoEntrada == 'Division100')
            {
                $valorFinal = ceil($valor/100);
            }elseif($FormateoEntrada == 'Decinal-4')
            {
                $valorFinal = round($valor, 4);
            }elseif($FormateoEntrada == 'Entero')
            {
                $valorFinal = round($valor, 0);

            }elseif($FormateoEntrada == 'ConvertirUF')
            {
                $fecha = date("Y-m-".$ValorFijo);
                $valorUF = $ufs[$fecha];
                $valor = $valor / $valorUF;
                $valorFinal = round($valor, 4);

                dd($fecha, $valorUF, $valor, $valorFinal);                
            }else
            {
                $valorFinal = $valor;
            }            
        }
        return $valorFinal;
    }

}