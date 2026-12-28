<?php

namespace App\Http\Controllers;

use App\Models\App;
use App\Models\Cliente;
use App\Models\Columna;
use App\Models\Cobro;
use App\Models\ColumnaInforme;
use App\Models\ColumnaInformeDetalle;
use App\Models\ColumnaNomina;
use App\Models\RendicionRecaudador;
use App\Models\Grafico;
use App\Models\GraficoColumna;
use App\Rules\ValidaOrigenActualizaIndice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ConfiguracionController extends Controller
{

    //PERSONALIZA LAS COLUMNAS POR CLIENTE
    public function columnaClienteCrear($clienteId, $tipo)
    {

        $cliente = Cliente::find($clienteId);
        $cobroId = $cliente->cobro_id;
        $cobro = Cobro::where('id', $cobroId)->first();
        
        $columnableId = $clienteId;
        $columnableType = 'App\Models\Cliente';

        $columnas = ColumnaNomina::getColunmaNominaTodoCobroId($cobroId, "entrada");
        $columnaNominas = ColumnaNomina::getColunmaNominaTipoCliente($tipo, $cobroId, $columnableId, $columnableType);

        return view('web.configuracion.columna-cliente-create')
                                            ->with('columnaNominas', $columnaNominas)
                                            ->with('cliente', $cliente)
                                            ->with('cobro', $cobro)
                                            ->with('tipo', $tipo)
                                            ->with('url', NULL)
                                            ->with('columnas', $columnas);

    }

    public function columnaNominaEdit($idColumna, $tipo, $cobroId)
    {

        $columna = ColumnaNomina::find($idColumna);
        //$columnas = Columna::where('modulo', 'deudas')->orderBy("columnas.titulo", "ASC")->get();
        $columnaIds = [];
        $columnaNominas = ColumnaNomina::getColunmaNominaTipo("entrada", $cobroId);
        foreach($columnaNominas as $columnaNomina)
        {
            if($columnaNomina->columna_id != 1 && $columnaNomina->columna_id != $columna->columna_id)
            {
                $columnaIds[] = $columnaNomina->columna_id;
            }
        }
        $columnas = Columna::whereIn('modulo', ['deudas', 'poliza_grupos'])->whereNotIn('id', $columnaIds)->orderBy("columnas.titulo", "ASC")->get();

        return view('web.configuracion.columna-nomina-ind-edit')
                                            ->with('columna', $columna)
                                            ->with('columnas', $columnas)
                                            ->with('columnaNominas', $columnaNominas)
                                            ->with('columnaIds', $columnaIds)
                                            ->with('tipo', $tipo)
                                            ->with('cobroId', $cobroId)
                                            ->with('url', NULL);

    }

    public function columnaNominaEditStore(Request $request)
    {
        $reglas = [
            'columna_id' => ['required'],
            'indice' => ['required'],
            'titulo' => ['required'],
            'origen' => ['required'],
            'filtro_exportar' => ['required'],
            'valor_fijo' => ['required_if:origen,fijo'],
            'grilla' => ['required'],
            'key' => ['required'],
            'nulo' => ['required'],
            'tipo_input' => ['required'],
            'editable' => ['required'],
            'formateo_entrada' => ['required_if:tipo,entrada', 'required_if:tipo,respuesta'],
            'formateo_salida' => ['required_if:tipo,salida'],
            'base_campo' => ['required_if:origen,base-poliza', 'required_if:origen,base-cliente', 'required_if:origen,base-recaudador'],
            'auxiliar_nombre' => ['required_if:origen,tabla-auxiliar', 'required_if:origen,tabla-auxiliar-actualiza'],
            'auxiliar_campo'  => ['required_if:origen,tabla-auxiliar', 'required_if:origen,tabla-auxiliar-actualiza'],
            'actualizar' => ['required'],
            'actualizar_campo' => ['required_if:actualizar,1'],
            'ancho_dato' => ['nullable', 'integer', 'min:1', 'max:4000'],
            'valor_matriz' => new ValidaOrigenActualizaIndice($request->input('origen'), $request->input('formateo_entrada'))
        ];

        $mensajes = [
            'indice.required' => 'El número indice es obligatorio.',
            'auxiliar_nombre.required_if' => 'Debes seleccionar el campo de la tabla que necesitas interpretar o utilizar como key',
            'auxiliar_campo.required_if' => 'Debes selecionar el campo de la tabla Auxiliar que necesitas mostrar o actualizar',
            'actualizar_campo.required_if' => 'Debes ingresar el nombre del campo'
        ];

        $request->validate($reglas, $mensajes);

        $request = $request->all();

        $tipo = $request['tipo'];
        $cobro_id = $request['cobro_id'];
        $id = $request['id'];
        $columna_id = $request['columna_id'];
        $indice = $request['indice'];
        $titulo = $request['titulo'];
        $formato = $request['formato'];
        $origen = $request['origen'];
        $filtro_exportar = $request['filtro_exportar'];
        $valor_fijo = $request['valor_fijo'];
        $ancho = $request['ancho'];
        $relleno = (isset($request['relleno'])) ? $request['relleno'] : NULL;
        $direccion = (isset($request['direccion'])) ? $request['direccion'] : NULL;
        $grilla = $request['grilla'];
        $key = $request['key'];
        $nulo = $request['nulo'];
        $tipo_input = $request['tipo_input'];
        $enlace_sql = $request['enlace_sql'];
        $valor_matriz = $request['valor_matriz'];
        $proceso = $request['proceso'];
        $editable = $request['editable'];
        $formateo_entrada = $request['formateo_entrada'];
        $formateo_salida = $request['formateo_salida'];
        $base_campo = $request['base_campo'];
        $auxiliar_nombre = $request['auxiliar_nombre'];
        $auxiliar_campo = $request['auxiliar_campo'];
        $actualizar = $request['actualizar'];
        $actualizar_campo = $request['actualizar_campo'];
        $estado_id = $request['estado_id'];
        $ancho_dato = $request['ancho_dato'];

        ColumnaNomina::where('id', $id)
                ->update([
                    'tipo' => $tipo,
                    'cobro_id' => $cobro_id,
                    'columna_id' => $columna_id,
                    'indice' => $indice,
                    'titulo' => $titulo,
                    'formato' => $formato,
                    'origen' => $origen,
                    'valor_fijo' => $valor_fijo,
                    'valor_matriz' => $valor_matriz,
                    'ancho' => $ancho,
                    'relleno' => $relleno,
                    'direccion' => $direccion,
                    'grilla' => $grilla,
                    'key' => $key,
                    'nulo' => $nulo,
                    'tipo_input' => $tipo_input,
                    'enlace_sql' => $enlace_sql,
                    'editable' => $editable,
                    'formateo_entrada' => $formateo_entrada,
                    'formateo_salida' => $formateo_salida,
                    'base_campo' => $base_campo,
                    'auxiliar_nombre' => $auxiliar_nombre,
                    'auxiliar_campo' => $auxiliar_campo,
                    'actualizar' => $actualizar,
                    'actualizar_campo' => $actualizar_campo,
                    'proceso' => $proceso,
                    'filtro_exportar' => $filtro_exportar,
                    'estado_id' => $estado_id,
                    'ancho_dato' => $ancho_dato,
                    'updated_at' => now()
                ]);

        return redirect()->route('configuracion.columna.nomina.listado', [$cobro_id, 'tipo='.$tipo])->with('mensaje', 'Preferencia creada, Título : '.$titulo.' - Origen : '.$origen.' - Tipo : '.$tipo);
    }

    public function columnaNominaCreate($tipo, $cobroId)
    {
        $columnaIds = [];
        $columnaNominas = ColumnaNomina::getColunmaNominaTipo("entrada", $cobroId, NULL, ['deudas', 'poliza_grupos']);
        foreach($columnaNominas as $columnaNomina)
        {
            $columnaIds[] = $columnaNomina->columna_id;
        }
        $columnas = Columna::whereIn('modulo', ['deudas', 'poliza_grupos'])->whereNotIn('id', $columnaIds)->orderBy("columnas.titulo", "ASC")->get();

        return view('web.configuracion.columna-nomina-ind-create')
                                            ->with('columnas', $columnas)
                                            ->with('columnaNominas', $columnaNominas)
                                            ->with('columnaIds', $columnaIds)
                                            ->with('tipo', $tipo)
                                            ->with('cobroId', $cobroId)
                                            ->with('url', NULL);

    }

    public function columnaNominaCreateStore(Request $request)
    {
        $reglas = [
            'columna_id' => ['required'],
            'indice' => ['required'],
            'titulo' => ['required'],
            'origen' => ['required'],
            'filtro_exportar' => ['required'],
            'valor_fijo' => ['required_if:origen,fijo'],
            'grilla' => ['required'],
            'key' => ['required'],
            'nulo' => ['required'],
            'tipo_input' => ['required'],
            'editable' => ['required'],
            'formateo_entrada' => ['required_if:tipo,entrada', 'required_if:tipo,respuesta'],
            'formateo_salida' => ['required_if:tipo,salida'],
            'base_campo' => ['required_if:origen,base-poliza', 'required_if:origen,base-cliente', 'required_if:origen,base-recaudador'],
            'auxiliar_nombre' => ['required_if:origen,tabla-auxiliar'],
            'auxiliar_campo' => ['required_if:origen,tabla-auxiliar'],
            'auxiliar_nombre' => ['required_if:origen,tabla-auxiliar-actualiza'],
            'auxiliar_campo' => ['required_if:origen,tabla-auxiliar-actualiza'],            
            'actualizar_campo' => ['required_if:actualizar,1'],
        ]
            ;
        
        $mensajes = [
            'indice.required' => 'El número indice es obligatorio.',
            'auxiliar_nombre.required_if' => 'Debes seleccionar el campo de la tabla que necesitas interpretar o utilizar como key',
            'auxiliar_campo.required_if' => 'Debes selecionar el campo de la tabla Auxiliar que necesitas mostrar o actualizar',
            'actualizar_campo.required_if' => 'Debes ingresar el nombre del campo'
        ];

        $request->validate($reglas, $mensajes);

        $request = $request->all();
        $tipo = $request['tipo'];
        $cobro_id = $request['cobro_id'];
        $columna_id = $request['columna_id'];
        $indice = $request['indice'];
        $titulo = $request['titulo'];
        $formato = $request['formato'];
        $origen = $request['origen'];
        $filtro_exportar = $request['filtro_exportar'];
        $valor_fijo = $request['valor_fijo'];
        $ancho = $request['ancho'];
        $grilla = $request['grilla'];
        $key = $request['key'];
        $nulo = $request['nulo'];
        $tipo_input = $request['tipo_input'];
        $enlace_sql = $request['enlace_sql'];
        $valor_matriz = $request['valor_matriz'];
        $editable = $request['editable'];
        $formateo_entrada = $request['formateo_entrada'];
        $formateo_salida = $request['formateo_salida'];
        $base_campo = $request['base_campo'];
        $auxiliar_nombre = $request['auxiliar_nombre'];
        $auxiliar_campo = $request['auxiliar_campo'];
        $actualizar = $request['actualizar'];
        $actualizar_campo = $request['actualizar_campo'];        
        $estado_id = $request['estado_id'];
        $columnable_type = 'App\Models\Deuda';
        $modulo = 'deudas';
        
        ColumnaNomina::create([
                    'modulo' => $modulo,
                    'tipo' => $tipo,
                    'cobro_id' => $cobro_id,
                    'columna_id' => $columna_id,
                    'indice' => $indice,
                    'titulo' => $titulo,
                    'formato' => $formato,
                    'origen' => $origen,
                    'valor_fijo' => $valor_fijo,
                    'valor_matriz' => $valor_matriz,
                    'ancho' => $ancho,
                    'grilla' => $grilla,
                    'key' => $key,
                    'nulo' => $nulo,
                    'tipo_input' => $tipo_input,
                    'enlace_sql' => $enlace_sql,
                    'editable' => $editable,
                    'formateo_entrada' => $formateo_entrada,
                    'formateo_salida' => $formateo_salida,
                    'base_campo' => $base_campo,
                    'auxiliar_nombre' => $auxiliar_nombre,
                    'auxiliar_campo' => $auxiliar_campo,
                    'actualizar' => $actualizar,
                    'actualizar_campo' => $actualizar_campo,                    
                    'estado_id' => $estado_id,
                    'columnable_id' => $columna_id,
                    'columnable_type' => $columnable_type,
                    'filtro_exportar' => $filtro_exportar,
                    'updated_at' => now()
                ]);

        return redirect()->route('configuracion.columna.nomina.listado', $cobro_id)->with('mensaje', 'Preferencia creada, Título : {$titulo} - Origen : {$origen} - Tipo : {$tipo}');
        //return redirect()->route('configuracion.columna.nomina', [$tipo, $cobro_id])->with('mensaje', 'Preferencia creada');

    }

    public function columnaNomina(string $tipo, int $cobro_id)
    {

        if($tipo == 'rendicion')
        {
            $rendicionRecaudador = RendicionRecaudador::where('id', $cobro_id)->first();
            $cobro = [];
            $empresa_id = Auth::user()->empresa_id;
        }else{
            $cobro = Cobro::where('id', $cobro_id)->first();
            $empresa_id = $cobro->empresa_id;
            $rendicionRecaudador = [];
        }

        $modulo1 = ['deudas'];
        $modulo2 = ['deudas', 'poliza_grupos'];
        $modulo3 = ['rendiciones'];
        
        $informeId = Request()->input('informeId');
        $hojaF = Request()->input('hoja');
        $origen = Request()->input('origen');
        $titulo = Request()->input('titulo');
        $nuevos = Request()->input('nuevos');
        $idsExcluir = [];

        if($tipo == 'rendicion')
        {
            $columIds = ColumnaNomina::select("columna_id")
                                        ->where("rendicion_recaudador_id", "=", $cobro_id)
                                        ->where("tipo", "=", $tipo)
                                        ->where("estado_id", "=", 1)
                                        ->get();
        }else{
            $columIds = ColumnaNomina::select("columna_id")
                                        ->where("cobro_id", "=", $cobro_id)
                                        ->where("tipo", "=", $tipo)
                                        ->where("estado_id", "=", 1)
                                        ->get();
        }
        foreach($columIds as $columId)
        {
            array_push($idsExcluir, $columId->columna_id);
        }

        if($tipo == 'entrada')
        {
            $columnas = ColumnaNomina::getColunmaNominaTipoAll($modulo2);
            $columnasNews = ColumnaNomina::getColunmaNominaTipoAll($modulo2, $idsExcluir);

        }elseif($tipo == 'rendicion')
        {
            $columnas = ColumnaNomina::getColunmaNominaTipoAll($modulo3);
            $columnasNews = ColumnaNomina::getColunmaNominaTipoAll($modulo3, $idsExcluir);

        }else{
            $columnas = ColumnaNomina::getColunmaNominaTipo('entrada', $cobro->id, NULL, $modulo2);
            $columnasNews = ColumnaNomina::getColunmaNominaTipo('entrada', $cobro->id, NULL, $modulo2);

        }

        $hojas = ColumnaNomina::select('columna_nominas.hoja_excel')
                                ->where('columna_nominas.cobro_id', $cobro_id)
                                ->whereNotNull('columna_nominas.hoja_excel')
                                ->whereIn('columna_nominas.modulo', $modulo2)
                                ->where('columna_nominas.estado_id', 1)
                                ->groupBy('columna_nominas.hoja_excel')
                                ->orderBy('columna_nominas.hoja_excel', 'asc')
                                ->get();

        if($tipo == 'rendicion')
        {
            $columnaNominas = ColumnaNomina::getColunmaNominaTipoModulo('rendiciones', $tipo, 1, $cobro_id, $hojaF, ["base"]);
            $maxIndice = ColumnaNomina::getColunmaMaxIndiceModulo('rendiciones', $tipo, 1, $cobro_id, $hojaF, ["base"]);
        }else{
            $columnaNominas = ColumnaNomina::getColunmaNominaTipo($tipo, $cobro->id, $hojaF, $modulo2);
            $maxIndice = ColumnaNomina::getColunmaMaxIndice($tipo, $cobro->id, $hojaF);
        }

        return view('web.configuracion.columna-nomina-create')
                                            ->with('columnaNominas', $columnaNominas)
                                            ->with('url', NULL)
                                            ->with('cobro', $cobro)
                                            ->with('rendicionRecaudador', $rendicionRecaudador)
                                            ->with('empresa_id', $empresa_id)
                                            ->with('tipo', $tipo)
                                            ->with('origen', $origen)
                                            ->with('titulo', $titulo)
                                            ->with('columnas', $columnas)
                                            ->with('columnasNews', $columnasNews)
                                            ->with('informeId', $informeId)
                                            ->with('hojas', $hojas)
                                            ->with('hojaF', $hojaF)
                                            ->with('nuevos', $nuevos)
                                            ->with('maxIndice', $maxIndice);

    }

    public function columnaNominaStore(Request $request)
    {

        $reglas = [
            'columna_id.*' => ['nullable'],
            'titulo.*' => ['required_with:columna_id.*'],
            'indice.*' => ['required_with:columna_id.*'],
        ];

        $mensajes = [
            'titulo.*.required_with' => 'Obligatorio',
            'indice.*.required_with' => 'Obligatorio',
        ];
        
        $request->validate($reglas, $mensajes);
        
        $request = $request->all();
        $informeId = (isset($request['informeId'])) ? $request['informeId'] : NULL;
        $cobro_id = $request['cobro_id'];
        $rendicion_recaudador_id = (isset($request['rendicion_recaudador_id'])) ? $request['rendicion_recaudador_id'] : NULL;
        $empresa_id = $request['empresa_id'];
        $url = $request['url'];
        $tipo = $request['tipo'];
        if($tipo == 'rendicion')
        {
            $modulo = 'rendiciones';
        }else{
            $modulo = 'deudas';
        }
        $categoria = (isset($request['categoria'])) ? $request['categoria'] : 'cliente';
        $id = $request['id'];
        $columna_id = $request['columna_id'];
        $indice = $request['indice'];
        $titulo = $request['titulo'];
        $nulo = (!isset($request['nulo'])) ? '1' : $request['nulo'];

        if($tipo == 'reporte')
        {
            $columnable_type = 'App\\Models\\ColumnaInforme';
        }elseif($tipo == 'rendicion')
        {
            $columnable_type = 'App\\Models\\RendicionRecaudador';
        }else{
            $columnable_type = $request['columnable_type'];//App\Models\Cliente
        }
        
        for ($i = 0 ; $i < count($columna_id) ; $i++)
        { 
            $formato = (!isset($request['formato'][$i])) ? NULL : $request['formato'][$i];
            $formateo_entrada = (!isset($request['formateo_entrada'][$i])) ? NULL : $request['formateo_entrada'][$i];
            $formateo_salida = (!isset($request['formateo_salida'][$i])) ? NULL : $request['formateo_salida'][$i];
            $origen = (!isset($request['origen'][$i])) ? 'base' : $request['origen'][$i];
            $valor_fijo = (!isset($request['valor_fijo'][$i])) ? NULL : $request['valor_fijo'][$i];
            $ancho = (!isset($request['ancho'][$i])) ? NULL : $request['ancho'][$i];
            $inicio = (!isset($request['inicio'][$i])) ? NULL : $request['inicio'][$i];
            $grilla = (!isset($request['grilla'][$i])) ? 'no' : $request['grilla'][$i];
            $key = (!isset($request['key'][$i])) ? 'no' : $request['key'][$i];
            $editable = (!isset($request['editable'][$i])) ? '1' : $request['editable'][$i];
            $hoja_excel = (!isset($request['hoja_excel'][$i])) ? NULL : $request['hoja_excel'][$i];
            $nulo = (!isset($request['nulo'][$i])) ? '1' : $request['nulo'][$i];
            $key_cuadratura = (!isset($request['key_cuadratura'][$i])) ? '1' : $request['key_cuadratura'][$i];

            if( $id[$i] == 0 )
            {

                if( ($id[$i] == 0) && !empty($columna_id[$i]) && !empty($titulo[$i]) )
                {

                    if( ($tipo != 'reporte') && $columnable_type == 'App\Models\Cliente')
                    {
                        $columna_ide = $request['clienteId'];

                    }elseif( ($tipo == 'reporte') && $columnable_type == 'App\Models\ColumnaInforme')
                    {
                        $columna_ide = $informeId;

                    }elseif( ($tipo == 'rendicion') && $columnable_type == 'App\Models\RendicionRecaudador')
                    {
                        $columna_ide = $cobro_id;    

                    }else
                    {
                        $columna_ide = $columna_id[$i];
                    }

                    ColumnaNomina::insert([
                        'modulo' => $modulo,
                        'tipo' => $tipo,
                        'cobro_id' => $cobro_id,
                        'columna_id' => $columna_id[$i],
                        'rendicion_recaudador_id' => $rendicion_recaudador_id,
                        'indice' => $indice[$i],
                        'titulo' => $titulo[$i],
                        'formato' => $formato,
                        'formateo_entrada' => $formateo_entrada,
                        'formateo_salida' => $formateo_salida,
                        'origen' => $origen,
                        'valor_fijo' => $valor_fijo,
                        'ancho' => $ancho,
                        'inicio' => $inicio,
                        'grilla' => $grilla,
                        'key' => $key,
                        'key_cuadratura' => $key_cuadratura,
                        'nulo' => $nulo,
                        'editable' => $editable,
                        'hoja_excel' => $hoja_excel,
                        'columnable_id' => $columna_ide,
                        'columnable_type' => $columnable_type,
                        'categoria' => $categoria,
                        'empresa_id' => $empresa_id,
                        'created_at' => NOW(),
                        'updated_at' => NOW()
                    ]);

                }

            }elseif( $id[$i] > 0 )
            {

                if( ($tipo != 'reporte') && $columnable_type == 'App\Models\Cliente')
                {
                    $columna_ide = $request['clienteId'];

                }elseif( ($tipo == 'reporte') && $columnable_type == 'App\Models\ColumnaInforme')
                {
                    $columna_ide = $informeId;

                }elseif( ($tipo == 'rendicion') && $columnable_type == 'App\Models\RendicionRecaudador')
                {
                    $columna_ide = $cobro_id;      

                }else
                {
                    $columna_ide = $columna_id[$i];
                }

                ColumnaNomina::where('id', $id[$i])
                    ->update([
                    'modulo' => $modulo,
                    'tipo' => $tipo,
                    'cobro_id' => $cobro_id,
                    'rendicion_recaudador_id' => $rendicion_recaudador_id,
                    'columna_id' => $columna_id[$i],
                    'indice' => $indice[$i],
                    'titulo' => $titulo[$i],
                    'formato' => $formato,
                    'formateo_entrada' => $formateo_entrada,
                    'formateo_salida' => $formateo_salida,
                    'origen' => $origen,
                    'valor_fijo' => $valor_fijo,
                    'ancho' => $ancho,
                    'inicio' => $inicio,
                    'grilla' => $grilla,
                    'key' => $key,
                    'key_cuadratura' => $key_cuadratura,
                    'nulo' => $nulo,
                    'editable' => $editable,
                    'hoja_excel' => $hoja_excel,
                    'columnable_id' => $columna_ide,
                    'columnable_type' => $columnable_type,
                    //'estado_id' => $estado_id,
                    'updated_at' => NOW()
                ]);

            }
        }
                
        $mensaje = 'Preferencias agregadas: ' . count($columna_id);

        if( !empty($url)){
            return redirect($url)->with('mensaje', $mensaje);
        }else{
            return redirect()->route('cobros', $empresa_id)->with('mensaje', $mensaje);
        }

    }

    public function columnaNominaListado($cobro_id)
    {

        $cobro = Cobro::where('id', $cobro_id)->first();
        $tipo = Request()->input('tipo');
        $tipo = (empty($tipo)) ? 'entrada' : $tipo;
        $origen = Request()->input('origen');
        $titulo = Request()->input('titulo');
        $hoja = Request()->input('hoja');

        $hojas = ColumnaNomina::select('columna_nominas.hoja_excel')
                                ->where('columna_nominas.cobro_id', $cobro_id)
                                ->whereNotNull('columna_nominas.hoja_excel')
                                ->where('columna_nominas.modulo', 'deudas')
                                ->where('columna_nominas.estado_id', 1)
                                ->groupBy('columna_nominas.hoja_excel')
                                ->orderBy('columna_nominas.hoja_excel', 'asc')
                                ->get();

        $columnaNominas = ColumnaNomina::leftJoin('columnas', 'columnas.id', 'columna_nominas.columna_id')
                                ->select(
                                    'columna_nominas.id',
                                    'columna_nominas.columna_id',
                                    'columna_nominas.indice',
                                    'columna_nominas.titulo as titulo_nomina',
                                    'columna_nominas.tipo',
                                    'columna_nominas.origen',
                                    'columna_nominas.valor_fijo',
                                    'columna_nominas.ancho',
                                    'columna_nominas.nulo as esnulo',
                                    'columna_nominas.grilla',
                                    'columna_nominas.key',
                                    'columna_nominas.estado_id',
                                    'columna_nominas.proceso',
                                    'columna_nominas.formateo_entrada',
                                    'columna_nominas.formateo_salida',
                                    'columna_nominas.formateo_matriz',
                                    'columna_nominas.editable',
                                    'columna_nominas.hoja_excel',
                                    'columnas.id as id_columna',                                    
                                    'columnas.titulo as titulo',
                                    'columnas.nombre as nombre',
                                    'columnas.posicion as posicion',
                                    'columnas.nulo',
                                    'columnas.tipo_dato',
                                    'columnas.largo',
                                    'columnas.matriz',
                                )
                                ->where('columna_nominas.cobro_id', $cobro_id)
                                ->where('columna_nominas.modulo', 'deudas')
                                ->when(!empty($tipo), fn ($query) => 
                                    $query->where('columna_nominas.tipo', '=', $tipo)
                                )
                                ->when(!empty($origen), fn ($query) => 
                                    $query->where('columna_nominas.origen', '=', $origen)
                                )
                                ->when(!empty($titulo), fn ($query) => 
                                    $query->where('columna_nominas.titulo', 'LIKE', '%'.$titulo.'%')
                                    //->orWhere('columnas.titulo', 'LIKE', '%'.$titulo.'%')
                                )
                                ->where('columna_nominas.estado_id', 1)//1=activo
                                ->orderBy('columna_nominas.indice', 'asc')
                                ->orderBy('columna_nominas.origen', 'asc')
                                ->get();

        return view('web.configuracion.columna-nomina-listado')
                            ->with('cobro', $cobro)
                            ->with('tipo', $tipo)
                            ->with('origen', $origen)
                            ->with('titulo', $titulo)
                            ->with('hoja', $hoja)
                            ->with('hojas', $hojas)
                            ->with('columnaNominas', $columnaNominas);

    }

    public function columnaInforme($tipo, $cobro_id, $informe_id)
    {

        $cobro = Cobro::where('id', $cobro_id)->first();

        $empresa_id = $cobro->empresa_id;

        $columnas = Columna::where('modulo', 'deudas')->get();

        $columnaInforme = ColumnaInforme::where('id', $informe_id)->first();

        if(!empty($columnaInforme))
        {
            $titulo = $columnaInforme->titulo;
            $titulo_reporte = $columnaInforme->titulo_reporte;
            $ruta_disco = $columnaInforme->ruta_disco;
            $metodo_entrega = $columnaInforme->metodo_entrega;
            $formato = $columnaInforme->formato;
            $separador = $columnaInforme->separador;
            $hojas_excel = json_decode($columnaInforme->hojas_excel);
        }else
        {
            $titulo = NULL;
            $titulo_reporte = NULL;
            $ruta_disco = NULL;
            $metodo_entrega = NULL;
            $formato = NULL;
            $separador = NULL;
            $hojas_excel = [];
        }

        $columnaNominas = ColumnaInformeDetalle::getColunmaInformeDetalleTipo($tipo, $cobro_id, $informe_id);

        return view('web.configuracion.columna-informe-create')
                                            ->with('informe_id', $informe_id)                                    
                                            ->with('titulo', $titulo)
                                            ->with('titulo_reporte', $titulo_reporte)
                                            ->with('ruta_disco', $ruta_disco)
                                            ->with('metodo_entrega', $metodo_entrega)
                                            ->with('formato', $formato)
                                            ->with('separador', $separador)
                                            ->with('hojas_excel', $hojas_excel)
                                            ->with('columnaNominas', $columnaNominas)
                                            ->with('url', NULL)
                                            ->with('cobro', $cobro)
                                            ->with('empresa_id', $empresa_id)
                                            ->with('tipo', $tipo)
                                            ->with('columnas', $columnas);

    }

    public function columnaInformeStore(Request $request)
    {

        $request = $request->all();

        $cobro_id = $request['cobro_id'];

        $cobro = Cobro::where('id', $cobro_id)->first();
        
        $empresa_id = $cobro->empresa_id;

        $url = $request['url'];

        $columnable_type = 'App\Models\Deuda';
        $estado_id = 1;
        $modulo = 'deudas';
        $tipo = $request['tipo'];
        $estado_id = $request['estado_id'];
        $cobro_id = $request['cobro_id'];
        $informe_id = $request['informe_id'];
        $titulo = $request['titulo'];
        $titulo_reporte = $request['titulo_reporte'];
        $metodo_entrega = $request['metodo_entrega'];
        $ruta_disco = $request['ruta_disco'];
        $formato = $request['formato'];
        $separador = $request['separador'];
        $hojas_excel = (isset($request['hojas_excel'])) ? $request['hojas_excel'] : [];
        $hojas = [];

        foreach($hojas_excel as $hoja)
        {
            if(!empty($hoja))
            {
                $hojas[] = $hoja;
            }
        }

        if($informe_id == 0){

            ColumnaInforme::create([
                            'cobro_id' => $cobro_id,
                            'tipo' => $tipo,
                            'titulo' => $titulo,
                            'titulo_reporte' => $titulo_reporte,
                            'hojas_excel' => json_encode($hojas),
                            'metodo_entrega' => $metodo_entrega,
                            'ruta_disco' => $ruta_disco,
                            'formato' => $formato,
                            'separador' => $separador,
                            'estado_id' => $estado_id,
                            'created_at' => now(),
                            'updated_at' => now()
                        ]);

        }elseif($informe_id > 0){

            ColumnaInforme::where('id', '=', $informe_id)
                        ->update([
                            'cobro_id' => $cobro_id,
                            'titulo' => $titulo,
                            'titulo_reporte' => $titulo_reporte,
                            'metodo_entrega' => $metodo_entrega,
                            'ruta_disco' => $ruta_disco,
                            'formato' => $formato,
                            'separador' => $separador,
                            'hojas_excel' => json_encode($hojas),
                            'created_at' => now(),
                            'updated_at' => now()
                        ]);

        }

        $mensaje = 'Se han modificado las preferencias del informe.';
        if( !empty($url)){
            
            return redirect($url)->with('mensaje', $mensaje);

        }else{

            return redirect()->route('cobros', $empresa_id)->with('mensaje', $mensaje);
        
        }

    }

    /* MÉTODOS PARA GESTIONAR LOS GRÁFICOS Y LAS COLUMNAS DE LOS GRÁFICOS */
    public function graficoCreate($cobroId)
    {
        return view('web.graficos.create')->with('cobroId', $cobroId);
    }

    public function graficoCreateProceso(Request $request)
    {

        $reglas = [
            'titulo' => ['required'],
            'tipo' => ['required'],
            'colores' => ['required'],
            'alto' => ['required', 'integer', 'between:250,500'],
            'espacio' => ['required', 'integer', 'between:3,12'],
            'tituloX' => ['required_if:tipo,line,bar'],
            'tituloY' => ['required_if:tipo,line,bar'],
            'limite_registros' => ['required', 'integer', 'between:5,45'],
            'estado_id' => ['required'],
        ];

        $request->validate($reglas);
        
        $cobroId = $request->input('cobroId');
        $titulo = $request->input('titulo');
        $tipo = $request->input('tipo');
        $colores = $request->input('colores');
        $alto = $request->input('alto');
        $espacio = $request->input('espacio');
        $tituloX = $request->input('tituloX');
        $tituloY = $request->input('tituloY');
        $limite_registros = $request->input('limite_registros');
        $estado_id = $request->input('estado_id');

        Grafico::create([
            'titulo' => $titulo,
            'tipo' => $tipo,
            'colores' => $colores,
            'alto' => $alto,
            'espacio' => $espacio,
            'tituloX' => $tituloX,
            'tituloY' => $tituloY,
            'limite_registros' => $limite_registros,
            'estado_id' => $estado_id,
          	'columnable_id' => $cobroId,
        	'columnable_type' => 'App\\Models\\Cobro',
            'created_at' => now(),
            'updated_at' => now()
        ]);
                
        $mensaje = 'Gráfico ' . ucwords($titulo) . ' creado con éxito.';
        return redirect()->route('cobros.configuracion', $cobroId)->with('mensaje', $mensaje);

    } 

    public function graficoEditar($graficoId)
    {
        $cobroId = request()->input('cobroId');
        $grafico = Grafico::where('id', '=', $graficoId)->first();
        return view('web.graficos.edit')->with('grafico', $grafico)->with('cobroId', $cobroId);
    }

    public function graficoEditarProceso(Request $request)
    {

        $reglas = [
            'titulo' => ['required'],
            'tipo' => ['required'],
            'colores' => ['required'],
            'alto' => ['required', 'integer', 'between:250,500'],
            'espacio' => ['required', 'integer', 'between:3,12'],
            'tituloX' => ['required_if:tipo,line,bar'],
            'tituloY' => ['required_if:tipo,line,bar'],
            'limite_registros' => ['required', 'integer', 'between:5,45'],
            'estado_id' => ['required'],
        ];

        $request->validate($reglas);
        
        $cobroId = $request->input('cobroId');
        $graficoId = $request->input('graficoId');
        $titulo = $request->input('titulo');
        $tipo = $request->input('tipo');
        $colores = $request->input('colores');
        $alto = $request->input('alto');
        $espacio = $request->input('espacio');
        $tituloX = $request->input('tituloX');
        $tituloY = $request->input('tituloY');
        $limite_registros = $request->input('limite_registros');
        $estado_id = $request->input('estado_id');

        Grafico::where('id', $graficoId)
            ->update([
                'titulo' => $titulo,
                'tipo' => $tipo,
                'colores' => $colores,
                'alto' => $alto,
                'espacio' => $espacio,
                'tituloX' => $tituloX,
                'tituloY' => $tituloY,
                'limite_registros' => $limite_registros,
                'estado_id' => $estado_id,
                'updated_at' => now()
        ]);
                
        $mensaje = 'Gráfico ' . ucwords($titulo) . ' modificado con éxito.';
        return redirect()->route('cobros.configuracion', $cobroId)->with('mensaje', $mensaje);

    }    

    public function graficoColumnaCreate($graficoId)
    {
        $cobroId = request()->input('cobroId');
        $grafico = Grafico::where('id', '=', $graficoId)->first();
        $columnas = ColumnaNomina::getColunmaNominaTipo('entrada', $cobroId);
        return view('web.graficos.create_columna')->with('grafico', $grafico)->with('columnas', $columnas)->with('cobroId', $cobroId);
    }

    public function graficoColumnaCreateProceso(Request $request)
    {

        $reglas = [
            'columna_id.*' => ['required'],
            'titulo.*' => ['required_with:columna_id.*'],
            'categoria.*' => ['required_with:columna_id.*'],
            'estado_id.*' => ['required_with:columna_id.*'],
        ];

        $mensajes = [
            'columna_id.*.required' => 'Obligatorio',
            'titulo.*.required_with' => 'Obligatorio',
            'categoria.*.required_with' => 'Obligatorio',
            'estado_id.*.required_with' => 'Obligatorio',
        ];
        
        $request->validate($reglas, $mensajes);

        $cobroId = $request->input('cobroId');
        $graficoId = $request->input('graficoId');
        $graficoTitulo = $request->input('graficoTitulo');
        $modulo = $request->input('modulo');

        $columnaIds = $request->input('columna_id');
        $titulos = $request->input('titulo');
        $categorias = $request->input('categoria');
        $estado_ids = $request->input('estado_id');

        for($i = 0 ; $i < count($columnaIds) ; $i++)
        {
            GraficoColumna::create([
                'modulo' => $modulo,
                'grafico_id' => $graficoId,
                'columna_id' => $columnaIds[$i],
                'titulo' => $titulos[$i],
                'indice' => ($i+1),
                'categoria' => $categorias[$i],
                'estado_id' => $estado_ids[$i],
                'created_at' => now(),
                'updated_at' => now()
            ]);

        }

        $mensaje = 'Atributos agregadas al gráfico: ' . $graficoTitulo; 
        return redirect()->route('cobros.configuracion', $cobroId)->with('mensaje', $mensaje);
    }

    public function graficoColumnaEditar($graficoId)
    {
        $cobroId = request()->input('cobroId');
        $grafico = Grafico::where('id', '=', $graficoId)->first();
        $graficoColumnas = GraficoColumna::getColunaGrafico($graficoId, 'deudas');
        $columnas = ColumnaNomina::getColunmaNominaTipo('entrada', $cobroId);
        return view('web.graficos.editar_columna')
                            ->with('grafico', $grafico)
                            ->with('columnas', $columnas)
                            ->with('graficoColumnas', $graficoColumnas)
                            ->with('cobroId', $cobroId);
    }

    public function graficoColumnaEditarProceso(Request $request)
    {

        $reglas = [
            'columna_id.*' => ['required'],
            'titulo.*' => ['required_with:columna_id.*'],
            'categoria.*' => ['required_with:columna_id.*'],
            'estado_id.*' => ['required_with:columna_id.*'],
        ];

        $mensajes = [
            'columna_id.*.required' => 'Obligatorio',
            'titulo.*.required_with' => 'Obligatorio',
            'categoria.*.required_with' => 'Obligatorio',
            'estado_id.*.required_with' => 'Obligatorio',
        ];
        
        $request->validate($reglas, $mensajes);

        $cobroId = $request->input('cobroId');
        $graficoId = $request->input('graficoId');
        $graficoTitulo = $request->input('graficoTitulo');
        $modulo = $request->input('modulo');

        $ids = $request->input('id');
        $columnaIds = $request->input('columna_id');
        $titulos = $request->input('titulo');
        $categorias = $request->input('categoria');
        $estado_ids = $request->input('estado_id');

        for($i = 0 ; $i < count($columnaIds) ; $i++)
        {
            GraficoColumna::where('id', '=', $ids[$i])
                ->update([
                    'modulo' => $modulo,
                    'grafico_id' => $graficoId,
                    'columna_id' => $columnaIds[$i],
                    'titulo' => $titulos[$i],
                    'indice' => ($i+1),
                    'categoria' => $categorias[$i],
                    'estado_id' => $estado_ids[$i],
                    'created_at' => now(),
                    'updated_at' => now()
            ]);
        }

        $mensaje = 'Atributos agregadas al gráfico: ' . $graficoTitulo; 
        return redirect()->route('cobros.configuracion', $cobroId)->with('mensaje', $mensaje);
    }


    /* INICIO MÉTODOS PARA LA CONFIGURACIÓN DE CUADRATURA */

    public function columnaCuadratura($renRecId)
    {

        $rendicionRecaudador = RendicionRecaudador::where('id', $renRecId)->first();

        $columnas = ColumnaNomina::getColunmaNominaTipo('entrada', 1, NULL, ['deudas']);

        $columnaNominas = ColumnaNomina::leftJoin('columnas', 'columnas.id', 'columna_nominas.columna_id')
                                ->select(
                                    'columna_nominas.id',
                                    'columna_nominas.campo_cuadratura',
                                    'columna_nominas.indice',
                                    'columna_nominas.titulo as titulo_nomina',
                                    'columna_nominas.ancho',
                                    'columna_nominas.inicio',
                                    'columna_nominas.estado_id',
                                    'columnas.id as id_columna',                                    
                                    'columnas.titulo as titulo',
                                    'columnas.nombre as nombre',
                                    'columnas.posicion as posicion'
                                )
                                ->where('columna_nominas.rendicion_recaudador_id', $renRecId)
                                ->where('columna_nominas.tipo', 'rendicion')
                                ->where('columna_nominas.key_cuadratura', 'si')
                                ->where('columna_nominas.modulo', 'rendiciones')
                                ->orderBy('columna_nominas.indice', 'asc')
                                ->get();

        return view('web.configuracion.columna-cuadratura')
                                            ->with('columnaNominas', $columnaNominas)
                                            ->with('columnas', $columnas)
                                            ->with('url', NULL)
                                            ->with('rendicionRecaudador', $rendicionRecaudador);

    }

    public function columnaCuadraturaStore(Request $request)
    {

        $reglas = [
            'campo_cuadratura.*' => ['required'],
            'key_cuadratura.*' => ['required']
        ];

        $mensajes = [
            'campo_cuadratura.*.required' => 'Obligatorio',
            'key_cuadratura.*.required' => 'Obligatorio'
        ];

        $request->validate($reglas, $mensajes);
   
        $request = $request->all();
        $ids = $request['id'];
        $campo_cuadratura = $request['campo_cuadratura'];

        for ($i = 0 ; $i < count($ids) ; $i++)
        { 
            $campo_cuadratura = (!isset($request['campo_cuadratura'][$i])) ? NULL : $request['campo_cuadratura'][$i];
            $key_cuadratura = (!isset($request['key_cuadratura'][$i])) ? 'si' : $request['key_cuadratura'][$i];
            ColumnaNomina::where('id', $ids[$i])->update(['campo_cuadratura' => $campo_cuadratura, 'key_cuadratura' => $key_cuadratura, 'updated_at' => now()]);
        }

        $mensaje = 'Campos para cuadratura asignados';
        return redirect()->route('recaudadores.rendiciones.index')->with('mensaje', $mensaje);

    }

    /* FIN MÉTODOS PARA LA CONFIGURACIÓN DE CUADRATURA */


    /* MÉTODOS PARA MOSTRAR VISTAS DE CONFIGURACIONES GENERALES DE DATOS */
    public function bitacoratipos()
    {
        return view('web.configuracion.bitacoratipos');
    }

    public function bandejas()
    {
        return view('web.configuracion.bandejas');
    }

    public function estados()
    {
        return view('web.configuracion.estados');
    }

    public function bancos()
    {
        return view('web.configuracion.bancos');
    }

    public function tipopersonas()
    {
        return view('web.configuracion.tipopersonas');
    }

    public function requerimientos()
    {
        return view('web.configuracion.requerimientos');
    }

    public function templates()
    {
        return view('web.configuracion.templates');
    }

    public function sucursales()
    {
        return view('web.configuracion.sucursales');
    }

    public function agrupadores()
    {
        return view('web.configuracion.agrupadores');
    }

    public function previsiones()
    {
        return view('web.configuracion.previsiones');
    }

    public function parentescos()
    {
        return view('web.configuracion.parentescos');
    }

    public function discos()
    {
        return view('web.configuracion.discos');
    }

    public function destinatarios()
    {
        return view('web.configuracion.destinatarios');
    }

    public function apps()
    {
        return view('web.configuracion.apps');
    }

    public function appsUpdate(Request $request)
    {
        
        $id = $request->input('id');
        $var0 = $request->input('var0');
        $var1 = $request->input('var1');
        $var2 = $request->input('var2');
        $url = $request->input('url');
        $update = [];
        $val = NULL;
        $appSelect = App::find($id);
        $campo_valores = !empty($appSelect->campo_valores) ? explode(',', $appSelect->campo_valores) : NULL;
        $tipo = $appSelect->tipo;



        if(($tipo == 'json-n-2') && !empty($var0))
        {

            foreach($var0 as $k => $value){
                foreach($campo_valores as $c => $campo_valor){
                    $i = "var" . $c;
                    $update[$k][$campo_valor] = $$i[$k];
                }
            }

            $val = json_encode($update);

        }elseif(($tipo == 'json-n-1') && !empty($var0))
        {

            foreach($var0 as $key => $value)
            {
                $update[$value] = $var1[$key];
            }
            
            $val = json_encode($update);
        
        }elseif(($tipo == 'json-n-0') && !empty($var0))
        {

            foreach($var0 as $key => $value)
            {
                if(!empty($var0[$key]))
                {
                    $update[] = $var0[$key];
                }
            }
            $val = json_encode($update);
        }elseif($tipo == 'unico'){

            $val = $var0[0];

        }

        $update = [];
        //dd($val);

        if(!empty($val))
        {
            $update['valor'] = $val;
        }
        $update['url'] = $url;
        $update['updated_at'] = NOW();

        App::where("id", "=", $id)->update($update);
        
        return redirect()->route('configuraciones.apps')->with('mensaje', 'Se realizó con éxito la actualización de la parametrización.');

    }

    public function auxiliares()
    {
        return view('web.configuracion.auxiliares');
    }

    public function columnas()
    {
        return view('web.configuracion.columnas');
    }

    public function recaudadores()
    {
        return view('web.configuracion.recaudadores');
    }

    public function polizas()
    {
        return view('web.configuracion.polizas');
    }

    public function polizasGrupos($idPol)
    {
        return view('web.configuracion.polizas-grupos', compact('idPol'));
    }

    public function procesosUsers()
    {
        return view('web.configuracion.procesos-users');
    }

    public function auditorias()
    {
        return view('web.configuracion.auditorias');
    }  
    
    public function auditoriasConceptos($auditoria_id)
    {
        return view('web.configuracion.auditorias-conceptos', compact('auditoria_id'));
    }

    public function bovedas()
    {
        return view('web.configuracion.bovedas');
    }
    
    public function globales()
    {
        return view('web.configuracion.globales');
    }    
    
    public function tasascambios()
    {
        return view('web.configuracion.tasascambios');
    }

    public function tareasProgramadas()
    {
        return view('web.configuracion.tareas-programadas');
    }

    public function codigos()
    {
        return view('web.configuracion.codigos');
    }
    
    public function codigosComprobantes()
    {
        return view('web.configuracion.codigos-comprobantes');
    }    
}