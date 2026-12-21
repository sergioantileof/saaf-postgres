<?php

namespace App\Http\Controllers;

use App\Models\AgendaProceso;
use App\Models\Cobro;
use App\Models\ColumnaInforme;
use App\Models\ColumnaInformeFiltro;
use App\Models\ColumnaNomina;
use App\Models\Deuda;
use App\Models\ProcesoSeleccionado;
use App\Models\RendicionRecaudador;
use App\Models\Subnomina;
use App\Rules\ValidaArchivoRendicion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AgendaProcesoController extends Controller
{

    public function agendaReportesForm(int $informeId)
    {
        $informe = ColumnaInforme::find($informeId);
        $cobroId = $informe->cobro_id;
        $nomina = Cobro::with(['parametro'])->where("id", "=", $cobroId)->first();
        $informeFiltros = ColumnaInformeFiltro::with(['columna'])->leftJoin('columnas', 'columnas.id', '=', 'columna_informe_filtros.columna_id')
                                                ->select(
                                                    'columna_informe_filtros.id',
                                                    'columna_informe_filtros.columna_id',
                                                    'columna_informe_filtros.titulo',
                                                    'columna_informe_filtros.operador',
                                                    'columna_informe_filtros.tipo',
                                                    'columna_informe_filtros.requerido',
                                                    'columnas.nombre'
                                                )
                                                ->where('columna_informe_filtros.columna_informe_id', '=', $informeId)
                                                ->where('columna_informe_filtros.estado_id', '=', 1)
                                                ->get();
        $subnominas = Subnomina::where("subnominas.cobro_id", "=", $cobroId)->orderBy("subnominas.id", "desc")->get();
        return view('web.agenda-procesos.agenda-reportes', compact('informe', 'informeFiltros', 'cobroId', 'subnominas', 'nomina'));

    }

    public function agendaReportesProceso(Request $request)
    {

        $idColumnaFijos = [1, 113];

        $agendasMatriz = [];
        $informeId = (int) $request->input('informeId');
        $subnominaId = (int) $request->input('subnomina_id');
        $limiteDescarga = (int) $request->input('limite_descarga');
        $volumen = (empty($limiteDescarga)) ? 25000 : $limiteDescarga;
        $matrizWhere = [];
        $informe = ColumnaInforme::find($informeId);
        $informeCobroId = $informe->cobro_id;
        $validarCamposFijos = ColumnaNomina::where("cobro_id", "=", $informeCobroId)->where("tipo", "=", "reporte")->where("origen", "!=", "fijo")->whereIn("columna_id", $idColumnaFijos)->count();
        $pendientes = Deuda::where("deudas.estado_id", "=", "4")->where("deudas.cobro_id", "=", $informeCobroId)->where("deudas.subnomina_id", "=", $subnominaId)->count();
       
        if($validarCamposFijos > 0)
        {
            
            return redirect()->route('agenda.reportes.form', $informeId)
                    ->with('mensaje', 'Existen campos configurados como valor Fijo y con origen distinto a Fijo')
                    ->with('alerta', 'danger');

        }elseif($pendientes > 0)
        {
            
            return redirect()->route('agenda.reportes.form', $informeId)
                    ->with('mensaje', 'Existen ' . $pendientes . ' registro(s) en estado pendiente, debes esperar a que se procese el poblamiento de datos.')
                    ->with('alerta', 'danger');

        }elseif($validarCamposFijos == 0)
        {

            $informeFiltros = ColumnaInformeFiltro::leftJoin('columnas', 'columnas.id', '=', 'columna_informe_filtros.columna_id')
                                            ->select(
                                                'columna_informe_filtros.id',
                                                'columna_informe_filtros.columna_id',
                                                'columna_informe_filtros.titulo',
                                                'columna_informe_filtros.operador',
                                                'columna_informe_filtros.tipo',
                                                'columna_informe_filtros.requerido',
                                                'columnas.nombre'
                                            )
                                            ->where('columna_informe_filtros.columna_informe_id', '=', $informeId)
                                            ->where('columna_informe_filtros.estado_id', '=', 1)
                                            ->get();

            foreach($informeFiltros as $key => $DatosInput)
            {
                $matrizWhere[$key][] = $DatosInput->nombre;
                $matrizWhere[$key][] = $DatosInput->operador;
                $matrizWhere[$key][] = $request->input($DatosInput->nombre);
            }

            $key = (!isset($key)) ? 0 : $key;
            
            if($key == 0)
            {
                $matrizWhere[$key][] = "subnomina_id";
                $matrizWhere[$key][] = "=";
                $matrizWhere[$key][] = $subnominaId;
            }else{
                $matrizWhere[$key+1][] = "subnomina_id";
                $matrizWhere[$key+1][] = "=";
                $matrizWhere[$key+1][] = $subnominaId;
            }

            $MatrizWhere = $matrizWhere;
            $MatrizWhere[] = ["deudas.cobro_id", "=", $informe->cobro_id];
            $MatrizWhere[] = ["deudas.subnomina_id", "=", $subnominaId];

            $query = Deuda::select(DB::Raw("COUNT(*) AS cantidad"))->where($MatrizWhere)->first();
            $cantidad = $query->cantidad;
            $agendas = ceil($cantidad/$volumen);
            $volumenInicial = 0;

            $agendasMatriz[] = 0;
            for($a = 2 ; $a <= $agendas ; $a++)
            {
                $volumenInicial += $volumen;
                $agendasMatriz[] = $volumenInicial; 
            }

            $user = Auth::user();
            $Proceso = "generar-reporte-informe-deudas";
            $UserId = $user->id;
            $EmpresaId = $user->empresa_id;
            $CobroId = $informe->cobro_id;
            $SubnominaId = $subnominaId;
            $Fecha = date("Y-m-d");
            $Archivo = NULL;
            $Periodo = date("Y-m-d");
            $FechaEntrega = NULL;
            $Matriz = $matrizWhere;
            $Parametro1 = $informeId;
            $Parametro3 = $limiteDescarga;
            $Salida = $informe->formato;

            foreach($agendasMatriz as $agendaMatriz)
            {
                $Parametro2 = $agendaMatriz;
                AgendaProceso::createAgenda($Proceso, $UserId, $EmpresaId, $CobroId, $SubnominaId, $Fecha, $Archivo, $Periodo, $FechaEntrega, NULL, $Parametro1, $Parametro2, $Parametro3, NULL, $Matriz, 'ejecutar', NULL, 1, $Salida);
            }
                
            $msj = 'Se agendó el proceso para exportar el informe configurado.';

            if($agendas > 1)
            {
                $msj = 'Se agendaron ' . $agendas . ' procesos para exportar el informe configurado.';
            }

            return redirect()->route('monitor.index')->with('mensaje', $msj);

        }

    }

    public function agendaReportesDefaultForm(int $cobroId)
    {
        $nomina = Cobro::with(['parametro'])->where("id", "=", $cobroId)->first();
        $informeFiltros = ColumnaNomina::with(['columna'])
                                                ->leftJoin('columnas', 'columnas.id', '=', 'columna_nominas.columna_id')
                                                ->select(
                                                    'columna_nominas.id',
                                                    'columna_nominas.columna_id',
                                                    'columna_nominas.titulo',
                                                    'columna_nominas.tipo_input',
                                                    'columnas.nombre'
                                                )
                                                ->where('columna_nominas.cobro_id', '=', $cobroId)
                                                ->where('columna_nominas.filtro_exportar', '=', '1')
                                                ->where('columna_nominas.estado_id', '=', '1')
                                                ->where('columna_nominas.tipo', '=', 'entrada')
                                                ->get();

        $subnominas = Subnomina::where("subnominas.cobro_id", "=", $cobroId)->orderBy("subnominas.id", "desc")->get();

        return view('web.agenda-procesos.agenda-reportes-default', compact('informeFiltros', 'cobroId', 'subnominas', 'nomina'));
    }

    public function agendaReportesDefaultProceso(Request $request)
    {

        $idColumnaFijos = [1, 113];
        $agendasMatriz = [];
        $cobroId = $request->input('cobroId');
        $subnominaId = $request->input('subnomina_id');
        $limiteDescarga = $request->input('limite_descarga');
        $tipoDescarga = $request->input('tipo_descarga');
        $volumen = (empty($limiteDescarga)) ? 25000 : $limiteDescarga;
        $matrizWhere = [];
        $validarCamposFijos = ColumnaNomina::where("cobro_id", "=", $cobroId)->where("tipo", "=", "reporte")->where("origen", "!=", "fijo")->whereIn("columna_id", $idColumnaFijos)->count();

        if($validarCamposFijos > 0)
        {
            
            return redirect()->route('agenda.reportes.default.form', $cobroId)
                    ->with('mensaje', 'Existen campos configurados como valor Fijo y con origen distinto a Fijo')
                    ->with('alerta', 'danger');

        }elseif($validarCamposFijos == 0)
        {

            $campos = (!empty($request->input('campos'))) ? $request->input('campos') : [];
            $operadores = (!empty($request->input('operadores'))) ?  $request->input('operadores') : [];
            $valores = (!empty($request->input('valores'))) ?  $request->input('valores') : [];

            foreach($campos as $key => $campo)
            {
                $matrizWhere[$key][] = $campo;
                $matrizWhere[$key][] = $operadores[$key];
                $matrizWhere[$key][] = $valores[$key];
            }

            $key = (!isset($key)) ? 0 : $key;
            
            if($key == 0)
            {
                $matrizWhere[$key][] = "subnomina_id";
                $matrizWhere[$key][] = "=";
                $matrizWhere[$key][] = $subnominaId;
            }else{
                $matrizWhere[$key+1][] = "subnomina_id";
                $matrizWhere[$key+1][] = "=";
                $matrizWhere[$key+1][] = $subnominaId;
            }


            $MatrizWhere = $matrizWhere;
            $MatrizWhere[] = ["deudas.cobro_id", "=", $cobroId];
            $MatrizWhere[] = ["deudas.subnomina_id", "=", $subnominaId];

            $volumenInicial = 0;

            if($tipoDescarga == 'completo')
            {

                $query = Deuda::select(DB::Raw("COUNT(*) AS cantidad"))->where($MatrizWhere)->first();
                $cantidad = $query->cantidad;
                $agendas = ceil($cantidad/$volumen);
                $agendasMatriz[] = 0;
                for($a = 2 ; $a <= $agendas ; $a++)
                {
                    $volumenInicial += $volumen;
                    $agendasMatriz[] = $volumenInicial; 
                }
            }else
            {
                $agendas = 1;
                $agendasMatriz[] = $volumenInicial; 

            }

            $user = Auth::user();
            $Proceso = "generar-reporte-informe-default";
            $UserId = $user->id;
            $EmpresaId = $user->empresa_id;
            $CobroId = $cobroId;
            $SubnominaId = $subnominaId;
            $Fecha = date("Y-m-d");
            $Archivo = NULL;
            $Periodo = date("Y-m-d");
            $FechaEntrega = NULL;
            $Matriz = $matrizWhere;
            $Parametro1 = $cobroId;
            $Parametro3 = $limiteDescarga;

            foreach($agendasMatriz as $agendaMatriz)
            {
                $Parametro2 = $agendaMatriz;
                AgendaProceso::createAgenda($Proceso, $UserId, $EmpresaId, $CobroId, $SubnominaId, $Fecha, $Archivo, $Periodo, $FechaEntrega, NULL, $Parametro1, $Parametro2, $Parametro3, NULL, $Matriz);
            }
                
            $msj = 'Se agendó el proceso para exportar el informe configurado.';

            if($agendas > 1)
            {
                $msj = 'Se agendaron ' . $agendas . ' procesos para exportar el informe configurado.';
            }

            return redirect()->route('monitor.index')->with('mensaje', $msj);

        }

    }

    public function agendaUpdateNominaForm()
    {
        return view('web.agenda-procesos.agenda-reportes');
    }

    public function agendaUpdateNominaProceso(Request $request)
    {

        $informeId = $request->input('informeId');
        $matrizWhere = [];
        $informe = ColumnaInforme::find($informeId);
        $informeFiltros = ColumnaInformeFiltro::leftJoin('columnas', 'columnas.id', '=', 'columna_informe_filtros.columna_id')
                                        ->select(
                                            'columna_informe_filtros.id',
                                            'columna_informe_filtros.columna_id',
                                            'columna_informe_filtros.titulo',
                                            'columna_informe_filtros.operador',
                                            'columna_informe_filtros.tipo',
                                            'columna_informe_filtros.requerido',
                                            'columnas.nombre'
                                        )
                                        ->where('columna_informe_filtros.columna_informe_id', '=', $informeId)
                                        ->where('columna_informe_filtros.estado_id', '=', 1)
                                        ->get();

        foreach($informeFiltros as $key => $DatosInput)
        {
            $matrizWhere[$key][] = $DatosInput->nombre;
            $matrizWhere[$key][] = $DatosInput->operador;
            $matrizWhere[$key][] = $request->input($DatosInput->nombre);
        }

        $user = Auth::user();
        $Proceso = "generar-reporte-informe-deudas";
        $UserId = $user->id;
        $EmpresaId = $user->empresa_id;
        $CobroId = $informe->cobro_id;
        $SubnominaId = NULL;
        $Fecha = date("Y-m-d");
        $Archivo = NULL;
        $Periodo = date("Y-m-d");
        $FechaEntrega = NULL;
        $Matriz = $matrizWhere;

        AgendaProceso::createAgenda($Proceso, $UserId, $EmpresaId, $CobroId, $SubnominaId, $Fecha, $Archivo, $Periodo, $FechaEntrega, NULL, NULL, NULL, NULL, NULL, $Matriz);

        $msj = 'Se agendó el proceso para exportar el informe configurado.';
        return redirect()->route('monitor.index')->with('mensaje', $msj);

    }

    public function agendaRendicionesForm(int $idRendicionrecaudador)
    {
        $cobro_id = 1;
        $procesoImportarRendicion = ProcesoSeleccionado::select('titulo', 'estado_id')->where('proceso_id', '=', 27)->where('cobro_id', '=', $cobro_id)->first();
        $generaImportarRendicionEstado = $procesoImportarRendicion->estado_id;// 1 o 2
        $generaImportarRendicionTitulo = $procesoImportarRendicion->titulo;
        $rendicionRecaudador = RendicionRecaudador::find($idRendicionrecaudador);
        $proceso = $rendicionRecaudador->key_agenda_proceso;
        $agendasProcesos = AgendaProceso::with(['user', 'estado'])->where("proceso", "=", $proceso)->where("parametro1", "=", $idRendicionrecaudador)->get();

        return view('web.agenda-procesos.agenda-rendiciones', compact('rendicionRecaudador', 'generaImportarRendicionEstado', 'generaImportarRendicionTitulo', 'agendasProcesos'));
    }    

    public function agendaRendicionesProceso(Request $request)
    {
        $reglas = [
            'fecha_entrega' => ['required'],
            'archivo' => ["required_if:archivo_default,null"],
            'validacion' => new ValidaArchivoRendicion($request->input('archivo_default'), $request->input('archivo'))
        ];
        $mensajes = [
            'fecha_entrega.required' => 'Fecha del proceso es obligatoria',
            'archivo.required_if' => 'Debes especificar el nombre del archivo',
        ];

        $request->validate($reglas, $mensajes);



        $fecha_entrega = $request->input('fecha_entrega');
        $archivo = $request->input('archivo');
        $rendicionRecaudadorId = $request->input('rendicionRecaudadorId');
        $proceso = $request->input('proceso');
        $archivoDefault = $request->input('archivo_default');
        $fechaEjecucion = $request->input('fecha_ejecucion');
        $horaEjecucion = $request->input('hora_ejecucion');
        $forzarImportacion = $request->input('forzar_importacion');
        
        $user = Auth::user();
        $Proceso = $proceso;
        $UserId = $user->id;
        $EmpresaId = $user->empresa_id;
        $CobroId = 1;
        $SubnominaId = NULL;
        $Fecha = (empty($fechaEjecucion)) ? date("Y-m-d") : $fechaEjecucion;
        $Archivo = (empty($archivo)) ? $archivoDefault : $archivo;
        $Periodo = $fecha_entrega;
        $FechaEntrega = $fecha_entrega;
        $Matriz = NULL;
        $Accion = 'ejecutar';
        $UserAsignaId = $UserId;
        $Parametro1 = $rendicionRecaudadorId;
        $Parametro2 = NULL;
        $Parametro3 = NULL;
        $Observacion = NULL;
        $Hora = $horaEjecucion;
        
        list($aaaa, $mm, $dd) = explode("-", $Periodo);
        $aa = substr($aaaa, 2, 2);
        $ArchivoFinal = str_replace(["[AA]", "[AAAA]", "[MM]", "[DD]"], [$aa, $aaaa, $mm, $dd], $Archivo);

        $existe = AgendaProceso::where("proceso", "=", $Proceso)
                                            ->where("archivo", "=", $ArchivoFinal)
                                            ->where("periodo", "=", $Periodo)
                                            ->where("estado_id", "=", 7)
                                            ->count();

        if( (($existe == 0) && ($forzarImportacion == null)) || (($existe >= 1) && ($forzarImportacion == true)) )
        {

            AgendaProceso::createAgenda($Proceso, $UserId, $EmpresaId, $CobroId, $SubnominaId, $Fecha, $ArchivoFinal, $Periodo, $FechaEntrega, $UserAsignaId, $Parametro1, $Parametro2, $Parametro3, $Observacion, $Matriz, $Accion, $Hora);
            $msj = 'Se agendó el proceso para importar la rendición.';
            return redirect()->route('monitor.index')->with('mensaje', $msj);

        }elseif( ($existe >= 1) && ($forzarImportacion == null) )
        {

            $msj = "Ya existe una agenda ejecutada para los parámetros: <ul><li>Proceso: $Proceso</li><li>Período: $Periodo</li><li>Archivo: $Archivo</li></ul>";
            return redirect()->back()->with('mensaje', $msj)->with('alerta', 'danger');

        }

    }

    public function agendaRendicionesManualesForm(int $idRendicionrecaudador)
    {
        $cobro_id = 1;
        $procesoImportarRendicion = ProcesoSeleccionado::select('titulo', 'estado_id')->where('proceso_id', '=', 27)->where('cobro_id', '=', $cobro_id)->first();
        $generaImportarRendicionEstado = $procesoImportarRendicion->estado_id;// 1 o 2
        $generaImportarRendicionTitulo = $procesoImportarRendicion->titulo;
        $rendicionRecaudador = RendicionRecaudador::find($idRendicionrecaudador);
        $proceso = $rendicionRecaudador->key_agenda_proceso;
        $agendasProcesos = AgendaProceso::with(['user', 'estado'])->where("proceso", "=", $proceso)->where("parametro1", "=", $idRendicionrecaudador)->get();

        return view('web.agenda-procesos.agenda-rendiciones-manuales', compact('rendicionRecaudador', 'generaImportarRendicionEstado', 'generaImportarRendicionTitulo', 'agendasProcesos'));
    }    

    public function agendaRendicionesManualesProceso(Request $request)
    {
        $reglas = [
            'fecha_entrega' => ['required']
        ];
        $mensajes = [
            'fecha_entrega.required' => 'Fecha del proceso es obligatoria'
        ];

        $request->validate($reglas, $mensajes);

        $fecha_entrega = $request->input('fecha_entrega');
        $archivo = NULL;
        $rendicionRecaudadorId = $request->input('rendicionRecaudadorId');
        $proceso = $request->input('proceso');
        $archivoDefault = $request->input('archivo_default');
        $fechaEjecucion = $request->input('fecha_ejecucion');
        $horaEjecucion = $request->input('hora_ejecucion');
        $forzarImportacion = $request->input('forzar_importacion');
        
        $user = Auth::user();
        $Proceso = $proceso;
        $UserId = $user->id;
        $EmpresaId = $user->empresa_id;
        $CobroId = 1;
        $SubnominaId = NULL;
        $Fecha = (empty($fechaEjecucion)) ? date("Y-m-d") : $fechaEjecucion;
        $Archivo = (empty($archivo)) ? $archivoDefault : $archivo;
        $Periodo = $fecha_entrega;
        $FechaEntrega = $fecha_entrega;
        $Matriz = NULL;
        $Accion = 'ejecutar';
        $UserAsignaId = $UserId;
        $Parametro1 = $rendicionRecaudadorId;
        $Parametro2 = NULL;
        $Parametro3 = NULL;
        $Observacion = NULL;
        $Hora = $horaEjecucion;
        
        list($aaaa, $mm, $dd) = explode("-", $Periodo);
        $aa = substr($aaaa, 2, 2);
        $ArchivoFinal = str_replace(["[AA]", "[AAAA]", "[MM]", "[DD]"], [$aa, $aaaa, $mm, $dd], $Archivo);

        $existe = AgendaProceso::where("proceso", "=", $Proceso)
                                            ->where("archivo", "=", $ArchivoFinal)
                                            ->where("periodo", "=", $Periodo)
                                            ->where("estado_id", "=", 7)
                                            ->count();

        if( (($existe == 0) && ($forzarImportacion == null)) || (($existe == 1) && ($forzarImportacion == 1)))
        {

            AgendaProceso::createAgenda($Proceso, $UserId, $EmpresaId, $CobroId, $SubnominaId, $Fecha, $ArchivoFinal, $Periodo, $FechaEntrega, $UserAsignaId, $Parametro1, $Parametro2, $Parametro3, $Observacion, $Matriz, $Accion, $Hora);
            $msj = 'Se agendó el proceso para importar la rendición.';
            return redirect()->route('monitor.index')->with('mensaje', $msj);

        }elseif( $existe == 1)
        {

            $msj = "Ya existe una agenda ejecutada para los parámetros: <ul><li>Proceso: $Proceso</li><li>Período: $Periodo</li><li>Archivo: $Archivo</li></ul>";
            return redirect()->back()->with('mensaje', $msj)->with('alerta', 'danger');

        }

    }

    public function agendaEnvioEmailsEmpleadorProceso(Request $request)
    {
        $reglas = [
            'periodo' => ['required'],
            'cobro_id' => ['required'],
            'subnomina_id' => ['required']
        ];
        $mensajes = [
            'periodo.required' => 'El período obligatorio',
            'cobro_id.required' => 'La nómina es obligatoria',
            'subnomina_id.required' => 'La Subnómina es obligatorio'
        ];

        $request->validate($reglas, $mensajes);

        $fecha_entrega = $request->input('periodo');
        $cobro_id = $request->input('cobro_id');
        $subnomina_id = $request->input('subnomina_id');
        $atributoNombreArchivo = $request->input('atributoNombreArchivo');
        $tratamientoArchivo = $request->input('tratamientoArchivo');
        $senderEmail = $request->input('senderEmail');
        $senderName = $request->input('senderName');
        $replyToEmail = $request->input('replyToEmail');
        $replyToName = $request->input('replyToName');
        $idTemplateEnvio = $request->input('idTemplateEnvio');
        $tagsEmail = $request->input('tagsEmail');
        $asuntoEmail = $request->input('asuntoEmail');
        $rutaAlmacenamientoServer = $request->input('rutaAlmacenamientoServer');
        $idDiscoAlmacenamientoServer = $request->input('idDiscoAlmacenamientoServer');

        $matriz = [
            "atributoNombreArchivo" => $atributoNombreArchivo,
            "tratamientoArchivo" => $tratamientoArchivo,
            "senderEmail" => $senderEmail,
            "senderName" => $senderName,
            "replyToEmail" => $replyToEmail,
            "replyToName" => $replyToName,
            "idTemplateEnvio" => $idTemplateEnvio,
            "tagsEmail" => $tagsEmail,
            "asuntoEmail" => $asuntoEmail,
            "rutaAlmacenamientoServer" => $rutaAlmacenamientoServer,
            "idDiscoAlmacenamientoServer" => $idDiscoAlmacenamientoServer
        ];

        $user = Auth::user();
        $Estados = [1, 16];
        $Proceso = "envio-emails-empleadores";
        $UserId = $user->id;
        $EmpresaId = $user->empresa_id;
        $CobroId = $cobro_id;
        $SubnominaId = $subnomina_id;
        $Fecha = date("Y-m-d");
        $Archivo = NULL;
        $Periodo = $fecha_entrega;
        $FechaEntrega = $fecha_entrega;
        $Matriz = $matriz;
        $Accion = 'ejecutar';
        $UserAsignaId = $UserId;
        $Parametro1 = NULL;
        $Parametro2 = NULL;
        $Parametro3 = NULL;
        $Observacion = NULL;
        $Hora = NULL;
        $Salida = NULL;
        $Estado = 1;
        
        $existeProceso = AgendaProceso::verificaAgendamiento($Proceso, $CobroId, $Estados);

        if( $existeProceso )
        {
            $agenda = AgendaProceso::createAgenda($Proceso, $UserId, $EmpresaId, $CobroId, $SubnominaId, $Fecha, $Archivo, $Periodo, $FechaEntrega, $UserAsignaId, $Parametro1, $Parametro2, $Parametro3, $Observacion, $Matriz, $Accion, $Hora, $Estado, $Salida);
            $msj = 'Se agendó el proceso para enviar los emails de Empeadores, ID del proceso: '. $agenda->id;
            $alerta = 'success';
        }else
        {
            $alerta = 'danger';
            $msj = 'No se agendó el proceso dado que ya existe un proceso activo o en ejecución';
        }
                
        return redirect()->route('subnominas', $CobroId)->with('mensaje', $msj)->with('alerta', $alerta);
    }    

    public function agendaCartolaDiaForm()
    {
        return view('web.agenda-procesos.agenda-cartola-dia');
    }

    public function agendaCartolaDiaProceso(Request $request)
    {
        $reglas = [
            'fecha_entrega' => ['required']
        ];
        $mensajes = [
            'fecha_entrega.required' => 'Fecha del proceso es obligatoria'
        ];

        $request->validate($reglas, $mensajes);

        $fecha_entrega = $request->input('fecha_entrega');
        $archivo = NULL;
        $proceso = $request->input('proceso');
        $fechaEjecucion = $request->input('fecha_ejecucion');
        $horaEjecucion = $request->input('hora_ejecucion');
        $forzarImportacion = $request->input('forzar_importacion');
        
        $user = Auth::user();
        $Proceso = $proceso;
        $UserId = $user->id;
        $EmpresaId = $user->empresa_id;
        $CobroId = 1;
        $SubnominaId = NULL;
        $Fecha = (empty($fechaEjecucion)) ? date("Y-m-d") : $fechaEjecucion;
        $Archivo = $archivo;
        $Periodo = $fecha_entrega;
        $FechaEntrega = $fecha_entrega;
        $Matriz = NULL;
        $Accion = 'ejecutar';
        $UserAsignaId = $UserId;
        $Parametro1 = NULL;
        $Parametro2 = NULL;
        $Parametro3 = NULL;
        $Observacion = NULL;
        $Hora = $horaEjecucion;
        $ArchivoFinal = NULL;

        AgendaProceso::createAgenda($Proceso, $UserId, $EmpresaId, $CobroId, $SubnominaId, $Fecha, $ArchivoFinal, $Periodo, $FechaEntrega, $UserAsignaId, $Parametro1, $Parametro2, $Parametro3, $Observacion, $Matriz, $Accion, $Hora);
        $msj = 'Se agendó el proceso para exportar las Cartolas del Día.';
        return redirect()->route('monitor.index')->with('mensaje', $msj);

    }

    public function agendaUnificadorForm()
    {
        return view('web.agenda-procesos.agenda-unificadores');
    }

    public function agendaReporteSeguroForm()
    {
        return view('web.agenda-procesos.agenda-reporte-seguro');
    }

    public function agendaReporteSeguroCmfForm()
    {
        return view('web.agenda-procesos.agenda-reporte-seguro-cmf');
    }

    public function agendaImportarUniversoMandatosForm()
    {
        return view('web.agenda-procesos.agenda-importar-universo-mandatos');
    }
    
    public function agendaExportarUniversoMandatosForm()
    {
        return view('web.agenda-procesos.agenda-exportar-universo-mandatos');
    }       
}
