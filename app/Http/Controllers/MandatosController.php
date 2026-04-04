<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MandatosController extends Controller
{
    
    public function mandatosListado()
    {
        return view('web.mandatos.universo-listado');
    }

    public function mandatosResumen()
    {
        return view('web.mandatos.universo-resumen');
    }

    public function novedadesImportar()
    {
        return view('web.mandatos.novedades-importar');
    }
}
