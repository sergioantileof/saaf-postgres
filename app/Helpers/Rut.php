<?php

namespace App\Helpers;

class Rut 
{
    public static function dividirRut($rut)
    {
        $divisor = "-";
        $rutFiltrado = str_replace(array(".", ","), array("", ""), $rut);
        $existeGuion = str_contains($rut, "-");
        if($existeGuion == true)
        {
            list($r, $d) = explode($divisor, $rutFiltrado);
        }else{
            $r = 15427727;
            $d = "7";
        }
        return ['rut' => trim($r), 'dv' => trim($d)];
    }

    public static function sepataRut($glosa)
    {
        $primer_caracter = substr(trim($glosa), 0, 1);
        $prim = NULL;
        $string_rut = NULL;
        $rut = NULL;
        $dv = NULL;

        $arrayBuscar = array("TEF ", "TEF  ", "PROVEEDORE ", "PAGO:PROVEEDORES ", "PAGO RECIBIDO MISMO BCO PMS ", "VENTA DEBI ", "Transferencia bancoestado de rut ", "Transferencia otro banco a rut ", "Transferencia otro banco de rut ");
        $arrayReemplazar = array("", "", "", "", "", "", "", "", "");

        if( $primer_caracter === "0" )
        {
            $prim = strpos($glosa, " ", 1);
            $string_rut = substr($glosa, 0, ($prim));
            $string_rut = str_replace(array(".", ","), array("", ""), $string_rut);
            $largo_string_rut = strlen($string_rut);
            $rut = substr($string_rut, 0, ($prim-1))*1;
            $dv = substr($string_rut, -1);

        }elseif(str_contains(strtoupper($glosa), "PAGO:PROVEEDORES") || str_contains(strtoupper($glosa), "PAGO:SANTANDER"))
        {
            list($string, $rutString) = explode(" ", $glosa);
            $rutString = ltrim($rutString, '0');
            $largo = strlen($rutString);
            $rut = substr($rutString, 0, ($largo-1));
            $dv = substr($rutString, ($largo-1), 1);

        }elseif(str_contains(strtoupper($glosa), "PAGO:DE SUELDOS"))
        {
            list($string, $string2, $rutString) = explode(" ", $glosa);
            $rutString = ltrim($rutString, '0');
            $largo = strlen($rutString);
            $rut = substr($rutString, 0, ($largo-1));
            $dv = substr($rutString, ($largo-1), 1);            

        }else
        {
            $guion = strpos($glosa, "-");
            $primera_parte = substr($glosa, 0, $guion+2);
            $segunda_parte = trim(str_replace( $arrayBuscar, $arrayReemplazar, trim($primera_parte)));
            $primer_caracter = substr(trim($segunda_parte), 0, 1);
            if( is_numeric(trim($primer_caracter)) && ($guion > 0) )
            {
                list($rut, $dv) = explode("-", trim($segunda_parte));
            }
            //dd($guion, $primera_parte, $segunda_parte, $rut, $dv);
        }
        $rut = str_replace(array(".", ","), array("", ""), $rut);
        $rut = (empty($rut)) ? NULL : $rut;
        return ['rut' => $rut, 'dv' => $dv];
    }

    public static function obtieneDv($r)
    {
        $dv = NULL;
        
        if(!empty($r))
        {
            $s=1;
            for($m=0;$r!=0;$r/=10){
                $s=($s+$r%10*(9-$m++%6))%11;
            }
            $dv = chr($s?$s+47:75);            
        }

        return $dv;
    }

    public static function verificaDv($rut){

        $resultado = false;
        $rut = str_replace('.', '', $rut);
        $guion = strpos($rut, '-', 0);
        $s=1;

        if($guion > 0){
        
            list($r, $d) = explode('-', $rut);

            for($m=0;$r!=0;$r/=10){
                $s=($s+$r%10*(9-$m++%6))%11;
            }
            $dv = chr($s?$s+47:75);
        
                if($d === $dv){
                    $resultado = true;
                }else{
                    $resultado = false;
                }

        }else{
            $resultado = false;
        }

        return $resultado;
    }

    public static function calcularDigitoVerificador($rut)
    {

        if( !empty($rut) && (is_numeric($rut) == true) )
        {
            // Elimina los puntos del RUT, si los hay
            $rut = str_replace(['.', ',', '-'], ['', '', ''], $rut);
            
            // Inicializa el acumulador en 1
            $acumulador = 1;
            // Inicializa el contador en 0
            $contador = 0;
            // Mientras el RUT no sea igual a 0, continúa el bucle
            while ($rut != 0) {
                // Calcula el dígito verificador utilizando el algoritmo específico
                $acumulador = ($acumulador + ($rut % 10) * (9 - $contador++ % 6)) % 11;
                // Reduce el RUT al siguiente dígito
                $rut = (int)($rut / 10);
            }
            // Si el acumulador es diferente de 0, calcula el dígito verificador
            // utilizando el valor del acumulador más 47 en la tabla ASCII
            // de lo contrario, establece el dígito verificador en 'K'
            $digitoVerificador = $acumulador ? chr($acumulador + 47) : 'k';

            return (string)$digitoVerificador;

        }else{
            
            return false;

        }

    }

    public static function getRutFormato(string $rut, string $formato)
    {
                $r = NULL;
                $d = NULL;
                $ruts = NULL;

        if(!empty($rut))
        {

            if($formato == '9999999-9')
            {
                $divisor = "-";
                $rutFiltrado = str_replace(array(".", ","), array("", ""), $rut);
                $existeGuion = str_contains($rut, "-");
                if($existeGuion == true)
                {
                    list($r, $d) = explode($divisor, $rutFiltrado);
                }
            }elseif($formato == '9999999-0')
            {
                $divisor = "-";
                $rutFiltrado = str_replace(array(".", ","), array("", ""), $rut);
                $existeGuion = str_contains($rut, "-");
                if($existeGuion == true)
                {
                    list($r, $d) = explode($divisor, $rutFiltrado);
                }                
            }elseif($formato == '99999999')
            {
                $ruts = str_replace("-", "", $rut);
                $largo = strlen($ruts);
                $r = substr($ruts, 0, $largo-1);
                $d = substr($ruts, $largo-1, 1);

            }elseif($formato == '9999999')
            {
                    $r = $rut;
                    $d = NULL;
            }
        }

        return ['rut' => trim($r), 'dv' => trim($d)];
    }  
}