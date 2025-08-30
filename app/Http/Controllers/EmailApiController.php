<?php

namespace App\Http\Controllers;

use App\Models\EnvioEmail;
use App\Models\EnvioEmailSeguimiento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class EmailApiController extends Controller
{
    
    public function enviaEmailApi()
    {
            // Configure API key authorization: api-key
        $config = \SendinBlue\Client\Configuration::getDefaultConfiguration()->setApiKey('api-key', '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');
        $apiInstance = new \SendinBlue\Client\Api\TransactionalEmailsApi(new \GuzzleHttp\Client(), $config);
        $sendSmtpEmail = new \SendinBlue\Client\Model\SendSmtpEmail();

        $emails = [
                    array('email'=>'s.antileofuentes@gmail.com', 'name'=>'Sergio'),
                    array('email'=>'sergioantileo@outlook.com', 'name'=>'Andrés')
        ];
        
        $aleatorio = rand(100, 1000);
        $sendSmtpEmail['subject'] = "Envío de correo por API " . $aleatorio;
        $sendSmtpEmail['sender'] = array("name" => "Sergio Antileo", "email" => "sergio@antileo.cl");
        $sendSmtpEmail['to'] = array($emails[rand(0, 1)]);
        //$sendSmtpEmail['cc'] = array(array('email'=>'sergioantileo@outlook.com', 'name'=>'Andres'));
        $sendSmtpEmail['tags'] = array('tag A', 'tag B');
        $sendSmtpEmail['htmlContent'] = "Congratulations! You successfully sent this example campaign via the Brevo API";
        $sendSmtpEmail['params'] = array('name'=>'John', 'surname'=>'Doe');
        $sendSmtpEmail['headers'] = array('X-Mailin-custom'=>'custom_header_1:custom_value_1|custom_header_2:custom_value_2');
        $sendSmtpEmail['replyTo'] = array("name" => "Cobranzas", "email" => "cobranzas@antileo.cl");
        $sendSmtpEmail['toField'] = array("name" => "Cobranzas", "email" => "cobranzas@antileo.cl");

        try {
            
            $result = $apiInstance->sendTransacEmail($sendSmtpEmail);
            
            echo $result['messageId'];

            $envio = EnvioEmail::create([
                'categoria' => 'envío débito',
                'email' => 's.antileofuentes@gmail.com',
                'asunto' => 'Envío de correo por API 3 ' . $aleatorio ,
                'fecha' => now(),
                'cuerpo' => "Congratulations! You successfully sent this example campaign via the Brevo API",
                'parametro1' => $aleatorio,
                'parametro2' => NULL,
                'parametro3' => NULL,
                'parametro4' => NULL,
                'emails' => 's.antileofuentes@gmail.com',
                'rut' => 15427727,
                'mensaje_id' => $result['messageId'],
                'modulo' => 'deuda',
                'modulo_id' => 1,
                'modulo_type' => 'App\Models\Deuda',
                'user_id' => 1,
                'cobro_id' => 1,
                'empresa_id' => 1,
                'deuda_id' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ]);
            
        } catch (Exception $e) {
            
            echo 'Exception when calling TransactionalEmailsApi->sendTransacEmail: ', $e->getMessage(), PHP_EOL;

        }
            //<202407120035.46277100574@smtp-relay.mailin.fr>
            //<202407120041.32207398381@smtp-relay.mailin.fr>
            //<202407120042.36432156107@smtp-relay.mailin.fr>
            //<202407120136.63515909541@smtp-relay.mailin.fr>
    }

    public function estadosEmailApi(Request $request)
    {
        try {

        EnvioEmailSeguimiento::insert([
            'envio_email_id' => 1,
            'email' => $request['email'],
            'mensaje_id' => $request['message-id'],
            'evento' => $request['event'],
            'ide' => $request['id'],
            'fecha' => $request['date'],
            'ts' => $request['ts'],
            'ts_evento' => $request['ts_event'],
            'ts_epoch' => $request['ts_epoch'],
            'asunto' => $request['subject'],
            'tag' => $request['tag'],
            'tags' => print_r($request['tags']),
            'ip_envio' => $request['sending_ip'],
            'ip' => $request['sending_ip'],
            'navegador' => 'algo',
            'dispositivo' => 'algo',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        } catch (Exception $e) {
        
            echo 'Exception when calling TransactionalEmailsApi->sendTransacEmail: ', $e->getMessage(), PHP_EOL;

        }
         
    }
}
