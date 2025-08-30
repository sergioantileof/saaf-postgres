<?php

namespace App\Class;

use Exception;

class ComunicacionWSP 
{
    private $cliente;
    private $app;

    protected $drivers = ['brevo', 'sentraland', 'meta']; 
    protected $driver; 
    
    //META
    
    protected $Meta_Identificador = "718158731387732";
    protected $Meta_Url = "https://graph.facebook.com/v22.0/718158731387732/messages";
    protected $Meta_Token = "EAAJ1Rmyd6dYBPF9ZBBazZAc4nO6QOqOxN5BUqLZBrGR7ZAxmWLGHoRhCRO9P8SIQQbuIbOi0pd4X1zvKuqVdoAl6RPfNGohyJ174ClCh1mgd0owa0xLxEVVTdPetnF8YQl4cs5ggqyxAc2ch7Wxu6VxZBpxqXupAzzXwOTpsvOh3V8GK45DwFDdTcPgRyhLWtIvS7xyzqKMYscynBUazeg5MgQquBDE9qlnmD7xWI1AZDZD";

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

    public function __construct(string $driver)
    {
        if(in_array($driver, $this->drivers)){

            $this->cliente = env('APP_CLIENTE');
            $this->app = env('APP_ENV');//local, produccion
            $this->driver = $driver;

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

    public function setMensajeTexto($mensajeIn)
    {
        $this->mensaje = $mensajeIn;
        return $this;
    }
    
    public function getMensajeId()
    {
        if($this->codigoHttp === 200){

            return $this->mensajeId;
        
        }else{

            return $this->mensajeId;

        }

    }

    public function getTemplate()
    {

        $mensaje = 
        [
            'messaging_product' => 'whatsapp',
            'to' => $this->numeroReceptor,
            'type' => 'template',
            'template' => [
                'name' => 'hello_world',
                'language' => [
                    'code' => 'en_US'
                ]
            ]
        ];
        /*
        $mensaje = 
            [
                'messaging_product' => 'whatsapp',
                'to' => $this->numeroReceptor,
                'type' => 'template',
                'template' => [
                    'name' => 'otp_codigo',//otp_codigo
                    'language' => [
                        'code' => 'es'
                    ],
                    "components" => [
                        "body" => [
                            "type" => "body",
                            "parameters" => [
                                    [
                                        "type" => "text",
                                        "text" => "12122"
                                    ]
                                ]
                            ]
                        ]
                    
                ]   
            ];
        */
        return $this->mensaje = $mensaje;

    }

    public function enviarWSP()
    {

        if($this->driver === 'meta')
        {

            $payload = json_encode($this->getTemplate());
            $ch = curl_init($this->Meta_Url);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json', 'Authorization: Bearer ' . $this->Meta_Token));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $result = json_decode(curl_exec($ch), true);
            curl_close($ch);

            $this->codigoHttp = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            
            if($this->codigoHttp == 200)
            {

                $this->mensajeProducto = $result['messaging_product'];
                $this->contactoInput = $result['contacts'][0]['input'];
                $this->contactoWaId = $result['contacts'][0]['wa_id'];
                $this->mensajeId = $result['messages'][0]['id'];
                $this->mensajeEstado = $result['messages'][0]['message_status'];
            
            }else
            {
                $this->errorMensaje = $result['error']['message'];
                $this->errorTipo = $result['error']['type'];
                $this->errorCodigo = $result['error']['code'];
                $this->errorSubcodigo = isset($result['error']['error_subcode']) ? $result['error']['error_subcode'] : NULL;
                $this->errorTrazaId = $result['error']['fbtrace_id'];
            }

        }
    }

}