<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Request;

class RutaHelpers 
{

    public static function activo($ruta)  
    {
        $class = "";
        if( Request::is($ruta.'/*') || Request::is($ruta) )
        {
            $class = "d-block";
        }

        return $class;

    }


}