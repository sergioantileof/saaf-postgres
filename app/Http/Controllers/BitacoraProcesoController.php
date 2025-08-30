<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BitacoraProcesoController extends Controller
{
    public function index($id)
    {
        return view('web.bitacora_procesos.index')->with('empresa_id', $id);
    }

    public function lineatiempo()
    {
        return view('web.bitacora_procesos.lineatiempo');
    }
}
