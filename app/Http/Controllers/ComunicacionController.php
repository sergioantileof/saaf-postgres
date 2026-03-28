<?php

namespace App\Http\Controllers;

use App\Class\NotificacionesClass;
use App\Models\Comunicacion;
use App\Models\ComunicacionesCiclo;
use App\Models\Debito;
use App\Models\Deuda;
use App\Models\EnvioEmail;
use Illuminate\Support\Facades\DB;

class ComunicacionController extends Controller
{
    
    public function ejecutaEnviosEmail()
    {

        $metodo = "email";
        $accion = "automático";
        $estadoId = 1;

        $comunicaciones = Comunicacion::select("id", "tipo")->where("estado_id", "=", 1)->get();

        foreach($comunicaciones as $comunicacion)
        {

            $tipo  = $comunicacion->tipo;
            $comunicacionId = $comunicacion->id;
            $comunicacionesCiclos = ComunicacionesCiclo::where("comunicacion_id", "=", $comunicacionId)
                                                        ->where("metodo", "=", $tipo)
                                                        ->where("accion", "=", $accion)
                                                        ->where("estado_id", "=", $estadoId)
                                                        ->orderBy("secuencia", "desc")
                                                        ->get();

            foreach($comunicacionesCiclos as $comunicacionCiclo)
            {
                $cicloId = $comunicacionCiclo->id;
                $metodo = $comunicacionCiclo->metodo;
                $secuencia = $comunicacionCiclo->secuencia;
                $evento = $comunicacionCiclo->evento;
                $estados = (empty($comunicacionCiclo->estados)) ? ["no leído"] : explode(",", $comunicacionCiclo->estados);
                $esperaTipo = $comunicacionCiclo->espera_tipo;
                $esperaTiempo = $comunicacionCiclo->espera_tiempo;
                $templateId = $comunicacionCiclo->template_id;
                $asunto = $comunicacionCiclo->asunto;
                $envioTitulo = $comunicacionCiclo->envio_titulo;
                $envioNombre = $comunicacionCiclo->envio_nombre;
                $respuestaTitulo = $comunicacionCiclo->respuesta_titulo;
                $respuestaNombre = $comunicacionCiclo->respuesta_nombre;
                $proveedor = $comunicacionCiclo->proveedor;
                $templateTexto = $comunicacionCiclo->template->texto;

                $variablesOrigen = $comunicacionCiclo->variables_origen;
                $variablesMatriz = $comunicacionCiclo->variables_matriz;
                $SelectCampos = [];
                $ValoresCampos = [];
                $TemplateCampos = [];

                if( !empty($variablesMatriz) )
                {
                    $matrizDencode = json_decode($variablesMatriz);
                    $p = 0;
                    foreach($matrizDencode as $temp => $origen)
                    {
                        $SelectCampos[$p] = $origen;
                        $TemplateCampos[$p] = $temp;
                        $p++;
                    }        
                }

                $periodoEnvio = EnvioEmail::select("periodo")->where("envio_emails.comunicacion_id", "=", $comunicacionId)->orderBy("periodo", "desc")->first();
                $periodoFiltro = $periodoEnvio->periodo;

                $emailsEnviados = EnvioEmail::with(['clienteRutEmail'])
                                            ->where("envio_emails.comunicacion_id", "=", $comunicacionId)
                                            ->whereIn("envio_emails.evento_2", $estados)
                                            ->where("envio_emails.periodo", "=", $periodoFiltro)
                                            ->where("envio_emails.canal", "=", $metodo)
                                            ->having(DB::Raw("DATEDIFF(NOW(), envio_emails.updated_at)"), ">=", $esperaTiempo)
                                            ->limit(3)
                                            ->get();

                $totalResultado = $emailsEnviados->count();

                foreach($emailsEnviados as $e => $emailEnviado)
                {
                    
                    $id = $emailEnviado->id;//"id" => 29702
                    $periodo = $emailEnviado->periodo;//"periodo" => "2026-03-01"
                    $email = $emailEnviado->email;//"email" => "acoloma@carlosherrera.cl"
                    $asunto = $emailEnviado->asunto;//"asunto" => "Nómina MetLife Seguro Póliza 76778 Periodo 2026-03-01"
                    $fecha = $emailEnviado->fecha;//"fecha" => "2026-03-24 22:15:55"
                    $cuerpo = $emailEnviado->cuerpo;//"cuerpo" => "info"
                    $parametro1 = $emailEnviado->parametro1;
                    $parametro2 = $emailEnviado->parametro2;
                    $parametro3 = $emailEnviado->parametro3;
                    $parametro4 = $emailEnviado->parametro4;
                    $rut = $emailEnviado->rut;//"rut" => 77201840
                    $user_id = $emailEnviado->user_id;//"user_id" => 3
                    $cobro_id = $emailEnviado->cobro_id;//"cobro_id" => 1
                    $empresa_id = $emailEnviado->empresa_id;//"empresa_id" => 1

                    $contactosEmails = $emailEnviado->clienteRutEmail->contactosEmails;

                    $ValoresCampos = $this->getValoresCampos($variablesOrigen, $SelectCampos, $rut, $periodoFiltro, $emailEnviado);

                    //ENVÍO LOS EMAILS
                    $Asunto = $asunto;
                    $Tags = ["Ciclo-$comunicacionId-$cicloId"];
                    $Variables = $TemplateCampos;
                    $Contenido = $ValoresCampos;
                    $EmailUser = $email;
                    $TemplateId = $templateId;
                    $senderEmail = $envioTitulo; 
                    $senderName = $envioNombre;
                    $respuestaEmail = $respuestaTitulo;
                    $respuestaName = $respuestaNombre;
                    $emailSend = new NotificacionesClass();
                    $mensajeId = $emailSend->enviarNotificacionEmailTemplate($Asunto, $Tags, $Variables, $Contenido, $EmailUser, $TemplateId, $senderEmail, $senderName, $respuestaEmail, $respuestaName);

                    if( !empty($mensajeId) )
                    {

                        EnvioEmail::create([
                            'categoria' => 'envío email',
                            'canal' => $metodo,
                            'periodo' => $periodo,
                            'email' => $email,
                            'asunto' => $asunto,
                            'fecha' => $fecha,
                            'cuerpo' => $cuerpo,
                            'parametro1' => $parametro1,
                            'parametro2' => $parametro2,
                            'parametro3' => $parametro3,
                            'parametro4' => $parametro4,
                            'emails' => $parametro1,
                            'rut' => (empty($rut)) ? 99999999 : $rut,
                            'mensaje_id' => $mensajeId,
                            'tipo_envio' => 'individual',
                            'evento' => 'enviado',
                            'evento_fecha' => NOW(),
                            'proveedor' => $proveedor,
                            'modulo' => 'ciclos',
                            'modulo_id' => $id,
                            'modulo_type' => 'App\Models\EnvioEmail',
                            'comunicacion_id' => $comunicacionId,
                            'comunicacion_ciclo_id' => $cicloId,
                            'user_id' => $user_id,
                            'cobro_id' => $cobro_id,
                            'empresa_id' => $empresa_id,
                            'deuda_id' => NULL,
                            'created_at' => NOW(),
                            'updated_at' => NOW()
                        ]);
                    }
                    
                }

                if($totalResultado > 0)
                {
                    return false;                    
                }
            }
        }
    }

    public function ejecutaEnviosSms()
    {

        $metodo = "sms";
        $accion = "automático";
        $estadoId = 1;

        $comunicaciones = Comunicacion::select("id", "tipo")->where("estado_id", "=", 1)->get();

        foreach($comunicaciones as $comunicacion)
        {

            $tipo  = $comunicacion->tipo;
            $comunicacionId = $comunicacion->id;
            $comunicacionesCiclos = ComunicacionesCiclo::where("comunicacion_id", "=", $comunicacionId)
                                                        ->where("metodo", "=", $metodo)
                                                        ->where("accion", "=", $accion)
                                                        ->where("estado_id", "=", $estadoId)
                                                        ->orderBy("secuencia", "desc")
                                                        ->get();

            foreach($comunicacionesCiclos as $comunicacionCiclo)
            {
                $cicloId = $comunicacionCiclo->id;
                $metodo = $comunicacionCiclo->metodo;
                $secuencia = $comunicacionCiclo->secuencia;
                $evento = $comunicacionCiclo->evento;
                $estados = (empty($comunicacionCiclo->estados)) ? ["no leído"] : explode(",", $comunicacionCiclo->estados);
                $esperaTipo = $comunicacionCiclo->espera_tipo;
                $esperaTiempo = $comunicacionCiclo->espera_tiempo;
                $templateId = $comunicacionCiclo->template_id;
                $asunto = $comunicacionCiclo->asunto;
                $envioTitulo = $comunicacionCiclo->envio_titulo;
                $envioNombre = $comunicacionCiclo->envio_nombre;
                $respuestaTitulo = $comunicacionCiclo->respuesta_titulo;
                $respuestaNombre = $comunicacionCiclo->respuesta_nombre;
                $proveedor = $comunicacionCiclo->proveedor;
                $templateTexto = $comunicacionCiclo->template->texto;

                $variablesOrigen = $comunicacionCiclo->variables_origen;
                $variablesMatriz = $comunicacionCiclo->variables_matriz;
                $SelectCampos = [];
                $ValoresCampos = [];
                $TemplateCampos = [];

                if( !empty($variablesMatriz) )
                {
                    $matrizDencode = json_decode($variablesMatriz);
                    $p = 0;
                    foreach($matrizDencode as $temp => $origen)
                    {
                        $SelectCampos[$p] = $origen;
                        $TemplateCampos[$p] = $temp;
                        $p++;
                    }        
                }

                $periodoEnvio = EnvioEmail::select("periodo")->where("envio_emails.comunicacion_id", "=", $comunicacionId)->orderBy("periodo", "desc")->first();
                $periodoFiltro = $periodoEnvio->periodo;

                $emailsEnviados = EnvioEmail::with(['clienteRutSms'])
                                            ->where("envio_emails.comunicacion_id", "=", $comunicacionId)
                                            ->where("envio_emails.periodo", "=", $periodoFiltro)
                                            ->where("envio_emails.canal", "=", $tipo)
                                            ->whereIn("envio_emails.evento_2", $estados)
                                            ->having(DB::Raw("DATEDIFF(NOW(), envio_emails.updated_at)"), ">=", $esperaTiempo)
                                            ->limit(2)
                                            ->get();

                $totalResultado = $emailsEnviados->count();

                foreach($emailsEnviados as $e => $emailEnviado)
                {

                    $contactosCelulares = $emailEnviado->clienteRutSms->contactosCelulares;
                    $id = $emailEnviado->id;//"id" => 29702
                    $periodo = $emailEnviado->periodo;//"periodo" => "2026-03-01"
                    $email = $emailEnviado->email;//"email" => "acoloma@carlosherrera.cl"
                    $asunto = $emailEnviado->asunto;//"asunto" => "Nómina MetLife Seguro Póliza 76778 Periodo 2026-03-01"
                    $fecha = $emailEnviado->fecha;//"fecha" => "2026-03-24 22:15:55"
                    $cuerpo = $emailEnviado->cuerpo;//"cuerpo" => "info"
                    $parametro1 = $emailEnviado->parametro1;//"parametro1" => "Debitos_76778_77201840_20260301.xlsx"
                    $parametro2 = $emailEnviado->parametro2;
                    $parametro3 = $emailEnviado->parametro3;
                    $parametro4 = $emailEnviado->parametro4;
                    $rut = $emailEnviado->rut;//"rut" => 77201840
                    $user_id = $emailEnviado->user_id;//"user_id" => 3
                    $cobro_id = $emailEnviado->cobro_id;//"cobro_id" => 1
                    $empresa_id = $emailEnviado->empresa_id;//"empresa_id" => 1

                    $ValoresCampos = $this->getValoresCampos($variablesOrigen, $SelectCampos, $rut, $periodoFiltro, $emailEnviado);

                    //ENVÍO LOS SMS
                    $contenidoSMS = str_replace($TemplateCampos, $ValoresCampos,  $templateTexto);
                    $sms = new NotificacionesClass();

                    foreach($contactosCelulares as $contactoCelular)
                    {
                        $celular = $contactoCelular->valor;
                        $mensajeId = $sms->enviarNotificacionSms($proveedor, $celular, $contenidoSMS);                    
                        
                        echo $mensajeId . PHP_EOL;
    
                        if( !empty($mensajeId) )
                        {
    
                            EnvioEmail::create([
                                'categoria' => 'envío sms',
                                'canal' => $metodo,
                                'periodo' => $periodo,
                                'email' => $email,
                                'asunto' => $asunto,
                                'fecha' => $fecha,
                                'cuerpo' => $cuerpo,
                                'parametro1' => $parametro1,
                                'parametro2' => $parametro2,
                                'parametro3' => $parametro3,
                                'parametro4' => $parametro4,
                                'emails' => $parametro1,
                                'rut' => (empty($rut)) ? 99999999 : $rut,
                                'mensaje_id' => $mensajeId,
                                'tipo_envio' => 'individual',
                                'evento' => 'enviado',
                                'evento_fecha' => NOW(),
                                'proveedor' => $proveedor,
                                'modulo' => 'ciclos',
                                'modulo_id' => $id,
                                'modulo_type' => 'App\Models\EnvioEmail',
                                'comunicacion_id' => $comunicacionId,
                                'comunicacion_ciclo_id' => $cicloId,
                                'user_id' => $user_id,
                                'cobro_id' => $cobro_id,
                                'empresa_id' => $empresa_id,
                                'deuda_id' => NULL,
                                'created_at' => NOW(),
                                'updated_at' => NOW()
                            ]);
                        }

                    }//FIN foreach($contactosCelulares as $contactoCelular)

                }

                if($totalResultado > 0)
                {
                    return false;                    
                }
            }
        }
    }

    public function ejecutaEnviosWhatsapp()
    {

        $metodo = "whatsapp";
        $accion = "automático";
        $estadoId = 1;
        $comunicaciones = Comunicacion::select("id", "tipo")->where("estado_id", "=", 1)->get();

        foreach($comunicaciones as $comunicacion)
        {

            $tipo  = $comunicacion->tipo;
            $comunicacionId = $comunicacion->id;
            $comunicacionesCiclos = ComunicacionesCiclo::with(['template'])
                                                    ->where("comunicacion_id", "=", $comunicacionId)
                                                    ->where("metodo", "=", $metodo)
                                                    ->where("accion", "=", $accion)
                                                    ->where("estado_id", "=", $estadoId)
                                                    ->orderBy("secuencia", "desc")
                                                    ->get();

            foreach($comunicacionesCiclos as $comunicacionCiclo)
            {
                $cicloId = $comunicacionCiclo->id;
                $metodo = $comunicacionCiclo->metodo;
                $secuencia = $comunicacionCiclo->secuencia;
                $evento = $comunicacionCiclo->evento;
                $estados = (empty($comunicacionCiclo->estados)) ? ["no leído"] : explode(",", $comunicacionCiclo->estados);
                $esperaTipo = $comunicacionCiclo->espera_tipo;
                $esperaTiempo = $comunicacionCiclo->espera_tiempo;
                $templateId = $comunicacionCiclo->template_id;
                $asunto = $comunicacionCiclo->asunto;
                $envioTitulo = $comunicacionCiclo->envio_titulo;
                $envioNombre = $comunicacionCiclo->envio_nombre;
                $respuestaTitulo = $comunicacionCiclo->respuesta_titulo;
                $respuestaNombre = $comunicacionCiclo->respuesta_nombre;
                $proveedor = $comunicacionCiclo->proveedor;

                $templateTipo = $comunicacionCiclo->template->tipo;
                $templateOrigen = $comunicacionCiclo->template->origen_contenido;
                $templateArchivo = $comunicacionCiclo->template->archivo;
                $templateTexto = $comunicacionCiclo->template->texto;
                $template = NULL;
                if( $templateTipo === 'whatsapp' && $templateOrigen === 'texto' )
                {
                    $template = $templateTexto;                    
                }elseif( $templateTipo === 'whatsapp' && $templateOrigen === 'template' )
                {
                    $template = $templateArchivo;
                }

                $variablesOrigen = $comunicacionCiclo->variables_origen;
                $variablesMatriz = $comunicacionCiclo->variables_matriz;
                $SelectCampos = [];
                $ValoresCampos = [];
                $TemplateCampos = [];
                
                if( !empty($variablesMatriz) )
                {
                    $matrizDencode = json_decode($variablesMatriz);
                    $p = 0;
                    foreach($matrizDencode as $temp => $origen)
                    {
                        $SelectCampos[$p] = $origen;
                        $TemplateCampos[$p] = $temp;
                        $p++;
                    }        
                }

                $periodoEnvio = EnvioEmail::select("periodo")->where("envio_emails.comunicacion_id", "=", $comunicacionId)->orderBy("periodo", "desc")->first();
                $periodoFiltro = $periodoEnvio->periodo;

                $emailsEnviados = EnvioEmail::with(['clienteRutWsp'])
                                            ->where("envio_emails.comunicacion_id", "=", $comunicacionId)
                                            ->whereIn("envio_emails.evento_2", $estados)
                                            ->where("envio_emails.periodo", "=", $periodoFiltro)
                                            ->where("envio_emails.canal", "=", $tipo)
                                            ->having(DB::Raw("DATEDIFF(NOW(), envio_emails.updated_at)"), ">=", $esperaTiempo)
                                            ->get();

                $totalResultado = $emailsEnviados->count();

                foreach($emailsEnviados as $e => $emailEnviado)
                {
                    
                    $contactosCelulares = $emailEnviado->clienteRutWsp->contactosCelulares;

                    $id = $emailEnviado->id;//"id" => 29702
                    $periodo = $emailEnviado->periodo;//"periodo" => "2026-03-01"
                    $email = $emailEnviado->email;//"email" => "acoloma@carlosherrera.cl"
                    $asunto = $emailEnviado->asunto;//"asunto" => "Nómina MetLife Seguro Póliza 76778 Periodo 2026-03-01"
                    $fecha = $emailEnviado->fecha;//"fecha" => "2026-03-24 22:15:55"
                    $cuerpo = $emailEnviado->cuerpo;//"cuerpo" => "info"
                    $parametro1 = $emailEnviado->parametro1;//"parametro1" => "Debitos_76778_77201840_20260301.xlsx"
                    $parametro2 = $emailEnviado->parametro2;
                    $parametro3 = $emailEnviado->parametro3;
                    $parametro4 = $emailEnviado->parametro4;
                    $rut = $emailEnviado->rut;//"rut" => 77201840
                    $user_id = $emailEnviado->user_id;//"user_id" => 3
                    $cobro_id = $emailEnviado->cobro_id;//"cobro_id" => 1
                    $empresa_id = $emailEnviado->empresa_id;//"empresa_id" => 1

                    $ValoresCampos = $this->getValoresCampos($variablesOrigen, $SelectCampos, $rut, $periodoFiltro, $emailEnviado);
                    
                    //ENVÍO LOS WSP
                    $wsp= new NotificacionesClass();

                    foreach($contactosCelulares as $contactoCelular)
                    {
                        $celular = $contactoCelular->valor;
                        $contenidoWSP = str_replace($TemplateCampos, $ValoresCampos,  $template);
                        $mensajeId = $wsp->enviarNotificacionWsp($proveedor, $celular, $contenidoWSP, $templateOrigen);

                        if( !empty($mensajeId) )
                        {

                            EnvioEmail::create([
                                'categoria' => 'envío whatsapp',
                                'canal' => $metodo,
                                'periodo' => $periodo,
                                'email' => $email,
                                'asunto' => $asunto,
                                'fecha' => $fecha,
                                'cuerpo' => $cuerpo,
                                'parametro1' => $parametro1,
                                'parametro2' => $parametro2,
                                'parametro3' => $parametro3,
                                'parametro4' => $parametro4,
                                'emails' => $parametro1,
                                'rut' => (empty($rut)) ? 99999999 : $rut,
                                'mensaje_id' => $mensajeId,
                                'tipo_envio' => 'individual',
                                'evento' => 'enviado',
                                'evento_fecha' => NOW(),
                                'proveedor' => $proveedor,
                                'modulo' => 'ciclos',
                                'modulo_id' => $id,
                                'modulo_type' => 'App\Models\EnvioEmail',
                                'comunicacion_id' => $comunicacionId,
                                'comunicacion_ciclo_id' => $cicloId,
                                'user_id' => $user_id,
                                'cobro_id' => $cobro_id,
                                'empresa_id' => $empresa_id,
                                'deuda_id' => NULL,
                                'created_at' => NOW(),
                                'updated_at' => NOW()
                            ]);
                        
                        }

                    }//FIN foreach($contactosCelulares as $contactoCelular)

                }

                if($totalResultado > 0)
                {
                    return false;                    
                }
            }
        }
    }

    public function getValoresCampos($variablesOrigen, $SelectCampos, $rut, $periodoFiltro, $emailEnviado): array
    {

        if($variablesOrigen === "envio-original")
        {
            foreach($SelectCampos as $c => $campo)
            {
                $ValoresCampos[$c] = $emailEnviado->$campo;
            }                        
        }elseif($variablesOrigen === "base-debitos")
        {

            $debito = Debito::select($SelectCampos)->where("rut", "=", $rut)->where("periodo", "=", $periodoFiltro)->first();
            foreach($SelectCampos as $c => $campo)
            {
                $ValoresCampos[$c] = $debito->$campo;
            }    

        }elseif($variablesOrigen === "base-personas")
        {

            $deuda = Deuda::select($SelectCampos)->where("rut", "=", $rut)->where("periodo", "=", $periodoFiltro)->first();
            foreach($SelectCampos as $c => $campo)
            {
                $ValoresCampos[$c] = $deuda->$campo;
            }    

        }

        return $ValoresCampos;

    }

}
