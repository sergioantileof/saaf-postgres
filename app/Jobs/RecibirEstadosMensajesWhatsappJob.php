<?php

namespace App\Jobs;

use App\Models\EnvioEmail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class RecibirEstadosMensajesWhatsappJob implements ShouldQueue
{
    use Queueable;

    public array $respuesta;

    public function __construct(array $respuesta)
    {
        $this->respuesta = $respuesta;
    }

    public function handle(): void
    {

        $matrizEstados = [
            "sent" => "enviado",
            "delivered" => "entregado",
            "read" => "leído",
            "failed" => "fallido"
        ];
        // sent, delivered, read, failed

        $messaging_product = $this->respuesta['entry'][0]['changes'][0]['value']['messaging_product'];
        $display_phone_number = $this->respuesta['entry'][0]['changes'][0]['value']['metadata']['display_phone_number'];
        $phone_number_id = $this->respuesta['entry'][0]['changes'][0]['value']['metadata']['phone_number_id'];   

        $id  = $this->respuesta['entry'][0]['changes'][0]['value']['statuses'][0]['id'];
        $status  = $this->respuesta['entry'][0]['changes'][0]['value']['statuses'][0]['status'];//sent, delivered, read
        $timestamp  = $this->respuesta['entry'][0]['changes'][0]['value']['statuses'][0]['timestamp'];
        $recipient_id  = $this->respuesta['entry'][0]['changes'][0]['value']['statuses'][0]['recipient_id'];

        if( isset($this->respuesta['entry'][0]['changes'][0]['value']['statuses'][0]['pricing']) )
        {
            $pricingBillable  = $this->respuesta['entry'][0]['changes'][0]['value']['statuses'][0]['pricing']['billable'];
            $pricingModel  = $this->respuesta['entry'][0]['changes'][0]['value']['statuses'][0]['pricing']['pricing_model'];
            $pricingCategory  = $this->respuesta['entry'][0]['changes'][0]['value']['statuses'][0]['pricing']['category'];
            $pricingType  = $this->respuesta['entry'][0]['changes'][0]['value']['statuses'][0]['pricing']['type'];

        }else{
        
            $pricingBillable  = NULL;
            $pricingModel  = NULL;
            $pricingCategory  = NULL;
            $pricingType  = NULL;
        
        }

        $envioEmail = EnvioEmail::where("mensaje_id", "=", $id)->first();

        if( $envioEmail)
        {
            $emailId = $envioEmail->id;
            
            if($status !== "read")
            {
            
                EnvioEmail::where("id", "=", $emailId)->update(["evento" => $matrizEstados[$status], "evento_fecha" => date("Y-m-d H:i:s", $timestamp)]);                
            
            }elseif($status === "read")
            {
            
                EnvioEmail::where("id", "=", $emailId)->update(["evento_2" => $matrizEstados[$status], "evento_2_fecha" => date("Y-m-d H:i:s", $timestamp)]);
            
            }
        }
    }
}
