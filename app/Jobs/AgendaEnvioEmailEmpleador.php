<?php

namespace App\Jobs;

use App\Class\BrevoComunicacion;
use App\Mail\EnvioEmpleadorMailable;
use App\Models\EnvioEmail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AgendaEnvioEmailEmpleador implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public $asunto;
    public $poliza;
    public $periodo;
    public $archivos = [];
    public $titulos = [];
    public $id_envio;
    public $email;
    public $matrizConfirg;

    public function __construct($poliza, $periodo, $archivos, $titulos, $id_envio, $email, $matrizConfirg)
    {

        $this->poliza = $poliza;
        $this->periodo = $periodo;
        $this->archivos = $archivos;
        $this->titulos = $titulos;
        $this->id_envio = $id_envio;
        $this->email = $email;
        $this->matrizConfirg = $matrizConfirg;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {

        $emailProceso = new BrevoComunicacion();
        
        //$emailProceso->setSender('metlifewsm@k-leu.cl', 'Metlife WSM');
        $emailProceso->setSender($this->matrizConfirg['senderEmail'], $this->matrizConfirg['senderName']);

        //$emailProceso->setReplyTo('cobranzas_wsm@metlife.cl', 'Cobranzas WSM');
        $emailProceso->setReplyTo($this->matrizConfirg['replyToEmail'], $this->matrizConfirg['replyToName']);

        //$emailProceso->setTemplateHTML(4);
        $emailProceso->setTemplateHTML($this->matrizConfirg['templateHTML']);

        $emailProceso->setContenidoVariable(['{Email}', '{Poliza}', '{Periodo}']);
        $emailProceso->setContenidoValores([$this->email, $this->poliza, $this->periodo]);
        
        //$emailProceso->setTags(['WSM', 'Planilla']);
        $emailProceso->setTags($this->matrizConfirg['tags']);
        
        //$emailProceso->setAsunto('Nómina MetLife Seguro Póliza ' . $this->poliza . ' periodo ' . $this->periodo);
        $emailProceso->setAsunto(str_replace(['{poliza}', '{periodo}'], [$this->poliza, $this->periodo], $this->matrizConfirg['asunto']));

        foreach($this->archivos as $key => $archivo) {
            $emailProceso->setAdjuntos($archivo, $this->titulos[$key]);
        }
        $emailProceso->setTo($this->email);
        $emailProceso->enviarEmailBrevo();

        $mensaje_id = $emailProceso->getMensajeId();
        $largo = strlen($mensaje_id);
        
        if($largo <= 50){

            EnvioEmail::where('id', $this->id_envio)->update(['mensaje_id' => $mensaje_id]);
        
        }elseif($largo > 50){
        
            EnvioEmail::where('id', $this->id_envio)->update(['estado_id' => 17]);//17 fallido
        
        }

    }
}
