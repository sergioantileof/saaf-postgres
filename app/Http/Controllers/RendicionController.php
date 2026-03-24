<?php

namespace App\Http\Controllers;

class RendicionController extends Controller
{
    public function detalle($idEncabezado)
    {
        return view('web.rendiciones.index')->with('idEncabezado', $idEncabezado);
    }

    public function detalleDinamico($idEncabezado)
    {
        return view('web.rendiciones.detalle-dinamico')->with('idEncabezado', $idEncabezado);
    }    

    public function getReporteRendicion($idEncabezado)
    {
        $xlsx = new ExportarExcelController();
        $xlsx->reporteRendicion($idEncabezado);
    }

    public function seguimiento()
    {
        return view('web.rendiciones.seguimiento');
    }

    public function miactividad()
    {
        return view('web.rendiciones.miactividad');
    }

    public function listado()
    {
        return view('web.rendiciones.listado');
    }

    public function busqueda()
    {
        return view('web.rendiciones.busqueda');
    }

    public function cuadratura()
    {
        return view('web.rendiciones.cuadratura');
    }
}
