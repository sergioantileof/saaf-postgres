<?php

namespace App\Http\Controllers;

use App\Class\EmailEnviosClass;
use App\Class\TipoDato;
use App\Models\Boveda;
use App\Models\Cliente;
use App\Models\ClienteMedioPago;
use App\Models\Configuracion;
use App\Models\ConfiguracionesGlobal;
use App\Models\Deuda;
use App\Models\Suscripcion;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Transbank\Webpay\Oneclick\MallInscription;
use Transbank\Webpay\Options;
use Transbank\Webpay\WebpayPlus\Transaction;

class MedioPagoController extends Controller
{
    
    public function listado()
    {
        return view('web.mediopago.listado');
    }

    public function inscribir()
    {
        return view('web.mediopago.inscribir');
    }

    public function inscribirEscaner()
    {
        return view('web.mediopago.inscribir-scaner');
    }
    
    public function pagoUnicoForm()
    {
        return view('web.mediopago.pago-unico');
    }    

    public function detalleInscripcion(int $clienteId, int $medioPagoClienteId)
    {
        return view('web.mediopago.detalle-inscripcion', compact('clienteId', 'medioPagoClienteId'));
    }
    
    public function tokenizacion(int $medioPagoClienteId)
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

    public function respuesta(int $medioPagoClienteId, int $clienteId, int $suscripcionId, Request $request)
    {
        
        $appCliente = config('app.cliente');
        $appLogoCliente = asset('assets/images/brand-logos/'.config('app.logo_cliente'));
        $configuracionesMatriz = [];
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

    public function comprobante(int $medioPagoClienteId, int $suscripcionId)
    {
        return view('web.mediopago.comprobante', compact('medioPagoClienteId', 'suscripcionId'));
    }   
    
    public function iniciaFlujoPago(int $deudaId)
    {

        $deuda = Deuda::where("id", "=", $deudaId)->first();

        if(empty($deuda))
        {
            $mensaje = "El link que intentas utilizar no existe, favor solicita un link válido.";
            $alerta = "danger";
            return redirect()->route('mediopago.respuestas')->with('mensaje', $mensaje)->with('alerta', $alerta);
        }

        $estadoActual = $deuda->estado_id;
        $nominaId = $deuda->cobro_id;
        $total = $deuda->total;
        $medioPagoId = $deuda->medio_pago_id;
        $createdAt = Carbon::parse($deuda->created_at);

        $duracionHorasLink = Configuracion::getConfiguracionAtributo($nominaId, [49], 'duracionHorasLink');    
        $tiempoActual = NOW();
        $tiempoMaximo = $createdAt->add($duracionHorasLink, 'hour');
        $atributoToken = [3 => 'idBovedaTokenWebPay', 8 => 'idBovedaTokenMercadoPago'];


        if($tiempoActual >  $tiempoMaximo)
        {
            $mensaje = "El tiempo de espera para este link ha sido superado, favor solicita un nuevo link de pago.";
            $alerta = "danger";
            return redirect()->route('mediopago.respuestas')->with('mensaje', $mensaje)->with('alerta', $alerta);
        }

        if($estadoActual == 7)
        {
            return redirect()->route('mediopago.comprobante.pago.unico', [$deudaId]);
        }else
        {

            $idBoveda = Configuracion::getConfiguracionAtributo($nominaId, [49], $atributoToken[$medioPagoId]);
                   
            if(empty($idBoveda))
            {
                Log::error("ID Boveda Solicitud Token no esta definido, debe ser configurado en configuraciones de la nómina $nominaId");
                return false;
            }

            $boveda = Boveda::getBovedaById($idBoveda);

            if(empty($boveda))
            {
                Log::error("ID Boveda Solicitud Token $idBoveda no existe en la tabla bovedas");            
                return false;
            }

            $cliente_key = $boveda["cliente_key"];
            $secret_key = $boveda["secret_key"];

            $apiKey = $secret_key;
            $commerceCode = $cliente_key;        

            $option = new Options($apiKey, $commerceCode, Options::ENVIRONMENT_INTEGRATION);
            $transaction = new Transaction($option);
            
            $buy_order = $deudaId;
            $session_id = $deudaId.'_'.date('YmdHis');
            $amount = $total;
            $return_url = route('mediopago.respuesta.pago.unico', [$deudaId]);

            $transaction = Transaction::buildForIntegration($apiKey, $commerceCode);
            $response = $transaction->create($buy_order, $session_id, $amount, $return_url);
            $token = $response->getToken();
            $urlWebpay = $response->getUrl();

            echo '<form method="post" id="formSuscripcion" action="'.$urlWebpay.'">';
            echo '<input type="hidden" name="TBK_TOKEN" value="'.$token.'" />';
            echo '<input type="submit" value="Ir a pagar" />';
            echo '</form>';
            echo '<script>';
            echo 'document.forms["formSuscripcion"].submit()';
            echo '</script>';

        }

    }

    public function respuestaPagoUnico(int $deudaId, Request $request)
    {

        $configuracionesMatriz = [];
        $configuraciones = Configuracion::where("grupo", "=", "proceso_pago_único_botón_pago")->where("subgrupo", "=", "form_termino")->get();

        foreach($configuraciones as $configuracion)
        {
            $atributo = $configuracion->atributo;
            $valor = $configuracion->valor;
            $tipoDato = $configuracion->tipo_dato;
            $configuracionesMatriz[$atributo] = TipoDato::getDatoTipado($valor, $tipoDato);
        }

        $appCliente = config('app.cliente');
        $appLogoCliente = asset('assets/images/brand-logos/'.config('app.logo_cliente'));

        $deuda = Deuda::with(['cliente', 'medioPago', 'contactosEmails'])->where("id", "=", $deudaId)->first();
        $nominaId = $deuda->cobro_id;
        $medioPagoId = $deuda->medio_pago_id;
        $monto = $deuda->total;
        $medioPagoTitulo = $deuda->medioPago->titulo;
        $nombreCompleto = "";
        $email = (isset($deuda->cliente->contactosEmails) && !empty($deuda->cliente->contactosEmails[0]->valor)) ? $deuda->cliente->contactosEmails[0]->valor : NULL;
        $atributoToken = [3 => 'idBovedaTokenWebPay', 8 => 'idBovedaTokenMercadoPago'];

        $idBoveda = Configuracion::getConfiguracionAtributo($nominaId, [49], $atributoToken[$medioPagoId]);
                
        if(empty($idBoveda))
        {
            Log::error("ID Boveda Solicitud Token no esta definido, debe ser configurado en configuraciones de la nómina $nominaId");
            return false;
        }

        $boveda = Boveda::getBovedaById($idBoveda);

        if(empty($boveda))
        {
            Log::error("ID Boveda Solicitud Token $idBoveda no existe en la tabla bovedas");            
            return false;
        }

        $getResponseCode = NULL;
        
        $TBK_TOKEN = $request->input('TBK_TOKEN');
        // $TBK_ORDEN_COMPRA = $request->input('TBK_ORDEN_COMPRA');
        // $TBK_ID_SESION = $request->input('TBK_ID_SESION');
        $tbk_token = $request->input('token_ws');

        $cliente_key = $boveda["cliente_key"];
        $secret_key = $boveda["secret_key"];
        $apiKey = $secret_key;
        $commerceCode = $cliente_key;        

        if(!empty($tbk_token))
        {
            
            $transaction = Transaction::buildForIntegration($apiKey, $commerceCode);
            $response = $transaction->commit($tbk_token);

            // $getVci = $response->getVci();
            $getAmount = $response->getAmount();
            $getStatus = $response->getStatus();
            // $getBuyOrder = $response->getBuyOrder();
            // $getSessionId = $response->getSessionId();
            // $getCardDetail = $response->getCardDetail();
            $getCardNumber = $response->getCardNumber(); // Solo en SDK 2.x
            // $getAccountingDate = $response->getAccountingDate();
            // $getTransactionDate = $response->getTransactionDate();
            $getAuthorizationCode = $response->getAuthorizationCode();
            $getPaymentTypeCode = $response->getPaymentTypeCode();
            $getResponseCode = $response->getResponseCode();
            // $getInstallmentsAmount = $response->getInstallmentsAmount();
            // $getInstallmentsNumber = $response->getInstallmentsNumber();
            // $getBalance = $response->getBalance();
            $isApproved = $response->isApproved();

            if($isApproved === true)
            {
                $estadoId = 7;//7 = finalizado                
            }else
            {
                $estadoId = 17;//17 = fallido
            }

            Deuda::where("id", "=", $deudaId)
                ->update([
                    'abono' => $getAmount,
                    'cuenta' => $getCardNumber,
                    'codigo_respuesta_1' => $getResponseCode,
                    'codigo_respuesta_2' => $getStatus,
                    'fecha_respuesta' => NOW(),
                    'agrupador_1' => $getPaymentTypeCode,
                    'numero_1' => $getAuthorizationCode,
                    'numero_2' => $getResponseCode,
                    'estado' => $getStatus,
                    'estado_id' => $estadoId,
                    'updated_at' => NOW()
                ]);

        }elseif(!empty($TBK_TOKEN)){

            $estadoId = 12;//anulado
            $getStatus = 'ANULADO';

            Deuda::where("id", "=", $deudaId)
                ->update([
                    'codigo_respuesta_2' => $getStatus,
                    'fecha_respuesta' => NOW(),
                    'estado' => $getStatus,
                    'estado_id' => $estadoId,
                    'updated_at' => NOW()
                ]);
        
            $getResponseCode = -1;
        }

        if(!empty($email) && preg_match("/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/", $email))
        {

            if($getResponseCode === -1)
            {

                EmailEnviosClass::procesarEmailPagoUnicoRechazo($email, $nombreCompleto, $medioPagoTitulo, $monto, $configuracionesMatriz['templateIdRechazo'], $configuracionesMatriz['emailAsuntoRechazo'], $appLogoCliente, $appCliente);

            }elseif($getResponseCode === 0)
            {

                EmailEnviosClass::procesarEmailPagoUnicoExitoso($email, $nombreCompleto, $medioPagoTitulo, $monto, $configuracionesMatriz['templateIdExitoso'], $configuracionesMatriz['emailAsuntoExitoso'], $appLogoCliente, $appCliente);

            }        

        }

        return redirect()->route('mediopago.comprobante.pago.unico', [$deudaId]);

    }

    public function comprobantePagoUnico(int $deudaId)
    {
        return view('web.mediopago.comprobante-pago-unico', compact('deudaId'));
    }      

    public function detallePagoUnico(int $deudaId)
    {
        return view('web.mediopago.detalle-pago-unico', compact('deudaId'));
    }

    public function respuestas(Request $request)
    {
        return view('web.mediopago.respuestas');
    }

    /**************** E-PAC ********************************/

    public function epacPaso1(int $medioPagoClienteId)
    {
        return view('web.mediopago.epac-paso1', compact('medioPagoClienteId'));
    }   

    public function epacPaso2(int $medioPagoClienteId)
    {
        return view('web.mediopago.epac-paso2', compact('medioPagoClienteId'));
    } 
    
    public function epacPaso3(int $medioPagoClienteId)
    {
        return view('web.mediopago.epac-paso3', compact('medioPagoClienteId'));
    } 
}
