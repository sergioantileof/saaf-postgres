<?php

namespace App\Http\Controllers;

use App\Models\GlosaHistorico;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GlosaController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('web.glosas.index')->with('user_id', $user->id)->with('empresa_id', $user->empresa_id);
    }
}
