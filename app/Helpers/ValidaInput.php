<?php

namespace App\Helpers;

class ValidaInput 
{

    public static function Valida($valor, $tipoDato, $largo = 0, $stringArray = null, $esnulo, $NombreCampo, $TituloCampo, $FormateoEntrada = NULL): array
    {
        $estado = false;
        $mensaje = NULL;
        
        //if( ($esnulo == "no") && ( ($valor == "") || (empty($valor)) ) )
        if( ($esnulo == "no") && ($valor == "") )
        {
        
            $estado = false;
            $mensaje = 'No puede ser vacio';
        
        }elseif( ($esnulo == "si") && ( ($valor == "") ) )
        {
            $estado = true;
            $mensaje = NULL;

        }else
        {

            if($tipoDato == 'numero')
            {

                if(is_numeric($valor) == true )
                {
                    $estado = true;
                    $mensaje = NULL;
                }else{
                    $estado = false;
                    $mensaje = 'Valor ' . $valor .' no es un número';
                }

            }elseif($tipoDato == 'boleano')
            {

                if(is_bool($valor) == true )
                {
                    $estado = true;
                    $mensaje = NULL;
                }else{
                    $estado = false;
                    $mensaje = 'Valor ' . $valor .' no es un boleano';
                }
            
            }elseif($tipoDato == 'decimal')
            {

                if(is_double($valor) == true || is_numeric($valor) == true)
                {

                    $estado = true;
                    $mensaje = NULL;

                }else{

                    $estado = false;
                    $mensaje = 'Valor ' . $valor .' no es un número decimal';

                }

            }elseif($tipoDato == 'texto')
            {

                if((is_string($valor) == true || is_double($valor) == true || is_numeric($valor) == true) && $largo == 0 )
                {

                    $estado = true;
                    $mensaje = NULL;

                }elseif((is_string($valor) == true || is_double($valor) == true || is_numeric($valor) == true) && $largo > 0 && strlen($valor) <= $largo ){

                    $estado = true;
                    $mensaje = NULL;
                
                }elseif($valor == "")
                {
                    
                    $estado = false;
                    $mensaje = 'No puede ser vacio';

                }else{
                
                    $estado = false;
                    $mensaje = 'Valor ' . $valor .' tiene un largo ' . strlen($valor) . ' y no debe ser mayor a ' . $largo;

                }

            }elseif($tipoDato == 'email')
            {
                if((filter_var($valor, FILTER_VALIDATE_EMAIL)))
                {

                    $estado = true;
                    $mensaje = NULL;

                }else{

                    $estado = false;
                    $mensaje = 'Valor ' . $valor .' no tiene formato de email';
                    
                }

            }elseif(($tipoDato == 'rut'))
            {
                $largoVal = strlen($valor);
                
                if($FormateoEntrada == '99999990')
                {
                    $valor = substr($valor, 0, ($largoVal-1));
                }elseif($FormateoEntrada == '9999999-0')
                {
                    $valor = substr($valor, 0, ($largoVal-2));
                }elseif($FormateoEntrada == '9999999')
                {
                    $valor = $valor;
                }

                //if( ($esnulo == 'no') && (is_numeric($valor) == true))
                if((is_numeric($valor) == true))                    
                {
                    $estado = true;
                    $mensaje = NULL;
                }else{
                    $estado = false;
                    $mensaje= 'Valor ' . $valor .' no cumple con forma Rut';
                }
            }elseif($tipoDato == 'fecha')
            {
                $existeT = (str_contains($valor, 't') || str_contains($valor, 'T')) ? true : false;
                $existeESP = (str_contains($valor, " ") && str_contains($valor, ':')) ? true : false;
                $largo = strlen($valor);

                if(is_numeric(trim($valor)) && ($existeT == false))
                {
                    
                    $valor = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($valor);
                    $estado = true;
                    $mensaje = '1';

                }elseif(!empty(trim($valor)) && ($existeT == false) && ($FormateoEntrada != 'FechaHora2')){

                    $largoFecha = strlen($valor);//largo de la fecha
                    $slash = strpos($valor, '/', 0);
                    $guion = strpos($valor, '-', 0);
                    $espacio = strpos($valor, ' ', 0);
                    $dospuntos = strpos($valor, ':', 0);
                    
                    if( $slash > 0 ){
                        $separador = '/';
                    }elseif ($guion > 0) {
                        $separador = '-';
                    }else{
                        $separador = '';
                    }

                    if( $separador == '')
                    {
                        $var1 = substr($valor, 0, 4);
                        $var2 = substr($valor, 4, 2);
                        $var3 = substr($valor, 6, 2);

                    }else{

                        list($var1, $var2, $var3) = explode($separador, $valor);

                    }

                    $dia = ( strlen($var1) == 4 ) ? $var3 : $var1;
                    $mes = $var2;
                    $anio = ( strlen($var1) == 2 ) ? $var3 : $var1; 

                    if( ($largoFecha == 10 || $largoFecha == 8 ) && checkdate($mes, $dia, $anio) ){
                        $estado = true;
                        $mensaje = '2';
                    }
                }elseif(trim($valor) == '' && $esnulo == 'no'){

                    $estado = false;
                    $mensaje = 'No puede ser vacio';

                }elseif($FormateoEntrada == 'FechaHora' && ($existeT == true)){

                    $estado = true;
                    $mensaje = NULL;  

                }elseif($FormateoEntrada == 'FechaHora2' && ($largo == 17)){

                    $estado = true;
                    $mensaje = 'ok1';

                }

            }elseif($tipoDato == 'matriz')
            {

                if(($valor != ''))
                {
                    $array = explode(';', $stringArray);
                    if( in_array($valor, $array) ){
                        $estado = false;
                        $mensaje = NULL;
                    }else{
                        $estado = false;
                        $mensaje = 'Valor ' . $valor .' no está en la matriz';                
                    }
                }else{
                        $estado = false;
                        $mensaje = 'Valor ' . $valor .' no está en la matriz';
                }
         
            }elseif($tipoDato == 'time')
            {
                $estado = true;
                $mensaje = NULL;
            }

        }
        
        //Log::info($tipoDato .' => '.$valor .' => '. $TituloCampo .' => '. $FormateoEntrada . ' => ' . $estado . ' => ' . $mensaje);
        return ['estado' => $estado, 'mensaje' => $mensaje];
    }

    public static function validaEmail($email)
    {
        $valida = false;
        $pattern = '/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/';

        if( !empty($email) && preg_match($pattern, $email))
        {
            $valida = true;
        }
        return $valida;
    }

}