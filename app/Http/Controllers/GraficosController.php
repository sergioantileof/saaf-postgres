<?php

namespace App\Http\Controllers;

use App\Models\Auditoria;
use App\Models\AuditoriasConcepto;
use App\Models\AuditoriasDetalle;
use App\Models\AlodeskLlamada;
use App\Models\Banco;
use App\Models\Bitacora;
use App\Models\Cartola;
use App\Models\Cobro;
use App\Models\Credito;
use App\Models\Debito;
use App\Models\Deuda;
use App\Models\Email;
use App\Models\EmailBandeja;
use App\Models\EnvioEmail;
use App\Models\EnvioEmailSeguimiento;
use App\Models\Grafico;
use App\Models\Rendicion;
use App\Models\Subnomina;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class GraficosController extends Controller
{
    public function graficoDashboard()
    {
        $user = Auth::user();
        $ids = [];

        if($user->nominas->count() > 0)
        {
                foreach($user->nominas as $nomina)
                {
                array_push($ids, $nomina->cobro_id);
                }
                $nominas = Cobro::whereIn('id', $ids)->get();

                if(!empty($nominas))
                {
                        $panel = $nominas[0]['panel'];
                        $id = $nominas[0]['id'];
                        $fecha = date("Y-m-01");
                        $corredor = 0;

                        if($panel == 'colectivo'){
                        
                        return redirect()->route('dashboard.colectivo', [$id, $fecha, $corredor]);
                        
                        }elseif($panel == 'sponsor'){
                        
                                return redirect()->route('dashboard.sponsor', $id);
                        
                        }elseif($panel == 'colectivo-bajas'){
                        
                                return redirect()->route('dashboard.colectivo-bajas', [$id, $fecha, $corredor]);

                        }elseif($panel == 'colectivo-preexistencias'){
                        
                                return redirect()->route('dashboard.colectivo-bajas', [$id, $fecha, $corredor]);                
                        
                        }elseif($panel == 'recaudacion'){

                                return redirect()->route('dashboard.recaudacion', [$id, 0, 0]);

                        }elseif($panel == 'empleador'){

                                return redirect()->route('dashboard.empleador', [$id, date("Y-m-01")]);
                        
                        }elseif($panel == 'mandato'){

                                return redirect()->route('dashboard.mandato', [$id]);

                        }elseif($panel == 'campaña'){

                                return redirect()->route('dashboard.campaña', [$id]);

                        }elseif($panel == 'campaña-cobranza'){

                                return redirect()->route('dashboard.campaña.cobranza', [$id]);

                        }elseif($panel == 'conciliacion'){

                                return redirect()->route('dashboard.conciliacion', [$id]);
                                
                        }elseif($panel == 'suscripcion'){

                                return redirect()->route('dashboard.suscripcion', [$id]);

                        }elseif($panel == 'cobranza-recaudacion'){

                                return redirect()->route('dashboard.cobranza.recaudacion', '&nominaId='.$id);

                                
                        }
                }else
                {
                        return redirect()->route('users');
                }
                
        }else
        {
        
                return redirect()->route('users.perfil');
                
        }

    }

    public function mandato(int $cobro_id)
    {
        $request = request();
        $p = $request->input('p');
        $periodo = (empty($p)) ? date("Y-m") : $p;
        $user = Auth::user();

        if(env('DB_CONNECTION') === 'mysql')
        {
            $funcion1 = "DATE_FORMAT";
            $formato1 = "%Y-%m";
        }elseif(env('DB_CONNECTION') === 'pgsql')
        {
            $funcion1 = "TO_CHAR";
            $formato1 = "YYYY-MM";
        }else{
            $funcion1 = "TO_CHAR";
            $formato1 = "YYYY-MM";
        }

        $existePeriodo = Subnomina::where("subnominas.cobro_id", "=", $cobro_id)->where(DB::Raw("$funcion1(subnominas.periodo, '$formato1')"), "=", $periodo)->count();
        $periodo = ($existePeriodo == 0) ? date('Y-m', strtotime( $periodo."-1 month")) : $periodo;
        $nomina = Cobro::find($cobro_id);
        $periodoAnterior = date('Y-m', strtotime( $periodo."-01 -1 month"));

        $periodos = Subnomina::select(DB::Raw("DISTINCT $funcion1(subnominas.periodo, '$formato1') as periodo"))
                                        ->where("subnominas.cobro_id", "=", $cobro_id)
                                        ->distinct("subnominas.periodo")
                                        ->orderBy("periodo", "desc")
                                        ->get();

        $subnominaUltima = Subnomina::select(
                                                DB::Raw("$funcion1(subnominas.periodo, '$formato1')"),
                                                DB::Raw("SUM(subnominas.cantidad) as cantidad"),
                                                DB::Raw("SUM(subnominas.total) as total"),
                                                DB::Raw("SUM(subnominas.asegurados) as asegurados"),
                                                DB::Raw("SUM(subnominas.polizas) as polizas")
                                        )
                                        ->where("subnominas.cobro_id", "=", $cobro_id)
                                        ->where(DB::Raw("$funcion1(subnominas.periodo, '$formato1')"), "=", $periodo)
                                        ->groupBy(DB::Raw("$funcion1(subnominas.periodo, '$formato1')"))
                                        ->first();

        $subnominaAnterior = Subnomina::select(
                                                DB::Raw("$funcion1(subnominas.periodo, '$formato1')"),
                                                DB::Raw("SUM(subnominas.cantidad) as cantidad"),
                                                DB::Raw("SUM(subnominas.total) as total"),
                                                DB::Raw("SUM(subnominas.asegurados) as asegurados"),
                                                DB::Raw("SUM(subnominas.polizas) as polizas")
                                        )
                                        ->where("subnominas.cobro_id", "=", $cobro_id)
                                        ->where(DB::Raw("$funcion1(subnominas.periodo, '$formato1')"), "=", $periodoAnterior)
                                        ->groupBy(DB::Raw("$funcion1(subnominas.periodo, '$formato1')"))
                                        ->first();
                                                        
        $subnominas = Subnomina::select(
                                        "subnominas.periodo",
                                        "subnominas.cantidad",
                                        "subnominas.total",
                                        "subnominas.asegurados",
                                        "subnominas.polizas"
                                    )
                                    ->where("subnominas.cobro_id", "=", $cobro_id)
                                    ->where(DB::Raw("$funcion1(subnominas.periodo, '$formato1')"), "=", $periodo)
                                    ->get();

        $estadosHistoricoPorPeriodo = Deuda::select(
                                        DB::Raw("deudas.periodo"),
                                        DB::Raw("deudas.estado AS estado"),
                                        DB::Raw("COUNT(deudas.id) as cantidad")
                                        )
                                ->where("deudas.cobro_id", "=", $cobro_id)
                                ->groupBy(["deudas.periodo", "deudas.estado"])
                                ->get();

        $estadosHistoricoPorPeriodo = Subnomina::select(
                                        "subnominas.periodo",
                                        "subnominas.cantidad",
                                        DB::Raw("(SELECT COUNT(deudas.id) FROM deudas WHERE deudas.periodo = subnominas.periodo AND deudas.cobro_id = subnominas.cobro_id AND deudas.estado = 'aceptado') AS aceptado"),
                                        DB::Raw("(SELECT COUNT(deudas.id) FROM deudas WHERE deudas.periodo = subnominas.periodo AND deudas.cobro_id = subnominas.cobro_id AND deudas.estado = 'rechazado') AS rechazado"),
                                        DB::Raw("(SELECT COUNT(deudas.id) FROM deudas WHERE deudas.periodo = subnominas.periodo AND deudas.cobro_id = subnominas.cobro_id AND deudas.estado = 'en proceso') AS enproceso"),
                                    )
                                    ->where("subnominas.cobro_id", "=", $cobro_id)
                                    ->where(DB::Raw("$funcion1(subnominas.periodo, '$formato1')"), "=", $periodo)
                                    ->get();

        $estadosMesActual = Deuda::select(
                                        DB::Raw("deudas.estado AS estado"),
                                        DB::Raw("COUNT(deudas.id) as cantidad")
                                )
                                ->where("deudas.cobro_id", "=", $cobro_id)
                                ->where(DB::Raw("$funcion1(deudas.periodo,'$formato1')"), "=", $periodo)
                                ->groupBy("deudas.estado")
                                ->get();
        
        $estadosMesAnterior = Deuda::select(
                                        DB::Raw("deudas.estado AS estado"),
                                        DB::Raw("COUNT(deudas.id) as cantidad")
                                        )
                                ->where("deudas.cobro_id", "=", $cobro_id)
                                ->where(DB::Raw("$funcion1(deudas.periodo,'$formato1')"), "=", $periodoAnterior)
                                ->groupBy("deudas.estado")
                                ->get();

        $estadosHistorico = Deuda::select(
                                        DB::Raw("deudas.estado AS estado"),
                                        DB::Raw("COUNT(deudas.id) as cantidad")
                                        )
                                ->where("deudas.cobro_id", "=", $cobro_id)
                                ->groupBy("deudas.estado")
                                ->get();

        $tiempoRespuestaAceptado = Deuda::select(
                                                DB::Raw("AVG(
                                                                CASE
                                                                        WHEN COALESCE(deudas.sla, -99) < -10 THEN (NOW()::date - deudas.fecha_respuesta::date)
                                                                ELSE deudas.sla
                                                                END
                                                        ) AS promedio")
                                                )
                                ->where("deudas.cobro_id", "=", $cobro_id)
                                ->where("deudas.estado", "=", "aceptado")
                                ->first();

        $tiempoRespuestaRechazado = Deuda::select(
                                        DB::Raw("AVG(
                                                        CASE
                                                                WHEN COALESCE(deudas.sla, -99) < -10 THEN (NOW()::date - deudas.fecha_respuesta::date)
                                                        ELSE deudas.sla
                                                        END
                                                ) AS promedio")
                                        )
                                ->where("deudas.cobro_id", "=", $cobro_id)
                                ->where("deudas.estado", "=", "rechazado")
                                ->first();

        return view('web.dashboard.mandato')
                                ->with('cobro_id', $cobro_id)
                                ->with('estadosMesActual', $estadosMesActual)
                                ->with('estadosMesAnterior', $estadosMesAnterior)
                                ->with('estadosHistorico', $estadosHistorico)
                                ->with('estadosHistoricoPorPeriodo', $estadosHistoricoPorPeriodo)
                                ->with('tiempoRespuestaAceptado', $tiempoRespuestaAceptado)
                                ->with('tiempoRespuestaRechazado', $tiempoRespuestaRechazado)
                                ->with('subnominaAnterior', $subnominaAnterior)
                                ->with('subnominaUltima', $subnominaUltima)
                                ->with('subnominas', $subnominas)
                                ->with('nomina', $nomina)
                                ->with('periodoActual', $periodo)
                                ->with('periodoAnterior', $periodoAnterior)
                                ->with('periodos', $periodos);

    }

    public function campaña(int $cobro_id)
    {
        $request = request();
        $p = $request->input('p');

        if(env('DB_CONNECTION') === 'mysql')
        {
            $funcion1 = "DATE_FORMAT";
            $formato1 = "%Y-%m";
            $formato2 = "%Y-%m-%d";
        }elseif(env('DB_CONNECTION') === 'pgsql')
        {
            $funcion1 = "TO_CHAR";
            $formato1 = "YYYY-MM";
            $formato2 = "YYYY-MM-DD";
        }else{
            $funcion1 = "TO_CHAR";
            $formato1 = "YYYY-MM";
            $formato2 = "YYYY-MM-DD";
        }

        $periodoUltimo = Subnomina::select(DB::Raw("$funcion1(subnominas.periodo, '$formato1') as periodo"))
                                                                        ->where("subnominas.cobro_id", "=", $cobro_id)
                                                                        ->groupBy(DB::Raw("$funcion1(subnominas.periodo, '$formato1')"))
                                                                        ->first();

        if(!empty($p))
        {
                $periodo = $p;
                $periodoFiltroCall = $p;
        }elseif(!empty($periodoUltimo))
        {
                $periodo = $periodoUltimo->periodo;
                $periodoFiltroCall = date("Y-m");
        }else{
                $periodo = date("Y-m");
                $periodoFiltroCall = date("Y-m");
        }

        $nomina = Cobro::find($cobro_id);
        $periodoAnterior = date('Y-m', strtotime( $periodo."-01 -1 month"));
        $estados = ["finalizado"];

        $llamadasOUTFechas = AlodeskLlamada::select(
                                                        DB::Raw("$funcion1(alodesk_llamadas.calldate, '$formato2') AS periodo"),
                                                        DB::Raw("(SUM(alodesk_llamadas.callduration)/60) AS cantidad"),
                                                        DB::Raw("COUNT(alodesk_llamadas.id) AS cantidad")
                                                )
                                                ->where("alodesk_llamadas.type", "=", "out")
                                                ->groupBy(DB::Raw("$funcion1(alodesk_llamadas.calldate, '$formato2')"))
                                                ->orderBy(DB::Raw("$funcion1(alodesk_llamadas.calldate, '$formato2')"), "asc")
                                                ->get();

        $llamadasOUTEstados = AlodeskLlamada::select(
                                                        DB::Raw("alodesk_llamadas.estado"),
                                                        DB::Raw("(SUM(alodesk_llamadas.callduration)/60) AS minutos"),
                                                        DB::Raw("COUNT(alodesk_llamadas.id) AS cantidad")
                                                )
                                                ->where("alodesk_llamadas.type", "=", "out")
                                                ->groupBy(DB::Raw("alodesk_llamadas.estado"))
                                                ->orderBy(DB::Raw("alodesk_llamadas.estado"), "asc")
                                                ->get();

        $llamadasOUTVolumenTodoMesActual = AlodeskLlamada::select(
                                                        DB::Raw("(SUM(alodesk_llamadas.callduration)/60) AS minutos"),
                                                        DB::Raw("COUNT(alodesk_llamadas.id) AS cantidad")
                                                )
                                                ->where(DB::Raw("$funcion1(alodesk_llamadas.calldate, '$formato1')"), "=", $periodoFiltroCall)
                                                ->where("alodesk_llamadas.type", "=", "out")
                                                ->first();

        $llamadasOUTVolumenTodoMesAnterior = AlodeskLlamada::select(
                                                        DB::Raw("(SUM(alodesk_llamadas.callduration)/60) AS minutos"),
                                                        DB::Raw("COUNT(alodesk_llamadas.id) AS cantidad")
                                                )
                                                ->where(DB::Raw("$funcion1(alodesk_llamadas.calldate, '$formato1')"), "=", $periodoAnterior)
                                                ->where("alodesk_llamadas.type", "=", "out")
                                                ->first();

        $llamadasOUTVolumenContestadaMesActual = AlodeskLlamada::select(
                                                        DB::Raw("(SUM(alodesk_llamadas.callduration)/60) AS minutos"),
                                                        DB::Raw("COUNT(alodesk_llamadas.id) AS cantidad")
                                                )
                                                ->where(DB::Raw("$funcion1(alodesk_llamadas.calldate, '$formato1')"), "=", $periodoFiltroCall)
                                                ->where("alodesk_llamadas.estado", "=", "Contestada")
                                                ->where("alodesk_llamadas.type", "=", "out")
                                                ->first();

        $llamadasOUTVolumenContestadaMesAnterior = AlodeskLlamada::select(
                                                        DB::Raw("(SUM(alodesk_llamadas.callduration)/60) AS minutos"),
                                                        DB::Raw("COUNT(alodesk_llamadas.id) AS cantidad")
                                                )
                                                ->where(DB::Raw("$funcion1(alodesk_llamadas.calldate, '$formato1')"), "=", $periodoAnterior)
                                                ->where("alodesk_llamadas.estado", "=", "Contestada")
                                                ->where("alodesk_llamadas.type", "=", "out")
                                                ->first();

        $llamadasINVolumenMesActual = AlodeskLlamada::select(
                                                        DB::Raw("(SUM(alodesk_llamadas.callduration)/60) AS minutos"),
                                                        DB::Raw("COUNT(alodesk_llamadas.id) AS cantidad")
                                                )
                                                ->where(DB::Raw("$funcion1(alodesk_llamadas.calldate, '$formato1')"), "=", $periodoFiltroCall)
                                                ->where("alodesk_llamadas.type", "=", "in")
                                                ->first();

        $llamadasINVolumenMesAnterior = AlodeskLlamada::select(
                                                        DB::Raw("(SUM(alodesk_llamadas.callduration)/60) AS minutos"),
                                                        DB::Raw("COUNT(alodesk_llamadas.id) AS cantidad")
                                                )
                                                ->where(DB::Raw("$funcion1(alodesk_llamadas.calldate, '$formato1')"), "=", $periodoAnterior)
                                                ->where("alodesk_llamadas.type", "=", "in")
                                                ->first();                                                

        $periodos = Subnomina::select(DB::Raw("DISTINCT $funcion1(subnominas.periodo, '$formato1') as periodo"))
                                        ->where("subnominas.cobro_id", "=", $cobro_id)
                                        ->orderBy("periodo", "desc")
                                        ->get();

        $subnominaUltima = Subnomina::select(
                                                DB::Raw("$funcion1(subnominas.periodo, '$formato1')"),
                                                DB::Raw("SUM(subnominas.cantidad) as cantidad"),
                                                DB::Raw("SUM(subnominas.total) as total"),
                                                DB::Raw("SUM(subnominas.asegurados) as asegurados"),
                                                DB::Raw("SUM(subnominas.polizas) as polizas")
                                        )
                                        ->where("subnominas.cobro_id", "=", $cobro_id)
                                        ->where(DB::Raw("$funcion1(subnominas.periodo, '$formato1')"), "=", $periodo)
                                        ->groupBy(DB::Raw("$funcion1(subnominas.periodo, '$formato1')"))
                                        ->first();

        $subnominaAnterior = Subnomina::select(
                                                DB::Raw("$funcion1(subnominas.periodo, '$formato1')"),
                                                DB::Raw("SUM(subnominas.cantidad) as cantidad"),
                                                DB::Raw("SUM(subnominas.total) as total"),
                                                DB::Raw("SUM(subnominas.asegurados) as asegurados"),
                                                DB::Raw("SUM(subnominas.polizas) as polizas")
                                        )
                                        ->where("subnominas.cobro_id", "=", $cobro_id)
                                        ->where(DB::Raw("$funcion1(subnominas.periodo, '$formato1')"), "=", $periodoAnterior)
                                        ->groupBy(DB::Raw("$funcion1(subnominas.periodo, '$formato1')"))
                                        ->first();

                                        
        $casosFinalizadosMesActual = Deuda::select(
                                                DB::Raw("COUNT(deudas.id) as cantidad"),
                                        )
                                        ->where("deudas.cobro_id", "=", $cobro_id)
                                        ->where(DB::Raw("$funcion1(deudas.periodo, '$formato1')"), "=", $periodo)
                                        ->whereIn("deudas.estado", $estados)
                                        ->first();

        $casosFinalizadosMesAnterior = Deuda::select(
                                                DB::Raw("COUNT(deudas.id) as cantidad"),
                                        )
                                        ->where("deudas.cobro_id", "=", $cobro_id)
                                        ->where(DB::Raw("$funcion1(deudas.periodo, '$formato1')"), "=", $periodoAnterior)
                                        ->whereIn("deudas.estado", $estados)
                                        ->first();

        $estadosHistorico = Deuda::select(
                                        DB::Raw("deudas.estado AS estado"),
                                        DB::Raw("COUNT(deudas.id) as cantidad")
                                        )
                                ->where("deudas.cobro_id", "=", $cobro_id)
                                ->groupBy("deudas.estado")
                                ->get();

        $tiempoRespuestaAceptado = Deuda::select(
                                                DB::Raw("AVG(
                                                                CASE
                                                                        WHEN COALESCE(deudas.sla, -99) < 0 THEN (NOW()::date - deudas.fecha_respuesta::date)
                                                                ELSE deudas.sla
                                                                END
                                                        ) AS promedio")
                                                )
                                ->where("deudas.cobro_id", "=", $cobro_id)
                                ->first();

        $bitacoraAccionesClasificacion = Bitacora::select(
                                        DB::Raw("bitacoras.clasificacion as estado"),
                                        DB::Raw("COUNT(bitacoras.id) AS cantidad"),
                                )
                                ->where("bitacoras.cobro_id", "=", $cobro_id)
                                ->whereNotIn("bitacoras.clasificacion", ['proceso'])
                                ->groupBy("bitacoras.clasificacion")
                                ->orderBy("bitacoras.clasificacion", "ASC")
                                ->get();

        return view('web.dashboard.campaña')
                                ->with('cobro_id', $cobro_id)
                                ->with('subnominaAnterior', $subnominaAnterior)//OK
                                ->with('subnominaUltima', $subnominaUltima)//OK
                                ->with('llamadasOUTVolumenTodoMesActual', $llamadasOUTVolumenTodoMesActual)//OK
                                ->with('llamadasOUTVolumenTodoMesAnterior', $llamadasOUTVolumenTodoMesAnterior)//OK
                                ->with('llamadasOUTVolumenContestadaMesActual', $llamadasOUTVolumenContestadaMesActual)//OK
                                ->with('llamadasOUTVolumenContestadaMesAnterior', $llamadasOUTVolumenContestadaMesAnterior)//OK
                                ->with('llamadasINVolumenMesActual', $llamadasINVolumenMesActual)//OK
                                ->with('llamadasINVolumenMesAnterior', $llamadasINVolumenMesAnterior)//OK
                                ->with('casosFinalizadosMesAnterior', $casosFinalizadosMesAnterior)//OK
                                ->with('casosFinalizadosMesActual', $casosFinalizadosMesActual)//OK
                                ->with('tiempoRespuestaAceptado', $tiempoRespuestaAceptado)//OK
                                ->with('llamadasOUTFechas', $llamadasOUTFechas)//OK
                                ->with('llamadasOUTEstados', $llamadasOUTEstados)//OK
                                ->with('estadosHistorico', $estadosHistorico)//OK
                                ->with('bitacoraAccionesClasificacion', $bitacoraAccionesClasificacion)//OK
                                ->with('periodoActual', $periodo)//OK
                                ->with('nomina', $nomina)
                                ->with('periodoAnterior', $periodoAnterior)
                                ->with('periodos', $periodos);

    }

    public function campañaCobranza(int $cobro_id, Request $request)
    {
        $inicioMes = date("Y-m-01");
        $inicioPer = date("Y-m");
        $p = $request->input('p');

        if(env('DB_CONNECTION') === 'mysql')
        {
            $funcion1 = "DATE_FORMAT";
            $funcion2 = "IFNULL";
            $funcion3 = "NOW()";
            $formato1 = "%Y-%m";
            $formato2 = "%Y-%m-%d";
            $campo1 = "deudas.fecha_respuesta";
        }elseif(env('DB_CONNECTION') === 'pgsql')
        {
            $funcion1 = "TO_CHAR";
            $funcion2 = "COALESCE";
            $funcion3 = "NOW()::date";
            $formato1 = "YYYY-MM";
            $formato2 = "YYYY-MM-DD";
            $campo1 = "deudas.fecha_respuesta::date";
        }else{
            $funcion1 = "TO_CHAR";
            $funcion2 = "COALESCE";
            $funcion3 = "NOW()::date";
            $formato1 = "YYYY-MM";
            $formato2 = "YYYY-MM-DD";
            $campo1 = "deudas.fecha_respuesta::date";
        }

        $periodoUltimo = Subnomina::select("subnominas.periodo")
                                                ->where("subnominas.cobro_id", "=", $cobro_id)
                                                ->orderBy("subnominas.id", "DESC")
                                                ->first();

        $periodoAnterior = Subnomina::select(DB::Raw("subnominas.periodo"))
                                                ->where("subnominas.cobro_id", "=", $cobro_id)
                                                ->orderBy("subnominas.cobro_id", "DESC")
                                                ->latest()->skip(1)->take(1)->first();
                                                
        if(!empty($p))
        {
                $periodo = $p;
                $periodoFiltroCall = $p;
        }elseif(!empty($periodoUltimo))
        {
                $periodo = $periodoUltimo->periodo;
                $periodoFiltroCall = date("Y-m");
        }else{
                $periodo = date("Y-m");
                $periodoFiltroCall = date("Y-m");
        }

        $nomina = Cobro::find($cobro_id);

        if(!empty($periodoAnterior))
        {
                $periodoAnterior = $periodoAnterior->periodo;
        }else{
                $periodoAnterior = date('Y-m-01', strtotime( $periodo."-01 -1 month"));                
        }

        $ultimoDia = date('t', strtotime($inicioMes));
        $periodoBitacoraInicio = $inicioMes . ' 00:00:00';
        $periodoBitacoraFin = $inicioPer . '-' .$ultimoDia . ' 23:59:59';

        $estados = ["finalizado", "pagado"];
        $estados2 = ["anulada"];

        $inicioMesLlamas = date("Y-m-01 00:00::00", strtotime("-2 months"));

        $llamadasOUTFechas = AlodeskLlamada::select(
                                                        DB::Raw("$funcion1(alodesk_llamadas.calldate, '$formato2') AS periodo"),
                                                        DB::Raw("(SUM(alodesk_llamadas.callduration)/60) AS cantidad"),
                                                        DB::Raw("COUNT(alodesk_llamadas.id) AS cantidad")
                                                )
                                                ->where("alodesk_llamadas.type", "=", "out")
                                                ->where("alodesk_llamadas.calldate", ">=", $inicioMesLlamas)                                                
                                                ->groupBy(DB::Raw("$funcion1(alodesk_llamadas.calldate, '$formato2')"))
                                                ->orderBy(DB::Raw("$funcion1(alodesk_llamadas.calldate, '$formato2')"), "asc")
                                                ->get();

        $llamadasOUTEstados = AlodeskLlamada::select(
                                                        DB::Raw("alodesk_llamadas.estado"),
                                                        DB::Raw("(SUM(alodesk_llamadas.callduration)/60) AS minutos"),
                                                        DB::Raw("COUNT(alodesk_llamadas.id) AS cantidad")
                                                )
                                                ->where("alodesk_llamadas.type", "=", "out")
                                                ->groupBy(DB::Raw("alodesk_llamadas.estado"))
                                                ->orderBy(DB::Raw("alodesk_llamadas.estado"), "asc")
                                                ->get();

        $llamadasOUTVolumenTodoMesActual = AlodeskLlamada::select(
                                                        DB::Raw("(SUM(alodesk_llamadas.callduration)/60) AS minutos"),
                                                        DB::Raw("COUNT(alodesk_llamadas.id) AS cantidad")
                                                )
                                                ->where(DB::Raw("$funcion1(alodesk_llamadas.calldate, '$formato1')"), "=", $periodoFiltroCall)
                                                ->where("alodesk_llamadas.type", "=", "out")
                                                ->first();

        $llamadasOUTVolumenTodoMesAnterior = AlodeskLlamada::select(
                                                        DB::Raw("(SUM(alodesk_llamadas.callduration)/60) AS minutos"),
                                                        DB::Raw("COUNT(alodesk_llamadas.id) AS cantidad")
                                                )
                                                ->where(DB::Raw("$funcion1(alodesk_llamadas.calldate, '$formato1')"), "=", $periodoAnterior)
                                                ->where("alodesk_llamadas.type", "=", "out")
                                                ->first();

        $llamadasOUTVolumenContestadaMesActual = AlodeskLlamada::select(
                                                        DB::Raw("(SUM(alodesk_llamadas.callduration)/60) AS minutos"),
                                                        DB::Raw("COUNT(alodesk_llamadas.id) AS cantidad")
                                                )
                                                ->where(DB::Raw("$funcion1(alodesk_llamadas.calldate, '$formato1')"), "=", $periodoFiltroCall)
                                                ->where("alodesk_llamadas.estado", "=", "Contestada")
                                                ->where("alodesk_llamadas.type", "=", "out")
                                                ->first();

        $llamadasOUTVolumenContestadaMesAnterior = AlodeskLlamada::select(
                                                        DB::Raw("(SUM(alodesk_llamadas.callduration)/60) AS minutos"),
                                                        DB::Raw("COUNT(alodesk_llamadas.id) AS cantidad")
                                                )
                                                ->where(DB::Raw("$funcion1(alodesk_llamadas.calldate, '$formato1')"), "=", $periodoAnterior)
                                                ->where("alodesk_llamadas.estado", "=", "Contestada")
                                                ->where("alodesk_llamadas.type", "=", "out")
                                                ->first();

        $llamadasINVolumenMesActual = AlodeskLlamada::select(
                                                        DB::Raw("(SUM(alodesk_llamadas.callduration)/60) AS minutos"),
                                                        DB::Raw("COUNT(alodesk_llamadas.id) AS cantidad")
                                                )
                                                ->where(DB::Raw("$funcion1(alodesk_llamadas.calldate, '$formato1')"), "=", $periodoFiltroCall)
                                                ->where("alodesk_llamadas.type", "=", "in")
                                                ->first();

        $llamadasINVolumenMesAnterior = AlodeskLlamada::select(
                                                        DB::Raw("(SUM(alodesk_llamadas.callduration)/60) AS minutos"),
                                                        DB::Raw("COUNT(alodesk_llamadas.id) AS cantidad")
                                                )
                                                ->where(DB::Raw("$funcion1(alodesk_llamadas.calldate, '$formato1')"), "=", $periodoAnterior)
                                                ->where("alodesk_llamadas.type", "=", "in")
                                                ->first();                                                

        $periodos = Subnomina::select(DB::Raw("DISTINCT $funcion1(subnominas.periodo, '$formato1') as periodo"))
                                        ->where("subnominas.cobro_id", "=", $cobro_id)
                                        ->distinct("subnominas.periodo")
                                        ->orderBy("periodo", "desc")
                                        ->get();

        $subnominaUltima = Subnomina::select(
                                                DB::Raw("subnominas.periodo"),
                                                DB::Raw("SUM(subnominas.cantidad) as cantidad"),
                                                DB::Raw("SUM(subnominas.total) as total"),
                                                DB::Raw("SUM(subnominas.asegurados) as asegurados"),
                                                DB::Raw("SUM(subnominas.polizas) as polizas")
                                        )
                                        ->where("subnominas.cobro_id", "=", $cobro_id)
                                        ->where("subnominas.periodo", "=", $periodo)
                                        ->groupBy(DB::Raw("subnominas.periodo"))
                                        ->first();

        $subnominaAnterior = Subnomina::select(
                                                DB::Raw("subnominas.periodo"),
                                                DB::Raw("SUM(subnominas.cantidad) as cantidad"),
                                                DB::Raw("SUM(subnominas.total) as total"),
                                                DB::Raw("SUM(subnominas.asegurados) as asegurados"),
                                                DB::Raw("SUM(subnominas.polizas) as polizas")
                                        )
                                        ->where("subnominas.cobro_id", "=", $cobro_id)
                                        ->where("subnominas.periodo", "=", $periodoAnterior)
                                        ->groupBy(DB::Raw("subnominas.periodo"))
                                        ->first();

        $casosFinalizadosMesActual = Deuda::select(
                                                DB::Raw("COUNT(deudas.id) as cantidad"),
                                                DB::Raw("SUM(deudas.total) as total"),
                                        )
                                        ->where("deudas.cobro_id", "=", $cobro_id)
                                        ->where("deudas.periodo", "=", $periodo)
                                        ->whereIn("deudas.estado", $estados)
                                        ->first();

        $casosFinalizadosMesAnterior = Deuda::select(
                                                DB::Raw("COUNT(deudas.id) as cantidad"),
                                                DB::Raw("SUM(deudas.total) as total"),
                                        )
                                        ->where("deudas.cobro_id", "=", $cobro_id)
                                        ->where("deudas.periodo", "=", $periodoAnterior)
                                        ->whereIn("deudas.estado", $estados)
                                        ->where("deudas.periodo", "=", $periodo)
                                        ->first();

        $estadosHistorico = Deuda::select(
                                        DB::Raw("deudas.estado AS estado"),
                                        DB::Raw("COUNT(deudas.id) as cantidad")
                                        )
                                ->where("deudas.cobro_id", "=", $cobro_id)
                                ->where("deudas.periodo", "=", $periodo)
                                ->groupBy("deudas.estado")
                                ->get();

        $tiempoRespuestaAceptado = Deuda::select(
                                                DB::Raw("AVG(
                                                                CASE
                                                                        WHEN $funcion2(deudas.sla, -99) < 0 THEN ($funcion3 - $campo1)
                                                                ELSE deudas.sla
                                                                END
                                                        ) AS promedio")
                                                )
                                ->where("deudas.cobro_id", "=", $cobro_id)
                                ->where("deudas.periodo", "=", $periodo)
                                ->first();

        $bitacoraAccionesClasificacion = Bitacora::select(
                                        DB::Raw("bitacoras.clasificacion as estado"),
                                        DB::Raw("COUNT(bitacoras.id) AS cantidad"),
                                )
                                ->where("bitacoras.cobro_id", "=", $cobro_id)
                                ->whereBetween("bitacoras.created_at", [$periodoBitacoraInicio, $periodoBitacoraFin])
                                ->whereNotIn("bitacoras.clasificacion", ['proceso', 'masivo'])
                                ->groupBy("bitacoras.clasificacion")
                                ->orderBy("bitacoras.clasificacion", "ASC")
                                ->get();

        return view('web.dashboard.campaña-cobranza')
                                ->with('cobro_id', $cobro_id)
                                ->with('subnominaAnterior', $subnominaAnterior)//OK
                                ->with('subnominaUltima', $subnominaUltima)//OK
                                ->with('llamadasOUTVolumenTodoMesActual', $llamadasOUTVolumenTodoMesActual)//OK
                                ->with('llamadasOUTVolumenTodoMesAnterior', $llamadasOUTVolumenTodoMesAnterior)//OK
                                ->with('llamadasOUTVolumenContestadaMesActual', $llamadasOUTVolumenContestadaMesActual)//OK
                                ->with('llamadasOUTVolumenContestadaMesAnterior', $llamadasOUTVolumenContestadaMesAnterior)//OK
                                ->with('llamadasINVolumenMesActual', $llamadasINVolumenMesActual)//OK
                                ->with('llamadasINVolumenMesAnterior', $llamadasINVolumenMesAnterior)//OK
                                ->with('casosFinalizadosMesAnterior', $casosFinalizadosMesAnterior)//OK
                                ->with('casosFinalizadosMesActual', $casosFinalizadosMesActual)//OK
                                ->with('tiempoRespuestaAceptado', $tiempoRespuestaAceptado)//OK
                                ->with('llamadasOUTFechas', $llamadasOUTFechas)//OK
                                ->with('llamadasOUTEstados', $llamadasOUTEstados)//OK
                                ->with('estadosHistorico', $estadosHistorico)//OK
                                ->with('bitacoraAccionesClasificacion', $bitacoraAccionesClasificacion)//OK
                                ->with('periodoActual', $periodo)//OK
                                ->with('nomina', $nomina)
                                ->with('periodoAnterior', $periodoAnterior)
                                ->with('periodos', $periodos);

    }

    public function graficoEnvioSeguimiento(int $cobro_id, string $periodo)
    {

        if(env('DB_CONNECTION') === 'mysql')
        {
            $funcion1 = "DATE_FORMAT";
            $formato1 = "%Y-%m-%d";
            $formato2 = "%H:%i";
        }elseif(env('DB_CONNECTION') === 'pgsql')
        {
            $funcion1 = "TO_CHAR";
            $formato1 = "YYYY-MM-DD";
            $formato2 = "HH24:MI";
        }else{
            $funcion1 = "TO_CHAR";
            $formato1 = "YYYY-MM-DD";
            $formato2 = "HH24:MI";
        }

        $existePeriodo = Subnomina::where("subnominas.cobro_id", "=", $cobro_id)
                                ->where("subnominas.periodo", "=", $periodo)
                                ->count();
        $periodo = ($existePeriodo == 0) ? date('Y-m-d', strtotime( $periodo."-1 month")) : $periodo;
        $nomina = Cobro::find($cobro_id);
        $periodoAnterior = date('Y-m-d', strtotime( $periodo."-1 month"));
        $periodos = Subnomina::select("subnominas.periodo")->where("subnominas.cobro_id", "=", $cobro_id)
                                ->distinct("subnominas.periodo")
                                ->orderBy("periodo", "desc")
                                ->get();

        $subnominaUltima = Subnomina::where("subnominas.cobro_id", "=", $cobro_id)
                                        ->where("subnominas.periodo", "=", $periodo)
                                        ->orderBy("periodo", "desc")->first();

        $empresa_id = (empty($subnominaUltima->empresa_id)) ? NULL : $subnominaUltima->empresa_id;


        $subnominaAnterior = Subnomina::where("subnominas.periodo", "=", $periodoAnterior)
                                        ->where("subnominas.cobro_id", "=", $cobro_id)
                                        ->first();

        $subnominas = Subnomina::select(
                                        "subnominas.periodo",
                                        "subnominas.cantidad",
                                        "subnominas.total",
                                        "subnominas.asegurados",
                                        "subnominas.polizas"
                                    )
                                    ->where("subnominas.cobro_id", "=", $cobro_id)
                                    ->get();

        $totalEnvioCorreoLeido = EnvioEmail::leftJoin("grupos", "grupos.titulo", "envio_emails.evento_2")
                                ->select(
                                    DB::Raw("COUNT(envio_emails.id) as cantidad")
                                )
                                ->where("envio_emails.periodo", "=", $periodo)
                                ->whereNot("envio_emails.evento_2", "no leído")
                                ->where("envio_emails.cobro_id", "=", $cobro_id)
                                ->where("grupos.grupo", "=", "accion_respuesta")
                                ->first();


        $totalEnvioCorreoAnteriorLeido = EnvioEmail::leftJoin("grupos", "grupos.titulo", "envio_emails.evento_2")
                            ->select(
                                DB::Raw("COUNT(envio_emails.id) as cantidad")
                            )
                            ->where("envio_emails.periodo", $periodoAnterior)
                            ->where("envio_emails.cobro_id", "=", $cobro_id)
                            ->whereNot("envio_emails.evento_2", "no leído")
                            ->where("grupos.grupo", "=", "accion_respuesta")
                            ->first(); 


        $totalEnvioCorreo = EnvioEmail::leftJoin("grupos", "grupos.titulo", "envio_emails.evento")
                            ->select(
                                DB::Raw("COUNT(envio_emails.id) as cantidad")
                            )
                            ->where("grupos.grupo", "=", "final_respuesta")
                            ->where("envio_emails.cobro_id", "=", $cobro_id)
                            ->where("envio_emails.periodo", "=", $periodo)
                            ->first();

        $totalEnvioCorreoAnterior = EnvioEmail::leftJoin("grupos", "grupos.titulo", "envio_emails.evento")
                            ->select(
                                DB::Raw("COUNT(envio_emails.id) as cantidad")
                            )
                            ->where("grupos.grupo", "=", "final_respuesta")
                            ->where("envio_emails.periodo", "=", $periodoAnterior)
                            ->where("envio_emails.cobro_id", "=", $cobro_id)
                            ->first();    

        $envioEmailSeguimientos = EnvioEmailSeguimiento::select(
                                                    "email",
                                                    "evento",
                                                    DB::Raw("$funcion1(fecha,'$formato1') as fecha"),
                                                    DB::Raw("$funcion1(fecha,'$formato2') as hora"),
                                                )->orderBy("id", "desc")->limit(5)->get();

        $seguimientos = EnvioEmail::leftJoin("grupos", "grupos.titulo", "envio_emails.evento")
                                        ->select(
                                            DB::Raw("CONCAT(UPPER(LEFT(envio_emails.evento, 1)), LOWER(SUBSTRING(envio_emails.evento, 2))) as evento"),
                                            DB::Raw("COUNT(envio_emails.id) as cantidad"),
                                            DB::Raw("SUM(1) as total"),
                                        )
                                        ->where("grupos.grupo", "final_respuesta")
                                        ->where("envio_emails.periodo", "=", $periodo)
                                        ->where("envio_emails.cobro_id", "=", $cobro_id)
                                        ->groupBy("envio_emails.evento")
                                        ->get();
        

        $seguimientosEntregas = EnvioEmail::select(
                                            DB::Raw("envio_emails.evento AS evento"),
                                            DB::Raw("COUNT(envio_emails.id) as cantidad")
                                        )
                                        ->where("envio_emails.periodo", "=", $periodo)
                                        ->groupBy("envio_emails.evento")
                                        ->get();
       
        $seguimientosLecturas = EnvioEmail::select(
                                        DB::Raw("envio_emails.evento_2 AS evento"),
                                        DB::Raw("COUNT(envio_emails.id) as cantidad")
                                    )
                                    ->where("envio_emails.periodo", "=", $periodo)
                                    ->groupBy("envio_emails.evento_2")
                                    ->get();

        return view('web.dashboard.dashboard')
                            ->with('seguimientosEntregas', $seguimientosEntregas)
                            ->with('seguimientosLecturas', $seguimientosLecturas)
                            ->with('cobro_id', $cobro_id)
                            ->with('totalEnvioCorreo', $totalEnvioCorreo)
                            ->with('totalEnvioCorreoAnterior', $totalEnvioCorreoAnterior)
                            ->with('subnominaAnterior', $subnominaAnterior)
                            ->with('subnominaUltima', $subnominaUltima)
                            ->with('envioEmailSeguimientos', $envioEmailSeguimientos)
                            ->with('empresa_id', $empresa_id)
                            ->with('totalEnvioCorreoLeido', $totalEnvioCorreoLeido)
                            ->with('totalEnvioCorreoAnteriorLeido', $totalEnvioCorreoAnteriorLeido)
                            ->with('seguimientos', $seguimientos)
                            ->with('subnominas', $subnominas)
                            ->with('nomina', $nomina)
                            ->with('periodoActual', $periodo)
                            ->with('periodos', $periodos);

    }

    public function graficoColectivoBajas(int $cobro_id, string $fecha, string $corredor)
    {

        if(env('DB_CONNECTION') === 'mysql')
        {
            $funcion1 = "DATE_FORMAT";
            $formato1 = "%Y-%m-01";
            $formato2 = "%Y-%m";
            $formato3 = "%d-%m";
        }elseif(env('DB_CONNECTION') === 'pgsql')
        {
            $funcion1 = "TO_CHAR";
            $formato1 = "YYYY-MM-01";
            $formato2 = "YYYY-MM";
            $formato3 = "DD-MM";
        }else{
            $funcion1 = "TO_CHAR";
            $formato1 = "YYYY-MM-01";
            $formato2 = "YYYY-MM";
            $formato3 = "DD-MM";
        }

        $periodos = Subnomina::select(DB::Raw("$funcion1(subnominas.periodo, '$formato1') as periodo"))
                                ->groupBy(DB::Raw("$funcion1(subnominas.periodo, '$formato1')"))
                                ->orderBy(DB::Raw("$funcion1(subnominas.periodo, '$formato1')"), "DESC")
                                ->get();

        $periodo = request()->input('periodo');

        if( !empty($periodo) )
        {
        
             $fecha_inicio = $periodo;
        
        }elseif(!empty($periodos)){

             $fecha_inicio = $periodos[0]->periodo;
        
        }else{
                
             $fecha_inicio = ($fecha == 0) ? date("Y-m-d", strtotime(date("Y-m-d") . "- 30 day")) : $fecha;

        }

        $corredor = (!empty($corredor)) ? str_replace("-", " ", $corredor) : NULL;
        $periodoActual = date("Y-m", strtotime($fecha_inicio));
        $periodoAnterior = date("Y-m", strtotime($fecha_inicio . "- 1 month")); 

        $nomina = Cobro::find($cobro_id);

        $cantidadPorDias = Deuda::select(DB::Raw("deudas.periodo as fecha_proceso"), DB::Raw("COUNT(deudas.id) as cantidad"))
                            ->where("deudas.cobro_id", "=", $cobro_id)
                            ->where("deudas.periodo", ">=", $fecha_inicio)
                            ->when(!empty($corredor), fn ($query) => 
                                    $query->where("deudas.intermediario", "=", $corredor)
                            )
                            ->groupBy("deudas.periodo")->get();

        $cumplimientoSLActual = Deuda::select(DB::Raw("deudas.sla_estado"), DB::Raw("COUNT(deudas.id) as cantidad"))
                            ->where("deudas.cobro_id", "=", $cobro_id)
                            ->where(DB::Raw("$funcion1(deudas.periodo, '$formato2')"), "=", $periodoActual)
                            ->when(!empty($corredor), fn ($query) => 
                                    $query->where("deudas.intermediario", "=", $corredor)
                            )
                            ->groupBy("deudas.sla_estado")->get();

        $cumplimientoSLAnterior = Deuda::select(DB::Raw("deudas.sla_estado"), DB::Raw("COUNT(deudas.id) as cantidad"))
                            ->where("deudas.cobro_id", "=", $cobro_id)
                            ->where(DB::Raw("$funcion1(deudas.periodo, '$formato2')"), "=", $periodoAnterior)
                            ->when(!empty($corredor), fn ($query) => 
                                    $query->where("deudas.intermediario", "=", $corredor)
                            )
                            ->groupBy("deudas.sla_estado")->get();

        $estadosMovimientos = Deuda::select(DB::Raw("deudas.periodo as fecha_proceso"), DB::Raw("deudas.agrupador_1 as estado"), DB::Raw("COUNT(deudas.id) as cantidad"))
                            ->where("deudas.cobro_id", "=", $cobro_id)
                            ->where("deudas.periodo", ">=", $fecha_inicio)
                            ->when(!empty($corredor), fn ($query) => 
                                    $query->where("deudas.intermediario", "=", $corredor)
                            )
                            ->groupBy(["deudas.periodo", "deudas.agrupador_1"])->get();

        if( !empty($corredor) )
        {
            $select1 = "ROUND((((SELECT COUNT(d.id) FROM deudas d WHERE d.periodo = deudas.periodo AND d.sla_estado = 'cumple' AND d.intermediario = '".$corredor."') / COUNT(deudas.id))*100),1) AS porcentaje";
        }else{
            $select1 = "ROUND((((SELECT COUNT(d.id) FROM deudas d WHERE d.periodo = deudas.periodo AND d.sla_estado = 'cumple') / COUNT(deudas.id))*100),1) AS porcentaje";
        }

         $evolucionDiariaSla = Deuda::select(
                                    DB::Raw("$funcion1(deudas.periodo, '$formato3') as fecha_proceso"), 
                                    DB::Raw("AVG(deudas.sla) as sla_promedio"), 
                                    DB::Raw($select1)
                                    )
                            ->where("deudas.cobro_id", "=", $cobro_id)
                            ->where("deudas.periodo", ">=", $fecha_inicio)
                            ->when(!empty($corredor), fn ($query) => 
                                    $query->where("deudas.intermediario", "=", $corredor)
                            )
                            ->groupBy(["deudas.periodo"])->get();

        $corredores = Deuda::select(
                                    DB::Raw("deudas.intermediario as intermediario"), 
                                    DB::Raw("COUNT(deudas.id) as cantidad")
                                )
                        ->where("deudas.cobro_id", "=", $cobro_id)
                        ->where(DB::Raw("$funcion1(deudas.periodo, '$formato2')"), "=", $periodoActual)
                        ->when(!empty($corredor), fn ($query) => 
                                    $query->where("deudas.intermediario", "=", $corredor)
                            )
                        ->groupBy(["deudas.intermediario"])->get();                            

        $subnominaActual = Subnomina::select(
                                DB::Raw("SUM(subnominas.cantidad) as registros"),
                                DB::Raw("SUM(subnominas.asegurados) as titular_carga"),
                                DB::Raw("SUM(subnominas.polizas) as polizas"),
                                DB::Raw("SUM(subnominas.empresas) as titulares")
                                )
                        ->where("subnominas.cobro_id", "=", $cobro_id)
                        ->where(DB::Raw("$funcion1(subnominas.periodo, '$formato2')"), "=", $periodoActual)
                        ->first();

        $subnominaAnterior = Subnomina::select(
                                DB::Raw("SUM(subnominas.cantidad) as registros"),
                                DB::Raw("SUM(subnominas.asegurados) as titular_carga"),
                                DB::Raw("SUM(subnominas.polizas) as polizas"),
                                DB::Raw("SUM(subnominas.empresas) as titulares")
                            )
                    ->where("subnominas.cobro_id", "=", $cobro_id)
                    ->where(DB::Raw("$funcion1(subnominas.periodo, '$formato2')"), "=", $periodoAnterior)
                    ->first();                        

        return view('web.dashboard.colectivo-bajas')
                            ->with('periodos', $periodos)
                            ->with('cobro_id', $cobro_id)
                            ->with('fecha', $fecha_inicio)
                            ->with('corredor', $corredor)
                            ->with('periodoActual', $periodoActual)
                            ->with('periodoAnterior', $periodoAnterior)
                            ->with('cantidadPorDias', $cantidadPorDias)
                            ->with('nomina', $nomina)
                            ->with('cumplimientoSLActual', $cumplimientoSLActual)
                            ->with('cumplimientoSLAnterior', $cumplimientoSLAnterior)
                            ->with('estadosMovimientos', $estadosMovimientos)
                            ->with('evolucionDiariaSla', $evolucionDiariaSla)
                            ->with('corredores', $corredores)
                            ->with('subnominaActual', $subnominaActual)
                            ->with('subnominaAnterior', $subnominaAnterior);
    }

    public function graficoColectivoPreexistencias(int $cobro_id, string $fecha, string $corredor)
    {

        if(env('DB_CONNECTION') === 'mysql')
        {
            $funcion1 = "DATE_FORMAT";
            $formato1 = "%Y-%m-01";
            $formato2 = "%Y-%m";
        }elseif(env('DB_CONNECTION') === 'pgsql')
        {
            $funcion1 = "TO_CHAR";
            $formato1 = "YYYY-MM-01";
            $formato2 = "YYYY-MM";
        }else{
            $funcion1 = "TO_CHAR";
            $formato1 = "YYYY-MM-01";
            $formato2 = "YYYY-MM";
        }

        $periodos = Subnomina::select(DB::Raw("$funcion1(subnominas.periodo, '$formato1') as periodo"))
                                ->groupBy(DB::Raw("$funcion1(subnominas.periodo, '$formato1')"))
                                ->orderBy(DB::Raw("$funcion1(subnominas.periodo, '$formato1')"), "DESC")
                                ->get();

        $periodo = request()->input('periodo');

        if( !empty($periodo) )
        {
        
             $fecha_inicio = $periodo;
        
        }elseif(!empty($periodos)){

             $fecha_inicio = $periodos[0]->periodo;
        
        }else{
                
             $fecha_inicio = ($fecha == 0) ? date("Y-m-d", strtotime(date("Y-m-d") . "- 30 day")) : $fecha;

        }

        $corredor = (!empty($corredor)) ? str_replace("-", " ", $corredor) : NULL;
        $periodoActual = date("Y-m", strtotime($fecha_inicio));
        $periodoAnterior = date("Y-m", strtotime($fecha_inicio . "- 1 month")); 

        $nomina = Cobro::find($cobro_id);

        $cantidadPorDias = Deuda::select(DB::Raw("deudas.periodo as fecha_proceso"), DB::Raw("COUNT(deudas.id) as cantidad"))
                            ->where("deudas.cobro_id", "=", $cobro_id)
                            ->where("deudas.periodo", ">=", $fecha_inicio)
                            ->when(!empty($corredor), fn ($query) => 
                                    $query->where("deudas.intermediario", "=", $corredor)
                            )
                            ->groupBy("deudas.periodo")->get();

        if( !empty($corredor) )
        {
            $select1 = "ROUND((((SELECT COUNT(d.id) FROM deudas d WHERE d.periodo = deudas.periodo AND d.sla_estado = 'cumple' AND d.intermediario = '".$corredor."') / COUNT(deudas.id))*100),1) AS porcentaje";
        }else{
            $select1 = "ROUND((((SELECT COUNT(d.id) FROM deudas d WHERE d.periodo = deudas.periodo AND d.sla_estado = 'cumple') / COUNT(deudas.id))*100),1) AS porcentaje";
        }

        $corredores = Deuda::select(
                                    DB::Raw("deudas.intermediario as intermediario"), 
                                    DB::Raw("COUNT(deudas.id) as cantidad")
                                )
                        ->where("deudas.cobro_id", "=", $cobro_id)
                        ->where(DB::Raw("$funcion1(deudas.periodo, '$formato2')"), "=", $periodoActual)
                        ->when(!empty($corredor), fn ($query) => 
                                    $query->where("deudas.intermediario", "=", $corredor)
                            )
                        ->groupBy(["deudas.intermediario"])->get();                            

        $subnominaActual = Subnomina::select(
                                DB::Raw("SUM(subnominas.cantidad) as registros"),
                                DB::Raw("SUM(subnominas.asegurados) as titular_carga"),
                                DB::Raw("SUM(subnominas.polizas) as polizas"),
                                DB::Raw("SUM(subnominas.empresas) as titulares")
                                )
                        ->where("subnominas.cobro_id", "=", $cobro_id)
                        ->where(DB::Raw("$funcion1(subnominas.periodo, '$formato1')"), "=", $periodoActual)
                        ->first();

        $subnominaAnterior = Subnomina::select(
                                DB::Raw("SUM(subnominas.cantidad) as registros"),
                                DB::Raw("SUM(subnominas.asegurados) as titular_carga"),
                                DB::Raw("SUM(subnominas.polizas) as polizas"),
                                DB::Raw("SUM(subnominas.empresas) as titulares")
                            )
                    ->where("subnominas.cobro_id", "=", $cobro_id)
                    ->where(DB::Raw("$funcion1(subnominas.periodo, '$formato1')"), "=", $periodoAnterior)
                    ->first();                        

        return view('web.dashboard.colectivo-preexistencias')
                            ->with('periodos', $periodos)
                            ->with('cobro_id', $cobro_id)
                            ->with('fecha', $fecha_inicio)
                            ->with('corredor', $corredor)
                            ->with('periodoActual', $periodoActual)
                            ->with('periodoAnterior', $periodoAnterior)
                            ->with('cantidadPorDias', $cantidadPorDias)
                            ->with('nomina', $nomina)
                            ->with('corredores', $corredores)
                            ->with('subnominaActual', $subnominaActual)
                            ->with('subnominaAnterior', $subnominaAnterior);
    }

    public function graficoColectivo(int $cobro_id, string $fecha, string $corredor)
    {

        if(env('DB_CONNECTION') === 'mysql')
        {
            $funcion1 = "DATE_FORMAT";
            $formato1 = "%Y-%m-01";
            $formato2 = "%Y-%m";
            $formato3 = "%d-%m";
        }elseif(env('DB_CONNECTION') === 'pgsql')
        {
            $funcion1 = "TO_CHAR";
            $formato1 = "YYYY-MM-01";
            $formato2 = "YYYY-MM";
            $formato3 = "DD-MM";
        }else{
            $funcion1 = "TO_CHAR";
            $formato1 = "YYYY-MM-01";
            $formato2 = "YYYY-MM";
            $formato3 = "DD-MM";
        }

        $periodos = Subnomina::select(DB::Raw("$funcion1(subnominas.periodo, '$formato1') as periodo"))
                                ->groupBy(DB::Raw("$funcion1(subnominas.periodo, '$formato1')"))
                                ->orderBy(DB::Raw("$funcion1(subnominas.periodo, '$formato1')"), "DESC")
                                ->get();

        $periodo = request()->input('periodo');




        if( !empty($periodo) )
        {
        
             $fecha_inicio = $periodo;
        
        }elseif(!empty($periodos) && $periodos->count() > 0){

             $fecha_inicio = $periodos[0]->periodo;
        
        }else{
                
             $fecha_inicio = ($fecha == 0) ? date("Y-m-d", strtotime(date("Y-m-d") . "- 30 day")) : $fecha;

        }

        $corredor = (!empty($corredor)) ? str_replace("-", " ", $corredor) : NULL;
        $periodoActual = date("Y-m", strtotime($fecha_inicio));
        $periodoAnterior = date("Y-m", strtotime($fecha_inicio . "- 1 month")); 

        $nomina = Cobro::find($cobro_id);

        $cantidadPorDias = Deuda::select(DB::Raw("deudas.fecha_2 as fecha_proceso"), DB::Raw("COUNT(deudas.id) as cantidad"))
                            ->where("deudas.cobro_id", "=", $cobro_id)
                            ->where("deudas.fecha_2", ">=", $fecha_inicio)
                            ->when(!empty($corredor), fn ($query) => 
                                    $query->where("deudas.intermediario", "=", $corredor)
                            )
                            ->groupBy("deudas.fecha_2")->get();

        $cantidadTipoMovPorDias = Deuda::select(DB::Raw("deudas.fecha_2 as fecha_proceso"), DB::Raw("deudas.agrupador_3 as tipo_movimiento"), DB::Raw("COUNT(deudas.id) as cantidad"))
                            ->where("deudas.cobro_id", "=", $cobro_id)
                            ->where("deudas.fecha_2", ">=", $fecha_inicio)
                            ->when(!empty($corredor), fn ($query) => 
                                    $query->where("deudas.intermediario", "=", $corredor)
                            )
                            ->groupBy(["deudas.fecha_2", "deudas.agrupador_3"])->get();

        $cumplimientoSLActual = Deuda::select(DB::Raw("deudas.sla_estado"), DB::Raw("COUNT(deudas.id) as cantidad"))
                            ->where("deudas.cobro_id", "=", $cobro_id)
                            ->where(DB::Raw("$funcion1(deudas.fecha_2, '$formato2')"), "=", $periodoActual)
                            ->when(!empty($corredor), fn ($query) => 
                                    $query->where("deudas.intermediario", "=", $corredor)
                            )
                            ->groupBy("deudas.sla_estado")->get();

        $cumplimientoSLAnterior = Deuda::select(DB::Raw("deudas.sla_estado"), DB::Raw("COUNT(deudas.id) as cantidad"))
                            ->where("deudas.cobro_id", "=", $cobro_id)
                            ->where(DB::Raw("$funcion1(deudas.fecha_2, '$formato2')"), "=", $periodoAnterior)
                            ->when(!empty($corredor), fn ($query) => 
                                    $query->where("deudas.intermediario", "=", $corredor)
                            )
                            ->groupBy("deudas.sla_estado")->get();

        $preexistencias = Deuda::select(DB::Raw("deudas.fecha_2 as fecha_proceso"), DB::Raw("deudas.disponible_4 as preexistencia"), DB::Raw("COUNT(deudas.id) as cantidad"))
                            ->where("deudas.cobro_id", "=", $cobro_id)
                            ->where("deudas.fecha_2", ">=", $fecha_inicio)
                            ->when(!empty($corredor), fn ($query) => 
                                    $query->where("deudas.intermediario", "=", $corredor)
                            )
                            ->groupBy(["deudas.fecha_2", "deudas.disponible_4"])->get();

        $estadosMovimientos = Deuda::select(DB::Raw("deudas.fecha_2 as fecha_proceso"), DB::Raw("deudas.agrupador_1 as estado"), DB::Raw("COUNT(deudas.id) as cantidad"))
                            ->where("deudas.cobro_id", "=", $cobro_id)
                            ->where("deudas.fecha_2", ">=", $fecha_inicio)
                            ->when(!empty($corredor), fn ($query) => 
                                    $query->where("deudas.intermediario", "=", $corredor)
                            )
                            ->groupBy(["deudas.fecha_2", "deudas.agrupador_1"])->get();

        if( !empty($corredor) )
        {
            $select1 = "ROUND((((SELECT COUNT(d.id) FROM deudas d WHERE d.fecha_2 = deudas.fecha_2 AND d.sla_estado = 'cumple' AND d.intermediario = '".$corredor."') / COUNT(deudas.id))*100),1) AS porcentaje";
        }else{
            $select1 = "ROUND((((SELECT COUNT(d.id) FROM deudas d WHERE d.fecha_2 = deudas.fecha_2 AND d.sla_estado = 'cumple') / COUNT(deudas.id))*100),1) AS porcentaje";
        }

         $evolucionDiariaSla = Deuda::select(
                                    DB::Raw("$funcion1(deudas.fecha_2, '$formato3') as fecha_proceso"), 
                                    DB::Raw("AVG(deudas.sla) as sla_promedio"), 
                                    DB::Raw($select1)
                                    )
                            ->where("deudas.cobro_id", "=", $cobro_id)
                            ->where("deudas.fecha_2", ">=", $fecha_inicio)
                            ->when(!empty($corredor), fn ($query) => 
                                    $query->where("deudas.intermediario", "=", $corredor)
                            )
                            ->groupBy(["deudas.fecha_2"])->get();

        $corredores = Deuda::select(
                                    DB::Raw("deudas.intermediario as intermediario"), 
                                    DB::Raw("COUNT(deudas.id) as cantidad")
                                )
                        ->where("deudas.cobro_id", "=", $cobro_id)
                        ->where(DB::Raw("$funcion1(deudas.fecha_2, '$formato2')"), "=", $periodoActual)
                        ->when(!empty($corredor), fn ($query) => 
                                    $query->where("deudas.intermediario", "=", $corredor)
                            )
                        ->groupBy(["deudas.intermediario"])->get();                            

        $subnominaActual = Subnomina::select(
                                DB::Raw("SUM(subnominas.cantidad) as registros"),
                                DB::Raw("SUM(subnominas.asegurados) as titular_carga"),
                                DB::Raw("SUM(subnominas.polizas) as polizas"),
                                DB::Raw("SUM(subnominas.empresas) as titulares")
                                )
                        ->where("subnominas.cobro_id", "=", $cobro_id)
                        ->where(DB::Raw("$funcion1(subnominas.periodo, '$formato2')"), "=", $periodoActual)
                        ->first();

        $subnominaAnterior = Subnomina::select(
                                DB::Raw("SUM(subnominas.cantidad) as registros"),
                                DB::Raw("SUM(subnominas.asegurados) as titular_carga"),
                                DB::Raw("SUM(subnominas.polizas) as polizas"),
                                DB::Raw("SUM(subnominas.empresas) as titulares")
                            )
                    ->where("subnominas.cobro_id", "=", $cobro_id)
                    ->where(DB::Raw("$funcion1(subnominas.periodo, '$formato2')"), "=", $periodoAnterior)
                    ->first();                        

        return view('web.dashboard.colectivo')
                            ->with('periodos', $periodos)
                            ->with('cobro_id', $cobro_id)
                            ->with('fecha', $fecha_inicio)
                            ->with('corredor', $corredor)
                            ->with('periodoActual', $periodoActual)
                            ->with('periodoAnterior', $periodoAnterior)
                            ->with('cantidadPorDias', $cantidadPorDias)
                            ->with('nomina', $nomina)
                            ->with('cantidadTipoMovPorDias', $cantidadTipoMovPorDias)
                            ->with('cumplimientoSLActual', $cumplimientoSLActual)
                            ->with('cumplimientoSLAnterior', $cumplimientoSLAnterior)
                            ->with('preexistencias', $preexistencias)
                            ->with('estadosMovimientos', $estadosMovimientos)
                            ->with('evolucionDiariaSla', $evolucionDiariaSla)
                            ->with('corredores', $corredores)
                            ->with('subnominaActual', $subnominaActual)
                            ->with('subnominaAnterior', $subnominaAnterior);
    }

    public function graficoRecaudacion(int $cobro_id)
    {

        if(env('DB_CONNECTION') === 'mysql')
        {
            $funcion1 = "DATE_FORMAT";
            $formato1 = "%Y-%m-01";
            $formato2 = "%Y-%m";
        }elseif(env('DB_CONNECTION') === 'pgsql')
        {
            $funcion1 = "TO_CHAR";
            $formato1 = "YYYY-MM-01";
            $formato2 = "YYYY-MM";
        }else{
            $funcion1 = "TO_CHAR";
            $formato1 = "YYYY-MM-01";
            $formato2 = "YYYY-MM";
        }

        $periodoUltimo = Credito::select(DB::Raw("$funcion1(creditos.fecha, '$formato1') as periodo"))
                                                ->groupBy(DB::Raw("$funcion1(creditos.fecha, '$formato1')"))
                                                ->orderBy(DB::Raw("$funcion1(creditos.fecha, '$formato1')"), "DESC")
                                                ->first();

        $request = request();
        $filtroBanco = $request->input('b');
        $filtroCtacte = $request->input('c');
        $filtroPeriodo = $request->input('p');

        if(!empty($filtroPeriodo))
        {
                $fecha = $filtroPeriodo;

        }elseif(!empty($periodoUltimo))
        {
                $fecha = $periodoUltimo->periodo;
        }else{
                $fecha = date("Y-m-01", time());
        }

        $estado_credito_finalizado = [7];
        $empresa_id = Auth::user()->empresa_id;
        

        $cta_cte = (!empty($filtroCtacte)) ? $filtroCtacte : NULL;
        $bancoId = (!empty($filtroBanco)) ? $filtroBanco : NULL;



        $fecha_inicio = $fecha;
        $periodoActual = date("Y-m", strtotime($fecha_inicio));
        $periodoAnterior = date("Y-m", strtotime($fecha_inicio . "- 1 month")); 
        
        $recaudaDiario = [];

        $nomina = Cobro::find($cobro_id);
        $cartolas = Cartola::where("cartolas.empresa_id", "=", $empresa_id)->get();

        $bancos = Banco::whereExists(function($query){
                $query->from("cartolas")->whereColumn("cartolas.banco_id", "bancos.id");
            })
            ->orderBy("bancos.abreviado", "ASC")
            ->get();

        //OK
        $clasificacionMesActual = Credito::select(DB::Raw("creditos.clasificacion AS clasificacion"), DB::Raw("COUNT(creditos.id) AS cantidad"))
                                        ->leftJoin("cartolas", "cartolas.id", "=", "creditos.cartola_id")
                                        ->leftJoin("bancos", "bancos.id", "=", "cartolas.banco_id")
                                        ->where("creditos.empresa_id", "=", $empresa_id)
                                        ->where(DB::Raw("$funcion1(creditos.fecha, '$formato2')"), "=", $periodoActual)
                                        ->where("creditos.cargo_abono", "=", "A")
                                        ->when(!empty($cta_cte), fn ($query) => 
                                                $query->where("creditos.cta_cte", "=", $cta_cte)
                                        )
                                        ->when(!empty($bancoId), fn ($query) => 
                                                $query->where("bancos.id", "=", $bancoId)
                                        )
                                        ->groupBy("creditos.clasificacion")
                                        ->get();
        //OK
        $clasificacionMesAnterior = Credito::select(DB::Raw("creditos.clasificacion AS clasificacion"), DB::Raw("COUNT(creditos.id) AS cantidad"))
                                        ->leftJoin("cartolas", "cartolas.id", "=", "creditos.cartola_id")
                                        ->leftJoin("bancos", "bancos.id", "=", "cartolas.banco_id")
                                        ->where("creditos.empresa_id", "=", $empresa_id)
                                        ->where(DB::Raw("$funcion1(creditos.fecha, '$formato2')"), "=", $periodoAnterior)
                                        ->where("creditos.cargo_abono", "=", "A")
                                        ->when(!empty($cta_cte), fn ($query) => 
                                                $query->where("creditos.cta_cte", "=", $cta_cte)
                                        )
                                        ->when(!empty($bancoId), fn ($query) => 
                                                $query->where("bancos.id", "=", $bancoId)
                                        )
                                        ->groupBy("creditos.clasificacion")
                                        ->get();

        //OK
        $recaudacionDiaria = Credito::select(DB::Raw("creditos.fecha AS fecha"), DB::Raw("COUNT(creditos.id) AS cantidad"), DB::Raw("SUM(creditos.monto) AS total"))
                                        ->leftJoin("cartolas", "cartolas.id", "=", "creditos.cartola_id")
                                        ->leftJoin("bancos", "bancos.id", "=", "cartolas.banco_id")
                                        ->where("creditos.empresa_id", "=", $empresa_id)
                                        ->where("creditos.fecha", ">=", $fecha)
                                        ->where("creditos.cargo_abono", "=", "A")
                                        ->when(!empty($cta_cte), fn ($query) => 
                                                $query->where("creditos.cta_cte", "=", $cta_cte)
                                        )
                                        ->when(!empty($bancoId), fn ($query) => 
                                                $query->where("bancos.id", "=", $bancoId)
                                        )
                                        ->groupBy(["creditos.fecha"])
                                        ->get();
        
        foreach($recaudacionDiaria as $i => $recauDiaria )
        {
            $mes = date("n", strtotime($recauDiaria->fecha));
            $mesAnterior = ($i>0) ? $recaudaDiario['mes'][$i-1]*1 : $mes;
            $recaudaDiario['mes'][$i] = $mes;
            $recaudaDiario['fecha'][$i] = $recauDiaria->fecha;

            if( $mes == $mesAnterior){
                $recaudaDiario['total'][$i] = ($i>0) ? $recauDiaria->total + $recaudaDiario['total'][$i-1]*1 : $recauDiaria->total*1;
            }else{
                $recaudaDiario['total'][$i] = $recauDiaria->total*1;
            }

        }

        //OK
        $estadosRecaudacion = Credito::leftJoin("estados", "creditos.estado_id", "=", "estados.id")
                                        ->leftJoin("cartolas", "cartolas.id", "=", "creditos.cartola_id")
                                        ->leftJoin("bancos", "bancos.id", "=", "cartolas.banco_id")
                                        ->select(DB::Raw("creditos.fecha AS fecha"), DB::Raw("creditos.estado_id AS estado_id"), DB::Raw("estados.titulo AS estado"), DB::Raw("COUNT(creditos.id) AS cantidad"))
                                        ->where("creditos.empresa_id", "=", $empresa_id)
                                        ->where("creditos.fecha", ">=", $fecha)
                                        ->where("creditos.cargo_abono", "=", "A")
                                        ->when(!empty($cta_cte), fn ($query) => 
                                                $query->where("creditos.cta_cte", "=", $cta_cte)
                                        )
                                        ->when(!empty($bancoId), fn ($query) => 
                                                $query->where("bancos.id", "=", $bancoId)
                                        )
                                        ->groupBy(["creditos.estado_id", "creditos.fecha", "estados.titulo"])
                                        ->orderBy("creditos.fecha", "ASC")
                                        ->orderBy("creditos.estado_id", "ASC")
                                        ->get();

        $recaudacionCartera = Debito::select(DB::Raw("debitos.periodo AS periodo"), DB::Raw("SUM(debitos.total) AS total"), DB::Raw("SUM(debitos.abono) AS abono"))
                            ->where("debitos.cobro_id", "=", $cobro_id)
                            ->groupBy(["debitos.periodo"])
                            ->orderBy("debitos.periodo", "ASC")
                            ->get();

        $subnominaActual = Subnomina::select(
                                DB::Raw("SUM(subnominas.cantidad) as registros"),
                                DB::Raw("SUM(subnominas.asegurados) as titular_carga"),
                                DB::Raw("SUM(subnominas.polizas) as polizas"),
                                DB::Raw("SUM(subnominas.empresas) as titulares")
                                )
                        ->where("subnominas.cobro_id", "=", $cobro_id)
                        ->where(DB::Raw("$funcion1(subnominas.periodo, '$formato2')"), "=", $periodoActual)
                        ->first();

        $subnominaAnterior = Subnomina::select(
                                DB::Raw("SUM(subnominas.cantidad) as registros"),
                                DB::Raw("SUM(subnominas.asegurados) as titular_carga"),
                                DB::Raw("SUM(subnominas.polizas) as polizas"),
                                DB::Raw("SUM(subnominas.empresas) as titulares")
                            )
                    ->where("subnominas.cobro_id", "=", $cobro_id)
                    ->where(DB::Raw("$funcion1(subnominas.periodo, '$formato2')"), "=", $periodoAnterior)
                    ->first();

        //OK
        $creditosMesActual = Credito::select(DB::Raw("SUM(creditos.monto) AS total"), DB::Raw("COUNT(creditos.id) AS cantidad"))
                                        ->leftJoin("cartolas", "cartolas.id", "=", "creditos.cartola_id")
                                        ->leftJoin("bancos", "bancos.id", "=", "cartolas.banco_id")
                                        ->where("creditos.empresa_id", "=", $empresa_id)
                                        ->where(DB::Raw("$funcion1(creditos.fecha, '$formato2')"), "=", $periodoActual)
                                        ->where("creditos.cargo_abono", "=", "A")
                                        ->when(!empty($cta_cte), fn ($query) => 
                                                $query->where("creditos.cta_cte", "=", $cta_cte)
                                        )
                                        ->when(!empty($bancoId), fn ($query) => 
                                                $query->where("bancos.id", "=", $bancoId)
                                        )
                                        ->first();

        $creditosMesAnterior = Credito::leftJoin("cartolas", "cartolas.id", "=", "creditos.cartola_id")
                                        ->leftJoin("bancos", "bancos.id", "=", "cartolas.banco_id")
                                        ->select(DB::Raw("SUM(creditos.monto) AS total"), DB::Raw("COUNT(creditos.id) AS cantidad"))
                                        ->where("creditos.empresa_id", "=", $empresa_id)
                                        ->where(DB::Raw("$funcion1(creditos.fecha, '$formato2')"), "=", $periodoAnterior)
                                        ->where("creditos.cargo_abono", "=", "A")
                                        ->when(!empty($cta_cte), fn ($query) => 
                                                $query->where("creditos.cta_cte", "=", $cta_cte)
                                        )
                                        ->when(!empty($bancoId), fn ($query) => 
                                                $query->where("bancos.id", "=", $bancoId)
                                        )
                                        ->first();   

        $creditosFinalizadoMesActual = Credito::leftJoin("cartolas", "cartolas.id", "=", "creditos.cartola_id")
                                        ->leftJoin("bancos", "bancos.id", "=", "cartolas.banco_id")
                                        ->select(DB::Raw("SUM(creditos.monto) AS total"), DB::Raw("COUNT(creditos.id) AS cantidad"))
                                        ->where("creditos.empresa_id", "=", $empresa_id)
                                        ->where(DB::Raw("$funcion1(creditos.fecha, '$formato2')"), "=", $periodoActual)
                                        ->where("creditos.cargo_abono", "=", "A")
                                        ->whereIn("creditos.estado_id", $estado_credito_finalizado)
                                        ->when(!empty($cta_cte), fn ($query) => 
                                                $query->where("creditos.cta_cte", "=", $cta_cte)
                                        )
                                        ->when(!empty($bancoId), fn ($query) => 
                                                $query->where("bancos.id", "=", $bancoId)
                                        )
                                        ->first();

        $creditosFinalizadoMesAnterior = Credito::leftJoin("cartolas", "cartolas.id", "=", "creditos.cartola_id")
                                        ->leftJoin("bancos", "bancos.id", "=", "cartolas.banco_id")        
                                        ->select(DB::Raw("SUM(creditos.monto) AS total"), DB::Raw("COUNT(creditos.id) AS cantidad"))
                                        ->where("creditos.empresa_id", "=", $empresa_id)
                                        ->where(DB::Raw("$funcion1(creditos.fecha, '$formato2')"), "=", $periodoAnterior)
                                        ->where("creditos.estado_id", $estado_credito_finalizado)
                                        ->when(!empty($cta_cte), fn ($query) => 
                                                $query->where("creditos.cta_cte", "=", $cta_cte)
                                        )
                                        ->when(!empty($bancoId), fn ($query) => 
                                                $query->where("bancos.id", "=", $bancoId)
                                        )
                                        ->first();

        $creditosPorBancoMesActual = Credito::select(DB::Raw("bancos.abreviado AS banco"), DB::Raw("COUNT(creditos.id) AS cantidad"))
                                        ->leftJoin("cartolas", "cartolas.id", "=", "creditos.cartola_id")
                                        ->leftJoin("bancos", "bancos.id", "=", "cartolas.banco_id")
                                        ->where("creditos.empresa_id", "=", $empresa_id)
                                        ->where(DB::Raw("$funcion1(creditos.fecha, '$formato2')"), "=", $periodoActual)
                                        ->where("creditos.cargo_abono", "=", "A")
                                        ->groupBy("bancos.abreviado")
                                        ->get();
        
        $rendicionesTotalesMesActual = Rendicion::select(
                                                DB::Raw("SUM(rendiciones.monto) AS total"), 
                                                DB::Raw("COUNT(rendiciones.id) AS cantidad")
                                        )
                                        ->where(DB::Raw("$funcion1(rendiciones.fecha_rendicion, '$formato2')"), "=", $periodoActual)
                                        ->first();

        $rendicionesPendientesMesActual = Rendicion::select(
                                                DB::Raw("SUM(rendiciones.monto) AS total"), 
                                                DB::Raw("COUNT(rendiciones.id) AS cantidad")
                                        )
                                        ->where(DB::Raw("$funcion1(rendiciones.fecha_rendicion, '$formato2')"), "=", $periodoActual)
                                        ->whereIn("rendiciones.estado_id", [4])
                                        ->first();

        if( $rendicionesTotalesMesActual->cantidad == 0 && $rendicionesPendientesMesActual->cantidad == 0)
        {

                $rendicionesTotalesMesActualMatriz = [
                        'total' => $rendicionesTotalesMesActual->total,
                        'cantidad' => $rendicionesTotalesMesActual->cantidad,
                        'totalPend' => $rendicionesPendientesMesActual->total,
                        'cantidadPend' => $rendicionesPendientesMesActual->cantidad,
                        'cantidadProcesado' => ($rendicionesTotalesMesActual->cantidad-$rendicionesPendientesMesActual->cantidad),
                        'porcentaje' => 0, 
                ];
                
        }else{

                $rendicionesTotalesMesActualMatriz = [
                                                        'total' => $rendicionesTotalesMesActual->total,
                                                        'cantidad' => $rendicionesTotalesMesActual->cantidad,
                                                        'totalPend' => $rendicionesPendientesMesActual->total,
                                                        'cantidadPend' => $rendicionesPendientesMesActual->cantidad,
                                                        'cantidadProcesado' => ($rendicionesTotalesMesActual->cantidad-$rendicionesPendientesMesActual->cantidad),
                                                        'porcentaje' => round((((($rendicionesTotalesMesActual->cantidad-$rendicionesPendientesMesActual->cantidad)/$rendicionesTotalesMesActual->cantidad))*100), 2), 
                                                ];
        }

        $rendicionesEstadosMesActual = Rendicion::select(
                                                "estados.titulo AS estado", 
                                                DB::Raw("SUM(rendiciones.monto) AS total"), 
                                                DB::Raw("COUNT(rendiciones.id) AS cantidad")
                                        )
                                        ->leftJoin("estados", "estados.id", "=", "rendiciones.estado_id")
                                        ->where(DB::Raw("$funcion1(rendiciones.fecha_rendicion, '$formato2')"), "=", $periodoActual)
                                        ->orderBy("estados.titulo", "ASC")
                                        ->groupBy("estados.titulo")
                                        ->get();  

        $rendicionesDiarias = Rendicion::select(DB::Raw("rendiciones.fecha_rendicion AS fecha"), DB::Raw("COUNT(rendiciones.id) AS cantidad"))
                                        ->where(DB::Raw("$funcion1(rendiciones.fecha_rendicion, '$formato2')"), "=", $periodoActual)
                                        ->orderBy("rendiciones.fecha_rendicion", "ASC")
                                        ->groupBy("rendiciones.fecha_rendicion")
                                        ->get();  
        
        $rendicionesDiariasEstados = Rendicion::select(
                                        DB::Raw("rendiciones.fecha_rendicion AS fecha"), 
                                        DB::Raw("rendiciones.estado_id AS estado_id"),
                                        DB::Raw("estados.titulo AS estado"), 
                                        DB::Raw("COUNT(rendiciones.id) AS cantidad")
                                        )
                                        ->leftJoin("estados", "estados.id", "=", "rendiciones.estado_id")
                                        ->where(DB::Raw("$funcion1(rendiciones.fecha_rendicion, '$formato2')"), "=", $periodoActual)
                                        ->orderBy("rendiciones.fecha_rendicion", "ASC")
                                        ->groupBy(["rendiciones.fecha_rendicion", "rendiciones.estado_id", "estados.titulo"])
                                        ->get();  

        $rendicionesDiariasTotales = Rendicion::select(DB::Raw("rendiciones.fecha_rendicion AS periodo"), DB::Raw("SUM(rendiciones.monto) AS total"))
                                        ->where(DB::Raw("$funcion1(rendiciones.fecha_rendicion, '$formato2')"), "=", $periodoActual)
                                        ->groupBy(["rendiciones.fecha_rendicion"])
                                        ->orderBy("rendiciones.fecha_rendicion", "ASC")
                                        ->get();

        $cantFinal = Credito::where(DB::Raw("$funcion1(creditos.fecha, '$formato2')"), "=", $periodoActual)->whereIn("creditos.estado_id", [7, 11])->count();
        $cantTotal = Credito::where(DB::Raw("$funcion1(creditos.fecha, '$formato2')"), "=", $periodoActual)->count();
        $kpiConciliacion = ($cantFinal == 0) ? 0:  round(($cantFinal / $cantTotal) * 100, 2);

        return view('web.dashboard.recaudacion')
                        ->with('rendicionesTotalesMesActualMatriz', $rendicionesTotalesMesActualMatriz)
                        ->with('rendicionesEstadosMesActual', $rendicionesEstadosMesActual)
                        ->with('bancos', $bancos)
                        ->with('bancoId', $bancoId)
                        ->with('cartolas', $cartolas)
                        ->with('recaudacionDiaria', $recaudacionDiaria)
                        ->with('clasificacionMesActual', $clasificacionMesActual)
                        ->with('clasificacionMesAnterior', $clasificacionMesAnterior)
                        ->with('estadosRecaudacion', $estadosRecaudacion)
                        ->with('recaudacionCartera', $recaudacionCartera)
                        ->with('cobro_id', $cobro_id)
                        ->with('cta_cte', $cta_cte)
                        ->with('fecha', $fecha)
                        ->with('periodoActual', $periodoActual)
                        ->with('periodoAnterior', $periodoAnterior)
                        ->with('nomina', $nomina)
                        ->with('subnominaActual', $subnominaActual)
                        ->with('subnominaAnterior', $subnominaAnterior)
                        ->with('creditosMesActual', $creditosMesActual)
                        ->with('creditosMesAnterior', $creditosMesAnterior)
                        ->with('creditosFinalizadoMesActual', $creditosFinalizadoMesActual)
                        ->with('creditosFinalizadoMesAnterior', $creditosFinalizadoMesAnterior)
                        ->with('creditosPorBancoMesActual', $creditosPorBancoMesActual)
                        ->with('recaudaDiario', $recaudaDiario)
                        ->with('rendicionesDiarias', $rendicionesDiarias)
                        ->with('rendicionesDiariasEstados', $rendicionesDiariasEstados)
                        ->with('rendicionesDiariasTotales', $rendicionesDiariasTotales)
                        ->with('kpiConciliacion', $kpiConciliacion);
    }

    public function graficoConciliacion(int $cobro_id)
    {
        $periodo = request()->input("periodo");
        $periodos = Subnomina::where("cobro_id", "=", $cobro_id)->get();
        $nomina = Cobro::find($cobro_id);

        if(!empty($periodo))
        {
                $fecha = $periodo;
        }elseif(!empty($periodos) && ($periodos->count() > 0))
        {
                $fecha = $periodos[0]->periodo;
        }else{
                $fecha = date("Y-m-d");                
        }
        
        $periodoActual = date("Y-m-d", strtotime($fecha));
        $periodoAnterior = date("Y-m-d", strtotime($fecha . "- 1 month")); 

        return view('web.dashboard.conciliacion', compact('cobro_id', 'periodos', 'fecha', 'periodoActual', 'periodoAnterior', 'nomina'));

    }

    public function requerimientos(int $idBandeja)
    {

        if(env('DB_CONNECTION') === 'mysql')
        {
            $funcion1 = "DATE_FORMAT";
            $funcion2 = "IFNULL";
            $funcion3 = "NOW()";
            $formato1 = "%Y-%m-01";
            $campo1 = "emails.fecha";
        }elseif(env('DB_CONNECTION') === 'pgsql')
        {
            $funcion1 = "TO_CHAR";
            $funcion2 = "COALESCE";
            $funcion3 = "NOW()::date";
            $formato1 = "YYYY-MM-01";
            $campo1 = "emails.fecha::date";
        }else{
            $funcion1 = "TO_CHAR";
            $funcion2 = "COALESCE";
            $funcion3 = "NOW()::date";
            $formato1 = "YYYY-MM-01";
            $campo1 = "emails.fecha::date";
        }

        $StringFiltroMes = "$funcion1(emails.fecha, '$formato1')";
        $StringSelectFecha = "$funcion1(emails.fecha, '$formato1')";
        $StringSelectUser = "CONCAT(CONCAT(UPPER(LEFT(users.name, 1)), LOWER(SUBSTRING(users.name, 2))),' ',CONCAT(UPPER(LEFT(users.lastname, 1)), LOWER(SUBSTRING(users.lastname, 2))))";

        $request = request();
        $ac = $request->input('ac');
        $ib = $request->input('ib');
        $periodoActual = (empty($ac)) ? date("Y-m-01") : $ac;
        $periodoAnterior = date("Y-m-01", strtotime($periodoActual . "- 1 month"));
        $idBandeja = (empty($ib)) ? $idBandeja : $ib;

        $periodos = Email::select(DB::Raw("DISTINCT $funcion1(fecha, '$formato1') as periodo"))
                                ->groupBy(DB::Raw("$funcion1(fecha, '$formato1')"))
                                ->orderBy(DB::Raw("$funcion1(fecha, '$formato1')"), "DESC")
                                ->get();

        $bandeja = EmailBandeja::find($idBandeja);
        $bandejas = EmailBandeja::where("visible", "=", 1)->where("estado_id", "=", 1)->get();

        $totalRecibidoMesActual = Email::where("email_bandeja_id", "=", $idBandeja)->where(DB::Raw($StringFiltroMes), "=", $periodoActual)
                                                    ->whereIn("emails.estado_id", [4, 19, 20, 21])->count();

        $totalRespondidoMesActual = Email::where("email_bandeja_id", "=", $idBandeja)->where(DB::Raw($StringFiltroMes), "=", $periodoActual)
                                                    ->whereIn("estado_id", [20, 21])->count();

        $totalPendienteMesActual = Email::where("email_bandeja_id", "=", $idBandeja)->where(DB::Raw($StringFiltroMes), "=", $periodoActual)
                                                    ->whereIn("estado_id", [4, 19])->count();


        $totalRecibidoMesAnterior = Email::where("email_bandeja_id", "=", $idBandeja)->where(DB::Raw($StringFiltroMes), "=", $periodoAnterior)
                                                    ->whereIn("emails.estado_id", [4, 19, 20, 21])->count();

        $totalRespondidoMesAnterior = Email::where("email_bandeja_id", "=", $idBandeja)->where(DB::Raw($StringFiltroMes), "=", $periodoAnterior)
                                                    ->whereIn("estado_id", [20, 21])->count();

        $totalPendienteMesAnterior = Email::where("email_bandeja_id", "=", $idBandeja)->where(DB::Raw($StringFiltroMes), "=", $periodoAnterior)
                                                    ->whereIn("estado_id", [4, 19])->count();

        if($totalRecibidoMesActual > 0)
        {
            $porcentajeRespondidoMesActual = round(($totalRespondidoMesActual / $totalRecibidoMesActual)*100, 0);
        }else{
            $porcentajeRespondidoMesActual = 0;
        }

        $tiempoRespuestaMesActual = Email::leftJoin("users", "users.id", "=", "emails.user_id")
                                            ->select(DB::Raw("AVG(
                                                                CASE
                                                                WHEN $funcion2(emails.sla, -99) < -10 THEN ($funcion3 - $campo1)
                                                                ELSE emails.sla
                                                                END
                                                        ) AS promedio")
                                                         )
                                            ->where("emails.email_bandeja_id", "=", $idBandeja)
                                            ->where(DB::Raw($StringFiltroMes), "=", $periodoActual)
                                            ->first();
        
        $emailRecibidoUsuarios = Email::leftJoin("users", "users.id", "=", "emails.user_id")
                                            ->select(DB::Raw("$StringSelectUser AS usuario"), DB::Raw("COUNT(emails.id) AS cantidad"))
                                            ->where("emails.email_bandeja_id", "=", $idBandeja)
                                            ->where(DB::Raw($StringFiltroMes), "=", $periodoActual)
                                            ->groupBy(DB::Raw($StringSelectUser))
                                            ->get();

        $emailPendienteUsuarios = Email::leftJoin("users", "users.id", "=", "emails.user_id")
                                            ->select(DB::Raw("$StringSelectUser AS usuario"), DB::Raw("COUNT(emails.id) AS cantidad"))
                                            ->where("emails.email_bandeja_id", "=", $idBandeja)
                                            ->where(DB::Raw($StringFiltroMes), "=", $periodoActual)
                                            ->whereIn("emails.estado_id", [4, 19])
                                            ->groupBy(DB::Raw($StringSelectUser))
                                            ->get();


        $emailCumplimientoSla = Email::select(DB::Raw("CONCAT(UPPER(LEFT(emails.sla_estado, 1)), LOWER(SUBSTRING(emails.sla_estado, 2))) AS usuario"), DB::Raw("COUNT(emails.id) AS cantidad"))
                                            ->where("emails.email_bandeja_id", "=", $idBandeja)
                                            ->where(DB::Raw($StringFiltroMes), "=", $periodoActual)
                                            ->whereIn("emails.estado_id", [20, 21])
                                            ->groupBy(DB::Raw("emails.sla_estado"))
                                            ->get();

        $emailEstados = Email::leftJoin("estados", "estados.id", "=", "emails.estado_id")
                                            ->select(DB::Raw("CONCAT(UPPER(LEFT(estados.titulo, 1)), LOWER(SUBSTRING(estados.titulo, 2))) AS usuario"), DB::Raw("COUNT(emails.id) AS cantidad"))
                                            ->where("emails.email_bandeja_id", "=", $idBandeja)
                                            ->where(DB::Raw($StringFiltroMes), "=", $periodoActual)
                                            //->whereIn("emails.estado_id", [4, 19])
                                            ->groupBy(DB::Raw("estados.titulo"))
                                            ->get();


        $emailPorDias = Email::leftJoin("users", "users.id", "=", "emails.user_id")
                                            ->select(DB::Raw("$StringSelectFecha AS fecha"), DB::Raw("COUNT(emails.id) AS cantidad"))
                                            ->where("emails.email_bandeja_id", "=", $idBandeja)
                                            ->where(DB::Raw($StringFiltroMes), "=", $periodoActual)
                                            ->whereIn("emails.estado_id", [4, 19, 20, 21])
                                            ->groupBy(DB::Raw($StringSelectFecha))
                                            ->get();

        $emailSubcategorias = Email::leftJoin("requerimiento_subcategorias", "requerimiento_subcategorias.id", "=", "emails.requerimiento_subcategoria_id")
                                            ->select(DB::Raw("requerimiento_subcategorias.titulo AS subcategoria"), DB::Raw("COUNT(emails.id) AS cantidad"))
                                            ->where("emails.email_bandeja_id", "=", $idBandeja)
                                            ->where(DB::Raw($StringFiltroMes), "=", $periodoActual)
                                            ->whereIn("emails.estado_id", [4, 19, 20, 21])
                                            ->groupBy(DB::Raw("requerimiento_subcategorias.titulo"))
                                            ->get();

        return view('web.dashboard.requerimiento')
                ->with('idBandeja', $idBandeja)
                ->with('totalRecibidoMesActual', $totalRecibidoMesActual)
                ->with('totalRespondidoMesActual', $totalRespondidoMesActual)
                ->with('totalPendienteMesActual', $totalPendienteMesActual)
                ->with('totalRecibidoMesAnterior', $totalRecibidoMesAnterior)
                ->with('totalRespondidoMesAnterior', $totalRespondidoMesAnterior)
                ->with('totalPendienteMesAnterior', $totalPendienteMesAnterior)
                ->with('tiempoRespuestaMesActual', $tiempoRespuestaMesActual)
                ->with('porcentajeRespondidoMesActual', $porcentajeRespondidoMesActual)
                ->with('emailRecibidoUsuarios', $emailRecibidoUsuarios)
                ->with('emailPendienteUsuarios', $emailPendienteUsuarios)
                ->with('emailPorDias', $emailPorDias)
                ->with('emailSubcategorias', $emailSubcategorias)
                ->with('periodoActual', $periodoActual)
                ->with('emailCumplimientoSla', $emailCumplimientoSla)
                ->with('emailEstados', $emailEstados)
                ->with('bandeja', $bandeja)
                ->with('bandejas', $bandejas)
                ->with('periodos', $periodos);
    }
    
    public function sponsor(int $cobro_id)
    {

        $graficos = Grafico::where('columnable_id', '=', $cobro_id)
                                ->where('columnable_type', '=', 'App\Models\Cobro')
                                ->where('estado_id', '=', 1)
                                ->get();
        
        $fecha = request()->input('fecha');
        $periodo = request()->input('periodo');

        $periodos = Subnomina::select(DB::Raw("subnominas.periodo"))
                                ->where("subnominas.cobro_id", "=", $cobro_id)
                                ->groupBy(DB::Raw("subnominas.periodo"))
                                ->orderBy(DB::Raw("subnominas.periodo"), "DESC")
                                ->get();

        if( !empty($periodo) )
        {
        
             $fecha_inicio = $periodo;
             $periodo = $periodo;
        
        }elseif(!empty($periodos) && $periodos->count() > 0){

                $fecha_inicio = $periodos[0]->periodo;
                $periodo = $periodos[0]->periodo;

        }else{
                
                $fecha_inicio = ($fecha == 0) ? date("Y-m-d", strtotime(date("Y-m-d") . "- 30 day")) : $fecha;
                $periodo = date("Y-m-d");
        }

        $corredor = (!empty($corredor)) ? str_replace("-", " ", $corredor) : NULL;
        $periodoActual = $periodo;
        $periodoAnterior = date("Y-m-d", strtotime($periodo . "- 1 month")); 

        $nomina = Cobro::find($cobro_id);


        $subnominaActual = Subnomina::select(
                                DB::Raw("SUM(subnominas.cantidad) as registros"),
                                DB::Raw("SUM(subnominas.asegurados) as titular_carga"),
                                DB::Raw("SUM(subnominas.polizas) as polizas"),
                                DB::Raw("SUM(subnominas.empresas) as titulares")
                                )
                        ->where("subnominas.cobro_id", "=", $cobro_id)
                        ->where("subnominas.periodo", "=", $periodoActual)
                        ->first();

        $subnominaAnterior = Subnomina::select(
                                DB::Raw("SUM(subnominas.cantidad) as registros"),
                                DB::Raw("SUM(subnominas.asegurados) as titular_carga"),
                                DB::Raw("SUM(subnominas.polizas) as polizas"),
                                DB::Raw("SUM(subnominas.empresas) as titulares")
                            )
                    ->where("subnominas.cobro_id", "=", $cobro_id)
                    ->where("subnominas.periodo", "=", $periodoAnterior)
                    ->first();                        

        return view('web.dashboard.sponsor')
                            ->with('graficos', $graficos)
                            ->with('periodos', $periodos)
                            ->with('periodoAct', $periodo)
                            ->with('cobro_id', $cobro_id)
                            ->with('fecha', $fecha_inicio)
                            ->with('corredor', $corredor)
                            ->with('periodoActual', $periodoActual)
                            ->with('periodoAnterior', $periodoAnterior)
                            ->with('nomina', $nomina)
                            ->with('subnominaActual', $subnominaActual)
                            ->with('subnominaAnterior', $subnominaAnterior);
    }

    public function suscripcion(int $cobro_id)
    {
        $periodo = request()->input("periodo");
        $periodos = Subnomina::where("cobro_id", "=", $cobro_id)->get();
        $nomina = Cobro::find($cobro_id);

        if(!empty($periodo))
        {
                $fecha = $periodo;
        }elseif(!empty($periodos) && ($periodos->count() > 0))
        {
                $fecha = $periodos[0]->periodo;
        }else{
                $fecha = date("Y-m-d");                
        }
        $periodoActual = date("Y-m", strtotime($fecha));
        $periodoAnterior = date("Y-m", strtotime($fecha . "- 1 month")); 

        return view('web.dashboard.suscripcion', compact('cobro_id', 'periodos', 'fecha', 'periodoActual', 'periodoAnterior', 'nomina'));
    } 

    public function auditorias(int $auditoriaId)
    {

        if(env('DB_CONNECTION') === 'mysql')
        {
            $funcion1 = "DATE_FORMAT";
            $formato1 = "%Y-%m-01";
        }elseif(env('DB_CONNECTION') === 'pgsql')
        {
            $funcion1 = "TO_CHAR";
            $formato1 = "YYYY-MM-01";
        }else{
            $funcion1 = "TO_CHAR";
            $formato1 = "YYYY-MM-01";
        }

        $auditoria = Auditoria::find($auditoriaId);
        $cobro_id = $auditoria->cobro_id;

        $auditoriasConceptos = AuditoriasConcepto::where("auditoria_id", "=", $auditoriaId)->get();

        $periodos = AuditoriasDetalle::select(DB::Raw("$funcion1(auditorias_detalles.created_at, '$formato1') as periodo"))
                        ->where("auditoria_id", "=", $auditoriaId)
                        ->groupBy(DB::Raw("$funcion1(auditorias_detalles.created_at, '$formato1')"))
                        ->orderBy(DB::Raw("$funcion1(auditorias_detalles.created_at, '$formato1')"), "DESC")
                        ->get();
                        
        $periodo = request()->input("periodo");
        $nomina = Cobro::find($cobro_id);


        if(!empty($periodo))
        {
                $fecha = $periodo;
        }elseif(!empty($periodos) && ($periodos->count() > 0))
        {
                $fecha = $periodos[0]->periodo;
        }else{
                $fecha = date("Y-m-d");                
        }
        $periodoActual = date("Y-m-01", strtotime($fecha));
        $periodoAnterior = date("Y-m-01", strtotime($fecha . "- 1 month")); 

        return view('web.dashboard.auditorias', compact('auditoriaId', 'cobro_id', 'periodos', 'fecha', 'periodoActual', 'periodoAnterior', 'nomina', 'auditoriasConceptos'));
    }

    public function dashboardGeneralSponsor()
    {

        $periodo = request()->input("periodo");
        $diaTope = 20;
        $diaCurso = date("d");

        $periodoInicio = (empty($periodo)) ? date("Y-m-01") : $periodo."-01";
        $ultimoDiaMes = date('t', strtotime($periodoInicio));
        $periodoFinal = ((int)$diaCurso <= $diaTope) ? date("Y-m-$diaCurso", strtotime($periodoInicio)) : date("Y-m-$diaCurso", strtotime($ultimoDiaMes));

        $periodoInicioAnterior = date("Y-m-d", strtotime($periodoInicio . ' -1 month'));;
        $ultimoDiaMesAnterior = date('t', strtotime($periodoInicioAnterior));
        $periodoFinalAnterior = ((int)$diaCurso <= $diaTope) ? date("Y-m-$diaCurso", strtotime($periodoInicioAnterior)) : date("Y-m-t", strtotime($periodoInicioAnterior));

        $yyyymm = date("Y-m", strtotime($periodoInicio));

        $nominas = Cobro::where("categoria", "=", "sponsor")->get();
        $nominasCantidad = $nominas->count();
 
        if(env('DB_CONNECTION') === 'mysql')
        {
            $funcion1 = "DATE_FORMAT";
            $formato1 = "%d-%m-%Y";
        }elseif(env('DB_CONNECTION') === 'pgsql')
        {
            $funcion1 = "TO_CHAR";
            $formato1 = "DD-MM-YYYY";            
        }else{
            $funcion1 = "TO_CHAR";
            $formato1 = "DD-MM-YYYY";
        }

        $periodos = Subnomina::select(
                            DB::Raw("$funcion1(subnominas.created_at, '$formato1') as periodo"),
                            DB::Raw("COUNT(subnominas.id) as cantidad"),
                    )
                    ->groupBy(DB::Raw("$funcion1(subnominas.created_at, '$formato1')"))
                    ->orderBy(DB::Raw("$funcion1(subnominas.created_at, '$formato1')"), "DESC")
                    ->get();

        /* INICIO MES ACTUAL */
                $subnominas = Subnomina::with(['estado'])->whereBetween("subnominas.created_at", [$periodoInicio . " 00:00:00", $periodoFinal . " 23:59:59"])->orderBy("subnominas.periodo", "DESC")->get();
                $subnominasCantidad = $subnominas->count();
        
                $nominasEstados = [];
                $matrizEstados = [];
                $matrizResmen = [];
                $idsSubnominas = [];
                $cantidad = 0;
                $total = 0;
                $asegurados = 0;
                $polizas = 0;
                $empresas = 0;

                foreach($subnominas as $subnomina)
                {
                        $idsSubnominas[] = $subnomina->id;
                        $cantidad += $subnomina->cantidad;
                        $total += $subnomina->total;
                        $asegurados += $subnomina->asegurados;
                        $polizas += $subnomina->polizas;
                        $empresas += $subnomina->empresas;
                        $nominasEstados[$subnomina->cobro_id]['titulo'] = $subnomina->estado->titulo;
                        $nominasEstados[$subnomina->cobro_id]['fecha'] = $subnomina->created_at;                        
                }

                $subnominasEstados = Subnomina::select(
                                "subnominas.periodo as valor",
                                DB::Raw("COUNT(subnominas.id) as cantidad"),
                        )
                        ->whereBetween("subnominas.created_at", [$periodoInicio . " 00:00:00", $periodoFinal . " 23:59:59"])->groupBy("subnominas.periodo")
                        ->get();
                $sumaEstados = 0;
                foreach($subnominasEstados as $subnominaEstado)
                {
                        $tit = $subnominaEstado->valor;
                        $can = $subnominaEstado->cantidad;
                        $matrizEstados[$tit] = $can;
                        $sumaEstados += $can;
                }

                
                $matrizResmen['cantidad'] = $cantidad;
                $matrizResmen['total'] = $total;
                $matrizResmen['asegurados'] = $asegurados;
                $matrizResmen['polizas'] = $polizas;
                $matrizResmen['empresas'] = $empresas;
        /* FIN MES ACTUAL */

        /* INICIO MES ANTERIOR */
                $subnominasAnterior = Subnomina::whereBetween("subnominas.created_at", [$periodoInicioAnterior . " 00:00:00", $periodoFinalAnterior . " 23:59:59"])->orderBy("subnominas.periodo", "DESC")->get();
                $subnominasCantidadAnterior = $subnominasAnterior->count();

                $matrizResmenAnterior = [];
                $idsSubnominas = [];
                $cantidadAnterior = 0;
                $totalAnterior = 0;
                $aseguradosAnterior = 0;
                $polizasAnterior = 0;
                $empresasAnterior = 0;

                foreach($subnominasAnterior as $subnominaAnterior)
                {
                        $idsSubnominas[] = $subnominaAnterior->id;
                        $cantidadAnterior += $subnominaAnterior->cantidad;
                        $totalAnterior += $subnominaAnterior->total;
                        $aseguradosAnterior += $subnominaAnterior->asegurados;
                        $polizasAnterior += $subnominaAnterior->polizas;
                        $empresasAnterior += $subnominaAnterior->empresas;
                }

                $matrizResmenAnterior['cantidad'] = $cantidadAnterior;
                $matrizResmenAnterior['total'] = $totalAnterior;
                $matrizResmenAnterior['asegurados'] = $aseguradosAnterior;
                $matrizResmenAnterior['polizas'] = $polizasAnterior;
                $matrizResmenAnterior['empresas'] = $empresasAnterior;     
        /* FIN MES ANTERIOR */
        
        $porcentajeAvance = ($nominasCantidad > 0) ? round((($subnominasCantidad / $nominasCantidad)*100), 2) : 0;

        return view('web.dashboard.general-sponsor', compact('matrizResmen', 'matrizResmenAnterior', 'periodoInicio', 'periodoFinal', 'periodoInicioAnterior', 
                                                                'periodoFinalAnterior', 'matrizEstados', 'porcentajeAvance', 'nominasCantidad', 'periodos', 'yyyymm',
                                                                'nominas', 'nominasEstados', 'subnominas'));

    }
    
    public function dashboardCobranzaRecaudacion()
    {

        if(env('DB_CONNECTION') === 'mysql')
        {
            $funcion1 = "DATE_FORMAT";
            $formato1 = "%d-%m-%Y";
            $formato2 = "%H:%i";
        }elseif(env('DB_CONNECTION') === 'pgsql')
        {
            $funcion1 = "TO_CHAR";
            $formato1 = "DD-MM-YYYY";
            $formato2 = "HH24:MI";            
        }else{
            $funcion1 = "TO_CHAR";
            $formato1 = "DD-MM-YYYY";
            $formato2 = "HH24:MI";
        }

        $cobroId = request()->input("nominaId");
        $periodo = request()->input("periodo");
        $periodo = (empty($periodo)) ? NULL : str_replace("=", "", $periodo);

        $nomina = Cobro::find($cobroId);        
        $existePeriodo = Subnomina::where("subnominas.cobro_id", "=", $cobroId)->where("subnominas.periodo", "=", $periodo)->count();
        $periodos = Subnomina::select("subnominas.periodo")->where("subnominas.cobro_id", "=", $cobroId)
                                ->distinct("subnominas.periodo")
                                ->orderBy("periodo", "desc")
                                ->get();

        if(empty($periodo) && $periodos->count() == 0)
        {
            $periodo = date('Y-m-01');                
        }elseif(empty($periodo) && $periodos->count() > 0){
            $periodo = $periodos[0]->periodo;
        }

        $periodoAnterior = date('Y-m-d', strtotime( $periodo."-1 month"));
        $subnominaUltima = Subnomina::where("subnominas.cobro_id", "=", $cobroId)
                                        ->where("subnominas.periodo", "=", $periodo)
                                        ->orderBy("periodo", "desc")->first();

        $empresa_id = (empty($subnominaUltima->empresa_id)) ? NULL : $subnominaUltima->empresa_id;

        $subnominaAnterior = Subnomina::where("subnominas.periodo", "=", $periodoAnterior)
                                        ->where("subnominas.cobro_id", "=", $cobroId)
                                        ->first();

        $totalEnvioCorreoLeido = EnvioEmail::leftJoin("grupos", "grupos.titulo", "envio_emails.evento_2")
                                ->select(
                                    DB::Raw("COUNT(envio_emails.id) as cantidad")
                                )
                                ->where("envio_emails.periodo", "=", $periodo)
                                ->whereNot("envio_emails.evento_2", "no leído")
                                ->where("envio_emails.cobro_id", "=", $cobroId)
                                ->where("grupos.grupo", "=", "accion_respuesta")
                                ->first();

        $totalEnvioCorreoAnteriorLeido = EnvioEmail::leftJoin("grupos", "grupos.titulo", "envio_emails.evento_2")
                            ->select(
                                DB::Raw("COUNT(envio_emails.id) as cantidad")
                            )
                            ->where("envio_emails.periodo", $periodoAnterior)
                            ->where("envio_emails.cobro_id", "=", $cobroId)
                            ->whereNot("envio_emails.evento_2", "no leído")
                            ->where("grupos.grupo", "=", "accion_respuesta")
                            ->first(); 


        $totalEnvioCorreo = EnvioEmail::leftJoin("grupos", "grupos.titulo", "envio_emails.evento")
                            ->select(
                                DB::Raw("COUNT(envio_emails.id) as cantidad")
                            )
                            ->where("grupos.grupo", "=", "final_respuesta")
                            ->where("envio_emails.cobro_id", "=", $cobroId)
                            ->where("envio_emails.periodo", "=", $periodo)
                            ->first();

        $totalEnvioCorreoAnterior = EnvioEmail::leftJoin("grupos", "grupos.titulo", "envio_emails.evento")
                            ->select(
                                DB::Raw("COUNT(envio_emails.id) as cantidad")
                            )
                            ->where("grupos.grupo", "=", "final_respuesta")
                            ->where("envio_emails.periodo", "=", $periodoAnterior)
                            ->where("envio_emails.cobro_id", "=", $cobroId)
                            ->first();    

        $envioEmailSeguimientos = EnvioEmailSeguimiento::select(
                                                    "email",
                                                    "evento",
                                                    DB::Raw("$funcion1(fecha,'$formato1') as fecha"),
                                                    DB::Raw("$funcion1(fecha,'$formato2') as hora"),
                                                )->orderBy("id", "desc")->limit(5)->get();

        $seguimientos = EnvioEmail::leftJoin("grupos", "grupos.titulo", "envio_emails.evento")
                                        ->select(
                                            DB::Raw("CONCAT(UPPER(LEFT(envio_emails.evento, 1)), LOWER(SUBSTRING(envio_emails.evento, 2))) as evento"),
                                            DB::Raw("COUNT(envio_emails.id) as cantidad"),
                                            DB::Raw("SUM(1) as total"),
                                        )
                                        ->where("grupos.grupo", "final_respuesta")
                                        ->where("envio_emails.periodo", "=", $periodo)
                                        ->where("envio_emails.cobro_id", "=", $cobroId)
                                        ->groupBy("envio_emails.evento")
                                        ->get();
        
        $seguimientosEntregas = EnvioEmail::select(
                                            DB::Raw("envio_emails.evento AS campo"),
                                            DB::Raw("COUNT(envio_emails.id) as cantidad")
                                        )
                                        ->where("envio_emails.periodo", "=", $periodo)
                                        ->where("envio_emails.cobro_id", "=", $cobroId)
                                        ->groupBy("envio_emails.evento")
                                        ->get();
       
        $seguimientosLecturas = EnvioEmail::select(
                                        DB::Raw("envio_emails.evento_2 AS campo"),
                                        DB::Raw("COUNT(envio_emails.id) as cantidad")
                                    )
                                    ->where("envio_emails.periodo", "=", $periodo)
                                    ->where("envio_emails.cobro_id", "=", $cobroId)
                                    ->groupBy("envio_emails.evento_2")
                                    ->get();

        $corredor = 0;

        return view('web.dashboard.cobranza-recaudacion', compact('corredor', 'periodoAnterior', 'seguimientosEntregas', 'seguimientosLecturas', 'cobroId', 'totalEnvioCorreo', 'totalEnvioCorreoAnterior',
        'subnominaAnterior', 'subnominaUltima', 'envioEmailSeguimientos', 'empresa_id', 'totalEnvioCorreoLeido', 'totalEnvioCorreoAnteriorLeido', 'seguimientos', 'nomina', 'periodo', 'periodos'));

    }
    
    public function cartolasBancarias()
    {

        $cobro_id = 1;

        if(env('DB_CONNECTION') === 'mysql')
        {
            $funcion1 = "DATE_FORMAT";
            $formato1 = "%Y-%m-01";
            $formato2 = "%Y-%m";
        }elseif(env('DB_CONNECTION') === 'pgsql')
        {
            $funcion1 = "TO_CHAR";
            $formato1 = "YYYY-MM-01";
            $formato2 = "YYYY-MM";
        }else{
            $funcion1 = "TO_CHAR";
            $formato1 = "YYYY-MM-01";
            $formato2 = "YYYY-MM";
        }

        $periodoUltimo = Credito::select(DB::Raw("$funcion1(creditos.fecha, '$formato1') as periodo"))
                                                ->groupBy(DB::Raw("$funcion1(creditos.fecha, '$formato1')"))
                                                ->orderBy(DB::Raw("$funcion1(creditos.fecha, '$formato1')"), "DESC")
                                                ->first();

        $request = request();
        $filtroBanco = $request->input('b');
        $filtroCtacte = $request->input('c');
        $filtroPeriodo = $request->input('p');

        if(!empty($filtroPeriodo))
        {
                $fecha = $filtroPeriodo;

        }elseif(!empty($periodoUltimo))
        {
                $fecha = $periodoUltimo->periodo;
        }else{
                $fecha = date("Y-m-01", time());
        }

        $estado_credito_finalizado = [7];
        $empresa_id = Auth::user()->empresa_id;
        

        $cta_cte = (!empty($filtroCtacte)) ? $filtroCtacte : NULL;
        $bancoId = (!empty($filtroBanco)) ? $filtroBanco : NULL;



        $fecha_inicio = $fecha;
        $periodoActual = date("Y-m", strtotime($fecha_inicio));
        $periodoAnterior = date("Y-m", strtotime($fecha_inicio . "- 1 month")); 
        
        $recaudaDiario = [];

        $nomina = Cobro::find($cobro_id);
        $cartolas = Cartola::where("cartolas.empresa_id", "=", $empresa_id)->get();

        $bancos = Banco::whereExists(function($query){
                $query->from("cartolas")->whereColumn("cartolas.banco_id", "bancos.id");
            })
            ->orderBy("bancos.abreviado", "ASC")
            ->get();

        //OK
        $clasificacionMesActual = Credito::select(DB::Raw("creditos.clasificacion AS clasificacion"), DB::Raw("COUNT(creditos.id) AS cantidad"))
                                        ->leftJoin("cartolas", "cartolas.id", "=", "creditos.cartola_id")
                                        ->leftJoin("bancos", "bancos.id", "=", "cartolas.banco_id")
                                        ->where("creditos.empresa_id", "=", $empresa_id)
                                        ->where(DB::Raw("$funcion1(creditos.fecha, '$formato2')"), "=", $periodoActual)
                                        ->where("creditos.cargo_abono", "=", "A")
                                        ->when(!empty($cta_cte), fn ($query) => 
                                                $query->where("creditos.cta_cte", "=", $cta_cte)
                                        )
                                        ->when(!empty($bancoId), fn ($query) => 
                                                $query->where("bancos.id", "=", $bancoId)
                                        )
                                        ->groupBy("creditos.clasificacion")
                                        ->get();
        //OK
        $clasificacionMesAnterior = Credito::select(DB::Raw("creditos.clasificacion AS clasificacion"), DB::Raw("COUNT(creditos.id) AS cantidad"))
                                        ->leftJoin("cartolas", "cartolas.id", "=", "creditos.cartola_id")
                                        ->leftJoin("bancos", "bancos.id", "=", "cartolas.banco_id")
                                        ->where("creditos.empresa_id", "=", $empresa_id)
                                        ->where(DB::Raw("$funcion1(creditos.fecha, '$formato2')"), "=", $periodoAnterior)
                                        ->where("creditos.cargo_abono", "=", "A")
                                        ->when(!empty($cta_cte), fn ($query) => 
                                                $query->where("creditos.cta_cte", "=", $cta_cte)
                                        )
                                        ->when(!empty($bancoId), fn ($query) => 
                                                $query->where("bancos.id", "=", $bancoId)
                                        )
                                        ->groupBy("creditos.clasificacion")
                                        ->get();

        //OK
        $recaudacionDiaria = Credito::select(DB::Raw("creditos.fecha AS fecha"), DB::Raw("COUNT(creditos.id) AS cantidad"), DB::Raw("SUM(creditos.monto) AS total"))
                                        ->leftJoin("cartolas", "cartolas.id", "=", "creditos.cartola_id")
                                        ->leftJoin("bancos", "bancos.id", "=", "cartolas.banco_id")
                                        ->where("creditos.empresa_id", "=", $empresa_id)
                                        ->where("creditos.fecha", ">=", $fecha)
                                        ->where("creditos.cargo_abono", "=", "A")
                                        ->when(!empty($cta_cte), fn ($query) => 
                                                $query->where("creditos.cta_cte", "=", $cta_cte)
                                        )
                                        ->when(!empty($bancoId), fn ($query) => 
                                                $query->where("bancos.id", "=", $bancoId)
                                        )
                                        ->groupBy(["creditos.fecha"])
                                        ->get();
        
        foreach($recaudacionDiaria as $i => $recauDiaria )
        {
            $mes = date("n", strtotime($recauDiaria->fecha));
            $mesAnterior = ($i>0) ? $recaudaDiario['mes'][$i-1]*1 : $mes;
            $recaudaDiario['mes'][$i] = $mes;
            $recaudaDiario['fecha'][$i] = $recauDiaria->fecha;

            if( $mes == $mesAnterior){
                $recaudaDiario['total'][$i] = ($i>0) ? $recauDiaria->total + $recaudaDiario['total'][$i-1]*1 : $recauDiaria->total*1;
            }else{
                $recaudaDiario['total'][$i] = $recauDiaria->total*1;
            }

        }

        //OK
        $estadosRecaudacion = Credito::leftJoin("estados", "creditos.estado_id", "=", "estados.id")
                                        ->leftJoin("cartolas", "cartolas.id", "=", "creditos.cartola_id")
                                        ->leftJoin("bancos", "bancos.id", "=", "cartolas.banco_id")
                                        ->select(DB::Raw("creditos.fecha AS fecha"), DB::Raw("creditos.estado_id AS estado_id"), DB::Raw("estados.titulo AS estado"), DB::Raw("COUNT(creditos.id) AS cantidad"))
                                        ->where("creditos.empresa_id", "=", $empresa_id)
                                        ->where("creditos.fecha", ">=", $fecha)
                                        ->where("creditos.cargo_abono", "=", "A")
                                        ->when(!empty($cta_cte), fn ($query) => 
                                                $query->where("creditos.cta_cte", "=", $cta_cte)
                                        )
                                        ->when(!empty($bancoId), fn ($query) => 
                                                $query->where("bancos.id", "=", $bancoId)
                                        )
                                        ->groupBy(["creditos.estado_id", "creditos.fecha", "estados.titulo"])
                                        ->orderBy("creditos.fecha", "ASC")
                                        ->orderBy("creditos.estado_id", "ASC")
                                        ->get();

        $recaudacionCartera = Debito::select(DB::Raw("debitos.periodo AS periodo"), DB::Raw("SUM(debitos.total) AS total"), DB::Raw("SUM(debitos.abono) AS abono"))
                            ->where("debitos.cobro_id", "=", $cobro_id)
                            ->groupBy(["debitos.periodo"])
                            ->orderBy("debitos.periodo", "ASC")
                            ->get();

        $subnominaActual = Subnomina::select(
                                DB::Raw("SUM(subnominas.cantidad) as registros"),
                                DB::Raw("SUM(subnominas.asegurados) as titular_carga"),
                                DB::Raw("SUM(subnominas.polizas) as polizas"),
                                DB::Raw("SUM(subnominas.empresas) as titulares")
                                )
                        ->where("subnominas.cobro_id", "=", $cobro_id)
                        ->where(DB::Raw("$funcion1(subnominas.periodo, '$formato2')"), "=", $periodoActual)
                        ->first();

        $subnominaAnterior = Subnomina::select(
                                DB::Raw("SUM(subnominas.cantidad) as registros"),
                                DB::Raw("SUM(subnominas.asegurados) as titular_carga"),
                                DB::Raw("SUM(subnominas.polizas) as polizas"),
                                DB::Raw("SUM(subnominas.empresas) as titulares")
                            )
                    ->where("subnominas.cobro_id", "=", $cobro_id)
                    ->where(DB::Raw("$funcion1(subnominas.periodo, '$formato2')"), "=", $periodoAnterior)
                    ->first();

        //OK
        $creditosMesActual = Credito::select(DB::Raw("SUM(creditos.monto) AS total"), DB::Raw("COUNT(creditos.id) AS cantidad"))
                                        ->leftJoin("cartolas", "cartolas.id", "=", "creditos.cartola_id")
                                        ->leftJoin("bancos", "bancos.id", "=", "cartolas.banco_id")
                                        ->where("creditos.empresa_id", "=", $empresa_id)
                                        ->where(DB::Raw("$funcion1(creditos.fecha, '$formato2')"), "=", $periodoActual)
                                        ->where("creditos.cargo_abono", "=", "A")
                                        ->when(!empty($cta_cte), fn ($query) => 
                                                $query->where("creditos.cta_cte", "=", $cta_cte)
                                        )
                                        ->when(!empty($bancoId), fn ($query) => 
                                                $query->where("bancos.id", "=", $bancoId)
                                        )
                                        ->first();

        $creditosMesAnterior = Credito::leftJoin("cartolas", "cartolas.id", "=", "creditos.cartola_id")
                                        ->leftJoin("bancos", "bancos.id", "=", "cartolas.banco_id")
                                        ->select(DB::Raw("SUM(creditos.monto) AS total"), DB::Raw("COUNT(creditos.id) AS cantidad"))
                                        ->where("creditos.empresa_id", "=", $empresa_id)
                                        ->where(DB::Raw("$funcion1(creditos.fecha, '$formato2')"), "=", $periodoAnterior)
                                        ->where("creditos.cargo_abono", "=", "A")
                                        ->when(!empty($cta_cte), fn ($query) => 
                                                $query->where("creditos.cta_cte", "=", $cta_cte)
                                        )
                                        ->when(!empty($bancoId), fn ($query) => 
                                                $query->where("bancos.id", "=", $bancoId)
                                        )
                                        ->first();   

        $creditosFinalizadoMesActual = Credito::leftJoin("cartolas", "cartolas.id", "=", "creditos.cartola_id")
                                        ->leftJoin("bancos", "bancos.id", "=", "cartolas.banco_id")
                                        ->select(DB::Raw("SUM(creditos.monto) AS total"), DB::Raw("COUNT(creditos.id) AS cantidad"))
                                        ->where("creditos.empresa_id", "=", $empresa_id)
                                        ->where(DB::Raw("$funcion1(creditos.fecha, '$formato2')"), "=", $periodoActual)
                                        ->where("creditos.cargo_abono", "=", "A")
                                        ->whereIn("creditos.estado_id", $estado_credito_finalizado)
                                        ->when(!empty($cta_cte), fn ($query) => 
                                                $query->where("creditos.cta_cte", "=", $cta_cte)
                                        )
                                        ->when(!empty($bancoId), fn ($query) => 
                                                $query->where("bancos.id", "=", $bancoId)
                                        )
                                        ->first();

        $creditosFinalizadoMesAnterior = Credito::leftJoin("cartolas", "cartolas.id", "=", "creditos.cartola_id")
                                        ->leftJoin("bancos", "bancos.id", "=", "cartolas.banco_id")        
                                        ->select(DB::Raw("SUM(creditos.monto) AS total"), DB::Raw("COUNT(creditos.id) AS cantidad"))
                                        ->where("creditos.empresa_id", "=", $empresa_id)
                                        ->where(DB::Raw("$funcion1(creditos.fecha, '$formato2')"), "=", $periodoAnterior)
                                        ->where("creditos.estado_id", $estado_credito_finalizado)
                                        ->when(!empty($cta_cte), fn ($query) => 
                                                $query->where("creditos.cta_cte", "=", $cta_cte)
                                        )
                                        ->when(!empty($bancoId), fn ($query) => 
                                                $query->where("bancos.id", "=", $bancoId)
                                        )
                                        ->first();

        $creditosPorBancoMesActual = Credito::select(DB::Raw("bancos.abreviado AS banco"), DB::Raw("COUNT(creditos.id) AS cantidad"))
                                        ->leftJoin("cartolas", "cartolas.id", "=", "creditos.cartola_id")
                                        ->leftJoin("bancos", "bancos.id", "=", "cartolas.banco_id")
                                        ->where("creditos.empresa_id", "=", $empresa_id)
                                        ->where(DB::Raw("$funcion1(creditos.fecha, '$formato2')"), "=", $periodoActual)
                                        ->where("creditos.cargo_abono", "=", "A")
                                        ->groupBy("bancos.abreviado")
                                        ->get();

        $cantFinal = Credito::where(DB::Raw("$funcion1(creditos.fecha, '$formato2')"), "=", $periodoActual)->whereIn("creditos.estado_id", [7, 11])->count();
        $cantTotal = Credito::where(DB::Raw("$funcion1(creditos.fecha, '$formato2')"), "=", $periodoActual)->count();
        $kpiConciliacion = ($cantFinal == 0) ? 0:  round(($cantFinal / $cantTotal) * 100, 2);

        return view('web.dashboard.cartolas-bancarias')
                        ->with('bancos', $bancos)
                        ->with('bancoId', $bancoId)
                        ->with('cartolas', $cartolas)
                        ->with('recaudacionDiaria', $recaudacionDiaria)
                        ->with('clasificacionMesActual', $clasificacionMesActual)
                        ->with('clasificacionMesAnterior', $clasificacionMesAnterior)
                        ->with('estadosRecaudacion', $estadosRecaudacion)
                        ->with('recaudacionCartera', $recaudacionCartera)
                        ->with('cobro_id', $cobro_id)
                        ->with('cta_cte', $cta_cte)
                        ->with('fecha', $fecha)
                        ->with('periodoActual', $periodoActual)
                        ->with('periodoAnterior', $periodoAnterior)
                        ->with('nomina', $nomina)
                        ->with('subnominaActual', $subnominaActual)
                        ->with('subnominaAnterior', $subnominaAnterior)
                        ->with('creditosMesActual', $creditosMesActual)
                        ->with('creditosMesAnterior', $creditosMesAnterior)
                        ->with('creditosFinalizadoMesActual', $creditosFinalizadoMesActual)
                        ->with('creditosFinalizadoMesAnterior', $creditosFinalizadoMesAnterior)
                        ->with('creditosPorBancoMesActual', $creditosPorBancoMesActual)
                        ->with('recaudaDiario', $recaudaDiario)
                        ->with('kpiConciliacion', $kpiConciliacion);
    }

    public function recaudaciones()
    {
        return view('web.dashboard.recaudaciones');
    }
    
}