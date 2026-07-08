<?php

namespace App\Class;

class EmailEnviosClass 
{

    public static function procesarEmailSuscripcionInicio($email, $nombreCompleto, $url, $medioPagoTitulo, $monto, $templateId, $asunto, $appLogoCliente, $appCliente)
    {
        $nombre = TipoDato::textoObtenerNombre($nombreCompleto);
        $asunto = ucwords($nombre). ', ' . $asunto;
        $emailSender = "notificacion@k-leu.cl";
        $nameSender = "Notificaciones K-Leu";
        $emailProceso = new BrevoComunicacion();
        $emailProceso->setTemplateHTML($templateId);
        $emailProceso->setSender($emailSender, $nameSender);
        $emailProceso->setContenidoVariable(['{appLogo}', '{appCliente}', '{nombreCompleto}', '{URL}', '{medioPagoTitulo}', '{monto}']);
        $emailProceso->setContenidoValores([$appLogoCliente, $appCliente, ucwords($nombreCompleto), $url, ucwords($medioPagoTitulo), number_format($monto, 0, ',', '.')]);
        $emailProceso->setTags(['Suscripción', 'Email', 'Template-'.$templateId]);
        $emailProceso->setAsunto($asunto);
        $emailProceso->setTo($email, ucwords($nombreCompleto));
        $emailProceso->enviarEmailBrevo();
    }

    public static function procesarEmailSuscripcionTerrmino($email, $nombreCompleto, $medioPagoTitulo, $monto, $templateId, $asunto, $appLogoCliente, $appCliente)
    {
        $nombre = TipoDato::textoObtenerNombre($nombreCompleto);
        $asunto = ucwords($nombre). ', ' . $asunto;
        $emailSender = "notificacion@k-leu.cl";
        $nameSender = "Notificaciones K-Leu";
        $emailProceso = new BrevoComunicacion();
        $emailProceso->setTemplateHTML($templateId);
        $emailProceso->setSender($emailSender, $nameSender);
        $emailProceso->setContenidoVariable(['{appLogo}', '{appCliente}', '{nombreCompleto}', '{medioPagoTitulo}', '{monto}']);
        $emailProceso->setContenidoValores([$appLogoCliente, $appCliente, ucwords($nombreCompleto), ucwords($medioPagoTitulo), number_format($monto, 0, ',', '.')]);
        $emailProceso->setTags(['Suscripción', 'Email', 'Template-'.$templateId]);
        $emailProceso->setAsunto($asunto);
        $emailProceso->setTo($email, ucwords($nombreCompleto));
        $emailProceso->enviarEmailBrevo();
    }    

    public static function procesarEmailSuscripcionRechazo($email, $nombreCompleto, $medioPagoTitulo, $monto, $templateId, $asunto, $appLogoCliente, $appCliente)
    {
        $nombre = TipoDato::textoObtenerNombre($nombreCompleto);
        $asunto = ucwords($nombre). ', ' . $asunto;
        $emailSender = "notificacion@k-leu.cl";
        $nameSender = "Notificaciones K-Leu";
        $emailProceso = new BrevoComunicacion();
        $emailProceso->setTemplateHTML($templateId);
        $emailProceso->setSender($emailSender, $nameSender);
        $emailProceso->setContenidoVariable(['{appLogo}', '{appCliente}', '{nombreCompleto}', '{medioPagoTitulo}', '{monto}']);
        $emailProceso->setContenidoValores([$appLogoCliente, $appCliente, ucwords($nombreCompleto), ucwords($medioPagoTitulo), number_format($monto, 0, ',', '.')]);
        $emailProceso->setTags(['Suscripción', 'Email', 'Template-'.$templateId]);
        $emailProceso->setAsunto($asunto);
        $emailProceso->setTo($email, ucwords($nombreCompleto));
        $emailProceso->enviarEmailBrevo();
    }        
 
    public static function procesarEmailPagoUnicoExitoso(string $email, string|null $nombreCompleto, string $medioPagoTitulo, int $monto, int $templateId, string $asunto, string $appLogoCliente, string $appCliente)
    {
        if( (!empty($nombreCompleto) && ($nombreCompleto <> "")) )
        {
            $nombre = TipoDato::textoObtenerNombre($nombreCompleto);
            $asunto = ucwords($nombre). ', ' . $asunto;
        }else{
            $nombre = "Estimad@";
            $nombreCompleto = "Socio";
        }                
        $emailSender = "notificacion@k-leu.cl";
        $nameSender = "Notificaciones K-Leu";
        $emailProceso = new BrevoComunicacion();
        $emailProceso->setTemplateHTML($templateId);
        $emailProceso->setSender($emailSender, $nameSender);
        $emailProceso->setContenidoVariable(['{appLogo}', '{appCliente}', '{nombreCompleto}', '{medioPagoTitulo}', '{monto}']);
        $emailProceso->setContenidoValores([$appLogoCliente, $appCliente, ucwords($nombreCompleto), ucwords($medioPagoTitulo), number_format($monto, 0, ',', '.')]);
        $emailProceso->setTags(['PagoÚnico', 'Exitoso', 'Email', 'Template-'.$templateId]);
        $emailProceso->setAsunto($asunto);
        $emailProceso->setTo($email, ucwords($nombreCompleto));
        $emailProceso->enviarEmailBrevo();
    }
    
    public static function procesarEmailPagoUnicoRechazo(string $email, string|null $nombreCompleto, string $medioPagoTitulo, int $monto, int $templateId, string $asunto, string $appLogoCliente, string $appCliente)
    {
        if( (!empty($nombreCompleto) && ($nombreCompleto <> "")) )
        {
            $nombre = TipoDato::textoObtenerNombre($nombreCompleto);
            $asunto = ucwords($nombre). ', ' . $asunto;
        }else{
            $nombre = "Estimad@";            
            $nombreCompleto = "Socio";
        }
        $emailSender = "notificacion@k-leu.cl";
        $nameSender = "Notificaciones K-Leu";
        $emailProceso = new BrevoComunicacion();
        $emailProceso->setTemplateHTML($templateId);
        $emailProceso->setSender($emailSender, $nameSender);
        $emailProceso->setContenidoVariable(['{appLogo}', '{appCliente}', '{nombreCompleto}', '{medioPagoTitulo}', '{monto}']);
        $emailProceso->setContenidoValores([$appLogoCliente, $appCliente, ucwords($nombreCompleto), ucwords($medioPagoTitulo), number_format($monto, 0, ',', '.')]);
        $emailProceso->setTags(['PagoÚnico', 'Rechazado', 'Email', 'Template-'.$templateId]);
        $emailProceso->setAsunto($asunto);
        $emailProceso->setTo($email, ucwords($nombreCompleto));
        $emailProceso->enviarEmailBrevo();
    }   
}