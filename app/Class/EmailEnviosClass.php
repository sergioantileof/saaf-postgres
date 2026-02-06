<?php

namespace App\Class;

use App\Models\AgendaProceso;
use App\Models\Bitacora;
use App\Models\BitacoraTipo;
use App\Models\Debito;
use App\Models\Deuda;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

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
    
}