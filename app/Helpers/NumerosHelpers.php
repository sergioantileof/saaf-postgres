<?php

namespace App\Helpers;

class NumerosHelpers 
{

    public static function porcentaje(int $valor1, int $valor2)  
    {
        $polizasPorcentaje = 0;
        $polizasDiferencia = $valor1 - $valor2;
        if($valor1 != 0 && $valor2 != 0)
        {
            $polizasPorcentaje = round(($polizasDiferencia / $valor1)*100, 2);
        }

        return $polizasPorcentaje;

    }

    public static function getPorcentaje(int $actual, int $anterior, $decimal = 2)  
    {
        $color = "success";
        $porcentaje = 0;
        $Diferencia = $actual - $anterior;
        if($anterior > 0)
        {
            $porcentaje = round((($Diferencia/$anterior)*100), $decimal);
            if($porcentaje < 0 )
            {
                $color = "danger";
            }
        }

        return array('porcentaje' => $porcentaje, 'color' => $color);
    }

    public static function getNumeroSigno(int $valor, string $categ)  
    {

        if($categ == 'debito')
        {
            $valor = $valor*-1;
        }

        return $valor;
    }
}