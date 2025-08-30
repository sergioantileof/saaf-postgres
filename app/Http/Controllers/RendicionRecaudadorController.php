<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RendicionRecaudadorController extends Controller
{
    public function index()
    {
        return view('web.rendicion-recaudadores.index');
    }
}
