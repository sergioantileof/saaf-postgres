<?php

// App\Helpers\ExcepcionHelpers
namespace App\Helpers;

class ExcepcionHelpers 
{

    public static function getExcepcion($e, $adicional1 = NULL, $adicional2 = NULL)  
    {

        $excepcion  = "Excepción: <br />";
        $excepcion .= "Mensaje: " . $e->getMessage()."<br />";
        $excepcion .= "Línea: " . $e->getLine()."<br />";
        $excepcion .= "Código: " . $e->getCode()."<br />";
        $excepcion .= "Archivo: " . $e->getFile()."<br />";
        if(!empty($adicional1))
        {
            $excepcion .= "Adicional 1: " . $adicional1."<br />";
        }
        if(!empty($adicional2))
        {
            $excepcion .= "Adicional 2: " . $adicional2."<br />";
        }
        //$excepcion .= "Trace: " . $e->getTrace();
        //$excepcion .= "Trace As String: " . $e->getTraceAsString()."<br />";

        return $excepcion;

    }


}