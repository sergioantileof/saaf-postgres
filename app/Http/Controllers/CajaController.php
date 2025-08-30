<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class CajaController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('web.cajas.index')
                        ->with('user_id', $user->id)
                        ->with('empresa_id', $user->empresa_id);
    }

}
