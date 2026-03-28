<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class WhatsappController extends Controller
{
    
    public function whatsappRecepcion()
    {

        $Meta_Token = "EAAWPCKg1yCsBRHQ7oEuChGfT1YeXB3WkjaWdTVwQjS27ZBv2DcxUhs6ZCzsDdN5yxYFXVG7DTQnbPs2NkSmuVlQZAe8x6ijhp4Ak7LIjwJPYWCbBh15ab0qd7xYpccH4YocRyNZAKCmpX5QZCKB6nF6VlciO1RM4cDSwaktsFqdNwk5cqf346mNQUi8bZAwKtTAycjR8L4vxNduiZBYBi1X40jQPha2MFtGfJCieIzfEMFgLkGr8UDaxWJjJT5bqGRLEuZAeCwDToYcGmZA1x8rnmWQZDZD";

        //LEEMOS LOS DATOS ENVIADOS POR WHATSAPP
        $respuesta = file_get_contents("php://input");
        //echo file_put_contents("text.txt", "Hola");
        
        //SI NO HAY DATOS NOS SALIMOS
        if($respuesta==null)
        {
            exit;
        }

        //CONVERTIMOS EL JSON EN ARRAY DE PHP
        $respuesta = json_decode($respuesta, true);

        Log::info($respuesta);

        //Siempre está presente
        $messaging_product = $respuesta['entry'][0]['changes'][0]['value']['messaging_product'];
        $display_phone_number = $respuesta['entry'][0]['changes'][0]['value']['metadata']['display_phone_number'];
        $phone_number_id = $respuesta['entry'][0]['changes'][0]['value']['metadata']['phone_number_id'];   
        
        //Para los mensajes recibidos        
        //messages
        if( isset($respuesta['entry'][0]['changes'][0]['value']['messages']) )
        {

            $from  = $respuesta['entry'][0]['changes'][0]['value']['messages'][0]['from'];
            $id  = $respuesta['entry'][0]['changes'][0]['value']['messages'][0]['id'];
            $timestamp  = $respuesta['entry'][0]['changes'][0]['value']['messages'][0]['timestamp'];
            //contacts
            $name = $respuesta['entry'][0]['changes'][0]['value']['contacts'][0]['profile']['name'];
            $wa_id = $respuesta['entry'][0]['changes'][0]['value']['contacts'][0]['wa_id'];

            //Type (text, image)
            $type  = $respuesta['entry'][0]['changes'][0]['value']['messages'][0]['type'];

            //Text
            $body = (isset($respuesta['entry'][0]['changes'][0]['value']['messages'][0]['text'])) ? $respuesta['entry'][0]['changes'][0]['value']['messages'][0]['text']['body'] : NULL;

            $mime_type = NULL;

            //Image
            if($type === 'image')
            {
                $mime_type = (isset($respuesta['entry'][0]['changes'][0]['value']['messages'][0]['image'])) ? $respuesta['entry'][0]['changes'][0]['value']['messages'][0]['image']['mime_type'] : NULL;
                $sha256 = (isset($respuesta['entry'][0]['changes'][0]['value']['messages'][0]['image'])) ? $respuesta['entry'][0]['changes'][0]['value']['messages'][0]['image']['sha256'] : NULL;
                $idImage = (isset($respuesta['entry'][0]['changes'][0]['value']['messages'][0]['image'])) ? $respuesta['entry'][0]['changes'][0]['value']['messages'][0]['image']['id'] : NULL;
                $url = (isset($respuesta['entry'][0]['changes'][0]['value']['messages'][0]['image'])) ? $respuesta['entry'][0]['changes'][0]['value']['messages'][0]['image']['url'] : NULL;
                
                $descarga = Http::withToken($Meta_Token)->get($url);

                    if( $descarga->successful() )
                    {
                        $contents = $descarga->body();
                        $filename = 'temporal/' . Str::uuid() . '.jpeg'; // Ajustar extensión según mime type
                        Storage::disk('public')->put($filename, $contents);                     
                    }

            }

            //Image (application/pdf , application/vnd.openxmlformats-officedocument.spreadsheetml.sheet , )
            if($type === 'document')
            {
                $filename = (isset($respuesta['entry'][0]['changes'][0]['value']['messages'][0]['document'])) ? $respuesta['entry'][0]['changes'][0]['value']['messages'][0]['document']['filename'] : NULL;
                $mime_type = (isset($respuesta['entry'][0]['changes'][0]['value']['messages'][0]['document'])) ? $respuesta['entry'][0]['changes'][0]['value']['messages'][0]['document']['mime_type'] : NULL;
                $sha256 = (isset($respuesta['entry'][0]['changes'][0]['value']['messages'][0]['document'])) ? $respuesta['entry'][0]['changes'][0]['value']['messages'][0]['document']['sha256'] : NULL;
                $idImage = (isset($respuesta['entry'][0]['changes'][0]['value']['messages'][0]['document'])) ? $respuesta['entry'][0]['changes'][0]['value']['messages'][0]['document']['id'] : NULL;
                $url = (isset($respuesta['entry'][0]['changes'][0]['value']['messages'][0]['document'])) ? $respuesta['entry'][0]['changes'][0]['value']['messages'][0]['document']['url'] : NULL;
                
                $descarga = Http::withToken($Meta_Token)->get($url);

                    if( $descarga->successful() )
                    {
                        $contents = $descarga->body();
                        $filename = 'temporal/' . $filename; // Ajustar extensión según mime type
                        Storage::disk('public')->put($filename, $contents);                     
                    }

            }

            $mensaje  = "messaging_product: " . $messaging_product . " => display_phone_number: " . $display_phone_number . " => phone_number_id: " . $phone_number_id . "Mime Type: " . $mime_type . PHP_EOL;
            $mensaje .= "De: " . $from . " => Id: " . $id . " => Timestamp: " . $timestamp . " => Type: " . $type . " => Body: " . $body . " => Name: " . $name . " => Wa-Id: " . $wa_id ;
            Log::info("Recepción de mensaje");
            Log::info($mensaje);

        }
     
        //statuses para los estados del mensaje
        if( isset($respuesta['entry'][0]['changes'][0]['value']['statuses']) )
        {

            $id  = $respuesta['entry'][0]['changes'][0]['value']['statuses'][0]['id'];
            $status  = $respuesta['entry'][0]['changes'][0]['value']['statuses'][0]['status'];//sent, delivered, read
            $timestamp  = $respuesta['entry'][0]['changes'][0]['value']['statuses'][0]['timestamp'];
            $recipient_id  = $respuesta['entry'][0]['changes'][0]['value']['statuses'][0]['recipient_id'];

            $pricingBillable  = $respuesta['entry'][0]['changes'][0]['value']['statuses'][0]['pricing']['billable'];
            $pricingModel  = $respuesta['entry'][0]['changes'][0]['value']['statuses'][0]['pricing']['pricing_model'];
            $pricingCategory  = $respuesta['entry'][0]['changes'][0]['value']['statuses'][0]['pricing']['category'];
            $pricingType  = $respuesta['entry'][0]['changes'][0]['value']['statuses'][0]['pricing']['type'];                

            $estado  = "messaging_product: " . $messaging_product . " => display_phone_number: " . $display_phone_number . " => phone_number_id: " . $phone_number_id . PHP_EOL;
            $estado .= "Id: " . $id . " => Status: " . $status . " => Timestamp: " . $timestamp . " => Recipient Id: " . $recipient_id . " => Pricing Billable: " . $pricingBillable . " => Pricing Model: " . $pricingModel . " => Pricing Category: " . $pricingCategory . " => Pricing Type: " . $pricingType ;            
            Log::info("Seguimiento de estados");
            Log::info($estado);

        }
        
    }

    public function whatsappVerificacion()
    {
        //TOQUEN QUE QUERRAMOS PONER 
        $token = 'LNLFAFNQWPQWOJQPWNLLKANLSDF';
        //RETO QUE RECIBIREMOS DE FACEBOOK
        $hub_challenge = isset($_GET['hub_challenge']) ? $_GET['hub_challenge'] : '';
        //TOQUEN DE VERIFICACION QUE RECIBIREMOS DE FACEBOOK
        $hub_verify_token = isset($_GET['hub_verify_token']) ? $_GET['hub_verify_token'] : '';
        //SI EL TOKEN QUE GENERAMOS ES EL MISMO QUE NOS ENVIA FACEBOOK RETORNAMOS EL RETO PARA VALIDAR QUE SOMOS NOSOTROS
        if ($token === $hub_verify_token) {
            echo $hub_challenge;
        exit;
        }
    }

}
