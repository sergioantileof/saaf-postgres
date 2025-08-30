<?php

namespace App\Http\Controllers;

use App\Models\RequerimientoSubcategoria;
use Illuminate\Http\Request;

class RequerimientoSubcategoriaController extends Controller
{
    public function requerimientoSubcategoria()
    {
        $subcategorias = RequerimientoSubcategoria::when(request()->input('idCategoria'), function($query){
            $query->where("requerimiento_categoria_id", "=", request()->input('idCategoria'));
        })->pluck("titulo", "id");

        return response()->json($subcategorias);

    }
}
