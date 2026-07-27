<?php

namespace App\Http\Middleware;

use App\Support\Constantes;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class LogApiConsumo
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        $allowedIps = [];
        $response = $next($request);
        $clienteId = $request->header('Client-Id');
        
        if(empty($clienteId))
        {
            return response()->json(['data' => [], 'status' => false, 'message' => 'Acceso no autorizado, debes proporcionar el Client-Id', 'error' => NULL], Constantes::CODIGO_HTTP_403);
        }

        $ipAddress = $request->ip();
        $user = $request->user(); 
        $token = $request->user()?->token();

        $oauthClient = DB::table("oauth_clients")->select("ips")->where("id", "=", $clienteId);
        $existe = $oauthClient->count();
        $datosIps = $oauthClient->first();
        if(isset($datosIps->ips))
        {
            $ips = $datosIps->ips;
            $allowedIps = explode(",", str_replace(" ", "", $ips));            
        }

        // Registrar el consumo en la base de datos
        DB::table('oauth_logs_apis')
        ->insert([
            'user_id' => $user ? $user->id : null,
            'cliente_id' => $clienteId,
            'token_id' => $token ? $token->id : null,
            'path' => $request->path(),
            'method' => $request->method(),
            'ip_address' => $ipAddress,
            'status_code' => $response->getStatusCode(),
            'user_agent' => $request->header('User-Agent'),
            'created_at' => NOW(),
            'updated_at' => NOW(),
        ]);

        if($existe === 0)
        {
            return response()->json(['data' => [], 'status' => false, 'message' => 'Acceso no autorizado, el Client-Id no es válido', 'error' => NULL], Constantes::CODIGO_HTTP_403);
        }

        // Validar si la IP está permitida
        if(count($allowedIps) > 0)
        {
            if (!in_array($ipAddress, $allowedIps) )
            {
                return response()->json(['data' => [], 'status' => false, 'message' => 'Acceso no autorizado desde esta dirección IP', 'error' => NULL], Constantes::CODIGO_HTTP_403);
            }            
        }

        return $response;
    }
}
