<?php

namespace App\Http\Controllers;

use App\Class\EmailEnviosClass;
use App\Class\TipoDato;
use App\Models\Boveda;
use App\Models\Cliente;
use App\Models\ClienteMedioPago;
use App\Models\Configuracion;
use App\Models\ConfiguracionesGlobal;
use App\Models\Suscripcion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Transbank\Webpay\Oneclick\MallInscription;

class MedioPagoController extends Controller
{
    
    public function listado()
    {
        return view('web.mediopago.listado');
    }

    public function inscribir(Request $request)
    {
        return view('web.mediopago.inscribir');
    }

    public function inscribirEscaner()
    {
        return view('web.mediopago.inscribir-scaner');
    }    

    public function detalleInscripcion($clienteId, $medioPagoClienteId)
    {
        return view('web.mediopago.detalle-inscripcion', compact('clienteId', 'medioPagoClienteId'));
    }
    
    public function tokenizacion($medioPagoClienteId)
    {

        $medioPagoCliente = ClienteMedioPago::with(['cliente', 'suscripcion'])->where("id", "=", $medioPagoClienteId)->first();

        $estadoActual = $medioPagoCliente->estado_id;
        $medioPagoClienteId = $medioPagoCliente->id;
        $clienteId = $medioPagoCliente->cliente->id;
        $suscripcionId = $medioPagoCliente->suscripcion->id;

        if($estadoActual == 7)
        {

            return redirect()->route('mediopago.comprobante', [$medioPagoClienteId, $clienteId, $suscripcionId]);

        }else
        {

            $idBovedaTransbankOneClick = ConfiguracionesGlobal::getConfiguracionAtributo("idBovedaTransbankOneClick");
                    
            if(empty($idBovedaTransbankOneClick))
            {
                Log::error("ID Boveda Solicitud Token no esta definido, debe ser configurado en configuraciones");
                return false;
            }

            $boveda = Boveda::getBovedaById($idBovedaTransbankOneClick);

            if(empty($boveda))
            {
                Log::error("ID Boveda Solicitud Token $idBovedaTransbankOneClick no existe en la tabla bovedas");            
                return false;
            }

            $cliente_key = $boveda["cliente_key"];
            $secret_key = $boveda["secret_key"];

            $apiKey = $secret_key;
            $commerceCode = $cliente_key;        

            $medioPagoCliente = ClienteMedioPago::with(['user', 'estado', 'medio_pago', 'cliente', 'suscripcion'])->where("id", "=", $medioPagoClienteId)->first();
            $suscripcionId = $medioPagoCliente->suscripcion->id;
            $clienteId  = $medioPagoCliente->cliente->id;

            $username = 'suscripcion' . $medioPagoClienteId;
            $email =  $medioPagoCliente->suscripcion->email_user;

            $estadoId = 16;//Iniciado
            $comentario = 'Inicializa proceso de tokenización';
            Cliente::where("id", "=", $clienteId)->update(['estado_id' => $estadoId]);
            ClienteMedioPago::where("id", "=", $medioPagoClienteId)->update(['estado_id' => $estadoId, 'comentario' => $comentario]);
            Suscripcion::where("id", "=", $suscripcionId)->update(['estado_id' => $estadoId]);

            $response_url = route('mediopago.respuesta', [$medioPagoClienteId, $clienteId, $suscripcionId]);


            $mallInscription = MallInscription::buildForIntegration($apiKey, $commerceCode);
            $response = $mallInscription->start($username, $email, $response_url);

            $token = $response->getToken();
            $urlWebpay = $response->getUrlWebpay();

            echo '<form method="post" id="formSuscripcion" action="'.$urlWebpay.'">';
            echo '<input type="hidden" name="TBK_TOKEN" value="'.$token.'" />';
            echo '<input type="submit" value="Ir a pagar" />';
            echo '</form>';
            echo '<script>';
            echo 'document.forms["formSuscripcion"].submit()';
            echo '</script>';

        }

    }

    public function respuesta($medioPagoClienteId, $clienteId, $suscripcionId, Request $request)
    {
        
        $appCliente = config('app.cliente');
        $appLogoCliente = asset('assets/images/brand-logos/'.config('app.logo_cliente'));

        $configuraciones = Configuracion::where("grupo", "=", "suscripcion_venta")->where("subgrupo", "=", "form_termino")->get();

        foreach($configuraciones as $configuracion)
        {
            $atributo = $configuracion->atributo;
            $valor = $configuracion->valor;
            $tipoDato = $configuracion->tipo_dato;
            $configuracionesMatriz[$atributo] = TipoDato::getDatoTipado($valor, $tipoDato);
        }

        $idBovedaTransbankOneClick = ConfiguracionesGlobal::getConfiguracionAtributo("idBovedaTransbankOneClick");
                
        if(empty($idBovedaTransbankOneClick))
        {
            Log::error("ID Boveda Solicitud Token no esta definido, debe ser configurado en configuraciones");
            return false;
        }

        $boveda = Boveda::getBovedaById($idBovedaTransbankOneClick);

        if(empty($boveda))
        {
            Log::error("ID Boveda Solicitud Token $idBovedaTransbankOneClick no existe en la tabla bovedas");            
            return false;
        }

        $cliente_key = $boveda["cliente_key"];
        $secret_key = $boveda["secret_key"];

        $apiKey = $secret_key;
        $commerceCode = $cliente_key;        

        
        $tbk_token = $request->input('TBK_TOKEN');

        $mallInscription = MallInscription::buildForIntegration($apiKey, $commerceCode);
        $response = $mallInscription->finish($tbk_token);

        $authorizationCode = $response->getAuthorizationCode();
        $cardType = $response->getCardType();
        $cardNumber = $response->getCardNumber();
        $responseCode = $response->getResponseCode();
        $tbkUser = $response->getTbkUser();

        if($responseCode == -1)
        {
            $estadoId = 17;//17 = fallido                
        }else
        {
            $estadoId = 7;//7 = finalizado
        }

        Suscripcion::where("id", "=", $suscripcionId)
            ->update([
                'codigo_respuesta' => $responseCode,
                'usuario_proveedor' => $tbkUser,
                'codigo_autorizacion' => $authorizationCode,
                'numero_tarjeta' => $cardNumber,
                'tipo_tarjeta' => $cardType,
                'token' => $tbk_token,
                'estado_id' => $estadoId,//Activo
                'updated_at' => NOW()
            ]);        

        Cliente::where("id", "=", $clienteId)->update(['estado_id' => $estadoId]);
        ClienteMedioPago::where("id", "=", $medioPagoClienteId)->update(['estado_id' => $estadoId]);
        Suscripcion::where("id", "=", $suscripcionId)->update(['estado_id' => $estadoId]);

        $medioPagoCliente = ClienteMedioPago::with(['cliente', 'suscripcion', 'medio_pago'])->where("id", "=", $medioPagoClienteId)->first();
        $nombres = Str::ucfirst($medioPagoCliente->cliente->nombres);
        $paterno = Str::ucfirst($medioPagoCliente->cliente->apellidos);
        $materno = Str::ucfirst($medioPagoCliente->cliente->apellido_materno);
        $nombreCompleto = $nombres . ' ' . $paterno . ' ' . $materno;
        $medioPagoTitulo = $medioPagoCliente->medio_pago->titulo;
        $monto = $medioPagoCliente->monto;
        $email = $medioPagoCliente->cliente->contactosEmails[0]->valor;

        if(!empty($email) && preg_match("/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/", $email))
        {

            if($responseCode === -1)
            {
                EmailEnviosClass::procesarEmailSuscripcionRechazo($email, $nombreCompleto, $medioPagoTitulo, $monto, $configuracionesMatriz['templateIdRechazo'], $configuracionesMatriz['emailAsuntoRechazo'], $appLogoCliente, $appCliente);
            }else
            {
                EmailEnviosClass::procesarEmailSuscripcionTerrmino($email, $nombreCompleto, $medioPagoTitulo, $monto, $configuracionesMatriz['templateIdTermino'], $configuracionesMatriz['emailAsuntoTermino'], $appLogoCliente, $appCliente);
            }        

        }

        return redirect()->route('mediopago.comprobante', [$medioPagoClienteId, $clienteId, $suscripcionId]);

    }

    public function comprobante($medioPagoClienteId, $suscripcionId)
    {
        return view('web.mediopago.comprobante', compact('medioPagoClienteId', 'suscripcionId'));
    }   
    
    

    /**************** E-PAC ********************************/

    public function epacPaso1($medioPagoClienteId)
    {
        return view('web.mediopago.epac-paso1', compact('medioPagoClienteId'));
    }   

    public function epacPaso2($medioPagoClienteId)
    {
        return view('web.mediopago.epac-paso2', compact('medioPagoClienteId'));
    } 
    
    public function epacPaso3($medioPagoClienteId)
    {
        return view('web.mediopago.epac-paso3', compact('medioPagoClienteId'));
    } 
}
