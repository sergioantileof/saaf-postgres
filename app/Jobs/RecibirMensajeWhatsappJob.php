<?php

namespace App\Jobs;

use App\Events\Requerimiento\NuevoRequerimientoEvent;
use App\Models\Cobro;
use App\Models\Email;
use App\Models\EmailArchivo;
use App\Models\EmailMail;
use App\Models\ProcesoUser;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class RecibirMensajeWhatsappJob implements ShouldQueue
{
    use Queueable;

    public array $respuesta;
    public string|null $Meta_Token;
    public int $bandejaId;
    public int $cobroId;
    public int $empresaId;
    public array $extensiones;
    public int $default_user_id;

    public function __construct(array $respuesta, string|null $Meta_Token, int $bandejaId, int $cobroId, int $empresaId, array $extensiones)
    {

        $this->respuesta = $respuesta;
        $this->Meta_Token = $Meta_Token;
        $this->bandejaId = $bandejaId;
        $this->cobroId = $cobroId;
        $this->empresaId = $empresaId;
        $this->extensiones = $extensiones;

    }

    public function handle(): void
    {

        $nomina = Cobro::find($this->cobroId);
        $this->default_user_id = $nomina->user_id;
        $empresa_id = $nomina->empresa_id;

        $matrizUsers = [];
        $procesoUsers = ProcesoUser::where("proceso_id", "=", 1)->where("email_bandeja_id", "=", $this->bandejaId)->where("estado_id", "=", 1)->get();
        $totalUsers = $procesoUsers->count();

        if($totalUsers > 0)
        {
            foreach($procesoUsers as $procesoUser)
            {
                array_push($matrizUsers, $procesoUser->user_id);
            }
        }else{
            array_push($matrizUsers, $this->default_user_id);
        }

        $mime_type = NULL;
        // $messaging_product = $respuesta['entry'][0]['changes'][0]['value']['messaging_product'];
        // $display_phone_number = $respuesta['entry'][0]['changes'][0]['value']['metadata']['display_phone_number'];
        $phone_number_id = $this->respuesta['entry'][0]['changes'][0]['value']['metadata']['phone_number_id'];
 
        $from  = $this->respuesta['entry'][0]['changes'][0]['value']['messages'][0]['from'];
        $id  = $this->respuesta['entry'][0]['changes'][0]['value']['messages'][0]['id'];
        $timestamp  = $this->respuesta['entry'][0]['changes'][0]['value']['messages'][0]['timestamp'];
        $fecha = date('Y-m-d H:i:s', $timestamp);
        
        //contacts
        $name = $this->respuesta['entry'][0]['changes'][0]['value']['contacts'][0]['profile']['name'];
        $wa_id = $this->respuesta['entry'][0]['changes'][0]['value']['contacts'][0]['wa_id'];

        //Type (text, image)
        $type  = $this->respuesta['entry'][0]['changes'][0]['value']['messages'][0]['type'];

        //Text
        $body = (isset($this->respuesta['entry'][0]['changes'][0]['value']['messages'][0]['text'])) ? $this->respuesta['entry'][0]['changes'][0]['value']['messages'][0]['text']['body'] : NULL;


        $email = $wa_id;
        $mensajeId = $id;
        $asunto = "Mensaje de WhatsApp de " . $name;
        $cuerpo = $body;
        $fecha = $fecha;
        $uid = 0;
        $size = 0;
        $leido = 0;
        $empresaId = $this->empresaId;
        $cobroId = $this->cobroId;
        $userId = ($totalUsers > 0) ? $matrizUsers[random_int(0, ($totalUsers-1))] : $this->default_user_id;
        $Msgn = NULL;
        $estadoId = 4;
        $solicitudes = 1;
        $links = '0';
        $tipo = 'whatsapp';
        $origen = 'whatsapp';

        $idEmail = Email::createEmailHeader($email, $this->bandejaId, $mensajeId, $asunto, $cuerpo, $fecha, $uid, $size, $leido, $empresaId, $cobroId, $userId, $Msgn, $estadoId, $solicitudes, $links, $tipo, $origen);
      

        $tipo = 'from';
        $nombre = $name;
        $usuario = $wa_id;
        $host = $name;
        $mail = $wa_id;
        EmailMail::createEmailMail($tipo, $uid, $mensajeId, $nombre, $usuario, $host, $mail, $idEmail, $empresaId, $cobroId);

        $tipo = 'to';
        $nombre = $phone_number_id;
        $usuario = $phone_number_id;
        $host = $phone_number_id;
        $mail = $phone_number_id;
        EmailMail::createEmailMail($tipo, $uid, $mensajeId, $nombre, $usuario, $host, $mail, $idEmail, $empresaId, $cobroId);


        //Image
        if($type === 'image')
        {
            $mime_type = (isset($respuesta['entry'][0]['changes'][0]['value']['messages'][0]['image'])) ? $respuesta['entry'][0]['changes'][0]['value']['messages'][0]['image']['mime_type'] : NULL;
            $sha256 = (isset($respuesta['entry'][0]['changes'][0]['value']['messages'][0]['image'])) ? $respuesta['entry'][0]['changes'][0]['value']['messages'][0]['image']['sha256'] : NULL;
            $idImage = (isset($respuesta['entry'][0]['changes'][0]['value']['messages'][0]['image'])) ? $respuesta['entry'][0]['changes'][0]['value']['messages'][0]['image']['id'] : NULL;
            $url = (isset($respuesta['entry'][0]['changes'][0]['value']['messages'][0]['image'])) ? $respuesta['entry'][0]['changes'][0]['value']['messages'][0]['image']['url'] : NULL;
            
            $descarga = Http::withToken($this->Meta_Token)->get($url);

            $descarga = Http::withToken($this->Meta_Token)->get($url);

            if( $descarga->successful() )
            {
                $contents = $descarga->body();
                $filenameextension = $this->extensiones[$mime_type];
                $filenameName = Str::uuid() . '.' . $filenameextension;
                $filename = 'temporal/' . $filenameName; // Ajustar extensión según mime type
                Storage::disk('public')->put($filename, $contents);                     

                $uid = 0;
                $mensajeId = $id;
                $ruta = $filename;
                $nombre = $filenameName;
                $extension = $filenameextension;
                $type = $mime_type;
                $size = 0;
                $emailId = $idEmail;
                $empresaId = $empresa_id;
                $cobroId = $this->cobroId;
                $origen = 'whatsapp';
                $enviar = '0';
                $enviado = '0';

                EmailArchivo::createEmailArchivo($uid, $mensajeId, $ruta, $nombre, $extension, $type, $size, $emailId, $empresaId, $cobroId, $origen, $enviar, $enviado);
            }

        }

        //Image (application/pdf , application/vnd.openxmlformats-officedocument.spreadsheetml.sheet , )
        if($type === 'document')
        {
            $filename = (isset($this->respuesta['entry'][0]['changes'][0]['value']['messages'][0]['document'])) ? $this->respuesta['entry'][0]['changes'][0]['value']['messages'][0]['document']['filename'] : NULL;
            $mime_type = (isset($this->respuesta['entry'][0]['changes'][0]['value']['messages'][0]['document'])) ? $this->respuesta['entry'][0]['changes'][0]['value']['messages'][0]['document']['mime_type'] : NULL;
            $sha256 = (isset($this->respuesta['entry'][0]['changes'][0]['value']['messages'][0]['document'])) ? $this->respuesta['entry'][0]['changes'][0]['value']['messages'][0]['document']['sha256'] : NULL;
            $idImage = (isset($this->respuesta['entry'][0]['changes'][0]['value']['messages'][0]['document'])) ? $this->respuesta['entry'][0]['changes'][0]['value']['messages'][0]['document']['id'] : NULL;
            $url = (isset($this->respuesta['entry'][0]['changes'][0]['value']['messages'][0]['document'])) ? $this->respuesta['entry'][0]['changes'][0]['value']['messages'][0]['document']['url'] : NULL;
            
            $descarga = Http::withToken($this->Meta_Token)->get($url);

                if( $descarga->successful() )
                {
                    $contents = $descarga->body();
                    $filenameextension = $this->extensiones[$mime_type];
                    $filenameName = $filename;
                    $filename = 'temporal/' . $filenameName; // Ajustar extensión según mime type
                    Storage::disk('public')->put($filename, $contents);                     
                }

            $uid = 0;
            $mensajeId = $id;
            $ruta = $filename;
            $nombre = $filenameName;
            $extension = $filenameextension;
            $type = $mime_type;
            $size = 0;
            $emailId = $idEmail;
            $empresaId = $empresa_id;
            $cobroId = $this->cobroId;
            $origen = 'whatsapp';
            $enviar = '0';
            $enviado = '0';

            EmailArchivo::createEmailArchivo($uid, $mensajeId, $ruta, $nombre, $extension, $type, $size, $emailId, $empresaId, $cobroId, $origen, $enviar, $enviado);

        }

        NuevoRequerimientoEvent::dispatch();
                
    }
}
