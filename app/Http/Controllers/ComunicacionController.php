<?php

namespace App\Http\Controllers;

use App\Class\NotificacionesClass;
use App\Jobs\EnvioEmailComunicacion;
use App\Models\Comunicacion;
use App\Models\ComunicacionesCiclo;
use App\Models\Configuracion;
use App\Models\Debito;
use App\Models\Deuda;
use App\Models\Documento;
use App\Models\EnvioEmail;
use App\Models\Template;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Traits\DiscoConexion;
use App\Support\SqlSeguro;

class ComunicacionController extends Controller
{
    
    use DiscoConexion;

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
                                            ->having(DB::Raw(\App\Support\SqlCompat::diasEntre("NOW()", "envio_emails.updated_at")), ">=", $esperaTiempo)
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
                                            ->having(DB::Raw(\App\Support\SqlCompat::diasEntre("NOW()", "envio_emails.updated_at")), ">=", $esperaTiempo)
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
                                            ->having(DB::Raw(\App\Support\SqlCompat::diasEntre("NOW()", "envio_emails.updated_at")), ">=", $esperaTiempo)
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

    public function getValoresCampos(string $variablesOrigen, array $SelectCampos, int $rut, string $periodoFiltro, object $emailEnviado): array
    {

        $ValoresCampos = [];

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

    // MÉTODOS PARA EL ENVÍO DE EMAILS 

    public function ejecutarEnvioComunicacionesProgramadas(int $idAgenda, int $comunicacionCicloId, int $subnominaId, array $configuraciones, int $userId)
    {

        $modulo_type = NULL;
        $Proceso = "Proceso de envío de comunicaciones";
        $modulo = "comunicaciones";
        $categoria = "ciclo $comunicacionCicloId";
        
        $comunicacionCiclo = ComunicacionesCiclo::with(['comunicacion'])->where("id", "=", $comunicacionCicloId)->where("estado_id", "=", 1)->first();

        $comunicacionId = $comunicacionCiclo->comunicacion->id;
        $comunicacionCobroId = $comunicacionCiclo->comunicacion->cobro_id;
        $comunicacionEmpresaId = $comunicacionCiclo->comunicacion->nomina->empresa_id;
        $metodo = $comunicacionCiclo->metodo;
        $accion = $comunicacionCiclo->accion;
        $secuencia = $comunicacionCiclo->secuencia;
        $evento = $comunicacionCiclo->evento;
        $estados = $comunicacionCiclo->estados;
        $espera_tipo = $comunicacionCiclo->espera_tipo;
        $espera_tiempo = $comunicacionCiclo->espera_tiempo;

        $template_id = $comunicacionCiclo->template_id;
        $asunto = $comunicacionCiclo->asunto;
        $envio_titulo = $comunicacionCiclo->envio_titulo;
        $envio_nombre = $comunicacionCiclo->envio_nombre;
        $respuesta_titulo = $comunicacionCiclo->respuesta_titulo;
        $respuesta_nombre = $comunicacionCiclo->respuesta_nombre;
        $proveedor = $comunicacionCiclo->proveedor;
        $variables = $comunicacionCiclo->variables;
        $variables_origen = $comunicacionCiclo->variables_origen;
        $variables_matriz = $comunicacionCiclo->variables_matriz;
        $archivos_adjuntos = $comunicacionCiclo->archivos_adjuntos;
        $archivos_dinamicos = $comunicacionCiclo->archivos_dinamicos;

        $diskPublic = Storage::disk("public");
        $rutaPublic = "debitosTemporal/";

        $atributoNombreArchivo = Configuracion::getConfiguracionAtributo($comunicacionCicloId, [16], "atributoNombreArchivo");
        // SEGURIDAD: el nombre de columna se valida contra la tabla deudas (evita inyección SQL).
        $atributoNombreArchivo = SqlSeguro::columnaOpcional('deudas', is_scalar($atributoNombreArchivo) ? (string) $atributoNombreArchivo : null);
        //Obtener el Storage
        $idDiscoAlmacenamientoServer = Configuracion::getConfiguracionAtributo($comunicacionCicloId, [16], "idDiscoAlmacenamientoServer");
        $diskServerRespuesta = $this->getDiscoById($idDiscoAlmacenamientoServer);
        $diskServer = $diskServerRespuesta['disk'];
        $rutaDiscoServer = ( (($diskServerRespuesta['ruta'] === '/' || empty($diskServerRespuesta['ruta'])) && !empty($rutaAlmacenamientoServer) ) ) ? $rutaAlmacenamientoServer : $diskServerRespuesta['ruta'];
        //Si no existe el disco de sale del proceso finalizandolo con error
        if($diskServer == null)
        {
            $Asunto = $Proceso;
            $Tags = ["Procesos"];
            $EmailUsers = ["sergio@antileo.cl"];
            $EstadoId = 17;
            $Titulo = "error en disco";
            $Mensaje = "No existe el disco de conexión de Servidor con el ID: $idDiscoAlmacenamientoServer";
            $Contenido = ['Proceso: ', $Proceso, 'Coclo Id: ', $comunicacionCicloId, 'Mensaje: ', $Mensaje];
            NotificacionesClass::enviarNotificacionProceso($comunicacionCobroId, $Asunto, $Tags, $Contenido, $EmailUsers, NULL, NULL, NULL, NULL, NULL);
            //NotificacionesClass::enviarNotificacionProceso($comunicacionCobroId, $Asunto, $Tags, $Contenido, $EmailUsers, $IdAgenda, $EstadoId, $Mensaje, $Titulo, $categoriaAgenda);
            return false;
        }

        $existeDirectorio = $diskServer->exists($rutaDiscoServer);

        $template = Template::where("id", "=", $template_id)->first();
        if(empty($template))
        {
            echo "Template no existe para el Id: $template_id" . PHP_EOL;
            return false;
        }
        $templateTexto = $template->texto;
        $templateArchivo = $template->archivo;
        $pathTemplate = public_path("templates/".$templateArchivo); 
        $templateArchivoContenido = file_get_contents($pathTemplate);

        $variablesString = [];
        $variablesCampos = [];
        $variablesGroupBy = [];
        $archivosAdjuntos = [];

        if( !empty($variables_matriz) )
        {
            $variables_matriz = json_decode($variables_matriz);
        }

        $variablesString[] = '{Email}';

        foreach($variables_matriz as $nombreVariable => $origenVariable)
        {
            $variablesString[] = $nombreVariable;
            $variablesCampos[] = $origenVariable;
            $variablesSelect[] = DB::raw($origenVariable);
        }
        
        $periodoInArray = in_array("periodo", $variablesCampos);
        $rutInArray = in_array("rut", $variablesCampos);
        $polizaInArray = in_array("poliza", $variablesCampos);
        $contratoInArray = in_array("contrato", $variablesCampos);

        $variablesSelect[] = DB::raw("id");
        $variablesGroupBy[] = DB::raw("id");

        if(!$periodoInArray) 
        {
            $variablesSelect[] = DB::raw("periodo");
            $variablesGroupBy[] = DB::raw("periodo");
        }
        
        if(!$rutInArray)
        {
            $variablesSelect[] = DB::raw("rut");
            $variablesGroupBy[] = DB::raw("rut");
        }   
        
        $variablesSelect[] = DB::raw("cliente_id");
        $variablesGroupBy[] = DB::raw("cliente_id");

        if($variables_origen === "base-personas")
        {

            if(!$polizaInArray)
            {
                $variablesSelect[] = DB::raw("poliza");
                $variablesGroupBy[] = DB::raw("poliza");
            }      

            $variablesSelect[] = DB::raw("(SELECT COUNT(contactos.id) FROM contactos WHERE LTRIM(contactos.codigo) = LTRIM(deudas.$atributoNombreArchivo) AND contactos.cliente_id = deudas.cliente_id AND contactos.estado_id = 1) as cantidadcontactos");
            $having = DB::raw("(SELECT COUNT(contactos.id) FROM contactos WHERE LTRIM(contactos.codigo) = LTRIM(deudas.$atributoNombreArchivo) AND contactos.cliente_id = deudas.cliente_id AND contactos.estado_id = 1)");

            $modulo_type = 'App\Models\Deuda';

            $datos = Deuda::with(['clienteRut', 'contactosemails'])
                                ->select($variablesSelect)
                                ->where("cobro_id", "=", $comunicacionCobroId)
                                ->where("subnomina_id", "=", $subnominaId)
                                ->inRandomOrder()
                                ->groupBy($variablesGroupBy)
                                ->having("cantidadcontactos", ">", 0)
                                ->limit(1)
                                ->get();

        }elseif($variables_origen === "base-debitos")
        {

            if(!$contratoInArray)
            {
                $variablesSelect[] = DB::raw("contrato");
                $variablesGroupBy[] = DB::raw("contrato");
            }
            
            $variablesSelect[] = DB::raw("(SELECT COUNT(contactos.id) FROM contactos WHERE LTRIM(contactos.codigo) = LTRIM(debitos.contrato) AND contactos.cliente_id = debitos.cliente_id AND contactos.estado_id = 1) as cantidadcontactos");
            $having = DB::raw("(SELECT COUNT(contactos.id) FROM contactos WHERE LTRIM(contactos.codigo) = LTRIM(debitos.contrato) AND contactos.cliente_id = debitos.cliente_id AND contactos.estado_id = 1)");

            $modulo_type = 'App\Models\Debito';

            $datos = Debito::with(['clienteRut', 'contactosemails'])
                                ->select($variablesSelect)
                                ->where("cobro_id", "=", $comunicacionCobroId)
                                ->where("subnomina_id", "=", $subnominaId)
                                //->whereIn("contrato", ["00000020000000", "00000070000000"])
                                //->limit(2)
                                ->groupBy($variablesGroupBy)
                                ->having($having, ">", 0)
                                ->get();

        }

        $datosTotales = $datos->count();
        
        foreach($datos as $d => $dato)
        {

            if( !empty($archivos_adjuntos) )
            {
                $archivosAdjuntos = json_decode($archivos_adjuntos);
                foreach($archivosAdjuntos as $archivo => $ruta)
                {
                    $existeArchivo = file_exists($ruta);
                
                    if(!$existeArchivo)
                    {
                        echo "Archivo $archivo no existe en la ruta definida" . PHP_EOL;
                        return false;
                    }
                }        
            }

            //Variables predefinidas
            $id = $dato->id;
            $periodo = $dato->periodo;
            $rut = $dato->rut;
            $poliza = (isset($dato->poliza)) ? $dato->poliza : $dato->contrato;

            $variableDatos = [];
            $cliente = $dato->cliente;
            $contactosEmails = $dato->contactosemails;
            $contactosEmailsTotales = $contactosEmails->count();
            //$email = ($contactosEmailsTotales >= 1) ? $contactosEmails[0]->valor : NULL;

            foreach($contactosEmails as $contactosEmail)
            {
                $email = $contactosEmail->valor;
                if( !empty($email) )
                {
                    if($archivos_dinamicos == true)
                    {

                        $documentos = Documento::where("rut", "=", $rut)->where("parametro1", "=", $poliza)->where("parametro3", "=", $periodo)->get();
                        
                        foreach($documentos as $documento)
                        {
                            $titulo = $documento->titulo;
                            $ruta = $documento->ruta;
                            $storage = $documento->storage;
                            $rutaDescarga = NULL;

                            if( $storage == 'servidor')
                            {
                                $existeArchivo = file_exists($ruta.$titulo);
                                
                            }elseif( $storage == 'disco')
                            {
                                $existeArchivo = $diskServer->exists($ruta.$titulo);
                                $diskPublic->put($rutaPublic.$titulo, $diskServer->get($ruta.$titulo));
                                $rutaDescarga = $diskPublic->path($rutaPublic.$titulo);

                            }

                            if($existeArchivo)
                            {
                                $archivosAdjuntos[$titulo] = (empty($rutaDescarga)) ? $ruta.$titulo : $rutaDescarga;
                            }

                        }

                    }
                    $matrizEnvioEmail = [
                        'categoria' => $categoria,
                        'metodo' => $metodo,
                        'periodo' => $periodo,
                        'rut' => $rut,
                        'proveedor' => $proveedor,
                        'modulo' => $modulo,
                        'id' => $id,
                        'modulo_type' => $modulo_type,
                        'userId' => $userId,
                        'comunicacionCobroId' => $comunicacionCobroId,
                        'comunicacionEmpresaId' => $comunicacionEmpresaId,
                        'comunicacionId' => $comunicacionId,
                        'comunicacionCicloId' => $comunicacionCicloId,
                    ];
                    EnvioEmailComunicacion::dispatch($email, $dato, $envio_titulo, $envio_nombre, $respuesta_titulo, $respuesta_nombre, $template_id, $variablesString, $variableDatos, $asunto, $variablesCampos, $matrizEnvioEmail, $archivosAdjuntos);
                    
                    $archivosAdjuntos = [];

                }

            }

        }

    }    
}
