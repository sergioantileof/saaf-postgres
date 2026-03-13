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

}