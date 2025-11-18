<?php

namespace App\Console\Commands\Emails;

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

        $Url = 'https://api.brevo.com/v3/smtp/statistics/events?limit=5000&startDate='.$startDate.'&endDate='.$endDate.'&offset=0&sort=desc';
        
        $response = $client->request('GET', $Url, 
            [
            'headers' => [
                'accept' => 'application/json',
                'api-key' => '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',
            ],
        ]);

        $eventos = json_decode($response->getBody());

        $matrizEmails = [];
        $matrizMensajesIds = [];

        foreach ($eventos->events as $key => $evento)
        {
            $email = $evento->email;//: "cgutierrez@corp-lareina.cl"
            $date = $evento->date;//: "2025-06-06T19:22:57.232+02:00"
            $subject = $evento->subject;//: "Nómina MetLife Seguro Póliza 130000440 Periodo 2025-06-01"
            $messageId = $evento->messageId;//: "<202506052133.15408574943@smtp-relay.mailin.fr>"
            $event = $evento->event;//: "opened"
            $tag = $evento->tag;//: "WSM"
            $ip = $evento->ip;//: "66.249.83.100"
            $from = $evento->from;//: "metlifewsm@k-leu.cl"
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

                    if($Estado == 'rebote duro')
                    {
                        $contactosEmails = Contacto::where("contactos.email", "=", $email)->where("contactos.estado_id", "=", "1")->get();

                        if(!empty($contactosEmails))
                        {
                            foreach($contactosEmails as $contactoEmail)
                            {
                                $idContacto = $contactoEmail->id;
                                $observacion = date("Y-m-d") . ": cambio automático a bloqueado por rebote duro";

                                Contacto::where("contactos.id", "=", $idContacto)->update([
                                    "estado_id" => 3,
                                    "observacion" => $observacion,
                                    "estado_id" => NOW()
                                ]);
                            }
                        }
                    }
            }            
        }
        
        $key++;

        /*
        $EnviosEmails = EnvioEmail::whereIn('envio_emails.mensaje_id', $matrizMensajesIds)->where('envio_emails.evento', '=', 'enviado')->get();

        foreach($EnviosEmails as $i => $EnvioEmail)
        {

            $id = $EnvioEmail->id;
            $messageId = $EnvioEmail->mensaje_id;
            $Date = $matrizEmails[$messageId]['date'];
            $Evento = $matrizEmails[$messageId]['event'];
            $Tag = $matrizEmails[$messageId]['tag'];
            $Ip = $matrizEmails[$messageId]['ip'];
            $From = $matrizEmails[$messageId]['from'];
            $Estado = $Estados[$Evento];

            if(in_array($Estado, $CicloEntrega))
            {
            
                EnvioEmail::where('id', '=', $id)->update(['evento' => $Estado, 'evento_fecha' => $Date]);
            
            }
        }

        $EnviosEmails = EnvioEmail::whereIn('envio_emails.mensaje_id', $matrizMensajesIds)->where('envio_emails.evento_2', '=', 'no leído')->get();

        foreach($EnviosEmails as $i => $EnvioEmail)
        {

            $id = $EnvioEmail->id;
            $messageId = $EnvioEmail->mensaje_id;
            $Date = $matrizEmails[$messageId]['date'];
            $Evento = $matrizEmails[$messageId]['event'];
            $Tag = $matrizEmails[$messageId]['tag'];
            $Ip = $matrizEmails[$messageId]['ip'];
            $From = $matrizEmails[$messageId]['from'];
            $Estado = $Estados[$Evento];

            if(in_array($Estado, $CicloLectura))
            {
            
                EnvioEmail::where('id', '=', $id)->update(['evento_2' => $Estado, 'evento_2_fecha' => $Date]);
            
            }

        }
        */

    }
}
