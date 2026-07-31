<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WebhookController extends Controller
{

    public function webhookRecepcion(Request $request)
    {
        return true;        
    } 

}
