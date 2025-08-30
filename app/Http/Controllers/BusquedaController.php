<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BusquedaController extends Controller
{
    public function asegurados()
    {
        return view('web.busquedas.asegurados');
    }

    public function debitos()
    {
        return view('web.busquedas.debitos');
    }

    public function creditos()
    {
        return view('web.busquedas.creditos');
    }

}
