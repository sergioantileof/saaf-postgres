<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RolesController extends Controller
{
    public function roles()
    {
        return view('web.roles.roles');
    }

    public function permisos()
    {
        return view('web.roles.permisos');
    }

    public function accesos($idRol)
    {
        return view('web.roles.accesos', compact('idRol'));
    }    
}
