<?php

namespace App\Class;

use App\Models\EnvioEmail;
use App\Models\OtpCodigo;
use App\Models\Template;

class CodigoOtpClass 
{

    private static $codigoMin = 100000;
    private static $codigoMax = 999999; 
    public static $tiempoOTP = 5;

    public string $appName;
    public string $driverEMAIL;
    public string $email;
    public ?int $userRut;
    public int $userId;
    public int $empresaId;
    public ?int $cobroId;

    public function __construct(string $email, int $userId, ?int $userRut, int $empresaId, ?int $cobroId = NULL)
    {
        $this->email = $email;
        $this->userId = $userId;
        $this->userRut = $userRut;
        $this->empresaId = $empresaId;
        $this->cobroId = $cobroId;

        $this->driverEMAIL = "brevo";
        $this->appName = config('app.name');

    }

    public function enviarOtpEmail()
    {

        $template = Template::where("proceso_id", "=", 7)->first();
        $templateId = $template->id;

        //Generar código OTP de SMS
        $codigo = rand(self::$codigoMin, self::$codigoMax);
        $canal = 'email';
        $valor = $this->email;
        $fechaInicio = NOW();
        $fechaExpiracion = NOW()->addMinutes(self::$tiempoOTP);

        $otp = OtpCodigo::createOtpCodigo($codigo, $canal, $valor, $fechaInicio, $fechaExpiracion, $this->empresaId);

        $asunto = 'Contratación - Código de verificación';

        //Enviar Código OTP EMAIL
        $mail = new BrevoComunicacion();
        $mail->setTemplateHTML($templateId);
        $mail->setContenidoVariable(['{Cliente}', '{codigoOTP}', '{email}']);
        $mail->setTags(['OTP-EMAIL']);
        $mail->setAsunto($asunto);
        $mail->setContenidoValores([$this->appName, $codigo, $this->email]);
        $mail->setTo($this->email);
        $mail->enviarEmailBrevo();

        $mensajeId = $mail->getMensajeId();
        $contenidoEMAIL = $mail->getContenidoCuerpo();

        $periodo = date("Y-m-01");
        $email = $this->email;
        $fecha = date("Y-m-d");
        $cuerpo = $contenidoEMAIL;
        $parametro1 = $this->email;
        $rut = $this->userRut;
        $proveedor = $this->driverEMAIL;

        $envio = EnvioEmail::create([
            'categoria' => 'envío otp email',
            'canal' => 'email',
            'periodo' => $periodo,
            'email' => $email,
            'asunto' => $asunto,
            'fecha' => $fecha,
            'cuerpo' => $cuerpo,
            'parametro1' => $parametro1,
            'parametro2' => 'Template Id: ' . $templateId,
            'parametro3' => NULL,
            'parametro4' => NULL,
            'emails' => $parametro1,
            'rut' => (empty($rut)) ? 99999999 : $rut,
            'mensaje_id' => $mensajeId,
            'tipo_envio' => 'individual',
            'evento' => 'enviado',
            'evento_fecha' => NOW(),
            'proveedor' => $proveedor,
            'modulo' => 'otp',
            'modulo_id' => $otp->id,
            'modulo_type' => 'App\Models\OtpCodigo',
            'user_id' => $this->userId,
            'cobro_id' => $this->cobroId,
            'empresa_id' => $this->empresaId,
            'deuda_id' => NULL,
            'created_at' => NOW(),
            'updated_at' => NOW()
        ]);

        if(!empty($envio))
        {
            $status = true;
        }else
        {
            $status = false;
        }

        return $status;
    }

    public static function verificarCodigo($codigoOTP, $emailCelular)
    {
        
        $otp = NULL;
        $estadoId = 28;
        $fechaExpiracion = NULL;
        $fechaActual = NOW();
        $respuesta = [];

        $otp = OtpCodigo::where("codigo", "=", $codigoOTP)->where("valor", "=", $emailCelular)->where("estado_id", "=", 1)->orderBy("id", "desc")->first();

        if(!empty($otp))
        {

            $fechaExpiracion = $otp->fecha_expiracion;

            if( $fechaActual > $fechaExpiracion)
            {
                $respuesta['estado'] = false;                
                $respuesta['mensaje'] = "El código expiró, genera un nuevo código.";

            }elseif( $fechaActual <= $fechaExpiracion)
            {
                $respuesta['estado'] = true;
                $respuesta['mensaje'] = "Código validado con éxito.";

                OtpCodigo::validaOtpCodigo($codigoOTP, $emailCelular, $estadoId);

            }

        }else{

            $respuesta['estado'] = false;
            $respuesta['mensaje'] = "Favor verifica el código ingresado, no coincide.";

        }

        return $respuesta;

    }

    public static function reenviaCodigo(string $emailCelular, string $tipoOtp, int $empresaId, ?string $driverSMS = NULL)
    {

        $appName = config('app.name');
        $urlLogo = config('app.url') . 'assets/images/brand-logos/' . config('app.logo_email');
        $asunto = 'Contratación - Código de verificación';

        $respuesta = [];

        $fechaExpiracion = NULL;
        $fechaActual = NOW();

        $otp = OtpCodigo::where("valor", "=", $emailCelular)->where("estado_id", "=", 1)->orderBy("id", "desc")->first();
        $fechaExpiracion = (!empty($otp)) ? $otp->fecha_expiracion : NULL;

        if(!empty($otp) && ($fechaActual >= $fechaExpiracion))
        {

            $codigo = rand(self::$codigoMin, self::$codigoMax);
            $canal = 'email';
            $valor = $emailCelular;
            $fechaInicio = NOW();
            $fechaExpiracion = NOW()->addMinutes(self::$tiempoOTP);

            $canal = $tipoOtp;
            $otp = OtpCodigo::createOtpCodigo($codigo, $canal, $valor, $fechaInicio, $fechaExpiracion, $empresaId);
            $codigo = $otp->codigo;
        
        }else
        {
            $codigo = $otp->codigo;

        }

        if(!empty($otp) && ($tipoOtp == 'sms'))
        {

            $template = Template::where("proceso_id", "=", 8)->first();
            $contenidoSMS = str_replace(["{codigoOTP}"], [$codigo], $template->texto);

            //Enviar Código OTP SMS
            $sms = new ComunicacionSMS($driverSMS);
            $sms->setSender('56961598728');
            $sms->setReceptor("56" . $emailCelular);
            $sms->setTag('OTP-SMS');
            $sms->setMensajeTexto($contenidoSMS);
            $sms->enviarSMS();

            $respuesta['estado'] = true;
            $respuesta['mensaje'] = "Código SMS reenviado.";            

        }elseif(!empty($otp) && ($tipoOtp == 'email'))
        {
            
            $template = Template::where("proceso_id", "=", 7)->first();
            $templateId = $template->id;
            
            //Enviar Código OTP EMAIL
            $mail = new BrevoComunicacion();
            $mail->setTemplateHTML($templateId);
            $mail->setContenidoVariable(['{Cliente}', '{codigoOTP}', '{email}', '{UrlLogo}']);
            $mail->setTags(['OTP-EMAIL']);
            $mail->setAsunto($asunto);
            $mail->setContenidoValores([$appName, $codigo, $emailCelular, $urlLogo]);
            $mail->setTo($emailCelular);
            $mail->enviarEmailBrevo();

            $respuesta['estado'] = true;
            $respuesta['mensaje'] = "Código Email reenviado.";

        }elseif(empty($otp))
        {
            $respuesta['estado'] = false;
            $respuesta['mensaje'] = "No existe código para reenviar.";
        }

        return $respuesta;
    } 
  
}