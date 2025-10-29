<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function misproductos()
    {
        return view('web.productos.admin.misproductos');
    }
}
