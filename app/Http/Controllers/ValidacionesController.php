<?php

namespace App\Http\Controllers;

use App\Models\Boveda;
use App\Models\ConfiguracionesGlobal;
use App\Models\Contacto;
use Illuminate\Support\Facades\Log;
use ZeroBounce\SDK\ZeroBounce;

class ValidacionesController extends Controller
{
    
    public function ValidacionContactosEmails()
    {

        $idBovedaValidacionEmails = ConfiguracionesGlobal::getConfiguracionAtributo("idBovedaValidacionEmails");
            
        if(empty($idBovedaValidacionEmails))
        {
            Log::error("ID Boveda ValidacionEmailCommand no esta definido, debe ser configurado en configuraciones");
            return false;
        }

        $boveda = Boveda::getBovedaById($idBovedaValidacionEmails);

        if(empty($boveda))
        {
            Log::error("ID Boveda ValidacionEmailCommand $idBovedaValidacionEmails no existe en la tabla bovedas");            
            return false;
        }

        $secret_key = $boveda["secret_key"];
        $contactos = Contacto::select("id", "valor")->where("tipo", "=", "email")->whereNull("validacion")->whereNull("validacion_fecha")->get();

        if( !empty($contactos) )
        {

            ZeroBounce::Instance()->initialize($secret_key);

            foreach($contactos as $contacto)
            {
                $update = NULL;
                $id = $contacto->id;
                $email = $contacto->valor;

                $response = ZeroBounce::Instance()->validate($email);
                $status = $response->status; //"valid - invalid"
                $update["validacion"] = $status;
                $update["validacion_fecha"] = NOW();
                if($status === "invalid")
                {
                    $update["estado_id"] = 3;
                    $update["observacion"] = "bloqueado en proceso de validacion automatico, estado: $status";
                }else{
                    $update["observacion"] = "proceso de validacion automatico";
                }
                Contacto::where("id", "=", $id)->update($update);
            }
       
        }

        return true;

    }
}
