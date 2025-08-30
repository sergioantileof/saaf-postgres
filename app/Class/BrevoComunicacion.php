<?php

namespace App\Class;

use App\Models\Template;
use Exception;
use Illuminate\Support\Facades\Log;

class BrevoComunicacion 
{

    protected $apiInstance;
        
    //SAF
    /*
    protected $api_key_brevo = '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';
    public $nameSender = 'Antileo SpA';
    public $emailSender = 'andres@antileo.cl';
    public $nameReplyTo = 'Antileo SpA';
    public $emailReplyTo = 'andres@antileo.cl';
    */
 
    //K-LEU
    protected $api_key_brevo = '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';
    public $nameSender = 'Notificación Plataforma K-Leu';
    public $emailSender = 'notificacion@k-leu.cl';
    public $nameReplyTo = 'Notificación Plataforma K-Leu';
    public $emailReplyTo = 'notificacion@k-leu.cl';
 
    public $pathTemplate = 'templates/';
    public $template;
    public $nameTo;
    public $emailTo;

    public $pathArchivo = [];
    public $nameArchivo = [];

    public $variables;
    public $valores;

    public $tags;
    public $asunto;
    public $messageId;
    public $templateHTML;
    public $contenidoCuerpo;

    public function __construct()
    {
        $config = \Brevo\Client\Configuration::getDefaultConfiguration()->setApiKey('api-key', $this->api_key_brevo);
        $this->apiInstance = new \Brevo\Client\Api\TransactionalEmailsApi(new \GuzzleHttp\Client(), $config);
    }

    /* Métodos para asignación de variables */
    public function setTo(string $email, string $name = NULL)
    {
        $this->nameTo = $name;
        $this->emailTo = $email;
    }

    public function setSender(string $email, string $name)
    {
        $this->nameSender = $name;
        $this->emailSender = $email;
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
            Log::info($result);

        }catch(Exception $e)
        {
        
            $this->messageId = $e->getMessage() . PHP_EOL;
        
        }

    }
}