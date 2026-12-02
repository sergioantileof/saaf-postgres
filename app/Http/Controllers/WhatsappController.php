<?php

namespace App\Http\Controllers;

use App\Class\WhatsappRecepcionClass;
use App\Models\Boveda;
use App\Models\ConfiguracionesBandeja;
use App\Models\EmailBandeja;
use App\Models\Wsp;
use Illuminate\Support\Facades\Log;

class WhatsappController extends Controller
{
    
    public function whatsappRecepcion()
    {
        //LEEMOS LOS DATOS ENVIADOS POR WHATSAPP
        $respuesta = file_get_contents("php://input");
        
        //SI NO HAY DATOS NOS SALIMOS
        if($respuesta==null) exit;
        //Log::info($respuesta);

        //CONVERTIMOS EL JSON EN ARRAY DE PHP
        $respuesta = json_decode($respuesta, true);
        $phone_number_id = $respuesta['entry'][0]['changes'][0]['value']['metadata']['phone_number_id'];

        Wsp::create(['numero' => $phone_number_id, 'payload' => json_encode($respuesta)]);

        $bandeja = EmailBandeja::where("servidor", "=", $phone_number_id)->where("tipo", "=", "whatsapp")->where("estado_id", "=", 1)->first();//1001848836350478

        if( !empty($bandeja) )
        {

            $bandejaId = $bandeja->id;
            $cobroId = $bandeja->cobro_id;
            $empresaId = $bandeja->empresa_id;
            
            //messages: para los mensajes recibidos en el número implemantado
            if( isset($respuesta['entry'][0]['changes'][0]['value']['messages']) )
            {

                $Meta_Token = NULL;
                $type  = $respuesta['entry'][0]['changes'][0]['value']['messages'][0]['type'];

                if( $type !== 'text' )
                {

                    $idBovedaApiTokenWsp = ConfiguracionesBandeja::getConfiguracionAtributo($bandejaId, "idBovedaApiTokenWsp");
                    if(empty($idBovedaApiTokenWsp))
                    {
                        Log::error("ID Boveda WhatsappController no esta definido, debe ser configurado en configuraciones");
                        return false;
                    }
   
                    $boveda = Boveda::getBovedaById($idBovedaApiTokenWsp);
                    if(empty($boveda))
                    {
                        Log::error("ID Boveda WhatsappController $idBovedaApiTokenWsp no existe en la tabla bovedas");            
                        return false;
                    }
    
                    $secret_key = $boveda["secret_key"];
                    $Meta_Token = $secret_key;
    
                }

                WhatsappRecepcionClass::recibirWsp($respuesta, $Meta_Token, $bandejaId, $cobroId, $empresaId);
            }

            
            //statuses: para recoger los estados del mensaje enviado
            if( isset($respuesta['entry'][0]['changes'][0]['value']['statuses']) )
            {
                WhatsappRecepcionClass::estadosMendajesWsp($respuesta);
            }
        }
    }

    public function whatsappVerificacion()
    {
        //TOQUEN QUE QUERRAMOS PONER 
        $token = (string) config('services.whatsapp.verify_token');
        //RETO QUE RECIBIREMOS DE FACEBOOK
        $hub_challenge = isset($_GET['hub_challenge']) ? $_GET['hub_challenge'] : '';
        //TOQUEN DE VERIFICACION QUE RECIBIREMOS DE FACEBOOK
        $hub_verify_token = isset($_GET['hub_verify_token']) ? $_GET['hub_verify_token'] : '';
        //SI EL TOKEN QUE GENERAMOS ES EL MISMO QUE NOS ENVIA FACEBOOK RETORNAMOS EL RETO PARA VALIDAR QUE SOMOS NOSOTROS
        if ($token !== '' && hash_equals($token, (string) $hub_verify_token)) {
            echo $hub_challenge;
        exit;
        }
    }

}
