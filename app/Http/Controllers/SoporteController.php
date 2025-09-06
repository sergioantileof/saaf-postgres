<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SoporteController extends Controller
{
    public function chatAdministrador()
    {
        return view('web.soporte.chat_administrador');
    }

    public function chatUsuario()
    {
        return view('web.soporte.chat_usuario');
    }    
}
