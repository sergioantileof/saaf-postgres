<?php

namespace App\Class;

use App\Models\Visita;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

class VisitaClass 
{

    static public function storeVisita()
    {
            $request = request();
            $user = Auth::user();
            $userId = (Auth::check()) ? $user->id : NULL;
            $query = NULL;
            $dispositivo = NULL;
            $routeName = Route::current()->getName();
            $uri = URL::current();
            $urlFull = URL::full();
            $existeQuery = stripos($urlFull, "?");
            $ipAddress = $request->ip();
            $device = $request->header('User-Agent');
            $posicionNav = strrpos($device, " ");
            $browser = substr($device, $posicionNav, 20);

            if($routeName != 'login')
            {

                if($existeQuery > 0)
                {
                    list($uri, $query) = explode("?", $urlFull);
                }

                if(!empty($browser))
                {
                    $posicionSO1 = strpos($device, "(");
                    $device2 = substr($device, $posicionSO1, 100);
                    $posicionSO2 = strpos($device2, ")");
                    $sistemaOperativo = substr($device, $posicionSO1+1, $posicionSO2-1);
                    list($navegador, $version) = explode("/", trim($browser));
                }

                Visita::create([
                    'user_id' => $userId,
                    'route' => $routeName,
                    'uri' => $uri,
                    'query' => $query,
                    'ip' => $ipAddress,
                    'navegador' => $navegador,
                    'navegador_version' => $version,
                    'dispositivo' => $dispositivo,
                    'sistema_operativo' => $sistemaOperativo,
                    'created_at' => NOW(),
                    'updated_at' => NOW()
                ]);
            }

        return true;

    }

}