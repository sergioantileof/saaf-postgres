<?php

namespace App\Http\Controllers;

use App\Class\DiscoAlmacenamiento;
use App\Helpers\Fechas;
use App\Helpers\Rut;
use App\Livewire\Estado\EstadoListado;
use App\Models\Agrupador;
use App\Models\App;
use App\Models\Bitacora;
use App\Models\BitacoraTipo;
use App\Models\Cobro;
use App\Models\ColumnaNomina;
use App\Models\Deuda;
use App\Models\Disco;
use App\Models\EstadoModulo;
use App\Models\Subnomina;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class DigitacionController extends Controller
{

    public function index(Request $request)
    {
        $userOnLine = Auth::user();
        $usuarios = [];
        $rut = $request->input('rut');
        $poliza = $request->input('poliza');
        $estado = $request->input('estado');
        $usuario = $request->input('usuario');
        $categorias = ["suscripcion"];

        $nominas = Cobro::whereIn("categoria", $categorias)->get();
        $columnaEstados = Agrupador::where("modulo", "=", "tabla_estados_digitacion")->orderBy("titulo", "asc")->get();
        $users = Deuda::leftJoin("users", "users.id", "=", "deudas.user_id")->select("user_id", "users.name", "users.lastname")->whereIn("categoria", $categorias)->distinct("user_id")->get();

        $apps = App::where("key", "=", "digitación-detalle-campos-listado")->first();
        if(!empty($apps))
        {
            $matrizCamposListados = json_decode($apps->valor);
        }else{
            $matrizCamposListados = [];
        }

        if(empty($usuario))
        {
            foreach($users as $user)
            {
                array_push($usuarios, $user->user_id);
            }
            $usuario = (in_array($userOnLine->id, $usuarios)) ? $userOnLine->id : NULL;
        }

        $datos = Deuda::where("estado", "=", "por digitar")
                    ->when(!empty($rut), function($query) use ($rut){  
                        $query->where("deudas.rut", "=", $rut);
                    })
                    ->when(!empty($poliza), function($query) use ($poliza){  
                        $query->where("deudas.poliza", "=", $poliza);
                    })
                    ->when(!empty($estado), function($query) use ($estado){  
                        $query->where("deudas.estado", "=", $estado);
                    })
                    ->when(!empty($usuario), function($query) use ($usuario){  
                        $query->where("deudas.user_id", "=", $usuario);
                    })
                    ->orderBy("rut", "asc")
                    ->paginate(20);


        return view('web.digitacion.index')
                            ->with('datos', $datos)
                            ->with('nominas', $nominas)
                            ->with('rut', $rut)
                            ->with('poliza', $poliza)
                            ->with('estado', $estado)
                            ->with('usuario', $usuario)
                            ->with('columnaEstados', $columnaEstados)
                            ->with('users', $users)
                            ->with('matrizCamposListados', $matrizCamposListados);
    }

    public function digitar($id, $proceso, $rut = NULL)
    {
        $user = Auth::user();

        $categorias = ["suscripcion"];

        $nominas = Cobro::whereIn("categoria", $categorias)->get();

        $nomina_id = $nominas[0]->id;
        $periodoActual = date("Y-m-01");
        $user_id = $user->id;
        $empresa_id = $user->empresa_id;

        $matrizCampos = [];
        $matrizTitulos = [];
        $matrizTipoDatos = [];
        $matrizNulos = [];
        $matrizMatrices = [];
        $matrizOrigenes = [];
        $matrizImagenes = [];

        $matrizNuloCol = [];
        $matrizTipoInput = [];
        $matrizEnlacesSQLs = [];
        $insertDeuda = [];
        $deudaNew = NULL;

        if(($id == 0) && ($proceso === 'titular') && (!empty($rut)))
        {

            //Selecciono si existe subnomina para el período
            $subnominaActual = Subnomina::where("cobro_id", $nomina_id)->where("periodo", $periodoActual)->first();
            if( !empty($subnominaActual) )
            {
                $subnomina_id = $subnominaActual->id;
            }else{
                //GENERA LA SUBNOMINA
                $subnomina = Subnomina::create([
                    'periodo' => $periodoActual,
                    'archivo' => "Digitación periodo " . $periodoActual,
                    'cantidad' => NULL,
                    'total' => NULL,
                    'asegurados' => NULL,
                    'empresas' => NULL,
                    'user_id' => $user_id,
                    'cobro_id' => $nomina_id,
                    'empresa_id' => $empresa_id,
                    'created_at' => NOW(),
                    'updated_at' => NOW()
                ]);
                $subnomina_id = $subnomina->id;
            }//FIN if( !empty($subnominaActual) )

            $insertDeuda['key'] = $rut;
            $insertDeuda['rut'] = $rut;
            $insertDeuda['poliza'] = $rut;
            $insertDeuda['estado'] = "por digitar";
            $insertDeuda['estado_id'] = 1;
            $insertDeuda['user_id'] = $user_id;
            $insertDeuda['subnomina_id'] = $subnomina_id;
            $insertDeuda['cobro_id'] = $nomina_id;
            $insertDeuda['empresa_id'] = $empresa_id;
            $insertDeuda['cliente_id'] = NULL;
            $insertDeuda['created_at'] = NOW();
            $insertDeuda['updated_at'] = NOW();
            $deudaNew = Deuda::createDeuda($insertDeuda);
            $id = $deudaNew->id;
        }

        $deuda = Deuda::find($id);
        $digitados = Deuda::where("codigo_agrupa", "=", $id)->get();
        $cobro_id = $deuda->cobro_id;
        $digitacion = $deuda->digitacion;

        $cobro = Cobro::find($cobro_id);

        $tipoCampos = ["digitacion", "visualizacion"];
        $origen = ["digitacion", "visualizacion"];
        $tipo = "entrada";

        $estado = "por digitar";
        $categoria = $proceso;

        $columnasConfig = ColumnaNomina::where("cobro_id", "=", $cobro_id)->where("tipo", "=", $tipo)->whereIn("origen", $origen)->where("proceso", "LIKE", "%$categoria%" )->count();

        if($columnasConfig <= 0)
        {
            Session::flash('mensaje', 'Debe realizar la configuración de los campos a digitar, comuníquese con el administrador.');
            return Redirect()->route('digitacion');

        }

        $columnas = ColumnaNomina::getColunaNominaActivoProceso($cobro_id, "entrada", $tipoCampos, $proceso);

            foreach($columnas as $columna)
            {
                array_push($matrizCampos, $columna->nombre);
                array_push($matrizTitulos, $columna->titulo);
                array_push($matrizTipoDatos, $columna->tipo_dato);
                array_push($matrizNulos, $columna->nulo);
                array_push($matrizMatrices, $columna->valor_matriz);
                array_push($matrizOrigenes, $columna->origen);
                array_push($matrizNuloCol, $columna->nulo);
                array_push($matrizTipoInput, $columna->tipo_input);
                array_push($matrizEnlacesSQLs, $columna->enlace_sql);

            }

            $detalle = Deuda::select($matrizCampos)->where("deudas.id", "=", $id)->first();

            if($digitacion === "1")
            {
                $detalle = Deuda::select("id", "rut_2", "dv_2", "poliza", "grupo", "cobro_id")->find($id);
            }

            if(!empty($deuda->imagen_1)){
                array_push($matrizImagenes, $deuda->imagen_1);
            }
            if(!empty($deuda->imagen_2)){
                array_push($matrizImagenes, $deuda->imagen_2);
            }
            if(!empty($deuda->imagen_3)){
                array_push($matrizImagenes, $deuda->imagen_3);
            }
            if(!empty($deuda->imagen_4)){
                array_push($matrizImagenes, $deuda->imagen_4);
            }

        return view('web.digitacion.digitar')
                            ->with('cobro', $cobro)
                            ->with('deuda', $deuda)
                            ->with('detalle', $detalle)
                            ->with('matrizCampos', $matrizCampos)
                            ->with('matrizTitulos', $matrizTitulos)
                            ->with('matrizTipoDatos', $matrizTipoDatos)
                            ->with('matrizNulos', $matrizNulos)
                            ->with('matrizMatrices', $matrizMatrices)
                            ->with('matrizOrigenes', $matrizOrigenes)
                            ->with('matrizImagenes', $matrizImagenes)
                            ->with('matrizNuloCol', $matrizNuloCol)
                            ->with('matrizTipoInput', $matrizTipoInput)
                            ->with('matrizEnlacesSQLs', $matrizEnlacesSQLs)
                            ->with('estado', $estado)
                            ->with('categoria', $categoria)
                            ->with('digitados', $digitados);
    }

    public function procesoDigitar(Request $request)
    {
        $request = $request->all();

        $idDeuda = $request["id"];
        $rut_3 = isset($request["rut_3"]) ? $request["rut_3"] : NULL ;

        $deuda = Deuda::find($request["id"]);

        $user = Auth::user();
        $feriados = Fechas::getFeriados();

        $cobro_id = $deuda->cobro_id;
        $user_id = $user->id;
        $digitacion = $deuda->digitacion;

        $categoria = $request["categoria"];
        $estado = $request["estado"];

        unset($request["id"]);
        unset($request["_token"]);

        $request["key"] = $deuda->key.$rut_3.$categoria;//polizarut
        $request["imagen_1"] = $deuda->imagen_1;
        $request["digitacion"] = "1";
        $request["codigo_agrupa"] = $idDeuda;
        $request["periodo"] = $deuda->periodo;
        $request["fecha_emision"] = $deuda->fecha_emision;
        $request["estado_id"] = 1;
        $request["user_id"] = $user_id;
        $request["subnomina_id"] = $deuda->subnomina_id;
        $request["cobro_id"] = $deuda->cobro_id;
        $request["empresa_id"] = $deuda->empresa_id;
        $request["cliente_id"] = $deuda->cliente_id;
        $request["created_at"] = NOW();
        $request["updated_at"] = NOW();

        if($estado === "finalizado"){

            Deuda::where("id", "=", $idDeuda)->update($request);
            Session::flash('mensaje', 'Se realizó correctamente la digitación');
            return Redirect()->route('digitacion');

        }

        if($digitacion === "0"){

            Deuda::where("id", "=", $idDeuda)->update($request);

        }else{

            Deuda::insert($request);

        }

        $nomina = Cobro::find($cobro_id);
        $sla_plazo = $nomina->plazo_sla;
        $fecha_fin = date("Y-m-d H:i:s");
        $deudas = Deuda::where("codigo_agrupa", "=", $idDeuda)->get();

        if(($estado == 'finalizado') || ($estado == 'parcial'))
        {
            foreach($deudas as $deuda)
            {
                $id = $deuda->id;
                $fecha_recepcion = $deuda->fecha_recepcion;
                $created_at = $deuda->created_at;
                $fecha_inicio = (empty($fecha_recepcion)) ? $created_at : $fecha_recepcion;

                $sla = Fechas::getDiasHabiles($fecha_inicio, $fecha_fin, $feriados);
                $sla_estado = ($sla <= $sla_plazo) ? 'cumple' : 'no cumple';
                $update['estado'] = $estado;
                $update['sla'] = $sla;
                $update['sla_estado'] = $sla_estado;
                $update['fecha_cierre'] = $fecha_fin;
                $update['updated_at'] = $fecha_fin;
                Deuda::where("id", "=", $id)->update($update);
    
            }
        }

        if($estado == 'finalizado'){

            Session::flash('mensaje', 'Se grabó correctamente el registro');
            return Redirect()->route('digitacion');
        
        }else{

            Session::flash('mensaje', 'Se grabó correctamente el registro');
            return Redirect()->route('digitacion.digitar', [$idDeuda, 'dependiente']);
        
        }


    }

    public function cerrarDigitacion($idDeuda, $estado)
    {
        $deuda = Deuda::find($idDeuda);
        $feriados = Fechas::getFeriados();

        $cobro_id = $deuda->cobro_id; 

        $nomina = Cobro::find($cobro_id);

        $sla_plazo = $nomina->plazo_sla;
        $fecha_fin = date("Y-m-d H:i:s");

        $deudas = Deuda::where("codigo_agrupa", "=", $idDeuda)->get();
        
        if(($estado == 'finalizado') || ($estado == 'parcial'))
        {
            foreach($deudas as $deuda)
            {
                $id = $deuda->id;
                $fecha_recepcion = $deuda->fecha_recepcion;
                $created_at = $deuda->created_at;
                $fecha_inicio = (empty($fecha_recepcion)) ? $created_at : $fecha_recepcion;

                $sla = Fechas::getDiasHabiles($fecha_inicio, $fecha_fin, $feriados);
                $sla_estado = ($sla <= $sla_plazo) ? 'cumple' : 'no cumple';
                $update['estado'] = $estado;
                $update['sla'] = $sla;
                $update['sla_estado'] = $sla_estado;
                $update['fecha_cierre'] = $fecha_fin;
                $update['updated_at'] = $fecha_fin;
    
                Deuda::where("id", "=", $id)->update($update);
            }
        }

        Session::flash('mensaje', 'Se actualizó correctamente el registro');
        return Redirect()->route('digitacion');

    }


    // INICIO MÉTODOS MODIFICACIÓN DE REGISTROS
    public function modificar(Request $request)
    {
        $userOnLine = Auth::user();
        $usuarios = [];
        $rut = $request->input('rut');
        $poliza = $request->input('poliza');
        $estado = $request->input('estado');
        $usuario = $request->input('usuario');
        $categorias = ["suscripcion"];

        $nominas = Cobro::whereIn("categoria", $categorias)->get();
        $columnaEstados = EstadoModulo::getEstadosModulos('modificacion_manual');

        $users = Deuda::leftJoin("users", "users.id", "=", "deudas.user_id")
                        ->select("user_id", "users.name", "users.lastname")
                        ->whereIn("categoria", $categorias)
                        ->distinct("user_id")
                        ->get();

        $apps = App::where("key", "=", "digitación-detalle-campos-listado")->first();
        if(!empty($apps))
        {
            $matrizCamposListados = json_decode($apps->valor);
        }else{
            $matrizCamposListados = [];
        }

        if(empty($usuario))
        {
            foreach($users as $user)
            {
                array_push($usuarios, $user->user_id);
            }
            $usuario = (in_array($userOnLine->id, $usuarios)) ? $userOnLine->id : NULL;
        }

        $matrizCamposListados = [
                                    ["campo"=>"id", "titulo"=>"id", "dato"=>"numero"],
                                    ["campo"=>"poliza", "titulo"=>"poliza", "dato"=>"texto"],
                                    ["campo"=>"rut", "titulo"=>"Rut Empresa", "dato"=>"numero"],
                                    ["campo"=>"razon_social", "titulo"=>"Razón Social", "dato"=>"texto"],
                                    ["campo"=>"rut_2", "titulo"=>"Rut Persona", "dato"=>"numero"],
                                    ["campo"=>"nombres", "titulo"=>"Nombres", "dato"=>"texto"],
                                    ["campo"=>"apellidos_1", "titulo"=>"Apellido Pat", "dato"=>"texto"],
                                    ["campo"=>"apellidos_2", "titulo"=>"Apellido Mat", "dato"=>"texto"]
                                ];

        $datos = Deuda::with(['estadoTitulo'])->where("estado_id", "=", "4")
                    ->when(!empty($rut), function($query) use ($rut){  
                        $query->where("deudas.rut", "=", $rut);
                    })
                    ->when(!empty($poliza), function($query) use ($poliza){  
                        $query->where("deudas.poliza", "=", $poliza);
                    })
                    ->when(!empty($estado), function($query) use ($estado){  
                        $query->where("deudas.estado", "=", $estado);
                    })
                    ->when(!empty($usuario), function($query) use ($usuario){  
                        $query->where("deudas.user_id", "=", $usuario);
                    })
                    ->orderBy("rut", "asc")
                    ->paginate(20);


        return view('web.digitacion.modificar')
                            ->with('datos', $datos)
                            ->with('nominas', $nominas)
                            ->with('rut', $rut)
                            ->with('poliza', $poliza)
                            ->with('estado', $estado)
                            ->with('usuario', $usuario)
                            ->with('columnaEstados', $columnaEstados)
                            ->with('users', $users)
                            ->with('matrizCamposListados', $matrizCamposListados);
    }    

    public function modificarEditar($id)
    {

        $user = Auth::user();

        $matrizCampos = [];
        $matrizTitulos = [];
        $matrizTipoDatos = [];
        $matrizEditables = [];
        $matrizNulos = [];
        $matrizMatrices = [];
        $matrizOrigenes = [];
        $matrizImagenes = [];

        $matrizNuloCol = [];
        $matrizTipoInput = [];
        $matrizEnlacesSQLs = [];

        $deuda = Deuda::find($id);
        $cobro_id = $deuda->cobro_id;
        $cobro = Cobro::find($cobro_id);
        $origen = ["base", "actualizar"];
        $tipo = "entrada";

        $matrizTiposInputs = [
            "texto" => "text",
            "fecha" => "date",
            "decimal" => "number",
            "numero" => "number",
            "rut" => "number"
        ];

        $columnasCantidad = ColumnaNomina::where('columna_nominas.cobro_id', $cobro_id)
                                ->where('columna_nominas.tipo', $tipo)
                                ->where('columna_nominas.modulo', 'deudas')
                                ->where('columna_nominas.estado_id', 1)
                                ->where('columna_nominas.editable', '1')
                                ->whereIn('columna_nominas.origen', $origen)
                                ->count();

        $columnas = ColumnaNomina::getColunaNominaActivoEditable($cobro_id, $tipo, $origen);

        if($columnasCantidad == 0)
        {
            Session::flash('mensaje', 'Debe realizar la configuración de los campos editables.');
            return Redirect()->route('digitacion.modificar');
        }

        foreach($columnas as $columna)
        {
            array_push($matrizCampos, $columna->nombre);
            array_push($matrizTitulos, $columna->titulo);
            array_push($matrizTipoDatos, $columna->tipo_dato);
            array_push($matrizEditables, $columna->editable);
            array_push($matrizNulos, $columna->nulo);
            array_push($matrizMatrices, $columna->valor_matriz);
            array_push($matrizOrigenes, $columna->origen);
            array_push($matrizNuloCol, $columna->nulo);
            array_push($matrizTipoInput, $columna->tipo_input);
            array_push($matrizEnlacesSQLs, $columna->enlace_sql);

        }

        $detalle = Deuda::select($matrizCampos)->where("deudas.id", "=", $id)->first();

        if(!empty($deuda->imagen_1)){
            array_push($matrizImagenes, $deuda->imagen_1);
        }
        if(!empty($deuda->imagen_2)){
            array_push($matrizImagenes, $deuda->imagen_2);
        }
        if(!empty($deuda->imagen_3)){
            array_push($matrizImagenes, $deuda->imagen_3);
        }
        if(!empty($deuda->imagen_4)){
            array_push($matrizImagenes, $deuda->imagen_4);
        }

        return view('web.digitacion.modificar-editar', compact('matrizTiposInputs'))
                            ->with('cobro', $cobro)
                            ->with('deuda', $deuda)
                            ->with('detalle', $detalle)
                            ->with('matrizCampos', $matrizCampos)
                            ->with('matrizTitulos', $matrizTitulos)
                            ->with('matrizTipoDatos', $matrizTipoDatos)
                            ->with('matrizEditables', $matrizEditables)
                            ->with('matrizNulos', $matrizNulos)
                            ->with('matrizMatrices', $matrizMatrices)
                            ->with('matrizOrigenes', $matrizOrigenes)
                            ->with('matrizImagenes', $matrizImagenes)
                            ->with('matrizNuloCol', $matrizNuloCol)
                            ->with('matrizTipoInput', $matrizTipoInput)
                            ->with('matrizEnlacesSQLs', $matrizEnlacesSQLs);
    }

    public function procesoEditar(Request $request)
    {
        $select = [];
        $request = $request->all();
        $idDeuda = $request["id"];

        $cerrarModificacion = (isset($request['cerrar_modificacion'])) ? true : false;
        
        unset($request["id"]);
        unset($request["_token"]);

        $select = array_keys($request);

        $deudaBit = Deuda::find($idDeuda);

        $cobroId = $deudaBit->cobro_id;
        $poliza = $deudaBit->poliza;
        $periodo = $deudaBit->pediodo;
        $rut = $deudaBit->rut;
        $rut_2 = $deudaBit->rut_2;

        $deuda = Deuda::select($select)->find($idDeuda);
        
        if($cerrarModificacion == true)
        {
            $request["estado_id"] = 1;
        }
        $request["updated_at"] = NOW();

        Deuda::where("id", "=", $idDeuda)->update($request);
        $deudaPos = Deuda::select($select)->find($idDeuda);

        $matrizModificacion = [
            "anterior" => $deuda,
            "actual" => $deudaPos,
        ];

        //INICIO Generar registro de bitácora
        $bitacoraTipo = BitacoraTipo::where("clasificacion", "=", "modificación-manual-registros")->where("cobro_id", "=", $cobroId)->first();

        if(!empty($rut))
        {
            $rutBitacora = $rut;

        }elseif(!empty($rut_2))
        {
            $rutBitacora = $rut_2;
        }

        $glosa = "Id Registro: $idDeuda Rut: $rutBitacora Póliza/Contrato: $poliza";

        $datoBitacora = [
            'bitacora_tipo_id' => $bitacoraTipo->id,
            'categoria' => $bitacoraTipo->descripcion,
            'fecha' => NOW(),
            'glosa' => $glosa,
            'parametro1' => $periodo,
            'parametro2' => $poliza,
            'parametro3' => NULL,
            'parametro4' => NULL,
            'rut' => $rutBitacora,
            'texto' => json_encode($matrizModificacion),
            'clasificacion' => 'manual',
            'modulo' => 'deuda',
            'modulo_id' => $idDeuda,
            'modulo_type' => 'App\Models\Deuda',
        ];
        Bitacora::createBitacora($datoBitacora);
        //FIN Generar registro de bitácora

        Session::flash('mensaje', 'Se grabó correctamente la actualización del registro.');
        return Redirect()->route('digitacion.modificar');
    

    }    
    // FIN MÉTODOS MODIFICACIÓN DE REGISTROS

    public function formUpload() 
    {
        $matrizInfoApp = [];

        $nominas = Cobro::orderBy("cobros.titulo", "asc")->get();
        $apps = App::where("key", "=", "página-digitación-form-upload")->first();
 
        if(!empty($apps))
        {
            $matrizInfoApp = json_decode($apps->valor);
        }

        return view('web.digitacion.form-upload', compact('matrizInfoApp'), compact('nominas'));
    }

    public function procesoUpload(Request $request): JsonResponse
    {

        $deudaId = NULL;
        $userOnlie = Auth::user();
        $archivos = [];
        $insert = [];
        $update = [];
        $fecha = date("Y-m-d");
        $periodoActual = date("Y-m-01");
        $nominaId = $request->input('nomina_id');
        $rutaStore = $request->input('rutaStore');
        $rut = $request->input('rut');
        $poliza = $request->input('poliza');
        $grupos = $request->input('grupo');

        try{

            $nomina = Cobro::find($nominaId);

            $procesoId = 26;//importar documentos para digitación
            $disco = Disco::where("proceso_id", "=", $procesoId)->where("cobro_id", "=", $nominaId)->first();
            $almacenamiento = new DiscoAlmacenamiento($disco);
            $disk = $almacenamiento->getDisco();

            $user_id = $userOnlie->id;
            $cobro_id = $nominaId;
            $empresa_id = $userOnlie->empresa_id;

            //Selecciono si existe subnomina para el período
            $subnominaActual = Subnomina::where("cobro_id", $nominaId)->where("periodo", $periodoActual)->first();
            if( !empty($subnominaActual) )
            {
                $subnomina_id = $subnominaActual->id;
            }else{
                //GENERA LA SUBNOMINA
                $subnomina = Subnomina::create([
                    'periodo' => $periodoActual,
                    'archivo' => "Digitación periodo " . $periodoActual,
                    'cantidad' => NULL,
                    'total' => NULL,
                    'asegurados' => NULL,
                    'empresas' => NULL,
                    'user_id' => $user_id,
                    'cobro_id' => $cobro_id,
                    'empresa_id' => $empresa_id,
                    'created_at' => NOW(),
                    'updated_at' => NOW()
                ]);
                $subnomina_id = $subnomina->id;
            }//FIN if( !empty($subnominaActual) )

        }catch(Exception $e){

            $respuesta['status'] = 'error';
            $respuesta['mensaje'] = 'Error 1: ' . $e->getMessage();

        }

        try{

            //Crear el registro en DEUDA
            $rutCliente = $rut;
            $dvCliente = Rut::obtieneDv($rut);
            $key = $rutCliente.$dvCliente.$poliza.$grupos;
            $estado = 'por digitar';
            $estado_id = 1;

            $insert['key'] = $key;
            $insert['poliza'] = $poliza;
            $insert['grupo'] = $grupos;
            $insert['periodo'] = $fecha;
            $insert['tipo_documento'] = 'sd';//Sin documento
            $insert['fecha_emision'] = $fecha;
            $insert['rut_2'] = $rutCliente;
            $insert['dv_2'] = $dvCliente;
            $insert['tipo_cobro'] = 'sin definir';
            $insert['tipo_cobranza'] = 'sin definir';
            $insert['estado'] = $estado;
            $insert['estado_id'] = $estado_id;
            $insert['user_id'] = $user_id;
            $insert['subnomina_id'] = $subnomina_id;
            $insert['cobro_id'] = $cobro_id;
            $insert['empresa_id'] = $empresa_id;
            $insert['created_at'] = NOW();
            $insert['updated_at'] = NOW();

            $deuda = Deuda::createDeuda($insert);

            $deudaId = $deuda->id;

        }catch(Exception $e){

            $respuesta['status'] = 'error';
            $respuesta['mensaje'] = 'Error 2: ' . $e->getMessage();

        }

        if(!empty($deudaId))
        {

            try{

                // Process each uploaded image
                foreach($request->file('files') as $archivo)
                {
                    $uniqid = uniqid();
                    $time = time();
                    $archivoNombre = $deudaId . '_' . $archivo->getClientOriginalName();

                    $archivo->move(public_path($rutaStore), $archivoNombre);
                    $disk->put($rutaStore.$archivoNombre, public_path($rutaStore.$archivoNombre));
                    
                    //Eliminar el archivo del servidor
                    unlink(public_path($rutaStore.$archivoNombre));

                    $archivos[] = $rutaStore.$archivoNombre;
                }

            }catch(Exception $e){

                $respuesta['status'] = 'error';
                $respuesta['mensaje'] = 'Error 3: ' . $e->getMessage();

            }
    
            try{
                //Actualizar el registro deuda según los archivos cargados
                if(count($archivos) >= 1)
                {
                    $update['imagen_1'] = $archivos[0];
                }
                if(count($archivos) >= 2)
                {
                    $update['imagen_2'] = $archivos[1];
                }
                if(count($archivos) >= 3)
                {
                    $update['imagen_3'] = $archivos[2];
                }
                if(count($archivos) >= 4)
                {
                    $update['imagen_4'] = $archivos[3];
                }
                Deuda::where("id", "=", $deudaId)->update($update);

                $respuesta['status'] = 'ok';
                $respuesta['mensaje'] = 'Proceso ejecutado con éxito';

            }catch(Exception $e){

                $respuesta['status'] = 'error';
                $respuesta['mensaje'] = 'Error 4: ' . $e->getMessage();

            }

        }else{

            $respuesta['status'] = 'nook';
            $respuesta['mensaje'] = 'No se pudo crear la solicitud de digitación';

        }
        return response()->json($respuesta);
    }

}
