<?php

namespace App\Jobs;

use App\Models\Configuracion;
use App\Models\Contacto;
use App\Models\EnvioEmail;
use App\Models\EnvioEmailSeguimiento;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class RespuestaEmailBrevoJob implements ShouldQueue
{
    use Queueable;

    public $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function handle(): void
    {

        $Estados = [
            'opened' => 'leído',
            'unique_opened' => 'leído',
            'clicks' => 'click',
            'requests' => 'enviado',
            'request' => 'enviado',
            'loadedByProxy' => 'enviado',
            'delivered' => 'entregado',
            'softBounces' => 'rebote suave',
            'soft_bounce' => 'rebote suave', 
            'hardBounces' => 'rebote duro',
            'hard_bounce' => 'rebote duro',
            'deferred' => 'diferido',
            'unsubscribed' => 'desuscrito',
            'blocked' => 'bloqueado',
            'click' => 'click'
        ];

        $arrayEstadosCierre = Configuracion::getConfiguracionAtributo(1, [10], "estadosRebotes");

        $id = $this->request['id'];
        $email = $this->request['email'];
        $message_id = $this->request['message-id'];
        $date = $this->request['date'];
        $tags = (isset($this->request['tags'])) ? $this->request['tags'] : [];
        $event = (isset($this->request['event'])) ? $this->request['event'] : NULL;
        $subject = (isset($this->request['subject'])) ? $this->request['subject'] : NULL;
        $sending_ip = (isset($this->request['sending_ip'])) ? $this->request['sending_ip'] : NULL;
        $ts = (isset($this->request['ts'])) ? $this->request['ts'] : NULL;
        $ts_epoch = (isset($this->request['ts_epoch'])) ? $this->request['ts_epoch'] : NULL;
        $ts_event = (isset($this->request['ts_event'])) ? $this->request['ts_event'] : NULL;
        $link = (isset($this->request['link'])) ? $this->request['link'] : NULL;
        $reason = (isset($this->request['reason'])) ? $this->request['reason'] : NULL;
        $sender_email = (isset($this->request['sender_email'])) ? $this->request['sender_email'] : NULL;
        $user_agent = (isset($this->request['user_agent'])) ? $this->request['user_agent'] : NULL;
        $device_used = (isset($this->request['device_used'])) ? $this->request['device_used'] : NULL;
        $mirror_link = (isset($this->request['mirror_link'])) ? $this->request['mirror_link'] : NULL;
        $string = $message_id.';'.$email.';'.$date.';'.json_encode($tags).';'.$event.';'.$subject.';'.$ts.';'.$ts_epoch.';'.$ts_event.';'.$sender_email.';'.$user_agent.';'.$device_used;

        $Estado = $Estados[$event];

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

        $envioEmail = EnvioEmail::where("mensaje_id", "=", $message_id)->first();
        $update = [];

        if(!empty($envioEmail))
        {

            if( (($Estado == "entregado") || ($Estado == "diferido") || ($Estado == "bloqueado") || ($Estado == "desuscrito")  || ($Estado == "rebote suave") || ($Estado == "rebote duro")) )
            {

                $update['evento'] = $Estado;
                $update['evento_fecha'] = $date;

            }elseif( ($Estado == "leído") )
            {

                $update['evento_2'] = $Estado;
                $update['evento_2_fecha'] = $date;
                
            }

            if( ($Estado == "rebote suave") || ($Estado == "rebote duro") )
            {
                
                $nominaId = $envioEmail->cobro_id;
                $clienteEmail = $envioEmail->email;
                $rutCliente = $envioEmail->rut;
                $estadoEmail = $Estado;
                $userEmailId = $envioEmail->user_id;
                ReboteEmailCrearContactabilidadComunicacion::dispatch($nominaId, $clienteEmail, $rutCliente, $estadoEmail, $userEmailId);
            
            }

            if( !empty($update) )
            {
                EnvioEmail::where("id", "=", $envioEmail->id)->update($update);
            }

            EnvioEmailSeguimiento::insert([
                'envio_email_id' => $envioEmail->id,
                'email' => $email,
                'mensaje_id' => $message_id,
                'evento' => $Estado,
                'ide' => $id,
                'fecha' => $date,
                'ts' => $ts,
                'ts_evento' => $ts_event,
                'ts_epoch' => $ts_epoch,
                'asunto' => $subject,
                'tag' => json_encode($tags),
                'tags' => json_encode($tags),
                'link' => $mirror_link,
                'ip_envio' => $sending_ip,
                'ip' => $sending_ip,
                'navegador' => $user_agent,
                'dispositivo' => $device_used,
                'cobro_id' => $envioEmail->cobro_id,
                'subnomina_id' => NULL,
                'created_at' => NOW(),
                'updated_at' => NOW()
            ]);
        }

        Log::build(['driver' => 'single', 'path' => storage_path('logs/brevo.log')])->info($string);
                       
    }
}
