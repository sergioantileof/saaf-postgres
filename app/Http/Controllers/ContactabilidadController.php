<?php

namespace App\Http\Controllers;

class ContactabilidadController extends Controller
{
    
    public function detalleLlamados()
    {
        return View('web.contactabilidad.llamados');
    }

}
