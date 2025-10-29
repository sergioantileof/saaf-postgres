<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PublicoController extends Controller
{
    
    public function productos()
    {
        return view('web.productos.productos');
    }

    public function detalle($slug)
    {
        return view('web.productos.detalles', compact('slug'));
    }

    public function contratar($slug)
    {
        return view('web.productos.contratar', compact('slug'));
    }

    public function contratarRegistroEmpresa($slug, $userId)
    {
        return view('web.productos.contratar-registro-empresa', compact('slug', 'userId'));
    }
    
    public function contratarMedioPago($slug, $userId)
    {
        return view('web.productos.contratar-medio-pago', compact('slug', 'userId'));
    }    

    public function planes()
    {
        return view('web.productos.planes');
    }    
}
