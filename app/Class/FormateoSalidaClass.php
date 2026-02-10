<?php

namespace App\Class;

class FormateoSalidaClass
{
    static public function fecha($Valor, $FormateoSalida, $ValorFijo, $FormatoSalida)
    {

        switch($FormateoSalida)
        {
            case 'DDMMAAAA':
                $formatoFecha = "dmY";
                break;
            case 'AAAAMMDD':
                $formatoFecha = "Ymd";
                break;
            case 'AAAA-MM-DD':
                $formatoFecha = "Y-m-d";
                break;
            case 'AAAA/MM/DD':
                $formatoFecha = "Y/m/d";
                break;
            case 'DD-MM-AAAA':
                $formatoFecha = "d-m-Y";
                break;
            case 'DD/MM/AAAA':
                $formatoFecha = "d/m/Y";
                break;
            default:
                $formatoFecha = "Y/m/d";
                break;                                                  
        }

        if($ValorFijo == '30-d')
        {
            
            $valor = \Carbon\Carbon::parse($Valor)->endOfMonth()->format($formatoFecha);

        }elseif($ValorFijo == '30-d-omitir')
        {

            $fechaActual = \Carbon\Carbon::parse($Valor)->format('Y-m-d');
            $ultimoDia = \Carbon\Carbon::parse($Valor)->endOfMonth()->format('Y-m-d');            
            
            if($fechaActual == $ultimoDia)
            {
                $valor = \Carbon\Carbon::parse($fechaActual)->addDays(-1)->format($formatoFecha);
            }else
            {
                $valor = $fechaActual; 
            }
        }else
        {
            $valor = \Carbon\Carbon::parse($Valor)->format($formatoFecha);
        }

        return $valor;
    }

}
