<?php

namespace App\Class;

use App\Models\Boveda;
use App\Models\ConfiguracionesGlobal;
use Exception;
use Illuminate\Support\Facades\Log;

class ComunicacionSMS 
{
    private $cliente;
    private $app;

    protected $drivers = ['brevo', 'sentraland']; 
    protected $driver; 
    
    //BREVO
    protected $Brevo_ApiKey;
    protected $Brevo_ApiInstance;

    //SENTRALAND
    protected $Sentraland_UrlToken;
    protected $Sentraland_UrlFinanciero;
    protected $Sentraland_Institucion;
    protected $Sentraland_Usuario = "s.antileofuentes@gmail.com";
    protected $Sentraland_Password;
    protected $Sentraland_TipoServicio = "3";
    protected $Sentraland_Token;

    public $numeroReceptor;
    public $numeroEnvio;
    public $mensaje;
    public $tag;
    public $messageId;
    public $messageCodigo;

    public function __construct(string $driver)
    {
        if(in_array($driver, $this->drivers)){

            $this->cliente = env('APP_CLIENTE');
            $this->app = env('APP_ENV');//local, produccion

            $this->driver = $driver;

            if($driver == 'brevo')
            {

                $idBovedaBrevoSms = ConfiguracionesGlobal::getConfiguracionAtributo("idBovedaBrevoSms");
                        
                if(empty($idBovedaBrevoSms))
                {
                    Log::error("ID Boveda ComunicacionSMS Brevo no esta definido, debe ser configurado en configuraciones");
                    return false;
                }

                $boveda = Boveda::getBovedaById($idBovedaBrevoSms);

                if(empty($boveda))
                {
                    Log::error("ID Boveda ComunicacionSMS Brevo $idBovedaBrevoSms no existe en la tabla bovedas");            
                    return false;
                }

                $secret_key = $boveda["secret_key"];

                $config = \Brevo\Client\Configuration::getDefaultConfiguration()->setApiKey('api-key', $secret_key);
                $this->Brevo_ApiInstance = new \Brevo\Client\Api\TransactionalSMSApi(new \GuzzleHttp\Client(), $config);

            }elseif($driver == 'sentraland')
            {

                $idBovedaSentralandSms = ConfiguracionesGlobal::getConfiguracionAtributo("idBovedaSentralandSms");
                       
                if(empty($idBovedaSentralandSms))
                {
                    Log::error("ID Boveda ComunicacionSMS Sentraland no esta definido, debe ser configurado en configuraciones");
                    return false;
                }

                $boveda = Boveda::getBovedaById($idBovedaSentralandSms);

                if(empty($boveda))
                {
                    Log::error("ID Boveda ComunicacionSMS Sentraland $idBovedaSentralandSms no existe en la tabla bovedas");            
                    return false;
                }

                $url_externa = $boveda["url_externa"];
                $cliente_key = $boveda["cliente_key"];
                $secret_key = $boveda["secret_key"];
                $this->Sentraland_UrlFinanciero = $url_externa;
                $this->Sentraland_Institucion = $cliente_key;
                $this->Sentraland_Password = $secret_key;

                $fields = array(
                    'institucion' => $this->Sentraland_Institucion, 
                    'usuario' => $this->Sentraland_Usuario, 
                    'password' => $this->Sentraland_Password,
                    'tipo_servicio' => $this->Sentraland_TipoServicio
                );

                $data = http_build_query($fields);
                $ch = curl_init($this->Sentraland_UrlToken);
                curl_setopt($ch, CURLOPT_POST, true);
                // SEGURIDAD: se valida el certificado TLS del proveedor de SMS.
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
                curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
                if (config('seguridad.ca_bundle')) {
                    curl_setopt($ch, CURLOPT_CAINFO, config('seguridad.ca_bundle'));
                }
                curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                $response = curl_exec($ch); 
                curl_close($ch);
                $obj = json_decode($response);
                
                $this->Sentraland_Token = $obj->{'descripcion'};

            }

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

    public function setTag(string $tag)
    {
        $this->tag = $tag;
        return $this;
    }

    public function setMensajeTexto($mensaje)
    {
        $this->mensaje = $mensaje;
        return $this;
    }
    
    public function getMensajeId()
    {
        if($this->messageCodigo === 0)
        {
            return $this->messageId;
        }else
        {
            return $this->messageId;
        }
    }

    public function generarSMSSentraland()
    {
        $fields1 = array(
            'fono' => $this->numeroReceptor,
            'mensaje' => $this->mensaje,
            'institucion' => $this->Sentraland_Institucion, 
            'usuario' => $this->Sentraland_Usuario, 
            'password' => $this->Sentraland_Password,
            'token' => $this->Sentraland_Token,
            'tipo_servicio' => $this->Sentraland_TipoServicio
        );
        
        $data1 = http_build_query($fields1);
        $ch1 = curl_init($this->Sentraland_UrlFinanciero);
        curl_setopt($ch1, CURLOPT_POST, true);
        // SEGURIDAD: se valida el certificado TLS del proveedor de SMS.
        curl_setopt($ch1, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch1, CURLOPT_SSL_VERIFYHOST, 2);
        if (config('seguridad.ca_bundle')) {
            curl_setopt($ch1, CURLOPT_CAINFO, config('seguridad.ca_bundle'));
        }
        curl_setopt($ch1, CURLOPT_POSTFIELDS, $data1);
        curl_setopt($ch1, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch1); 
        curl_close($ch1);
        $obj = json_decode($response);

        if($obj){

            $this->messageCodigo = $obj->{'codigo'};
            $this->messageId = $obj->{'idmensaje'};

        }else{

            throw new Exception("Se produjo un error, no se pudo enviar el SMS con Driver {$this->driver}.");

        }

    }

    public function generarSMSBrevo()
    {

        $smsCuerpo['sender'] = $this->numeroEnvio;
        $smsCuerpo['recipient'] = $this->numeroReceptor;
        $smsCuerpo['content'] = $this->mensaje;
        $smsCuerpo['type'] = 'transactional';//default to 'transactional'
        $smsCuerpo['tag'] = $this->tag . '|' . $this->cliente;
        $smsCuerpo['webUrl'] = route('brevo.sms.respuesta');
    
        $sendTransacSms = new \Brevo\Client\Model\SendTransacSms($smsCuerpo);

        try {

            $result = $this->Brevo_ApiInstance->sendTransacSms($sendTransacSms);
    
            $reference = $result['reference'];//1rrv6aef9ghci34y38bd
            $messageId = $result['messageId'];//4956549799973161
            $smsCount = $result['smsCount'];//1
            $usedCredits = $result['usedCredits'];// 6.823
            $remainingCredits = $result['remainingCredits'];// 359.06
    
            if($result){

                $this->messageCodigo = 0;
                $this->messageId = $result['messageId'];
    
            }else{
    
                throw new Exception("Se produjo un error, no se pudo enviar el SMS con Driver {$this->driver}.");
    
            }

        } catch (Exception $e) {
        
            echo 'Exception when calling TransactionalSMSApi->sendTransacSms: ', $e->getMessage(), PHP_EOL;
        
        }

    }

    public function enviarSMS()
    {

        if($this->driver === 'sentraland'){

            $this->generarSMSSentraland();

        }elseif($this->driver === 'brevo'){

            $this->generarSMSBrevo();

        }
 

    }

}