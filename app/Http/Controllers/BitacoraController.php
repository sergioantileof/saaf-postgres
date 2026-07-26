<?php

namespace App\Http\Controllers;

use App\Helpers\Fechas;
use App\Models\Agrupador;
use App\Models\App;
use App\Models\Bitacora;
use App\Models\BitacoraAlerta;
use App\Models\BitacoraTipo;
use App\Models\Cliente;
use App\Models\Cobro;
use App\Models\Contacto;
use App\Models\Deuda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;

class BitacoraController extends Controller
{

    public function index($id)
    {
        return view('web.bitacoras.index')->with('empresa_id', $id);
    }

    public function create($id)
    {

        $apps = App::where("key", "=", "estado-bloqueo-bitácoras")->first();
        $appBloqueoBitacoras = json_decode($apps->valor);
        $deuda = Deuda::with(['subnomina', 'nomina', 'user', 'cliente'])->where('id', $id)->first();
        $rut = $deuda->rut;
        $casos = Deuda::leftJoin("subnominas", "subnominas.id", "=", "deudas.subnomina_id")
                            ->select("deudas.id", "deudas.rut", "deudas.poliza", "deudas.created_at", "deudas.total", "deudas.periodo")
                            ->where("deudas.rut", "=", $rut)
                            ->whereNotIn("deudas.estado", ["pagado", "pagada"])
                            ->where("subnominas.estado_id", "=", 1)
                            ->get();

        $nomina = Cobro::find($deuda->cobro_id);
        $columnaEstados = Agrupador::where("modulo", "=", "tabla_deuda_estados")->orderBy("titulo", "asc")->get();
        $acciones = Agrupador::where("modulo", "=", "accion_alertas")->orderBy("titulo", "asc")->get();
        $motivos = Agrupador::where("modulo", "=", "tabla_deuda_motivos")->orderBy("titulo", "asc")->get();
        $clasificaciones = Agrupador::where("modulo", "=", "tabla_bitacoras_clasificaciones")->orderBy("titulo", "asc")->get();

        return view('web.bitacoras.create', compact('deuda', 'nomina', 'columnaEstados', 'acciones', 'motivos', 'clasificaciones', 'appBloqueoBitacoras', 'casos'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $feriados = Fechas::getFeriados();
        $request = $request->all();
        $seguimiento_estado = NULL;
        $deuda_id = $request['deuda_id'];
        $texto = $request['texto'];
        $estado  = $request['estado'];
        $motivo = $request['motivo'];
        $clasificacion  = $request['clasificacion'];
        $seguimiento_accion = $request['seguimiento_accion'];
        $seguimiento_fecha = $request['seguimiento_fecha'];
        
        $deudasIds = (!isset($request['deudaId'])) ? [$request['deuda_id']] : $request['deudaId'];
        if(!in_array($deuda_id, $deudasIds))
        {
            $deudasIds[] = $deuda_id;
        }

        $seguimiento_hora = (empty($request['seguimiento_hora'])) ? date('H:i') : $request['seguimiento_hora'];
        $seguimiento_estado = 4;//pendiente

        $deuda = Deuda::find($deuda_id);
        $cobro_id = $deuda->cobro_id;
        $nomina = Cobro::find($cobro_id);
        $rut = $deuda->rut;
        $poliza = $deuda->poliza;
        $created_at = $deuda->created_at;
        $sla_plazo = $nomina->plazo_sla;
        $update = [];
        $fecha_fin = date("Y-m-d H:i:s");

        $DeudasSelecionadas = Deuda::leftJoin("subnominas", "subnominas.id", "=", "deudas.subnomina_id")
                        ->select("deudas.id", "deudas.rut", "deudas.poliza", "deudas.created_at", "deudas.estado", "deudas.empresa_id")
                        ->whereIn("deudas.id", $deudasIds)
                        ->get();

        foreach($DeudasSelecionadas as $DeudaSelecionada)
        {
            $update = [];
            $deudaId = $DeudaSelecionada->id;
            $rut = $DeudaSelecionada->rut;
            $poliza = $DeudaSelecionada->poliza;
            $created_at = $DeudaSelecionada->created_at;
            $estadoActual = $DeudaSelecionada->estado;
            $empresa_id = $DeudaSelecionada->empresa_id;

            if(!empty($estado))
            {
                if(($estado == 'finalizado') || ($estado == 'pagado') || ($estado == 'pagada'))
                {

                    $fecha_fin = date("Y-m-d H:i:s");
                    $sla = Fechas::getDiasHabiles($created_at, $fecha_fin, $feriados);
                    $sla_estado = ($sla <= $sla_plazo) ? 'cumple' : 'no cumple';
                    $update['sla'] = $sla;
                    $update['sla_estado'] = $sla_estado;
                    $update['fecha_cierre'] = $fecha_fin;
                    $update['updated_at'] = $fecha_fin;

                    $bitacorasAlertas = BitacoraAlerta::where("deuda_id", "=", $deudaId)->get();

                    if( !empty($bitacorasAlertas))
                    {
                        foreach($bitacorasAlertas as $bitacoraAlerta) {
                            BitacoraAlerta::where("id", "=", $bitacoraAlerta->id)->update(['estado_id' => 12, 'updated_at' => NOW()]);
                        }
                    }

                }

                if(!empty($motivo))
                {
                    $update['motivo'] = $motivo;
                }

                $update['estado'] = $estado;
                $update['updated_at'] = $fecha_fin;

                Deuda::where("deudas.id", "=", $deudaId)->update($update);
            
            }

            if( !empty($seguimiento_accion) && !empty($seguimiento_fecha) )
            {
            
                $insert['accion'] = $seguimiento_accion;
                $insert['fecha'] = $seguimiento_fecha.' '.$seguimiento_hora;
                $insert['rut'] = $request['seguimiento_rut'];
                $insert['celular'] = $request['seguimiento_celular'];
                $insert['email'] = $request['seguimiento_email'];
                $insert['parametro1'] = $request['seguimiento_parametro1'];
                $insert['parametro2'] = $request['seguimiento_parametro2'];
                $insert['texto'] = $request['seguimiento_texto'];
                $insert['deuda_id'] = $deudaId;
                $insert['user_id'] = $user->id;
                $insert['estado_id'] = $seguimiento_estado;//Activo
                $insert['created_at'] = NOW();
                $insert['updated_at'] = NOW();

                BitacoraAlerta::createBitacoraAlerta($insert);

            }

            $glosa = "Seguimiento a ID: $deudaId Rut: $rut Póliza: $poliza Estado Actual: $estadoActual Estado Nuevo: $estado";

            //INICIO Generar registro de bitácora
            $bitacoraTipo = BitacoraTipo::where("clasificacion", "=", "seguimiento-bitacora")->where("cobro_id", "=", $cobro_id)->first();
            $datoBitacora = [
                'bitacora_tipo_id' => $bitacoraTipo->id,
                'categoria' => $bitacoraTipo->descripcion,
                'fecha' => now(),
                'glosa' => $glosa,
                'parametro1' => NULL,
                'parametro2' => NULL,
                'parametro3' => $estadoActual,
                'parametro4' => NULL,
                'rut' => $rut,
                'texto' => $texto,
                'seguimiento_accion' => $seguimiento_accion,
                'seguimiento_fecha' => $seguimiento_fecha,
                'seguimiento_estado' => $seguimiento_estado,
                'clasificacion' => $clasificacion,
                'modulo' =>'seguimiento',
                'modulo_id' => $deudaId,
                'modulo_type' => 'App\Models\Deuda',
                'cobro_id' => $cobro_id,
                'empresa_id' => $empresa_id
            ];
            Bitacora::createBitacora($datoBitacora);
            //FIN Generar registro de bitácora
        }

       session()->flash('mensaje', 'Bitácora agregada');
       return redirect()->route('bitacoras.show', $request['deuda_id']);

    }

    public function storeDirect($estado, $idDeuda, $texto, Request $request)
    {

        $query = $request->input('query');
        $feriados = Fechas::getFeriados();
        $request = $request->all();
        $seguimiento_estado = NULL;
        $deuda_id = $idDeuda;
        $texto = $texto;
        $estado  = $estado;
        $motivo = NULL;
        $clasificacion  = 'llamado';
        $seguimiento_accion = NULL;
        $seguimiento_fecha = NULL;
        //$seguimiento_hora = NULL;
        $seguimiento_estado = 4;//pendiente

        $deuda = Deuda::find($deuda_id);
        $cobro_id = $deuda->cobro_id;
        $nomina = Cobro::find($cobro_id);

        $rut = $deuda->rut;
        //$poliza = $deuda->poliza;
        //$created_at = $deuda->created_at;
        $sla_plazo = $nomina->plazo_sla;
        //$update = [];
        $fecha_fin = date("Y-m-d H:i:s");

        $DeudasSelecionadas = Deuda::leftJoin("subnominas", "subnominas.id", "=", "deudas.subnomina_id")
                            ->select("deudas.id", "deudas.rut", "deudas.poliza", "deudas.created_at", "deudas.estado", "deudas.empresa_id")
                            ->where("deudas.rut", "=", $rut)
                            ->whereIn("deudas.estado", ["pendiente", "no iniciado"])
                            ->where("subnominas.estado_id", "=", 1)
                            ->get();

        foreach($DeudasSelecionadas as $DeudaSelecionada)
        {
            $update = [];
            $deudaId = $DeudaSelecionada->id;
            $rut = $DeudaSelecionada->rut;
            $poliza = $DeudaSelecionada->poliza;
            $created_at = $DeudaSelecionada->created_at;
            $estadoActual = $DeudaSelecionada->estado;
            $empresa_id = $DeudaSelecionada->empresa_id;

            if(!empty($estado))
            {
                if(($estado == 'finalizado') || ($estado == 'pagado') || ($estado == 'pagada'))
                {

                    $sla = Fechas::getDiasHabiles($created_at, $fecha_fin, $feriados);
                    $sla_estado = ($sla <= $sla_plazo) ? 'cumple' : 'no cumple';
                    $update['sla'] = $sla;
                    $update['sla_estado'] = $sla_estado;
                    $update['fecha_cierre'] = $fecha_fin;
                    $update['updated_at'] = $fecha_fin;

                    $bitacorasAlertas = BitacoraAlerta::where("deuda_id", "=", $deudaId)->get();
                    if( !empty($bitacorasAlertas))
                    {
                        foreach($bitacorasAlertas as $bitacoraAlerta) {
                            BitacoraAlerta::where("id", "=", $bitacoraAlerta->id)->update(['estado_id' => 12, 'updated_at' => NOW()]);
                        }
                    }

                }

                if(!empty($motivo))
                {
                    $update['motivo'] = $motivo;
                }

                $update['estado'] = $estado;
                $update['updated_at'] = $fecha_fin;

                Deuda::where("deudas.id", "=", $deudaId)->update($update);
            }

            $glosa = "Seguimiento a ID: $deudaId Rut: $rut Póliza: $poliza Estado Actual: $estadoActual Estado Nuevo: $estado";
            //INICIO Generar registro de bitácora
            $bitacoraTipo = BitacoraTipo::where("clasificacion", "=", "seguimiento-bitacora")->where("cobro_id", "=", $cobro_id)->first();
            $datoBitacora = [
                'bitacora_tipo_id' => $bitacoraTipo->id,
                'categoria' => $bitacoraTipo->descripcion,
                'fecha' => now(),
                'glosa' => $glosa,
                'parametro1' => NULL,
                'parametro2' => NULL,
                'parametro3' => NULL,
                'parametro4' => NULL,
                'rut' => $rut,
                'texto' => $texto,
                'seguimiento_accion' => $seguimiento_accion,
                'seguimiento_fecha' => $seguimiento_fecha,
                'seguimiento_estado' => $seguimiento_estado,
                'clasificacion' => $clasificacion,
                'modulo' =>'seguimiento',
                'modulo_id' => $deudaId,
                'modulo_type' => 'App\Models\Deuda',
                'cobro_id' => $cobro_id,
                'empresa_id' => $empresa_id,
            ];
            Bitacora::createBitacora($datoBitacora);
            //FIN Generar registro de bitácora
        }


       session()->flash('mensaje', 'Bitácora agregada');
       return redirect()->route('cobros.gestion.campaña', $query);

    }

    public function show($id)
    {

        $deuda = Deuda::with(["templateScript"])->where('id', $id)->first();
        $rut = $deuda->rut;
        $cobroId = $deuda->cobro_id;

        $apps = App::where("key", "=", "estado-bloqueo-bitácoras")->where("appsable_id", "=", $cobroId)->where("appsable_type", "=", "App\\Models\\Cobro")->first();
        $appBloqueoBitacoras = (isset($apps->valor) && !empty($apps->valor)) ? json_decode($apps->valor) : [];        

        $urlPrevia = rawurldecode(URL::previous());
        $existeQuery = strpos($urlPrevia, "?");

        if(!empty($urlPrevia) && ($existeQuery > 0))
        {
            list($url, $query) = explode("?", $urlPrevia);
        }else{
            $query = NULL;
        }

        $apps = App::where("key", "=", "campaña-detalle-campos-bitacora")->where("appsable_id", "=", $cobroId)->where("appsable_type", "=", "App\\Models\\Cobro")->first();
        if(!empty($apps))
        {
            $matrizInfoAdicionales = json_decode($apps->valor);
        }else{
            $matrizInfoAdicionales = [];
        }

        $apps2 = App::where("key", "=", "campaña-detalle-botones-rápidos-bitacora")->where("appsable_id", "=", $cobroId)->where("appsable_type", "=", "App\\Models\\Cobro")->first();
        if(!empty($apps2))
        {
            $matrizBotonesDirectos = json_decode($apps2->valor);
        }else{
            $matrizBotonesDirectos = [];
        }

        $deudas = Deuda::leftJoin("subnominas", "subnominas.id", "=", "deudas.subnomina_id")
                                ->select("deudas.*", "subnominas.archivo")
                                ->where('rut', '=', $rut)
                                ->where("subnominas.estado_id", "=", "1")
                                ->whereNotIn('deudas.id', [$id])
                                ->get();

        $bitacoras = Bitacora::where('modulo_id', $id)
                                    ->where('modulo_type', '=', 'App\Models\Deuda')
                                    ->whereIn('modulo', ['seguimiento', 'requerimiento'])
                                    ->orderBy('id', 'DESC')
                                    ->get();

        $cliente = Cliente::where("clientes.rut", "=", $rut)->first();

        if(!empty($deuda->cliente_id))
        {
            $contactos = Contacto::where("contactos.cliente_id", "=", $deuda->cliente_id)
                                    ->where("contactos.estado_id", "=", 1)
                                    ->get();
            if($contactos->count() > 0)
            {
                Contacto::where("cliente_id", "=", $deuda->cliente_id)->update(['nuevo' => '0']);
            }                                    
        }else
        {
            $contactos = [];
        }

        return view('web.bitacoras.show', compact('cliente', 'bitacoras', 'deuda', 'deudas', 'contactos', 'contactos', 'matrizInfoAdicionales', 'matrizBotonesDirectos', 'query', 'appBloqueoBitacoras'));
    }
}