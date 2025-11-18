<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RecaudacionController extends Controller
{
    public function principal()
    {
        return view('web.recaudacion.index');
    }

    public function socios()
    {
        return view('web.recaudacion.socios');
    }

    public function recaudar()
    {
        return view('web.recaudacion.recaudar');
    }

    public function seguimiento()
    {
        return view('web.recaudacion.seguimiento');
    }
}
