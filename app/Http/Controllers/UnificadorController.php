<?php

namespace App\Http\Controllers;

class UnificadorController extends Controller
{
    public function clientes()
    {
        return view('web.unificadores.clientes');
    }

    public function archivos($idCli)
    {
        return view('web.unificadores.archivos', compact('idCli'));
    }

    public function columnas($idArch)
    {
        return view('web.unificadores.columnas', compact('idArch'));
    }
}
