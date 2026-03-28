<?php

namespace App\Console\Commands\Emails;

use App\Models\Boveda;
use App\Models\Configuracion;
use App\Models\ConfiguracionesGlobal;
use App\Models\Contacto;
use App\Models\EnvioEmail;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class BrevoActualizaEventosCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:brevo-actualiza-eventos-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Proceso para actualizar el estado de los envíos de emails';

    /**
     * Execute the console command.
     */
    public function handle()
    {

        $arrayEstadosCierre = Configuracion::getConfiguracionAtributo(1, [10], "estadosRebotes");

        $idBovedaReporteBrevo = ConfiguracionesGlobal::getConfiguracionAtributo("idBovedaReporteBrevo");
                
        if(empty($idBovedaReporteBrevo))
        {
            Log::error("ID Boveda BrevoActualizaEventos no esta definido, debe ser configurado en configuraciones");
            return false;
        }

        $boveda = Boveda::getBovedaById($idBovedaReporteBrevo);

        if(empty($boveda))
        {
            Log::error("ID Boveda BrevoActualizaEventos $idBovedaReporteBrevo no existe en la tabla bovedas");            
            return false;
        }

        $secret_key = $boveda["secret_key"];
        $url_externa = $boveda["url_externa"];

        $Estados = [
            'opened' => 'abierto',
            'unique_opened' => 'abierto',
            'clicks' => 'click',
            'requests' => 'enviado',
            'loadedByProxy' => 'enviado',
            'delivered' => 'entregado',
            'softBounces' => 'rebote suave', 
            'hardBounces' => 'rebote duro',
            'deferred' => 'diferido',
            'unsubscribed' => 'desuscrito',
            'blocked' => 'bloqueado'
        ];

        $CicloEntrega = ['entregado', 'rebote duro', 'rebote suave', 'diferido', 'desuscrito','bloqueado'];
        $CicloLectura = ['abierto'];

        $client = new \GuzzleHttp\Client();

        $startDate = \Carbon\Carbon::parse(\Carbon\Carbon::now()->subDays(30))->format('Y-m-d');
        $endDate = \Carbon\Carbon::parse(\Carbon\Carbon::now())->format('Y-m-d');

        $Url = $url_externa . '?limit=5000&startDate='.$startDate.'&endDate='.$endDate.'&offset=0&sort=desc';
        
        $response = $client->request('GET', $Url, 
            [
            'headers' => [
                'accept' => 'application/json',
                'api-key' => $secret_key,
            ],
        ]);

        $eventos = json_decode($response->getBody());

        $matrizEmails = [];
        $matrizMensajesIds = [];

        foreach ($eventos->events as $key => $evento)
        {
            $from = $evento->from;//: "metlifewsm@k-leu.cl"
            
            $email = $evento->email;//: "cgutierrez@corp-lareina.cl"
            $date = $evento->date;//: "2025-06-06T19:22:57.232+02:00"
            $subject = $evento->subject;//: "Nómina MetLife Seguro Póliza 130000440 Periodo 2025-06-01"
            $messageId = $evento->messageId;//: "<202506052133.15408574943@smtp-relay.mailin.fr>"
            $event = $evento->event;//: "opened"
            $tag = (isset($evento->tag)) ? $evento->tag : NULL;//: "WSM"
            $ip = (isset($evento->ip)) ? $evento->ip : NULL;//: "66.249.83.100"
            $matrizMensajesIds[] = $messageId;
            $matrizEmails[$messageId]['date'] = \Carbon\Carbon::parse($date)->format('Y-m-d H:i:s');
            $matrizEmails[$messageId]['event'] = $event;
            $matrizEmails[$messageId]['tag'] = $tag;
            $matrizEmails[$messageId]['ip'] = $ip;
            $matrizEmails[$messageId]['from'] = $from;
            $Estado = $Estados[$event];
            $Date = \Carbon\Carbon::parse($date)->format('Y-m-d H:i:s');

            $EnvioEmail = EnvioEmail::where('envio_emails.mensaje_id', '=', $messageId)->first();
            
            if(!empty($EnvioEmail))
            {

                $id = $EnvioEmail->id;

                if(in_array($Estado, $CicloEntrega))
                {
                
                    EnvioEmail::where('id', '=', $id)->update(['evento' => $Estado, 'evento_fecha' => $Date]);
                
                }elseif(in_array($Estado, $CicloLectura))
                {
                
                    EnvioEmail::where('id', '=', $id)->update(['evento_2' => $Estado, 'evento_2_fecha' => $Date]);
                
                }


                if( is_array($arrayEstadosCierre) && !empty($arrayEstadosCierre) )
                {
                    if(in_array($Estado, $arrayEstadosCierre))
                    {
                        $valor = $email;
                        $estadoId = 3;//Bloaqueado
                        $observacion = date("Y-m-d") . " cambio automático por $Estado";
                        Contacto::updateContactoEmail($valor, $estadoId, $observacion);
                    }            
                }

            }            
        }
   }
}
