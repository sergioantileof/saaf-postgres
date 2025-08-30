<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ApiGestionController extends Controller
{
    public function clientes()
    {
        return view('web.api-gestion.clientes');
    }

    public function tokens()
    {
        return view('web.api-gestion.tokens');
    }
}
