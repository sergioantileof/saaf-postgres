<?php

namespace App\Class;

use App\Models\Boveda;
use App\Models\ConfiguracionesGlobal;
use App\Models\Template;
use Exception;
use Illuminate\Support\Facades\Log;

class BrevoComunicacionSMS 
{

    protected $apiInstance;
    
    public $pathTemplate;
    public $template;
    
    public $numeroReceptor;
    public $numeroEnvio;
   
    public $nameSender;
    public $emailSender;
    public $nameReplyTo;
    public $emailReplyTo;
    
    public $nameTo = NULL;
    public $emailTo = NULL;

    public $pathArchivo = [];
    public $nameArchivo = [];

    public $variables;
    public $valores;

    public $tags;
    public $asunto;
    public $messageId;
    public $templateHTML;

    public function __construct()
    {

        $idBoveda = ConfiguracionesGlobal::getConfiguracionAtributo("idBovedaEnvioEmail");
                
        if(empty($idBoveda))
        {
            Log::error("ID Boveda BrevoComunicacion no esta definido, debe ser configurado en configuraciones");
            return false;
        }

        $boveda = Boveda::getBovedaById($idBoveda);

        if(empty($boveda))
        {
            Log::error("ID Boveda BrevoComunicacion $idBoveda no existe en la tabla bovedas");            
            return false;
        }

        $confiGlobal = ConfiguracionesGlobal::getConfiguraciones("notificaciones_generales", "email");

        $this->nameSender = (isset($confiGlobal["nameSender"]["valor"]) && !empty($confiGlobal["nameSender"]["valor"])) ? $confiGlobal["nameSender"]["valor"] : NULL;
        $this->emailSender = (isset($confiGlobal["emailSender"]["valor"]) && !empty($confiGlobal["emailSender"]["valor"])) ? $confiGlobal["emailSender"]["valor"] : NULL;
        $this->nameReplyTo = (isset($confiGlobal["nameSender"]["valor"]) && !empty($confiGlobal["nameSender"]["valor"])) ? $confiGlobal["nameSender"]["valor"] : NULL;
        $this->emailReplyTo = (isset($confiGlobal["emailSender"]["valor"]) && !empty($confiGlobal["emailSender"]["valor"])) ? $confiGlobal["emailSender"]["valor"] : NULL;
        $this->pathTemplate = (isset($confiGlobal["rutaTemplatesHtml"]["valor"]) && !empty($confiGlobal["rutaTemplatesHtml"]["valor"])) ? $confiGlobal["rutaTemplatesHtml"]["valor"] : NULL;

        $secret_key = $boveda["secret_key"];

        $config = \Brevo\Client\Configuration::getDefaultConfiguration()->setApiKey('api-key', $secret_key);
        $this->apiInstance = new \Brevo\Client\Api\TransactionalSMSApi(new \GuzzleHttp\Client(), $config);
    }

    /* Métodos para asignación de variables */
    public function setReceptor(int $numeroReceptor)
    {
        $this->numeroReceptor = $numeroReceptor;
    }

    public function setSender(int $numeroEnvio)
    {
        $this->numeroEnvio = $numeroEnvio;
    }

    public function setReplyTo(string $email, string $name)
    {
        $this->nameReplyTo = $name;
        $this->emailReplyTo = $email;
    }

    public function setAdjuntos(string $pathArchivo, string $nameArchivo)
    {
        $this->pathArchivo[] = $pathArchivo;
        $this->nameArchivo[] = $nameArchivo;
    }

    public function setTags(array $tags)
    {
        $this->tags = $tags;
    }

    public function setAsunto(string $asunto)
    {
        $this->asunto = $asunto;
    }

    public function setTemplateHTML(int $idTemplate)
    {
        $template = Template::find($idTemplate);
        $this->template = $this->pathTemplate . $template->archivo;
    }

    public function setContenidoVariable(array $variables)
    {
        $this->variables = $variables;
    }

    public function setContenidoValores(array $valores)
    {
        $this->valores = $valores;
    }


    /* Métodos para mostrar valores de variables */
    public function getMensajeId()
    {
        return $this->messageId;
    }

    public function preparaTemplateHTML()
    {
        
        $templateHTML = file_get_contents(public_path($this->template));
        
        $mB = ['{email}'];
        
        foreach($this->variables as $variable){
            array_push($mB, $variable);
        }

        $mR = [$this->emailTo];

        foreach($this->valores as $valor){
            array_push($mR, $valor);
        }

        $templateHTML = str_replace($mB, $mR, $templateHTML);  
        
        return $templateHTML;
    }

    public function enviarEmailBrevo()
    {

        $cuerpo['sender'] = ['name' => $this->nameSender, 'email' => $this->emailSender];

        $cuerpo['replyTo'] = ['name' => $this->nameReplyTo, 'email' => $this->emailReplyTo];
        
        $cuerpo['to'] = [['name' => $this->nameTo, 'email' => $this->emailTo]];

        //$cuerpo['htmlContent'] = '<html><body><p>Este es un párrafo de prueba</p><p>Código: '. $codigo.'</p></html></body>';
        $cuerpo['htmlContent'] = $this->preparaTemplateHTML();
        
        $cuerpo['textContent'] = 'Este es un párrafo de prueba\nCódigo:';

        $cuerpo['subject'] = $this->asunto;

        if( !empty($this->pathArchivo) )
        {
            for($a = 0 ; $a < count($this->pathArchivo) ; $a++)
            {
                $existe = $this->pathArchivo[$a];
                if($existe)
                {
                    $cuerpo['attachment'][] = [
                                    'content' => base64_encode(file_get_contents($this->pathArchivo[$a])),
                                    'name' => $this->nameArchivo[$a]
                                ];
                }
            }
            
            unset($this->pathArchivo);
            unset($this->nameArchivo);
        }
        
        if( !empty($this->tags) )
        {
            $cuerpo['tags'] = $this->tags;
        }

        $sendTransac = new \Brevo\Client\Model\SendSmtpEmail($cuerpo);

        try {

            $result = $this->apiInstance->sendTransacSms($sendTransac);
            $messageId = $result['messageId'];
            //$messageIds = $result['messageIds'];//NULL

            $this->messageId = $messageId;

        }catch(Exception $e) {
        
            $this->messageId = $e->getMessage() . PHP_EOL;
        
        }

    }

}