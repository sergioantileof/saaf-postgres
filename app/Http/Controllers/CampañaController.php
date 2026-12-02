<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Class\BrevoComunicacion;
use App\Models\Agrupador;
use App\Models\Bitacora;
use App\Models\BitacoraAlerta;
use App\Models\BitacoraTipo;
use App\Models\Cobro;
use App\Models\ConfiguracionesBandeja;
use App\Models\Deuda;
use App\Models\Email;
use App\Models\EmailArchivo;
use App\Models\EmailBandeja;
use App\Models\EmailMail;
use App\Models\EstadoModulo;
use App\Models\Subnomina;
use App\Models\Template;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use App\Support\ArchivoSeguro;

class CampañaController extends Controller
{

    public string $urlLogo;

    public function __construct()
    {
        $this->urlLogo = config('app.url') . 'assets/images/brand-logos/' . env('LOGO_COMPROBANTE');
    }
    
    public function gestionCampaña(Request $request)
    {
        $subnominas = NULL;
        $userOnLine = Auth::user();
        $usuarios = [];
        $rut = $request->input('rut');
        $poliza = $request->input('poliza');
        $estado = $request->input('estado');
        $razonSocial = $request->input('razon_social');
        $usuario = $request->input('usuario');
        $nuevos = $request->input('nuevos');
        $nomina = $request->input('nomina');
        $subnomina = $request->input('subnomina');

        $nominas = Cobro::where("categoria", "=", "campaña")->get();

        if(!empty($nomina))
        {
            $subnominas = Subnomina::where("cobro_id", "=", $nomina)->where("estado_id", "=", 1)->get();
        }

        $columnaEstados = Agrupador::where("modulo", "=", "tabla_deuda_estados")->orderBy("titulo", "asc")->get();
        $users = Deuda::leftJoin("users", "users.id", "=", "deudas.user_id")->select("user_id", "users.name", "users.lastname")->where("categoria", "=", "campaña")->distinct("user_id")->get();

        if(empty($usuario))
        {
            foreach($users as $user)
            {
                array_push($usuarios, $user->user_id);
            }
            $usuario = (in_array($userOnLine->id, $usuarios)) ? $userOnLine->id : NULL;
        }

        $datos = Deuda::with(['contactoscelular', 'contactoscelularnuevos'])->leftJoin("subnominas", "subnominas.id", "=", "deudas.subnomina_id")
                                ->select(
                                    "deudas.*", 
                                    "subnominas.archivo", 
                                    DB::Raw("(SELECT COUNT(*) FROM contactos WHERE contactos.cliente_id = deudas.cliente_id AND contactos.nuevo = '1' AND contactos.tipo = 'celular') as cantidadContactos")
                                )
                                ->where("categoria", "=", "campaña")
                                ->where("subnominas.estado_id", "=", "1")
                                ->when(!empty($rut), function($query) use($rut){  
                                    $query->where("deudas.rut", "=", $rut);
                                })
                                ->when(!empty($poliza), function($query) use($poliza){  
                                    $query->where("deudas.poliza", "=", $poliza);
                                })
                                ->when(!empty($estado), function($query) use($estado){  
                                    $query->where("deudas.estado", "=", $estado);
                                })
                                ->when(!empty($usuario), function($query) use($usuario){  
                                    $query->where("deudas.user_id", "=", $usuario);
                                })
                                ->when(!empty($nomina), function($query) use($nomina){  
                                    $query->where("deudas.cobro_id", "=", $nomina);
                                })
                                ->when(!empty($subnomina), function($query) use($subnomina){  
                                    $query->where("deudas.subnomina_id", "=", $subnomina);
                                })                                               
                                ->when(!empty($razonSocial), function($query) use($razonSocial){  
                                    $query->where("deudas.razon_social", "LIKE", "%".$razonSocial."%");
                                })
                                ->when($nuevos == 1, function($query){
                                    $query->having("cantidadContactos", ">=", 1);
                                })
                                ->orderBy("rut", "asc")
                                ->paginate(20);

        return view('web.campañas.gestion-listado', compact('nuevos', 'datos', 'nominas', 'rut', 'poliza', 'estado', 'razonSocial', 'usuario', 'columnaEstados', 'users', 'nomina', 'subnominas', 'subnomina'));
        
    }

    public function gestionCampañaAlertas(Request $request)
    {
        $userOnLine = Auth::user();
        $usuarios = [];
        $fechaHoy = date("Y-m-d 23:59:59");
        $rutF = $request->input('rut');
        $accionF = $request->input('accion');
        $estadoF = $request->input('estado');
        $iddeF = $request->input('idde');
        $tiempo = (empty($request->input('tiempo'))) ? "vencido" : $request->input('tiempo');

        if($tiempo == "todos")
        {
            $fechaHoy = NULL;
        }

        $estados = EstadoModulo::leftJoin("estados", "estado_modulos.estado_id", "=", "estados.id")
                                    ->select("estados.id", "estados.titulo")
                                    ->where("estado_modulos.modulo", "=", "alertas")
                                    ->orderBy("estados.titulo", "asc")
                                    ->get();
        $acciones = Agrupador::where("modulo", "=", "accion_alertas")->orderBy("titulo", "asc")->get();

        $users = BitacoraAlerta::leftJoin("users", "users.id", "=", "bitacora_alertas.user_id")
                                        ->select("bitacora_alertas.user_id", "users.name", "users.lastname")
                                        ->distinct("bitacora_alertas.user_id")
                                        ->get();

        if(empty($usuario))
        {
            foreach($users as $user)
            {
                array_push($usuarios, $user->user_id);
            }
            $usuario = (in_array($userOnLine->id, $usuarios)) ? $userOnLine->id : NULL;
        }

        $datos = BitacoraAlerta::when(!empty($rutF), function($query) use ($rutF){  
                                        $query->where("bitacora_alertas.rut", "=", $rutF);
                                    })
                                    ->when(!empty($accionF), function($query) use ($accionF){  
                                        $query->where("bitacora_alertas.accion", "=", $accionF);
                                    })
                                    ->when(!empty($estadoF), function($query) use ($estadoF){  
                                        $query->where("bitacora_alertas.estado_id", "=", $estadoF);
                                    })
                                    ->when(empty($estadoF), function($query) use ($estadoF){  
                                        $query->whereNotIn("bitacora_alertas.estado_id", [7, 12]);
                                    })
                                    ->when(!empty($iddeF), function($query) use ($iddeF){  
                                        $query->where("bitacora_alertas.deuda_id", "=", $iddeF);
                                    })
                                    ->when(!empty($usuario), function($query) use ($usuario){  
                                        $query->where("bitacora_alertas.user_id", "=", $usuario);
                                    })
                                    ->when(($tiempo == "vencido"), function($query) use ($fechaHoy){
                                        $query->where("bitacora_alertas.fecha", "<=", $fechaHoy);
                                    })
                                    ->when(($tiempo == "plazo"), function($query) use ($fechaHoy){
                                        $query->where("bitacora_alertas.fecha", ">", $fechaHoy);
                                    })
                                    ->orderBy("bitacora_alertas.fecha", "asc")
                                    ->paginate(10);

        return view('web.campañas.gestion-alertas')
                            ->with('datos', $datos)
                            ->with('estados', $estados)
                            ->with('acciones', $acciones)
                            ->with('rutF', $rutF)
                            ->with('accionF', $accionF)
                            ->with('estadoF', $estadoF)
                            ->with('usuario', $usuario)
                            ->with('users', $users)
                            ->with('tiempo', $tiempo);
    }

    public function gestionCampañaEnvioEmail(int $idDeuda)
    {
        $deuda = Deuda::find($idDeuda);
        $bandejas = EmailBandeja::where("visible", "=", "0")->orderBy("titulo", "ASC")->get();
        return view('web.campañas.enviar-email-bitacora', compact('deuda', 'bandejas'));
    }

    public function procesoGestionCampañaEnvioEmail(Request $request)
    {
        $ruta = 'archivos/emails/';
        $origen = 'plataforma';

        $request->validate([
            'asunto' => 'required|min:10',
            'nombre' => 'required|min:5',
            'email' => 'required|email',
            'mensaje' => 'required',
            'bandejaId' => 'required',
        ]);

        $deudaId = $request->input('deudaId');
        $asunto = $request->input('asunto');
        $nombre = ucwords($request->input('nombre'));
        $email = $request->input('email');
        $mensaje = $request->input('mensaje');
        $bandejaId = $request->input('bandejaId');

        $idSubcategoriaRequerimiento = ConfiguracionesBandeja::getConfiguracionAtributo($bandejaId, "idSubcategoriaRequerimiento");

        $bandeja = EmailBandeja::find($bandejaId);
        $deuda = Deuda::find($deudaId);

        $user = Auth::user();
        
        $emailSender = $bandeja->usuario;
        $nameSender = ucwords($user->name) . ' ' . ucwords($user->lastname);

        $emailProceso = new BrevoComunicacion();
        $emailProceso->setTemplateHTML(6);
        $emailProceso->setSender($emailSender, $nameSender);
        $emailProceso->setReplyTo($emailSender, $nameSender);
        $emailProceso->setContenidoVariable(['{Logo}', '{Nombre}', '{Mensaje}']);
        $emailProceso->setContenidoValores([$this->urlLogo, $nombre, $mensaje]);
        $emailProceso->setTags(['Campaña', 'Email']);
        $emailProceso->setAsunto($asunto);

        $usuario = $bandeja->usuario;
        $bandeja_id =  $bandeja->id;
        $mensajeId = NULL;
        $asunto = $asunto;
        $cuerpo = $mensaje;
        $fecha = NOW();
        $uid = NULL;
        $size = NULL;
        $leido = '0';
        $empresaId = $deuda->empresa_id;
        $cobroId = $deuda->cobro_id;
        $estadoId = 1;
        $respuesta_a = NULL;
        $Msgn = NULL;
        $idEmail = Email::createRespuesta($usuario, $bandeja_id, $mensajeId, $asunto, $cuerpo, $fecha, $uid, $size, $leido, $empresaId, $cobroId, $estadoId, $respuesta_a, $Msgn, $idSubcategoriaRequerimiento);

        if(!empty($request->file('archivo1')))
        {
            $archivo1 = $request->file('archivo1');
            $archivoNombreOriginal1 = ArchivoSeguro::nombre($archivo1); // SEGURIDAD: nombre saneado (sin rutas ni extensiones ejecutables)
            $archivoNombreNuevo1 = $idEmail.'_'.$archivoNombreOriginal1;
            $upload1 = $archivo1->storeAs($ruta, $archivoNombreNuevo1, 'raiz');
            $enviar1 = '0';
            $nombre1 = $archivoNombreNuevo1;
            $extension = $archivo1->extension();
            $size = $archivo1->getsize();
            $type = $archivo1->getMimeType();
            
            if($upload1){
                $emailArchivoId1 = EmailArchivo::createEmailArchivo($uid, $mensajeId, public_path($ruta), $nombre1, $extension, $type, $size, $idEmail, $empresaId, $cobroId, $origen, $enviar1);
            }
        }

        if(!empty($request->file('archivo2')))
        {
            $archivo2 = $request->file('archivo2');
            $archivoNombreOriginal2 = ArchivoSeguro::nombre($archivo2); // SEGURIDAD: nombre saneado (sin rutas ni extensiones ejecutables)
            $archivoNombreNuevo2 = $idEmail.'_'.$archivoNombreOriginal2;
            $upload2 = $archivo2->storeAs($ruta, $archivoNombreNuevo2, 'raiz');
            $enviar2 = '0';
            $nombre2 = $archivoNombreNuevo2;
            $extension = $archivo2->extension();
            $size = $archivo2->getsize();
            $type = $archivo2->getMimeType();
            
            if($upload2){
                $emailArchivoId2 = EmailArchivo::createEmailArchivo($uid, $mensajeId, public_path($ruta), $nombre2, $extension, $type, $size, $idEmail, $empresaId, $cobroId, $origen, $enviar2);
            }
        }

        if(!empty($request->file('archivo3')))
        {
            $archivo3 = $request->file('archivo3');
            $archivoNombreOriginal3 = ArchivoSeguro::nombre($archivo3); // SEGURIDAD: nombre saneado (sin rutas ni extensiones ejecutables)
            $archivoNombreNuevo3 = $idEmail.'_'.$archivoNombreOriginal3;
            $upload3 = $archivo3->storeAs($ruta, $archivoNombreNuevo3, 'raiz');
            $enviar3 = '0';
            $nombre3 = $archivoNombreNuevo3;
            $extension = $archivo3->extension();
            $size = $archivo3->getsize();
            $type = $archivo3->getMimeType();
            
            if($upload3){
                $emailArchivoId3 = EmailArchivo::createEmailArchivo($uid, $mensajeId, public_path($ruta), $nombre3, $extension, $type, $size, $idEmail, $empresaId, $cobroId, $origen, $enviar3);
            }
        }

        if(!empty($request->file('archivo4')))
        {
            $archivo4 = $request->file('archivo4');
            $archivoNombreOriginal4 = ArchivoSeguro::nombre($archivo4); // SEGURIDAD: nombre saneado (sin rutas ni extensiones ejecutables)
            $archivoNombreNuevo4 = $idEmail.'_'.$archivoNombreOriginal4;
            $upload4 = $archivo4->storeAs($ruta, $archivoNombreNuevo4, 'raiz');
            $enviar4 = '0';
            $nombre4 = $archivoNombreNuevo4;
            $extension = $archivo4->extension();
            $size = $archivo4->getsize();
            $type = $archivo4->getMimeType();
            
            if($upload4){
                $emailArchivoId4 = EmailArchivo::createEmailArchivo($uid, $mensajeId, public_path($ruta), $nombre4, $extension, $type, $size, $idEmail, $empresaId, $cobroId, $origen, $enviar4);
            }
        }

        if(isset($upload1)){
            $emailProceso->setAdjuntos(public_path($ruta.$nombre1), $nombre1);
        }
        
        if(isset($upload2)){
            $emailProceso->setAdjuntos(public_path($ruta.$nombre2), $nombre2);
        }
        
        if(isset($upload3)){
            $emailProceso->setAdjuntos(public_path($ruta.$nombre3), $nombre3);
        }

        if(isset($upload4)){
            $emailProceso->setAdjuntos(public_path($ruta.$nombre4), $nombre4);
        }

        $emailProceso->setTo($email, $nombre);
        $emailProceso->enviarEmailBrevo();
        $mensajeId = $emailProceso->getMensajeId();

        $tipo = 'to';
        list($usuario, $host) = explode('@', $email);
        //$nombre = $header['from'][$f]->personal;
        //$usuario = $header['from'][$f]->mailbox;
        //$host = $header['from'][$f]->host;
        $mail = $email;
        EmailMail::createEmailMail($tipo, $uid, $mensajeId, $nombre, $usuario, $host, $mail, $idEmail, $empresaId, $cobroId);
    
        $update['mensaje_id'] = $mensajeId;
        $update['parametro_1'] = $deuda->poliza;
        $update['parametro_2'] = $deuda->rut;
        Email::updateParametros($update, $idEmail);


        $updateEA['mensaje_id'] = $mensajeId;

        if(!empty($emailArchivoId1))
        {
            EmailArchivo::updateInfoEmailArchivo($emailArchivoId1, $updateEA);
        }
        
        if(!empty($emailArchivoId2))
        {
            EmailArchivo::updateInfoEmailArchivo($emailArchivoId2, $updateEA);
        }

        if(!empty($emailArchivoId3))
        {
            EmailArchivo::updateInfoEmailArchivo($emailArchivoId3, $updateEA);
        }

        if(!empty($emailArchivoId4))
        {
            EmailArchivo::updateInfoEmailArchivo($emailArchivoId4, $updateEA);
        }

        //INICIO Generar registro de bitácora
        $bitacoraTipo = BitacoraTipo::where("clasificacion", "=", "envio-email-individual-campaña")->where("cobro_id", "=", $cobroId)->first();
        $datoBitacora = [
            'bitacora_tipo_id' => $bitacoraTipo->id,
            'categoria' => $bitacoraTipo->descripcion,
            'fecha' => $fecha,
            'glosa' => $asunto . " ID Detalle: " . $deudaId,
            'parametro1' => $deudaId,
            'parametro2' => $mensajeId,
            'parametro3' => NULL,
            'parametro4' => NULL,
            'rut' => NULL,
            'texto' => $mensaje,
            'clasificacion' => 'email',
            'modulo' =>'requerimiento',
            'modulo_id' => $deudaId,
            'modulo_type' => 'App\Models\Deuda',
            'cobro_id' => $cobroId,
            'empresa_id' => $empresaId,
        ];
        Bitacora::createBitacora($datoBitacora);
        //FIN Generar registro de bitácora
        
        $mensaje = 'Email Enviado: ' . $asunto;

        Session::flash('mensaje', $mensaje);
        return redirect()->route('bitacoras.show', $deudaId);

    }

    public function gestionCampañaTemplate(int $idDeuda, int $idTemplate = 0)
    {
        $deuda = Deuda::find($idDeuda);
        $bandejas = EmailBandeja::where("visible", "=", "0")->get();
        $templates = Template::where("publico", "=", "1")->orderBy("nombre", "ASC")->get();
        
        if(!empty($idTemplate) && $idTemplate !== 0)
        {
            $template = Template::find($idTemplate);
            $templateArchivo = $template->archivo;
            $templateRuta = public_path("templates/".$templateArchivo);
            $contenido = file_get_contents($templateRuta);

        }else{
            $contenido = NULL;
        }

        return view('web.campañas.enviar-email-bitacora-template', compact('deuda', 'bandejas', 'templates', 'contenido', 'idTemplate'));

    }

    public function procesoGestionCampañaTemplateEnvioEmail(Request $request)
    {
        $ruta = 'archivos/emails/';
        $origen = 'plataforma';

        $request->validate([
            'asunto' => 'required|min:10',
            'nombre' => 'required|min:5',
            'email' => 'required|email',
            //'mensaje' => 'required',
            'bandejaId' => 'required',
            'templateId' => 'required',
        ]);

        $deudaId = $request->input('deudaId');
        $asunto = $request->input('asunto');
        $nombre = ucwords($request->input('nombre'));
        $email = $request->input('email');
        $bandejaId = $request->input('bandejaId');
        $templateId = $request->input('templateId');
        $contenido = NULL;

        $bandeja = EmailBandeja::find($bandejaId);
        $deuda = Deuda::find($deudaId);


        $template = Template::find($templateId);
        $templateArchivo = $template->archivo;
        $templateRuta = public_path("templates/".$templateArchivo);
        $contenido = str_replace(['{Logo}', '{NOMBRE}'], [$this->urlLogo, $nombre], file_get_contents($templateRuta));

        $mensaje = $contenido;

        $user = Auth::user();
        
        $emailSender = $bandeja->usuario;
        $nameSender = ucwords($user->name) . ' ' . ucwords($user->lastname);

        $emailProceso = new BrevoComunicacion();
        $emailProceso->setTemplateHTML($templateId);
        $emailProceso->setSender($emailSender, $nameSender);
        $emailProceso->setReplyTo($emailSender, $nameSender);        
        $emailProceso->setContenidoVariable(['{Logo}', '{NOMBRE}']);
        $emailProceso->setContenidoValores([$this->urlLogo, $nombre]);
        $emailProceso->setTags(['Campaña', 'Email', 'Template-'.$templateId]);
        $emailProceso->setAsunto($asunto);

        $usuario = $bandeja->usuario;
        $bandeja_id =  $bandeja->id;
        $mensajeId = NULL;
        $asunto = $asunto;
        $cuerpo = $mensaje;
        $fecha = NOW();
        $uid = NULL;
        $size = NULL;
        $leido = '0';
        $empresaId = $deuda->empresa_id;
        $cobroId = $deuda->cobro_id;
        $estadoId = 1;
        $respuesta_a = NULL;
        $Msgn = NULL;
        $idEmail = Email::createRespuesta($usuario, $bandeja_id, $mensajeId, $asunto, $cuerpo, $fecha, $uid, $size, $leido, $empresaId, $cobroId, $estadoId, $respuesta_a, $Msgn);

        if(!empty($request->file('archivo1')))
        {
            $archivo1 = $request->file('archivo1');
            $archivoNombreOriginal1 = ArchivoSeguro::nombre($archivo1); // SEGURIDAD: nombre saneado (sin rutas ni extensiones ejecutables)
            $archivoNombreNuevo1 = $idEmail.'_'.$archivoNombreOriginal1;
            $upload1 = $archivo1->storeAs($ruta, $archivoNombreNuevo1, 'raiz');
            $enviar1 = '0';
            $nombre1 = $archivoNombreNuevo1;
            $extension = $archivo1->extension();
            $size = $archivo1->getsize();
            $type = $archivo1->getMimeType();
            
            if($upload1){
                $emailArchivoId1 = EmailArchivo::createEmailArchivo($uid, $mensajeId, public_path($ruta), $nombre1, $extension, $type, $size, $idEmail, $empresaId, $cobroId, $origen, $enviar1);
            }
        }

        if(!empty($request->file('archivo2')))
        {
            $archivo2 = $request->file('archivo2');
            $archivoNombreOriginal2 = ArchivoSeguro::nombre($archivo2); // SEGURIDAD: nombre saneado (sin rutas ni extensiones ejecutables)
            $archivoNombreNuevo2 = $idEmail.'_'.$archivoNombreOriginal2;
            $upload2 = $archivo2->storeAs($ruta, $archivoNombreNuevo2, 'raiz');
            $enviar2 = '0';
            $nombre2 = $archivoNombreNuevo2;
            $extension = $archivo2->extension();
            $size = $archivo2->getsize();
            $type = $archivo2->getMimeType();
            
            if($upload2){
                $emailArchivoId2 = EmailArchivo::createEmailArchivo($uid, $mensajeId, public_path($ruta), $nombre2, $extension, $type, $size, $idEmail, $empresaId, $cobroId, $origen, $enviar2);
            }
        }

        if(!empty($request->file('archivo3')))
        {
            $archivo3 = $request->file('archivo3');
            $archivoNombreOriginal3 = ArchivoSeguro::nombre($archivo3); // SEGURIDAD: nombre saneado (sin rutas ni extensiones ejecutables)
            $archivoNombreNuevo3 = $idEmail.'_'.$archivoNombreOriginal3;
            $upload3 = $archivo3->storeAs($ruta, $archivoNombreNuevo3, 'raiz');
            $enviar3 = '0';
            $nombre3 = $archivoNombreNuevo3;
            $extension = $archivo3->extension();
            $size = $archivo3->getsize();
            $type = $archivo3->getMimeType();
            
            if($upload3){
                $emailArchivoId3 = EmailArchivo::createEmailArchivo($uid, $mensajeId, public_path($ruta), $nombre3, $extension, $type, $size, $idEmail, $empresaId, $cobroId, $origen, $enviar3);
            }
        }

        if(!empty($request->file('archivo4')))
        {
            $archivo4 = $request->file('archivo4');
            $archivoNombreOriginal4 = ArchivoSeguro::nombre($archivo4); // SEGURIDAD: nombre saneado (sin rutas ni extensiones ejecutables)
            $archivoNombreNuevo4 = $idEmail.'_'.$archivoNombreOriginal4;
            $upload4 = $archivo4->storeAs($ruta, $archivoNombreNuevo4, 'raiz');
            $enviar4 = '0';
            $nombre4 = $archivoNombreNuevo4;
            $extension = $archivo4->extension();
            $size = $archivo4->getsize();
            $type = $archivo4->getMimeType();
            
            if($upload4){
                $emailArchivoId4 = EmailArchivo::createEmailArchivo($uid, $mensajeId, public_path($ruta), $nombre4, $extension, $type, $size, $idEmail, $empresaId, $cobroId, $origen, $enviar4);
            }
        }

        if(isset($upload1)){
            $emailProceso->setAdjuntos(public_path($ruta.$nombre1), $nombre1);
        }
        
        if(isset($upload2)){
            $emailProceso->setAdjuntos(public_path($ruta.$nombre2), $nombre2);
        }
        
        if(isset($upload3)){
            $emailProceso->setAdjuntos(public_path($ruta.$nombre3), $nombre3);
        }

        if(isset($upload4)){
            $emailProceso->setAdjuntos(public_path($ruta.$nombre4), $nombre4);
        }

        $emailProceso->setTo($email, $nombre);
        $emailProceso->enviarEmailBrevo();
        $mensajeId = $emailProceso->getMensajeId();


        $tipo = 'to';
        list($usuario, $host) = explode('@', $email);
        //$nombre = $header['from'][$f]->personal;
        //$usuario = $header['from'][$f]->mailbox;
        //$host = $header['from'][$f]->host;
        $mail = $email;
        EmailMail::createEmailMail($tipo, $uid, $mensajeId, $nombre, $usuario, $host, $mail, $idEmail, $empresaId, $cobroId);
    
        $update['mensaje_id'] = $mensajeId;
        $update['parametro_1'] = $deuda->poliza;
        $update['parametro_2'] = $deuda->rut;
        Email::updateParametros($update, $idEmail);

        $updateEA['mensaje_id'] = $mensajeId;

        if(!empty($emailArchivoId1))
        {
            EmailArchivo::updateInfoEmailArchivo($emailArchivoId1, $updateEA);
        }
        
        if(!empty($emailArchivoId2))
        {
            EmailArchivo::updateInfoEmailArchivo($emailArchivoId2, $updateEA);
        }

        if(!empty($emailArchivoId3))
        {
            EmailArchivo::updateInfoEmailArchivo($emailArchivoId3, $updateEA);
        }

        if(!empty($emailArchivoId4))
        {
            EmailArchivo::updateInfoEmailArchivo($emailArchivoId4, $updateEA);
        }

        //INICIO Generar registro de bitácora
        $bitacoraTipo = BitacoraTipo::where("clasificacion", "=", "envio-email-individual-campaña")->where("cobro_id", "=", $cobroId)->first();
        $datoBitacora = [
            'bitacora_tipo_id' => $bitacoraTipo->id,
            'categoria' => $bitacoraTipo->descripcion,
            'fecha' => $fecha,
            'glosa' => $asunto . " ID Detalle: " . $deudaId,
            'parametro1' => $deudaId,
            'parametro2' => $mensajeId,
            'parametro3' => NULL,
            'parametro4' => NULL,
            'rut' => NULL,
            'texto' => $mensaje,
            'clasificacion' => 'email',
            'modulo' =>'requerimiento',
            'modulo_id' => $deudaId,
            'modulo_type' => 'App\Models\Deuda',
            'cobro_id' => $cobroId,
            'empresa_id' => $empresaId,
        ];
        Bitacora::createBitacora($datoBitacora);
        //FIN Generar registro de bitácora
        
        $mensaje = 'Email Enviado: ' . $asunto;

        Session::flash('mensaje', $mensaje);
        return redirect()->route('bitacoras.show', $deudaId);

    }

    public function gestionarAlerta(int $idAlerta)
    {
        $users = User::orderBy("name", "asc")->get();
        $estados = EstadoModulo::leftJoin("estados", "estado_modulos.estado_id", "=", "estados.id")
                                ->select("estados.id", "estados.titulo")
                                ->where("estado_modulos.modulo", "=", "alertas")
                                ->orderBy("estados.titulo", "asc")
                                ->get();
        $acciones = Agrupador::where("modulo", "=", "accion_alertas")->orderBy("titulo", "asc")->get();
        $alerta = BitacoraAlerta::where("id", "=", $idAlerta)->first();
        return view('web.campañas.gestionar-alerta')->with('alerta', $alerta)->with('estados', $estados)->with('acciones', $acciones)->with('users', $users);

    }

    public function procesoGestionarAlerta(Request $request)
    {

        $rules = [
            'estado_id' => 'required',
            'fecha' => 'required',
            'hora' => 'required',
            'rut' => 'required',
            'usuario' => 'required',
            ];

        $request->validate($rules);

        $idAlerta = $request->input('id');
       
        //$insert['accion'] = $request->input('accion');
        $insert['fecha'] = $request->input('fecha').' '.$request->input('hora');
        $insert['rut'] = $request->input('rut');
        $insert['celular'] = $request->input('celular');
        $insert['email'] = $request->input('email');
        $insert['parametro1'] = $request->input('parametro1');
        $insert['parametro2'] = $request->input('parametro2');
        $insert['texto'] = $request->input('texto');
        $insert['user_id'] = $request->input('usuario');
        $insert['estado_id'] = $request->input('estado_id');
        $insert['updated_at'] = NOW();

        BitacoraAlerta::updateBitacoraAlerta($idAlerta, $insert);

        session()->flash('mensaje', 'Alerta modificada con éxito');
        return redirect()->route('cobros.gestion.campaña.alertas');
            
    }

    public function crearAlerta(int $idDeuda)
    {
        $users = User::orderBy("name", "asc")->get();
        $estados = EstadoModulo::leftJoin("estados", "estado_modulos.estado_id", "=", "estados.id")
                                ->select("estados.id", "estados.titulo")
                                ->where("estado_modulos.modulo", "=", "alertas")
                                ->orderBy("estados.titulo", "asc")
                                ->get();
        $acciones = Agrupador::where("modulo", "=", "accion_alertas")->orderBy("titulo", "asc")->get();
        $deuda = Deuda::where('id', $idDeuda)->first();

        return view('web.campañas.crear-alerta')->with('deuda', $deuda)->with('estados', $estados)->with('acciones', $acciones)->with('users', $users);

    }
    
    public function procesoCrearAlerta(Request $request)
    {

        $rules = [
            'accion' => 'required',
            'fecha' => 'required',
            'hora' => 'required',
            'rut' => 'required',
            'usuario' => 'required',
            'texto' => 'required',
            ];

        $request->validate($rules);

        $insert['accion'] = $request->input('accion');
        $insert['fecha'] = $request->input('fecha').' '.$request->input('hora');
        $insert['rut'] = $request->input('rut');
        $insert['celular'] = $request->input('celular');
        $insert['email'] = $request->input('email');
        $insert['parametro1'] = $request->input('parametro1');
        $insert['parametro2'] = $request->input('parametro2');
        $insert['texto'] = $request->input('texto');
        $insert['deuda_id'] = $request->input('deuda_id');
        $insert['user_id'] = $request->input('usuario');
        $insert['estado_id'] = 4;
        $insert['created_at'] = NOW();
        $insert['updated_at'] = NOW();

        BitacoraAlerta::createBitacoraAlerta($insert);

        session()->flash('mensaje', 'Alerta creada con éxito');
        return redirect()->route('cobros.gestion.campaña');
            
    }
}