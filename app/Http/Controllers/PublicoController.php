<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PublicoController extends Controller
{
    
    public function productos()
    {
        return view('web.productos.productos');
    }

    public function detalle(string $slug)
    {
        return view('web.productos.detalles', compact('slug'));
    }

    public function contratar(string $slug)
    {
        return view('web.productos.contratar', compact('slug'));
    }

    public function contratarRegistroEmpresa(string $slug, int $userId)
    {
        return view('web.productos.contratar-registro-empresa', compact('slug', 'userId'));
    }
    
    public function contratarMedioPago(string $slug, int $userId)
    {
        return view('web.productos.contratar-medio-pago', compact('slug', 'userId'));
    }    

    public function planes()
    {
        return view('web.productos.planes');
    }    
}
