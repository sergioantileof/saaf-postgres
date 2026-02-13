<?php

namespace App\Http\Middleware;

use App\Models\Empresa;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AccesoCodigoIframe
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        //Recuperar código
        $empresaId = $request->input('cliente');
        $code = $request->input('code');

        if( !empty($empresaId) && !empty($code) )
        {
        
            //Generar consulta a la base de datos, tabla empresas (empresas.uuid, empresas.code)
            $empresas = Empresa::select("empresas.id")->where("empresas.id", "=", (int)$empresaId)->first();
            $codeCliente = $empresas->id;

            //Generar validación
            if( ((string)$code !== (string)$codeCliente) )
            {

                return redirect()->route('login');
            
            }

        }else
        {
            
            return redirect()->route('login');

        }

        return $next($request);
    }
}
