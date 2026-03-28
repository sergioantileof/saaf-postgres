<?php

namespace App\Class;

use App\Models\AgendaProceso;

class NotificacionesClass 
{
    static public function enviarNotificacionProceso(
        int|null $CobroId, 
        string $Asunto, 
        array $Tags, 
        array $Contenido, 
        array $EmailUsers, 
        int|null $AgendaId = NULL,
        int|null $EstadoId = NULL,
        string|null $Mensaje = NULL,
        string|null $Titulo = NULL,
        string|null $categoriaAgenda = NULL
    )
    {

        if( !empty($AgendaId) && !empty($EstadoId) )
        {
            AgendaProceso::updateAgenda($AgendaId, $EstadoId, $Mensaje, $Titulo, $categoriaAgenda);
            
        }

        array_push($Tags, 'Nomina-'.$CobroId);

        $emailProceso = new BrevoComunicacion();
        $emailProceso->setTemplateHTML(1);
        $emailProceso->setContenidoVariable(['{V1}', '{V2}', '{V3}', '{V4}', '{V5}', '{V6}', '{V7}', '{V8}', '{V9}', '{V10}']);
        $emailProceso->setTags($Tags);
        $emailProceso->setAsunto($Asunto);
        $emailProceso->setContenidoValores($Contenido);
        foreach($EmailUsers as $EmailUser)
        {
            $emailProceso->setTo($EmailUser);           
        }
        $emailProceso->enviarEmailBrevo();
    }

    static public function enviarNotificacionPrefactura(int $idTemplate, string $Asunto, array $Tags, array $Variables, array $Contenido, array $EmailUsers )
    {

        array_push($Tags, 'Prefactura');

        $emailProceso = new BrevoComunicacion();
        $emailProceso->setTemplateHTML($idTemplate);
        $emailProceso->setContenidoVariable($Variables);
        $emailProceso->setTags($Tags);
        $emailProceso->setAsunto($Asunto);
        $emailProceso->setContenidoValores($Contenido);
        foreach($EmailUsers as $EmailUser)
        {
            $emailProceso->setTo($EmailUser);
        }
        $emailProceso->enviarEmailBrevo();
    }

    public function enviarNotificacionEmail(
        int|null $CobroId, 
        string $Asunto, 
        array $Tags, 
        array $Contenido, 
        string $EmailUser, 
        int|null $TemplateId, 
        string $senderEmail,
        string $senderName,
        string $respuestaEmail,
        string $respuestaName,
        int|null $AgendaId = NULL,
        int|null $EstadoId = NULL,
        string|null $Mensaje = NULL,
        string|null $Titulo = NULL,
        string|null $categoriaAgenda = NULL
    )
    {

        if( !empty($AgendaId) && !empty($EstadoId) )
        {
            AgendaProceso::updateAgenda($AgendaId, $EstadoId, $Mensaje, $Titulo, $categoriaAgenda);
            
        }

        $emailProceso = new BrevoComunicacion();
        $emailProceso->setSender($senderEmail, $senderName);
        $emailProceso->setReplyTo($respuestaEmail, $respuestaName);
        $emailProceso->setTemplateHTML($TemplateId);
        $emailProceso->setContenidoVariable(['{V1}', '{V2}', '{V3}', '{V4}', '{V5}', '{V6}', '{V7}', '{V8}', '{V9}', '{V10}']);
        $emailProceso->setTags($Tags);
        $emailProceso->setAsunto($Asunto);
        $emailProceso->setContenidoValores($Contenido);
        $emailProceso->setTo($EmailUser);           
        $emailProceso->enviarEmailBrevo();
        return $emailProceso->getMensajeId();
    }

    public function enviarNotificacionEmailTemplate(string $Asunto, array $Tags, array $Variables, array $Contenido, string $EmailUser, int|null $TemplateId, string $senderEmail, string $senderName, string $respuestaEmail, string $respuestaName)
    {

        $emailProceso = new BrevoComunicacion();
        $emailProceso->setSender($senderEmail, $senderName);
        $emailProceso->setReplyTo($respuestaEmail, $respuestaName);
        $emailProceso->setTemplateHTML($TemplateId);
        $emailProceso->setContenidoVariable($Variables);
        $emailProceso->setTags($Tags);
        $emailProceso->setAsunto($Asunto);
        $emailProceso->setContenidoValores($Contenido);
        $emailProceso->setTo($EmailUser);           
        $emailProceso->enviarEmailBrevo();
        return $emailProceso->getMensajeId();
    }

    public function enviarNotificacionSms($driverSMS, $emailCelular, $contenidoSMS)
    {

        $sms = new ComunicacionSMS($driverSMS);
        $sms->setSender('56961598728');
        $sms->setReceptor("56" . $emailCelular);
        $sms->setTag('OTP-SMS');
        $sms->setMensajeTexto($contenidoSMS);
        $sms->enviarSMS();
        return $sms->getMensajeId();

    }

    public function enviarNotificacionWsp($driverWSP, $nroCelular, $template, $templateOrigen)
    {

        $wsp = new ComunicacionWSP($driverWSP);
        $wsp->setReceptor(56 . $nroCelular);
        $wsp->templateOrigen($templateOrigen);
        $wsp->template($template);
        $wsp->enviarWSP();
        return $wsp->getMensajeId();

    }    
}