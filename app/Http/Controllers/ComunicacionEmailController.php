<?php

namespace App\Http\Controllers;

use App\Class\BrevoComunicacion;
use App\Mail\EnvioCampanaDinamicaMailable;
use App\Models\Bitacora;
use App\Models\BitacoraProceso;
use App\Models\BitacoraTipo;
use App\Models\Cobro;
use App\Models\Contacto;
use App\Models\DatosCierre;
use App\Models\Destinatario;
use App\Models\Deuda;
use App\Models\Email;
use App\Models\EnvioEmail;
use App\Models\CampaignRequirement;
use Brevo\Client\Configuration;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;

class ComunicacionEmailController extends Controller
{

    public function emailCampana(Request $request)
    {
        $request = $request->all();
        $categoria = $request["categoria"];
        $email_cliente_tipo = $request["email_cliente_tipo"];
        $subnomina_id = $request["subnomina_id"];
        $cobro_id = $request["cobro_id"];
        $periodo = $request["periodo"];

        $user = Auth::user();

        $cobro = Cobro::where('id', $cobro_id)->first();

        $empresa_id = $cobro->empresa_id;
        $periodoArch = str_replace(array("/", "-"), "", $periodo);


        $clientesPeriodos = Deuda::leftJoin("clientes", "clientes.rut", "deudas.rut")
                                    ->select(
                                        DB::raw("DISTINCT deudas.poliza AS poliza"),
                                        DB::raw("deudas.rut as rut"),
                                        DB::raw("deudas.nombres as nombres"),
                                        DB::raw("deudas.apellidos_1 as apellidos_1"),
                                        DB::raw("deudas.apellidos_2 as apellidos_2"),
                                        DB::raw("deudas.disponible_3 as disponible_3"),
                                        DB::raw("deudas.codigo_respuesta_1 as codigo_respuesta_1"),
                                        DB::raw("deudas.template_id as template_id"),
                                        DB::raw("clientes.id as cliente_id"),
                                        DB::raw("(SELECT COUNT(contactos.id) FROM contactos WHERE contactos.codigo = poliza AND contactos.cliente_id = cliente_id AND contactos.estado_id = 1) as contactos"),
                                    )
                                    ->where('deudas.cobro_id', $cobro_id)
                                    ->where('deudas.periodo', $periodo)
                                    ->whereNotNull('clientes.id')
                                    ->where(DB::raw("(SELECT COUNT(contactos.id) FROM contactos WHERE contactos.codigo = poliza AND contactos.cliente_id = cliente_id AND contactos.estado_id = 1)"), ">", "0")
                                    ->get();


        foreach($clientesPeriodos as $clientePeriodo)
        {

            $poliza = $clientePeriodo->poliza;
            $rut = $clientePeriodo->rut;
            $nombres = strtolower($clientePeriodo->nombres);
            $apellidos_1 = strtolower($clientePeriodo->apellidos_1);
            $apellidos_2 = strtolower($clientePeriodo->apellidos_2);
            $disponible_3 = strtolower($clientePeriodo->disponible_3);
            $codigo_respuesta_1 = strtolower($clientePeriodo->codigo_respuesta_1);
            $cliente_id = $clientePeriodo->cliente_id;
            $contactos = $clientePeriodo->contactos;
            $template_id = $clientePeriodo->template_id;

            $contactos = Contacto::select(
                                            "contactos.nombre",
                                            "contactos.valor",
                                            "contactos.destino",
                                            "contactos.codigo"
                                            )
                                        ->where('contactos.cobro_id', $cobro_id)
                                        ->where('contactos.cliente_id', $cliente_id)
                                        ->where('contactos.codigo', $poliza)
                                        ->where('contactos.tipo', "email")
                                        ->where('contactos.estado_id', 1)
                                        ->get();

                foreach($contactos as $contacto) {

                    $email = $contacto->valor;
                    
                    $parametro1 = $poliza;
                    $parametro2 = $periodoArch;
                    $parametro3 = $contacto->valor;
                    $parametro4 = NULL;

                    $enviado = EnvioEmail::where('envio_emails.email', $email)
                                            ->where('envio_emails.parametro2', $periodoArch)
                                            ->where('envio_emails.parametro4', $poliza)
                                            ->where('envio_emails.rut', $rut)
                                            ->where('envio_emails.categoria', 'envío débito')
                                            ->get()
                                            ->count();

                    if( $enviado == 0 )
                    {

                        $envio = EnvioEmail::create([
                            'categoria' => 'envío débito',
                            'periodo' => $periodoArch,
                            'email' => $email,
                            'asunto' => 'Nómina MetLife Seguro Póliza ' . $poliza,
                            'fecha' => now(),
                            'cuerpo' => 'info',
                            'parametro1' => $parametro1,
                            'parametro2' => $parametro2,
                            'parametro3' => $parametro3,
                            'parametro4' => $parametro4,
                            'emails' => $email,
                            'rut' => $rut,
                            'mensaje_id' => NULL,
                            'tipo_envio' => 'masivo',
                            'evento' => 'enviado',
                            'evento_fecha' => now(),
                            'modulo' => 'deuda',
                            'modulo_id' => $cobro_id,
                            'modulo_type' => 'App\Models\Deuda',
                            'user_id' => $user->id,
                            'cobro_id' => $cobro_id,
                            'empresa_id' => $empresa_id,
                            'deuda_id' => 1,
                            'created_at' => now(),
                            'updated_at' => now()
                        ]);

                            $id_envio = $envio->id;
                            $mensaje_id = $id_envio.'-'.$rut.'-'.$periodo.'@serviex.cl';
                            $asunto = ucwords($nombres) . ", el compromiso está más fuerte que nunca";

                            $datos["nombre_socio"] = ucwords($nombres);
                            $datos["fecha_ultimo_aporte"] = ucwords($disponible_3);
                            $datos["motivo_rechazo"] = ucwords($codigo_respuesta_1);

                            //Mail::mailer('smtp2')->to($email)->queue(new EnvioCampanaDinamicaMailable($datos, $asunto, $mensaje_id, $email, $template_id));

                            EnvioEmail::where('id', $id_envio)->update(['mensaje_id' => $mensaje_id]);

                            //INICIO Generar registro de bitácora
                            $bitacoraTipo = BitacoraTipo::where("clasificacion", "=", "envio-campaña-dinámica")->where("cobro_id", "=", $cobro_id)->first();
                            $datoBitacora = [
                                'bitacora_tipo_id' => $bitacoraTipo->id,
                                'categoria' => $bitacoraTipo->descripcion,
                                'fecha' => now(),
                                'glosa' => "Período: $periodoArch A: $contacto->valor Rut: $poliza",
                                'parametro1' => $poliza,
                                'parametro2' => $periodoArch,
                                'parametro3' => $contacto->valor,
                                'parametro4' => NULL,
                                'rut' => $rut,
                                'texto' => "Período: $periodoArch A: $contacto->valor Rut: $poliza",
                                'clasificacion' => 'email',
                                'modulo' => 'deuda',
                                'modulo_id' => $id_envio,
                                'modulo_type' => 'App\Models\EnvioEmail',
                                'empresa_id' => $empresa_id,
                            ];
                            Bitacora::createBitacora($datoBitacora);
                            //FIN Generar registro de bitácora

                    }
                }

        }

            $registros = $clientesPeriodos->count();

            $datoBitacoraProceso = [
                'categoria' => 'envío archivo email',
                'fecha' => now(),
                'glosa' => 'Envío de Campaña Dinámica: Período  ' . $periodoArch . ' Registros '. $registros,
                'parametro1' => $periodoArch,
                'parametro2' => $registros,
                'parametro3' => 'Total: ' . number_format($registros, 0, ',', '.'),
                'parametro4' => NULL,
                'texto' => 'Envío de Campaña Dinámica: Período ' . $periodoArch . ' Registros '. $registros,
                'modulo' =>'deudas',
                'cobro_id' => $cobro_id,
                'empresa_id' => $empresa_id,
            ];

            BitacoraProceso::createBitacoraProceso($datoBitacoraProceso);

            $msj = 'Se procesaron ' .  $registros . ' registro(s)';
            Session::flash('mensaje', $msj);
            return redirect()->route('subnominas', $cobro_id);

        
    }

    public function emailProcesar(Request $request)
    {

        $user = Auth::user();
        $request = $request->all();
        $cobro_id = $request['cobro_id'];
        $periodo = $request['periodo'];

        $cobro = Cobro::where('id', $cobro_id)->first();

        $empresa_id = $cobro->empresa_id;
        $periodoArch = str_replace(array("/", "-"), "", $periodo);

        // Almaceno el archivo
        $ruta_storage = storage_path('app/public/');
        $dir_cobro = 'cobro_'.$cobro->id.'/'.$periodoArch.'/';

        $clientesPeriodos = DB::table('deudas')->leftJoin("clientes", "clientes.rut", "deudas.rut")
                ->select(
                    DB::raw("DISTINCT deudas.poliza AS poliza"),
                    DB::raw("deudas.rut as rut"),
                    DB::raw("deudas.razon_social as razon_social"),
                    "clientes.id as cliente_id",
                    DB::raw("(SELECT COUNT(contactos.id) FROM contactos WHERE contactos.codigo = poliza AND contactos.cliente_id = cliente_id AND contactos.estado_id = 1) as contactos"),
                )
                ->where('deudas.cobro_id', $cobro_id)
                ->where('deudas.periodo', $periodo)
                ->get();

        foreach ($clientesPeriodos as $clientePeriodo) {

            $poliza = $clientePeriodo->poliza;
            $rut = $clientePeriodo->rut;
            $cliente_id = $clientePeriodo->cliente_id;
            $contactos = $clientePeriodo->contactos;
            $titulo = 'Debitos_'.$poliza.'_'.$rut.'_'.$periodoArch.'.xlsx';

            $existeArchivo = file_exists($ruta_storage.$dir_cobro.$titulo) ;
    
            if( $existeArchivo )
            {

                $contactos = Contacto::select(
                                            "contactos.nombre",
                                            "contactos.valor",
                                            "contactos.destino",
                                            "contactos.codigo"
                                            )
                                        ->where('contactos.cobro_id', $cobro_id)
                                        ->where('contactos.cliente_id', $cliente_id)
                                        ->where('contactos.codigo', $poliza)
                                        ->where('contactos.tipo', "email")
                                        ->where('contactos.estado_id', 1)
                                        ->get();
                
                foreach($contactos as $contacto) {

                    $archivo = $ruta_storage.$dir_cobro.$titulo;
                    $email = $contacto->valor;
                    
                    $parametro1 = $titulo;
                    $parametro2 = $periodoArch;
                    $parametro3 = $contacto->valor;
                    $parametro4 = $poliza;

                    $enviado = EnvioEmail::where('envio_emails.email', $email)
                                            ->where('envio_emails.parametro2', $periodoArch)
                                            ->where('envio_emails.parametro4', $poliza)
                                            ->where('envio_emails.rut', $rut)
                                            ->where('envio_emails.categoria', 'envío débito')
                                            ->get()
                                            ->count();

                    if( $enviado == 0 )
                    {

                        $envio = EnvioEmail::create([
                            'categoria' => 'envío débito',
                            'periodo' => $periodoArch,
                            'email' => $email,
                            'asunto' => 'Nómina MetLife Seguro Póliza ' . $poliza,
                            'fecha' => now(),
                            'cuerpo' => 'info',
                            'parametro1' => $parametro1,
                            'parametro2' => $parametro2,
                            'parametro3' => $parametro3,
                            'parametro4' => $parametro4,
                            'emails' => $email,
                            'rut' => $rut,
                            'mensaje_id' => NULL,
                            'tipo_envio' => 'masivo',
                            'evento' => 'enviado',
                            'evento_fecha' => now(),
                            'modulo' => 'deuda',
                            'modulo_id' => $cobro_id,
                            'modulo_type' => 'App\Models\Deuda',
                            'user_id' => $user->id,
                            'cobro_id' => $cobro_id,
                            'empresa_id' => $empresa_id,
                            'deuda_id' => 1,
                            'created_at' => now(),
                            'updated_at' => now()
                        ]);

                            $id_envio = $envio->id;
                            $mensaje_id = $id_envio.'-'.$poliza.'-'.$periodo.'@serviex.cl';

                            
                            //Mail::to($email)->queue(new  EnvioEmpleadorMailable($poliza, $periodo, $archivo, $titulo, $id_envio, $email));

                            EnvioEmail::where('id', $id_envio)->update(['mensaje_id' => $mensaje_id]);

                            //INICIO Generar registro de bitácora
                            $bitacoraTipo = BitacoraTipo::where("clasificacion", "=", "envio-archivo-debito")->where("cobro_id", "=", $cobro_id)->first();
                            $datoBitacora = [
                                'bitacora_tipo_id' => $bitacoraTipo->id,
                                'categoria' => $bitacoraTipo->descripcion,
                                'fecha' => now(),
                                'glosa' => "Período: $periodoArch A: $contacto->valor Archivo: $titulo",
                                'parametro1' => $titulo,
                                'parametro2' => $periodoArch,
                                'parametro3' => $contacto->valor,
                                'parametro4' => NULL,
                                'rut' => $rut,
                                'texto' => "Período: $periodoArch A: $contacto->valor Archivo: $titulo",
                                'clasificacion' => 'proceso',
                                'modulo' => 'deuda',
                                'modulo_id' => $cobro_id,
                                'modulo_type' => 'App\Models\Deuda',
                                'empresa_id' => $empresa_id,
                            ];
                            Bitacora::createBitacora($datoBitacora);
                            //FIN Generar registro de bitácora

                    }
                }

            }

        }

        $registros = $clientesPeriodos->count();

        $datoBitacoraProceso = [
            'categoria' => 'envío archivo email',
            'fecha' => now(),
            'glosa' => 'Envío de Archivo a Empleador: Período ' . $periodoArch . ' Registros '. $registros,
            'parametro1' => $periodoArch,
            'parametro2' => $registros,
            'parametro3' => 'Total: ' . number_format($registros, 0, ',', '.'),
            'parametro4' => NULL,
            'texto' => 'Generación Archivo Empleador: Período ' . $periodoArch . ' Registros '. $registros,
            'modulo' =>'deudas',
            'cobro_id' => $cobro_id,
            'empresa_id' => $empresa_id,
        ];

        BitacoraProceso::createBitacoraProceso($datoBitacoraProceso);

        $msj = 'Se procesaron ' .  $registros . ' registro(s)';
        Session::flash('mensaje', $msj);
        return redirect()->route('subnominas', $cobro_id);

    }

    public function emailsRequerimientosPendientes()
    {

        $idProceso = 6;
        $idEstado = 1;

        $destinatarios = Destinatario::where("proceso_id", "=", $idProceso)->where("estado_id", "=", $idEstado)->get();

        $pendienteBandejas = Email::leftJoin("email_bandejas", "email_bandejas.id", "=", "emails.email_bandeja_id")
                                    ->select(
                                        DB::raw("email_bandejas.titulo AS bandeja"),
                                        DB::raw("COUNT(emails.id) as cantidad"),
                                        DB::raw("(AVG(".\App\Support\SqlCompat::diasEntre("NOW()", "emails.fecha").")) AS sla"),
                                    )
                                    ->where("emails.estado_id", "=", 4)
                                    ->where("email_bandejas.visible", "=", 1)
                                    ->groupBy("email_bandejas.titulo")
                                    ->get();
        
        $pendienteUsuarios = Email::leftJoin("email_bandejas", "email_bandejas.id", "=", "emails.email_bandeja_id")
                                    ->leftJoin("users", "users.id", "=", "emails.user_id")
                                    ->select(
                                        DB::raw("CONCAT(users.name, ' ', users.lastname) AS usuario"),
                                        DB::raw("COUNT(emails.id) as cantidad"),
                                        DB::raw("(AVG(".\App\Support\SqlCompat::diasEntre("NOW()", "emails.fecha").")) AS sla"),
                                    )
                                    ->where("emails.estado_id", "=", 4)
                                    ->where("email_bandejas.visible", "=", 1)
                                    ->groupBy(DB::raw("CONCAT(users.name, ' ', users.lastname)"))
                                    ->get();

        if(\App\Support\SqlCompat::driver() === 'mysql')
        {
            $campoDependiente = DB::raw("DATE_FORMAT(emails.fecha, '%Y-%m-%d') AS fecha");
            $campoGroupBy = DB::raw("DATE_FORMAT(emails.fecha, '%Y-%m-%d')");
        }elseif(\App\Support\SqlCompat::driver() === 'pgsql')
        {
            $campoDependiente = DB::raw("to_char(emails.fecha, 'YYYY-MM-DD') AS fecha");
            $campoGroupBy = DB::raw("to_char(emails.fecha, 'YYYY-MM-DD')");
        }else{
            $campoDependiente = DB::raw("to_char(emails.fecha, 'YYYY-MM-DD') AS fecha");
            $campoGroupBy = DB::raw("to_char(emails.fecha, 'YYYY-MM-DD')");
        }

        $pendienteFechas = Email::leftJoin("email_bandejas", "email_bandejas.id", "=", "emails.email_bandeja_id")
                                    ->select(
                                        $campoDependiente,
                                        DB::raw("COUNT(emails.id) as cantidad"),
                                        DB::raw("(AVG(".\App\Support\SqlCompat::diasEntre("NOW()", "emails.fecha").")) AS sla"),
                                    )
                                    ->where("emails.estado_id", "=", 4)
                                    ->where("email_bandejas.visible", "=", 1)
                                    ->groupBy($campoGroupBy)
                                    ->get();

        $pendienteAgrupados = Email::leftJoin("email_bandejas", "email_bandejas.id", "=", "emails.email_bandeja_id")
                                    ->leftJoin("users", "users.id", "=", "emails.user_id")
                                    ->select(
                                        DB::raw("email_bandejas.titulo AS bandeja"),
                                        DB::raw("CONCAT(users.name, ' ', users.lastname) AS usuario"),
                                        $campoDependiente,
                                        DB::raw("COUNT(emails.id) as cantidad"),
                                        DB::raw("(AVG(".\App\Support\SqlCompat::diasEntre("NOW()", "emails.fecha").")) AS sla"),
                                    )
                                    ->where("emails.estado_id", "=", 4)
                                    ->where("email_bandejas.visible", "=", 1)
                                    ->groupBy(DB::raw("email_bandejas.titulo"))
                                    ->groupBy(DB::raw("CONCAT(users.name, ' ', users.lastname)"))
                                    ->groupBy($campoGroupBy)
                                    ->get();


        $table1 = NULL;
        $table1 .= "<table border='1' cellpadding='7' cellspacing='0' width='100%'>";
        $table1 .= "<tr style='background:#CCC'>";
        $table1 .= "<td>Casilla</td>";
        $table1 .= "<td>Cantidad</td>";
        $table1 .= "<td>SLA</td>";
        $table1 .= "</tr>";
        foreach($pendienteBandejas as $pendienteBandeja)
        {
            $table1 .= "<tr>";
            $table1 .= "<td>".ucwords($pendienteBandeja->bandeja)."</td>";
            $table1 .= "<td>".$pendienteBandeja->cantidad."</td>";
            $table1 .= "<td>".round($pendienteBandeja->sla, 2)."</td>";
            $table1 .= "</tr>";
        }
        $table1 .= "</table>";

        $table2 = NULL;
        $table2 .= "<table border='1' cellpadding='7' cellspacing='0' width='100%'>";
        $table2 .= "<tr style='background:#CCC'>";
        $table2 .= "<td>Usuario</td>";
        $table2 .= "<td>Cantidad</td>";
        $table2 .= "<td>SLA</td>";
        $table2 .= "</tr>";
        foreach($pendienteUsuarios as $pendienteUsuario)
        {
            $table2 .= "<tr>";
            $table2 .= "<td>".ucwords($pendienteUsuario->usuario)."</td>";
            $table2 .= "<td>".$pendienteUsuario->cantidad."</td>";
            $table2 .= "<td>".round($pendienteUsuario->sla, 2)."</td>";
            $table2 .= "</tr>";
        }
        $table2 .= "</table>";

        $table3 = NULL;
        $table3 .= "<table border='1' cellpadding='7' cellspacing='0' width='100%'>";
        $table3 .= "<tr style='background:#CCC'>";
        $table3 .= "<td>Fecha</td>";
        $table3 .= "<td>Cantidad</td>";
        $table3 .= "<td>SLA</td>";
        $table3 .= "</tr>";
        foreach($pendienteFechas as $pendienteFecha)
        {
            $table3 .= "<tr>";
            $table3 .= "<td>".\Carbon\Carbon::parse($pendienteFecha->fecha)->format('d-m-Y')."</td>";
            $table3 .= "<td>".$pendienteFecha->cantidad."</td>";
            $table3 .= "<td>".round($pendienteFecha->sla, 2)."</td>";
            $table3 .= "</tr>";
        }
        $table3 .= "</table>";

        $table4 = NULL;
        $table4 .= "<table border='1' cellpadding='7' cellspacing='0' width='100%'>";
        $table4 .= "<tr style='background:#CCC'>";
        $table4 .= "<td>Bandeja</td>";
        $table4 .= "<td>Usuario</td>";
        $table4 .= "<td>Fecha</td>";
        $table4 .= "<td>Cantidad</td>";
        $table4 .= "<td>SLA</td>";
        $table4 .= "</tr>";
        foreach($pendienteAgrupados as $pendienteAgrupado)
        {
            $table4 .= "<tr>";
            $table4 .= "<td>".ucwords($pendienteAgrupado->bandeja)."</td>";
            $table4 .= "<td>".ucwords($pendienteAgrupado->usuario)."</td>";
            $table4 .= "<td>".\Carbon\Carbon::parse($pendienteAgrupado->fecha)->format('d-m-Y')."</td>";
            $table4 .= "<td>".$pendienteAgrupado->cantidad."</td>";
            $table4 .= "<td>".round($pendienteAgrupado->sla, 2)."</td>";
            $table4 .= "</tr>";
        }
        $table4 .= "</table>";


        $emailProceso = new BrevoComunicacion();
        $emailProceso->setTemplateHTML(7);
        $emailProceso->setContenidoVariable(['{TABLA1}', '{TABLA2}', '{TABLA3}', '{TABLA4}']);
        $emailProceso->setContenidoValores([$table1, $table2, $table3, $table4]);
        $emailProceso->setTags(['Notificación', 'Requerimientos', 'Pendientes']);
        $emailProceso->setAsunto("Requerimientos Casillas Pendientes: ".env('APP_CLIENTE')." " . date("Y-m-d H:i"));

        foreach($destinatarios as $destinatario)
        {
            $Nombre = $destinatario->nombre;
            $Email = $destinatario->email;
            $emailProceso->setTo(strtolower($Email), ucwords($Nombre));
            $emailProceso->enviarEmailBrevo();
        }

        return true;

    }

    public function emailsResumenEstadosCampañas()
    {

        $idProceso = 6;
        $idEstado = 1;

        $destinatarios = Destinatario::where("proceso_id", "=", $idProceso)->where("estado_id", "=", $idEstado)->get();

        $datos = DB::select("
                        SELECT 
                            deudas.periodo AS 'FechaAsignacion', 
                            deudas.user_id AS 'EjecutivaId',
                            CONCAT(users.name, ' ', users.lastname) AS 'Ejecutiva',  
                            cobros.id AS 'IdNomina',
                            cobros.titulo AS 'TituloNomina', 
                            deudas.estado AS 'EstadoCampana',
                            COUNT(deudas.id) AS 'Cantidad', 
                            SUM(deudas.total) AS 'Total' 
                        FROM deudas
                        LEFT JOIN subnominas ON subnominas.id = deudas.subnomina_id
                        LEFT JOIN cobros ON cobros.id = deudas.cobro_id
                        LEFT JOIN users ON users.id = deudas.user_id
                        WHERE subnominas.estado_id IN(1)
                        GROUP BY deudas.periodo, deudas.user_id, deudas.estado, users.name, users.lastname, cobros.id, cobros.titulo;
                    ");

        
        $table1 = NULL;
        $table1 .= "<table border='1' cellpadding='7' cellspacing='0' width='100%'>";
        $table1 .= "<tr style='background:#CCC'>";
        $table1 .= "<td>Fecha Asignación</td>";
        $table1 .= "<td>Ejecutiva Id</td>";
        $table1 .= "<td>Ejecutiva</td>";
        $table1 .= "<td>Id Nómina</td>";
        $table1 .= "<td>Título Nómina</td>";
        $table1 .= "<td>Estado Campaña</td>";
        $table1 .= "<td>Cantidad</td>";
        $table1 .= "<td>Total</td>";
        $table1 .= "</tr>";

        foreach($datos as $dato)
        {
            $titulo = 'resumen estados campañas';
            $categoria = 'flujo';
            $periodo = $dato->FechaAsignacion;
            $estado = $dato->EstadoCampana;
            $motivo = NULL;
            $cantidad = $dato->Cantidad;
            $total = $dato->Total;
            $columnableId = $dato->IdNomina;
            $columnableType = 'App\\Models\\Cobro';
            $userId = $dato->EjecutivaId;
            $estadoId = 1;
            DatosCierre::createDatosCierres($titulo, $categoria, $periodo, $estado, $motivo, $cantidad, $total, $columnableId, $columnableType, $userId, $estadoId);

            $table1 .= "<tr>";
            $table1 .= "<td>".ucwords($dato->FechaAsignacion)."</td>";
            $table1 .= "<td>".$dato->EjecutivaId."</td>";
            $table1 .= "<td>".ucwords($dato->Ejecutiva)."</td>";
            $table1 .= "<td>".ucwords($dato->IdNomina)."</td>";
            $table1 .= "<td>".ucwords($dato->TituloNomina)."</td>";
            $table1 .= "<td>".ucwords($dato->EstadoCampana)."</td>";
            $table1 .= "<td>".ucwords($dato->Cantidad)."</td>";
            $table1 .= "<td>".ucwords($dato->Total)."</td>";
            $table1 .= "</tr>";
        }
        $table1 .= "</table>";
        
        $emailProceso = new BrevoComunicacion();
        $emailProceso->setTemplateHTML(7);
        $emailProceso->setContenidoVariable(['{TABLA1}', '{TABLA2}', '{TABLA3}', '{TABLA4}']);
        $emailProceso->setContenidoValores([$table1, NULL, NULL, NULL]);
        $emailProceso->setTags(['Notificación', 'Resumen Estados', 'Campañas']);
        $emailProceso->setAsunto("Resumen Estados Campañas: ".env('APP_CLIENTE')." " . date("Y-m-d H:i"));
        $emailProceso->setTo("sergioantileo@k-leu.cl");
        $emailProceso->enviarEmailBrevo();
        $emailProceso->setTo("ceciliamardones@k-leu.cl");
        $emailProceso->enviarEmailBrevo();

        return true;

    }

    public function emailsResumenSuscripcionesResumenes()
    {

        $idProceso = 6;
        $idEstado = 1;

        $destinatarios = Destinatario::where("proceso_id", "=", $idProceso)->where("estado_id", "=", $idEstado)->get();

        $periodoAnterior = date("Y-m-01 00:00:00", strtotime(date("Y-m-d") . "-11 month")); 

        if(\App\Support\SqlCompat::driver() === 'mysql')
        {

            $campoDependiente = DB::Raw("DATE_FORMAT(campaign_requirements.createdAt, '%Y-%m') AS periodo");
            $campoGroupBy = DB::Raw("DATE_FORMAT(campaign_requirements.createdAt, '%Y-%m')");
            $campoUpdatedAt = DB::Raw("DATE_FORMAT(campaign_requirements.updatedAt, '%Y-%m') AS periodo");
            $campoUpdatedAtGroupBy = DB::Raw("DATE_FORMAT(campaign_requirements.updatedAt, '%Y-%m')");

        }elseif(\App\Support\SqlCompat::driver() === 'pgsql')
        {

            $campoDependiente = DB::Raw("to_char(campaign_requirements.createdAt, 'YYYY-MM') AS periodo");
            $campoGroupBy = DB::Raw("to_char(campaign_requirements.createdAt, 'YYYY-MM')");
            $campoUpdatedAt = DB::Raw("to_char(campaign_requirements.updatedAt, 'YYYY-MM') AS periodo");            
            $campoUpdatedAtGroupBy = DB::Raw("to_char(campaign_requirements.updatedAt, 'YYYY-MM')");

        }else{

            $campoDependiente = DB::Raw("to_char(campaign_requirements.createdAt, 'YYYY-MM') AS periodo");
            $campoGroupBy = DB::Raw("to_char(campaign_requirements.createdAt, 'YYYY-MM')");
            $campoUpdatedAt = DB::Raw("to_char(campaign_requirements.updatedAt, 'YYYY-MM') AS periodo");            
            $campoUpdatedAtGroupBy = DB::Raw("to_char(campaign_requirements.updatedAt, 'YYYY-MM')");

        }

        $datos = CampaignRequirement::select(
                                        $campoDependiente,
                                        DB::Raw("COUNT(*) AS cantidad"),
                                        DB::Raw("SUM(CASE WHEN campaign_requirements.isSigned = 1 THEN 1 ELSE 0 END) AS firmado"),
                                        DB::Raw("SUM(CASE WHEN campaign_requirements.isSigned = 0 THEN 1 ELSE 0 END) AS nofirmado"),
                                        DB::Raw("SUM(CASE WHEN campaign_requirements.isSent = 1 THEN 1 ELSE 0 END) AS enviadoconsorcio")
                                    )
                                    ->where("campaign_requirements.createdAt", ">=", $periodoAnterior)
                                    ->groupBy($campoGroupBy)
                                    ->orderBy("campaign_requirements.createdAt", "DESC")
                                    ->get();

        $datos1 = CampaignRequirement::select(
                                        $campoUpdatedAt,
                                        DB::Raw("COUNT(*) AS cantidad"),
                                        DB::Raw("SUM(CASE WHEN campaign_requirements.isSigned = 1 THEN 1 ELSE 0 END) AS firmado"),
                                        DB::Raw("SUM(CASE WHEN campaign_requirements.isSigned = 0 THEN 1 ELSE 0 END) AS nofirmado"),
                                        DB::Raw("SUM(CASE WHEN campaign_requirements.isSent = 1 THEN 1 ELSE 0 END) AS enviadoconsorcio")
                                    )
                                    ->where("campaign_requirements.updatedAt", ">=", $periodoAnterior)
                                    ->where("campaign_requirements.isSent", "=", "1")
                                    ->groupBy($campoUpdatedAtGroupBy)
                                    ->orderBy("campaign_requirements.updatedAt", "DESC")
                                    ->get();                                    

        $table1 = NULL;
        $table1 .= "<table border='1' cellpadding='7' cellspacing='0' width='100%'>";
        $table1 .= "<tr style='background:#CCC'>";
        $table1 .= "<td>Período</td>";
        $table1 .= "<td>Cantidad</td>";
        $table1 .= "<td>Firmados</td>";
        $table1 .= "<td>No Firmados</td>";
        $table1 .= "<td>Enviado Consorcio</td>";
        $table1 .= "</tr>";

        foreach($datos as $dato)
        {
            $table1 .= "<tr>";
            $table1 .= "<td>".($dato->periodo)."</td>";
            $table1 .= "<td>".($dato->cantidad)."</td>";
            $table1 .= "<td>".($dato->firmado)."</td>";
            $table1 .= "<td>".($dato->nofirmado)."</td>";
            $table1 .= "<td>".($dato->enviadoconsorcio)."</td>";
            $table1 .= "</tr>";
        }
        $table1 .= "</table>";


        $table2 = NULL;
        $table2 .= "<table border='1' cellpadding='7' cellspacing='0' width='100%'>";
        $table2 .= "<tr style='background:#CCC'>";
        $table2 .= "<td>Fecha</td>";
        $table2 .= "<td>Cantidad</td>";
        $table2 .= "<td>Firmados</td>";
        $table2 .= "<td>No Firmados</td>";
        $table2 .= "<td>Enviado Consorcio</td>";
        $table2 .= "</tr>";

        foreach($datos1 as $dato1)
        {
            $table2 .= "<tr>";
            $table2 .= "<td>".($dato1->periodo)."</td>";
            $table2 .= "<td>".($dato1->cantidad)."</td>";
            $table2 .= "<td>".($dato1->firmado)."</td>";
            $table2 .= "<td>".($dato1->nofirmado)."</td>";
            $table2 .= "<td>".($dato1->enviadoconsorcio)."</td>";
            $table2 .= "</tr>";
        }
        $table2 .= "</table>";        
        

        $emailProceso = new BrevoComunicacion();
        $emailProceso->setTemplateHTML(7);
        $emailProceso->setContenidoVariable(['{TABLA1}', '{TABLA2}', '{TABLA3}', '{TABLA4}']);
        $emailProceso->setContenidoValores([$table1, $table2, NULL, NULL]);
        $emailProceso->setTags(['Consorcio', 'Notificación', 'Resumen Suscripciones']);
        $emailProceso->setAsunto("Resumen Suscripciones: ".env('APP_CLIENTE')." " . date("Y-m-d H:i"));
        $emailProceso->setTo("sergioantileo@k-leu.cl");
        $emailProceso->enviarEmailBrevo();

        return true;

    }    
}
