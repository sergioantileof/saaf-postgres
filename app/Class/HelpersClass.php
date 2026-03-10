<?php

namespace App\Clases;

class HelpersClass 
{

    public static array $matrizMesesNombres = ["01" => "enero", "02" => "febrero", "03" => "marzo", "04" => "abril", "05" => "mayo", "06" => "junio", "07" => "julio", "08" => "agosto", "09" => "septiembre", "10" => "octubre", "11" => "noviembre", "12" => "diciembre"];
    
    public static array $arrayVariables = ["[AAAA]", "[MM]", "[DD]", "[AAAA-MM-DD]", "[AAAAMMDD]", "[AAAA-MM]", "[AAAAMM]", "[MES_NOMBRE_MAYUSC]", "[MES_NOMBRE_MINUSC]"];


    public static function generarNombreArchivos($Fecha, $ArchivoRuta)
    {

        $ArchivoRutaFinal = NULL;

        if( !empty($Fecha) && !empty($ArchivoRuta) )
        {
            
            list($a, $m, $d) = explode("-", $Fecha);
            $amd = $a.$m.$d;
            $a_m = $a.'-'.$m;
            $am = $a.$m;
            $MES_NOMBRE_MAYUSC = strtoupper(self::$matrizMesesNombres[$m]);
            $MES_NOMBRE_MINUSC = self::$matrizMesesNombres[$m];

            $arrayValores = [$a, $m, $d, $Fecha, $amd, $a_m, $am, $MES_NOMBRE_MAYUSC, $MES_NOMBRE_MINUSC];

            $ArchivoRutaFinal = str_replace(self::$arrayVariables, $arrayValores, $ArchivoRuta);

        }

        return $ArchivoRutaFinal;


    }

}