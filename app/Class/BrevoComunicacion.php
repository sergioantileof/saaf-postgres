<?php

namespace App\Class;

use App\Models\Boveda;
use App\Models\ConfiguracionesGlobal;
use App\Models\Template;
use Exception;
use Illuminate\Support\Facades\Log;

class BrevoComunicacion 
{

    protected object $apiInstance;
        
    public string $nameSender;
    public string $emailSender;
    public string $nameSender2;
    public string $emailSender2;
    public string $nameReplyTo;
    public string $emailReplyTo;
    public string $nameReplyTo2;
    public string $emailReplyTo2;
    public string $pathTemplate;
 
    public string $template;
    public ?string $nameTo;
    public string $emailTo;

    public array $pathArchivo = [];
    public array $nameArchivo = [];

    public array $variables;
    public array $valores;

    public array $tags;
    public string $asunto;
    public string $messageId;
    public string $templateHTML;
    public string $contenidoCuerpo;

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
        
        $this->nameSender2 = (isset($confiGlobal["nameSender"]["valor"]) && !empty($confiGlobal["nameSender"]["valor"])) ? $confiGlobal["nameSender"]["valor"] : NULL;
        $this->emailSender2 = (isset($confiGlobal["emailSender"]["valor"]) && !empty($confiGlobal["emailSender"]["valor"])) ? $confiGlobal["emailSender"]["valor"] : NULL;
        $this->nameReplyTo2 = (isset($confiGlobal["nameSender"]["valor"]) && !empty($confiGlobal["nameSender"]["valor"])) ? $confiGlobal["nameSender"]["valor"] : NULL;
        $this->emailReplyTo2 = (isset($confiGlobal["emailSender"]["valor"]) && !empty($confiGlobal["emailSender"]["valor"])) ? $confiGlobal["emailSender"]["valor"] : NULL;
        $this->pathTemplate = (isset($confiGlobal["rutaTemplatesHtml"]["valor"]) && !empty($confiGlobal["rutaTemplatesHtml"]["valor"])) ? $confiGlobal["rutaTemplatesHtml"]["valor"] : NULL;
 
        $secret_key = $boveda["secret_key"];
        $config = \Brevo\Client\Configuration::getDefaultConfiguration()->setApiKey('api-key', $secret_key);
        $this->apiInstance = new \Brevo\Client\Api\TransactionalEmailsApi(new \GuzzleHttp\Client(), $config);
    }

    /* Métodos para asignación de variables */
    public function setTo(string $email, string $name = NULL)
    {
        $this->nameTo = $name;
        $this->emailTo = $email;
    }

    public function setSender(string $email, string $name = NULL)
    {
        $this->nameSender = $name;
        $this->emailSender = $email;
    }

    public function setReplyTo(string $email, string $name = NULL)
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

    public function getContenidoCuerpo()
    {
        return $this->contenidoCuerpo;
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
        
        $this->contenidoCuerpo = $templateHTML;
        
        return $templateHTML;
    }

    public function enviarEmailBrevo()
    {


        if(!empty($this->nameSender) && !empty($this->emailSender))
        {
            $cuerpo['sender'] = ['name' => $this->nameSender, 'email' => $this->emailSender];
        }else
        {
            $cuerpo['sender'] = ['name' => $this->nameSender2, 'email' => $this->emailSender2];
        }

        if(!empty($this->nameReplyTo) && !empty($this->emailReplyTo))
        {
            $cuerpo['replyTo'] = ['name' => $this->nameReplyTo, 'email' => $this->emailReplyTo];
        }else
        {
            $cuerpo['replyTo'] = ['name' => $this->nameReplyTo2, 'email' => $this->emailReplyTo2];
        }
        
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
                if($existe){

                    $cuerpo['attachment'][] = [
                                    'content' => base64_encode(file_get_contents($this->pathArchivo[$a])),
                                    'name' => $this->nameArchivo[$a]
                                ];

                }
            }

            unset($this->pathArchivo);
            unset($this->nameArchivo);
        }
        
        if(!empty($this->tags))
        {
            $cuerpo['tags'] = $this->tags;
        }

        $sendTransac = new \Brevo\Client\Model\SendSmtpEmail($cuerpo);

        try {

            $result = $this->apiInstance->sendTransacEmail($sendTransac);
            $messageId = $result['messageId'];//<202412050137.12993641995@smtp-relay.mailin.fr>
            $this->messageId = $messageId;

        }catch(Exception $e)
        {
        
            $this->messageId = $e->getMessage() . PHP_EOL;
        
        }

    }
}