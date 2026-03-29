<?php

namespace App\Class;

use Exception;
use App\Models\Boveda;
use App\Models\ConfiguracionesGlobal;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ComunicacionWSP 
{
    public $cliente;
    public $app;

    protected $drivers = ['brevo', 'sentraland', 'meta']; 
    protected $driver; 
    
    //META
    
    protected $Meta_Identificador;
    protected $Meta_Url;
    protected $Meta_Token;

    public $numeroReceptor;
    public $numeroEnvio;
    public $mensaje;
    public $tag;

    public $codigoHttp;
    public $mensajeProducto;
    public $contactoInput;
    public $contactoWaId;
    public $mensajeId;
    public $mensajeEstado;
    public $matrizRespuesta;

    public $errorMensaje;
    public $errorTipo;
    public $errorCodigo;
    public $errorSubcodigo;
    public $errorTrazaId;

    public $codigoRespuesta;

    public $templateOrigen;
    public $template;

    public function __construct(string $driver)
    {

        $this->cliente = env('APP_CLIENTE');
        $this->app = env('APP_ENV');//local, produccion
        $this->driver = $driver;

        if(in_array($driver, $this->drivers)){


            $idBovedaWspMeta = ConfiguracionesGlobal::getConfiguracionAtributo("idBovedaWspMeta");

            if(empty($idBovedaWspMeta))
            {
                Log::error("ID Boveda ComunicacionWSP Sentraland no esta definido, debe ser configurado en configuraciones");
                return false;
            }

            $boveda = Boveda::getBovedaById($idBovedaWspMeta);

            if(empty($boveda))
            {
                Log::error("ID Boveda ComunicacionWSP Sentraland $idBovedaWspMeta no existe en la tabla bovedas");            
                return false;
            }

            $url_externa = $boveda["url_externa"];
            $cliente_key = $boveda["cliente_key"];
            $secret_key = $boveda["secret_key"];

            $this->Meta_Identificador = $cliente_key;
            $this->Meta_Url = $url_externa;
            $this->Meta_Token = $secret_key;

        }else{

            throw new Exception("El Driver $driver no es válido.");
        }
    }

    public function setSender(string $numeroEnvio)
    {
        $this->numeroEnvio = $numeroEnvio;
        return $this;
    }

    public function setReceptor(string $numeroReceptor)
    {
        $this->numeroReceptor = $numeroReceptor;
        return $this;
    }

    public function template(string|array $template)
    {
        $this->template = $template;
        return $this;
    }

    public function templateOrigen(string $templateOrigen)
    {
        $this->templateOrigen = $templateOrigen;
        return $this;
    }

    public function setMensajeTexto($mensajeIn)
    {
        $this->mensaje = $mensajeIn;
        return $this;
    }
    
    public function getMensajeId()
    {
        if( !empty($this->mensajeId) ){

            return $this->mensajeId;
        
        }else{

            return $this->mensajeId;

        }

    }

    public function getCodigoRespuesta()
    {
        return $this->codigoRespuesta;
    }    

    public function getTemplate()
    {

        if( $this->templateOrigen === 'texto' )
        {
            $mensaje = [
                'messaging_product' => 'whatsapp',
                'recipient_type' => 'individual',
                'to' => $this->numeroReceptor,
                'type' => 'text',
                'text' => ['preview_url' => false, 'body' => $this->template]
            ];

        }elseif( $this->templateOrigen === 'template')
        {
            $mensaje = [
                'messaging_product' => 'whatsapp',
                'to' => $this->numeroReceptor,
                'type' => 'template',
                'template' => ['name' => $this->template, 'language' => ['code' => 'en_US']]
            ];

        }elseif( $this->templateOrigen === 'payload')
        {

            $mensaje = $this->template;
        
        }

        return $mensaje;

    }

    public function enviarWSP()
    {

        if($this->driver == 'meta')
        {

            try{
                $response = Http::withToken($this->Meta_Token)->post($this->Meta_Url, $this->getTemplate());
                $respuesta = $response->json();    

                if( isset($respuesta["messages"]) )
                {

                    $this->codigoRespuesta = 1;
                    $this->mensajeProducto = $respuesta['messaging_product'];
                    $this->contactoInput = $respuesta['contacts'][0]['input'];
                    $this->contactoWaId = $respuesta['contacts'][0]['wa_id'];
                    $this->mensajeId = $respuesta['messages'][0]['id'];
                    $this->mensajeEstado = (isset($respuesta['messages'][0]['message_status'])) ? $respuesta['messages'][0]['message_status'] : NULL;

                }elseif( isset($respuesta["error"]) )
                {
                    $this->codigoRespuesta = 0;
                    $this->errorMensaje = $respuesta['error']['message'];
                    $this->errorTipo = $respuesta['error']['type'];
                    $this->errorCodigo = $respuesta['error']['code'];
                    $this->errorSubcodigo = isset($respuesta['error']['error_subcode']) ? $respuesta['error']['error_subcode'] : NULL;
                    $this->errorTrazaId = $respuesta['error']['fbtrace_id'];

                }
            }catch(Exception $e)
            {
                Log::info($e);
            }
        }
    }

}