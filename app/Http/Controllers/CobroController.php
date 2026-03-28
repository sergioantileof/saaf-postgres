<?php

namespace App\Http\Controllers;

use App\Models\Cobro;
use App\Models\CobrosParametro;
use App\Models\ColumnaInforme;
use App\Models\ColumnaInformeDetalle;
use App\Models\ColumnaInformeFiltro;
use App\Models\ColumnaInformeHoja;
use App\Models\ColumnaNomina;
use App\Models\Grafico;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CobroController extends Controller
{

    public $urlLogo;

    public function __construct(){
        $this->urlLogo = env('APP_URL') . 'assets/images/brand-logos/' . env('LOGO_COMPROBANTE');
    }

    public function index($id)
    {
        return view('web.cobros.index')->with('id', $id);
    }

    public function comunicaciones($cobroId)
    {
        $nomina = Cobro::find($cobroId);
        $empresaId = $nomina->empresa_id;

        return view('web.cobros.comunicaciones')->with('cobroId', $cobroId)->with('empresaId', $empresaId);
    }
    
    public function comunicacionesCiclos($comunicacionId, $cobroId)
    {
        return view('web.cobros.comunicaciones_ciclos', compact('comunicacionId', 'cobroId'));
    }

    public function nominas()
    {
        return view('web.cobros.nominas');
    }
    
    public function nominaClonar($nominaId)
    {
        return view('web.cobros.nomina-clonar', compact('nominaId'));
    }

    public function nominaConfiguracionClonar($nominaId)
    {
        return view('web.cobros.nomina-configuracion-clonar', compact('nominaId'));
    }

    public function detalles($rut, $poliza, $fecha)
    {
        return view('web.cobros.detalles')->with('rut', $rut)->with('poliza', $poliza)->with('fecha', $fecha);
    }

    public function show($id, Cobro $cobro)
    {
        return view('web.cobros.show')->with('cobro', $cobro->find($id));
    }

    public function edit($id, Cobro $cobro)
    {
        return view('web.cobros.edit')->with('cobro', $cobro->with(['parametro'])->find($id));
    }

    public function update(Request $request, Cobro $cobro)
    {
        $rules = [
            'titulo' => 'required',
            'desde' => 'required',
            'hasta' => 'required',
            'importar' => 'required',
            'importar_formato' => 'required',
            'categoria' => 'required',
            'respuesta' => 'required',
            'respuesta_formato' => 'required',
            'respuesta_delimitador' => 'required',
            'disco_archivo' => 'required_if:importar,s3',
            'disco_ruta' => 'required_if:importar,s3',
            'disco_key' => 'required_if:importar,s3',
            'disco_clave' => 'required_if:importar,s3',
            'disco_nombre' => 'required_if:importar,s3',
            'disco_region' => 'required_if:importar,s3',
            'disco_url' => 'required_if:importar,s3',
            'reintento' => 'required',
            'agrupa' => 'required',
            'agrupa_por' => 'required_if:agrupa,si',
            'panel' => 'required',
            'email_empresa' => 'required',
            'email_cliente' => 'required',
            'email_intermediario' => 'required',
            'actualiza_cartera' => 'required',
            'plazo_sla' => 'required',
            'tipo_documento' => 'required',
            'recauda' => 'required',
            'imagenes' => 'required',
            'imagenes_ruta' => 'required_if:imagenes,1',
            'observacion_importacion' => 'required_if:aprobacion_importacion,1',
            'agrupador_alto' => 'required',
            'limite_descarga' => 'required',
        ];

        $mensajes = [
            'imagenes_ruta.required_if' => 'La ruta de imagen es obligatoria',
            'observacion_importacion.required_if' => 'Debes agregar la observación del archivo a importar'            
        ];

        $request->validate($rules, $mensajes);

        $request = $request->all();

        Cobro::where('id', $request['id'])
                    ->update([		
                        'titulo' => $request['titulo'],
                        'desde' => $request['desde'],
                        'hasta' => $request['hasta'],
                        'importar' => $request['importar'],
                        'importar_formato' => $request['importar_formato'],
                        'categoria' => $request['categoria'],
                        'respuesta' => $request['respuesta'],
                        'respuesta_formato' => $request['respuesta_formato'],
                        'respuesta_delimitador' => $request['respuesta_delimitador'],
                        'reintento' => $request['reintento'],
                        'agrupa' => $request['agrupa'],
                        'agrupa_por' => $request['agrupa_por'],
                        'disco_archivo' => $request['disco_archivo'],
                        'disco_ruta' => $request['disco_ruta'],
                        'disco_key' => $request['disco_key'],
                        'disco_clave' => $request['disco_clave'],
                        'disco_nombre' => $request['disco_nombre'],
                        'disco_region' => $request['disco_region'],
                        'disco_url' => $request['disco_url'],
                        'panel' => $request['panel'],
                        'email_empresa' => $request['email_empresa'],
                        'email_cliente' => $request['email_cliente'],
                        'email_intermediario' => $request['email_intermediario'],
                        'actualiza_cartera' => $request['actualiza_cartera'],
                        'plazo_sla' => $request['plazo_sla'],
                        'panel' => $request['panel'],
                        'email_empresa' => $request['email_empresa'],
                        'email_cliente' => $request['email_cliente'],
                        'email_intermediario' => $request['email_intermediario'],
                        'actualiza_cartera' => $request['actualiza_cartera'],
                        'plazo_sla' => $request['plazo_sla'],
                        'plazo_vencimiento' => $request['plazo_vencimiento'],
                        'tipo_documento' => $request['tipo_documento'],
                        'recauda' => $request['recauda'],
                        'imagenes' => $request['imagenes'],
                        'imagenes_ruta' => $request['imagenes_ruta'],
                        'updated_at' => now()               
                    ]);

        CobrosParametro::where("id", "=", $request['id'])
        ->update([
            'aprobacion_importacion' => $request['aprobacion_importacion'],
            'observacion_importacion' => $request['observacion_importacion'],
            'agrupador_alto' => $request['agrupador_alto'],
            'agrupador_medio' => $request['agrupador_medio'],
            'agrupador_bajo' => $request['agrupador_bajo'],
            'limite_descarga' => $request['limite_descarga'],
            'updated_at' => NOW(),
        ]);

        $cobro = $cobro->find($request['id']);

        session()->flash('mensaje', 'Cobro actualizado: ' . $cobro->titulo);
        return redirect()->route('cobros', $request['empresa_id']);
    }

    public function informe($id)
    {
        $cobro = Cobro::where('id', $id)->first();

        $columnaInformes = ColumnaInforme::where('cobro_id', $cobro->id)->get();

        return view('web.cobros.informes')
                            ->with('cobro', $cobro)
                            ->with('columnaInformes', $columnaInformes);

    }

    public function informesShow($id, $informe_id)
    {
        $cobro = Cobro::where('id', $id)->first();
        $campoTitulos = array();
        $campoNombres = array();
        $agrupa_por = array();
        $agrupa_select = array();

        $ColumnaInformeDetalles = ColumnaInformeDetalle::leftJoin('columnas', 'columnas.id', 'columna_informe_detalles.columna_id')
                                                        ->select(
                                                            'columna_informe_detalles.titulo',
                                                            'columna_informe_detalles.accion',
                                                            'columna_informe_detalles.accion_nombre',
                                                            'columnas.nombre'
                                                        )
                                                        ->where('cobro_id', $cobro->id)
                                                        ->where('columnainforme_id', $informe_id)
                                                        ->where('estado_id', 1)
                                                        ->get();

        foreach ($ColumnaInformeDetalles as $ColumnaInformeDetalle) {
            
            array_push($campoTitulos, $ColumnaInformeDetalle->titulo);
            array_push($campoNombres, $ColumnaInformeDetalle->nombre);

            if( $ColumnaInformeDetalle->accion == false )
            {
                
                array_push($agrupa_por, $ColumnaInformeDetalle->nombre);
                array_push($agrupa_select, $ColumnaInformeDetalle->nombre);

            }elseif( $ColumnaInformeDetalle->accion == true )
            {

                if( $ColumnaInformeDetalle->accion_nombre == 'suma' ){
                    array_push($agrupa_select, DB::Raw("sum($ColumnaInformeDetalle->nombre) as $ColumnaInformeDetalle->nombre"));
                }elseif( $ColumnaInformeDetalle->accion_nombre == 'contar' ){
                    array_push($agrupa_select, DB::Raw("count($ColumnaInformeDetalle->nombre) as $ColumnaInformeDetalle->nombre"));
                }elseif( $ColumnaInformeDetalle->accion_nombre == 'promedio' ){
                    array_push($agrupa_select, DB::Raw("avg($ColumnaInformeDetalle->nombre) as $ColumnaInformeDetalle->nombre"));
                }else{
                    array_push($agrupa_select, DB::Raw("sum($ColumnaInformeDetalle->nombre) as $ColumnaInformeDetalle->nombre"));
                }

            }
            
        }

        $deudas = DB::table('deudas')
                            ->select(
                                    $agrupa_select
                                )
                            ->where('cobro_id', $id)
                            ->groupBy($agrupa_por)
                            ->get();

        return view('web.cobros.resumen')
                            ->with('cobro', $cobro)
                            ->with('deudas', $deudas)
                            ->with('campoTitulos', $campoTitulos)
                            ->with('campoNombres', $campoNombres);

    }

    public function configuracion($cobro_id)
    {
        $cobro = Cobro::where('id', $cobro_id)->first();
        $titulo = $cobro->titulo;
        $cobro_id = $cobro->id;
        $empresa_id = $cobro->empresa_id;
        $url = NULL;
        $columnable_type = "App\Models\Cobro";

        $columnaNominas = ColumnaNomina::getColunaNomina($cobro_id);
        $columnaInformes = ColumnaInforme::with(['hojas'])->where('cobro_id', $cobro_id)->orderBy('titulo', 'asc')->get();
        $graficos = Grafico::with(['estado'])->where('columnable_id', $cobro_id)->where('columnable_type', $columnable_type)->orderBy('id', 'asc')->get();

        return View('web.cobros.configuracion')
                            ->with('columnaNominas', $columnaNominas)
                            ->with('columnaInformes', $columnaInformes)
                            ->with('graficos', $graficos)
                            ->with('url', $url)
                            ->with('cobro_id', $cobro_id)
                            ->with('titulo', $titulo)
                            ->with('empresa_id', $empresa_id);
    }

    public function configuracionHojaListado($informeId)
    {
        $informe = ColumnaInforme::find($informeId);
        return view('web.cobros.hoja-listado', compact('informe'));
    }

    public function configuracionHoja($informeId)
    {
        $informe = ColumnaInforme::find($informeId);
        return view('web.cobros.hoja-crear', compact('informe'));
    }

    public function configuracionHojaEditar($informeId, $hojaId)
    {
        $informe = ColumnaInforme::find($informeId);
        $hoja = ColumnaInformeHoja::find($hojaId);

        $rellenos = (!empty($hoja->relleno_celda)) ? json_decode($hoja->relleno_celda) : []; 
       
        return view('web.cobros.hoja-editar', compact('informe', 'hoja', 'rellenos'));
    }

    public function configuracionHojaStore(Request $request)
    {
        $request->validate(
                [
                    'posicion' => ['required'],
                    'titulo' => ['required', 'min:3', 'max:30'],
                    'fila_inicio' => ['required', 'integer', 'between:1,15'],
                    'logo' => ['nullable', 'max:255'],
                ],
                [
                    'titulo.required' => 'El título es requerido',
                    'titulo.min' => 'El título debe tener a lo menos 3 letras',
                    'titulo.max' => 'El título no debe tener más de 30 letras',
                    'fila_inicio.required' => 'La fila de inicio es requerida',
                    'fila_inicio.integer' => 'La fila de inicio debe ser un número',
                    'fila_inicio.between' => 'La fila de inicio debe estar en rango de 1 a 15',
                    'logo.max' => 'El logo no debe tener más de 255 caracteres',
                ]
            );

        $informe_id = $request->input('informeId');
        $posicion = $request->input('posicion');
        $titulo = $request->input('titulo');
        $fila_inicio = $request->input('fila_inicio');
        $logo = $request->input('logo');
        $estado_id = 1;
        $urlRedireccion = $request->input('urlRedireccion');
        $union = $request->input('union');
        $union_variables = $request->input('union_variables');

        $relleno_celdas = (!empty($request->input('relleno_celdas'))) ? $request->input('relleno_celdas') : NULL;
        $relleno_valores = (!empty($request->input('relleno_valores'))) ? $request->input('relleno_valores') : NULL;
        $matrizRelleno = [];

        if( !empty($relleno_celdas) && !empty($relleno_valores) )
        {
            for($i = 0 ; $i < count($relleno_celdas) ; $i++)
            {
                $celda = $relleno_celdas[$i];
                $valor = $relleno_valores[$i];
                $matrizRelleno[$i]['celda'] = $celda;
                $matrizRelleno[$i]['valor'] = $valor;
            }
        }

        $relleno_celda = (!empty($matrizRelleno)) ? json_encode($matrizRelleno) : NULL;

        ColumnaInformeHoja::create([
            'posicion' => $posicion,
            'columna_informe_id' => $informe_id,
            'titulo' => $titulo,
            'fila_inicio' => $fila_inicio,
            'logo' => $logo,
            'union' => $union,
            'union_variables' => $union_variables,
            'relleno_celda' => $relleno_celda,
            'estado_id' => $estado_id,
            'created_at' => NOW(),
            'updated_at' => NOW()
        ]);

        return redirect($urlRedireccion)->with('mensaje', 'Se creó con éxito la hoja para el reporte');
    }

    public function configuracionHojaEditarUpdate(Request $request)
    {
        $request->validate(
                [
                    'posicion' => ['required'],
                    'titulo' => ['required', 'min:3', 'max:30'],
                    'fila_inicio' => ['required', 'integer', 'between:1,15'],
                    'logo' => ['nullable', 'max:255'],
                    'estado_id' => ['required'],
                ],
                [
                    'titulo.required' => 'El título es requerido',
                    'titulo.min' => 'El título debe tener a lo menos 3 letras',
                    'titulo.max' => 'El título no debe tener más de 30 letras',
                    'fila_inicio.required' => 'La fila de inicio es requerida',
                    'fila_inicio.integer' => 'La fila de inicio debe ser un número',
                    'fila_inicio.between' => 'La fila de inicio debe estar en rango de 1 a 15',
                    'logo.max' => 'El logo no debe tener más de 255 caracteres',
                    'estado_id.required' => 'El estado es requerido',
                ]
            );

        $hojaId = $request->input('hojaId');
        $informe_id = $request->input('informeId');
        $posicion = $request->input('posicion');
        $titulo = $request->input('titulo');
        $fila_inicio = $request->input('fila_inicio');
        $logo = $request->input('logo');
        $estado_id = $request->input('estado_id');
        $urlRedireccion = $request->input('urlRedireccion');
        $union = $request->input('union');
        $union_variables = $request->input('union_variables');

        $relleno_celdas = (!empty($request->input('relleno_celdas'))) ? $request->input('relleno_celdas') : NULL;
        $relleno_valores = (!empty($request->input('relleno_valores'))) ? $request->input('relleno_valores') : NULL;
        $matrizRelleno = [];

        if( !empty($relleno_celdas) && !empty($relleno_valores) )
        {
            for($i = 0 ; $i < count($relleno_celdas) ; $i++)
            {
                $celda = $relleno_celdas[$i];
                $valor = $relleno_valores[$i];
                $matrizRelleno[$i]['celda'] = $celda;
                $matrizRelleno[$i]['valor'] = $valor;
            }
        }

        $relleno_celda = (!empty($matrizRelleno)) ? json_encode($matrizRelleno) : NULL;

        ColumnaInformeHoja::where('id', '=', $hojaId)
            ->update([
                'posicion' => $posicion,
                'titulo' => $titulo,
                'fila_inicio' => $fila_inicio,
                'logo' => $logo,
                'union' => $union,
                'union_variables' => $union_variables,
                'relleno_celda' => $relleno_celda,
                'estado_id' => $estado_id,
                'updated_at' => NOW()
            ]);

        return redirect($urlRedireccion)->with('mensaje', 'Se modificó con éxito la hoja del reporte');
    }

    public function configuracionFiltroListado($informeId)
    {
        $tipo = request()->input('tipo');
        if($tipo == 'rendicion')
        {
            $filtros = ColumnaInformeFiltro::where("rendicion_recaudador_id", "=", $informeId)->get();
            $cobro_id = $informeId;
            $id = $informeId;
        }else{
            $informe = ColumnaInforme::find($informeId);
            $cobro_id = $informe->cobro_id;
            $id = $informe->id;
            $filtros = $informe->filtros;
        }
        return view('web.cobros.filtro-listado', compact('filtros', 'tipo', 'cobro_id', 'id'));
    }

    public function configuracionFiltro($informeId)
    {
        $tipo = request()->input('tipo');
        if($tipo == 'rendicion')
        {
            $id = $informeId;
            $informe = [];
            $cobro_id = 1;
        }else{
            $informe = ColumnaInforme::find($informeId);
            $id = $informe->id;
            $cobro_id = $informe->cobro_id;
        }
        
        $columnas1 = ColumnaNomina::leftJoin('columnas', 'columnas.id', 'columna_nominas.columna_id')
                                        ->select(
                                            'columna_nominas.columna_id',
                                            'columna_nominas.titulo',
                                            'columnas.nombre as nombre'
                                        )
                                        ->where('columna_nominas.cobro_id', 1)//$id
                                        ->where('columna_nominas.modulo', 'deudas')
                                        ->where('columna_nominas.tipo', 'entrada')
                                        ->where('columna_nominas.estado_id', 1)
                                        ->orderBy('columnas.nombre', 'asc')
                                        ->get()
                                        ;
        
        $columnas2 = ColumnaNomina::leftJoin('columnas', 'columnas.id', 'columna_nominas.columna_id')
                                        ->select(
                                            'columna_nominas.columna_id',
                                            'columna_nominas.titulo',
                                            'columnas.nombre as nombre'
                                        )
                                        ->where('columna_nominas.rendicion_recaudador_id', $id)
                                        ->whereIn('columna_nominas.modulo', ['rendiciones'])
                                        ->where('columna_nominas.tipo', 'rendicion')
                                        ->where('columna_nominas.estado_id', 1)
                                        ->orderBy('columnas.nombre', 'asc')
                                        ->get()
                                        ;

        $columnas = array_merge($columnas1->toArray(), $columnas2->toArray());

        return view('web.cobros.filtro-crear', compact('informe', 'columnas', 'informeId', 'tipo', 'id', 'cobro_id'));
    }

    public function configuracionFiltroEditar($informeId, $filtroId)
    {

        $tipo_filtro = request()->input('tipo');

        if($tipo_filtro == 'rendicion')
        {
            $id = $informeId;
            $informe = [];
            $cobro_id = 1;
        }else{
            $informe = ColumnaInforme::find($informeId);
            $id = $informe->id;
            $cobro_id = $informe->cobro_id;
        }
        
        $filtro = ColumnaInformeFiltro::find($filtroId);

        $columnas1 = ColumnaNomina::leftJoin('columnas', 'columnas.id', 'columna_nominas.columna_id')
                                        ->select(
                                            'columna_nominas.columna_id',
                                            'columna_nominas.titulo',
                                            'columnas.nombre as nombre'
                                        )
                                        ->where('columna_nominas.cobro_id', $cobro_id)//$id
                                        ->whereIn('columna_nominas.modulo', ['deudas'])
                                        ->where('columna_nominas.tipo', 'entrada')
                                        ->where('columna_nominas.estado_id', 1)
                                        ->orderBy('columnas.nombre', 'asc')
                                        ->get()
                                        ;
        
        $columnas2 = ColumnaNomina::leftJoin('columnas', 'columnas.id', 'columna_nominas.columna_id')
                                        ->select(
                                            'columna_nominas.columna_id',
                                            'columna_nominas.titulo',
                                            'columnas.nombre as nombre'
                                        )
                                        ->where('columna_nominas.rendicion_recaudador_id', $id)
                                        ->whereIn('columna_nominas.modulo', ['rendiciones'])
                                        ->where('columna_nominas.tipo', 'rendicion')
                                        ->where('columna_nominas.estado_id', 1)
                                        ->orderBy('columnas.nombre', 'asc')
                                        ->get()
                                        ;

        $columnas = array_merge($columnas1->toArray(), $columnas2->toArray());

        return view('web.cobros.filtro-editar', compact('informe', 'filtro', 'columnas', 'informeId', 'tipo_filtro', 'id', 'cobro_id'));
    }

    public function configuracionFiltroStore(Request $request)
    {
        $request->validate(
                [
                    'columna_id' => ['required'],
                    'titulo' => ['required'], ['min:3'], ['max:30'],
                    'operador' => ['required'],
                    'tipo' => ['required'],
                    'requerido' => ['required'],
                    'valor' => ['required_if:tipo_filtro,rendicion', 'max:35'],
                ],
                [
                    'columna_id.required' => 'El campo es requerida',
                    'titulo.required' => 'El título es requerido',
                    'operador.required' => 'El operador es requerido',
                    'tipo.required' => 'El tipo es requerido',
                    'requerido.required' => 'El requerido es requerido',
                    'valor.required_if' => 'Debes especificar el valor para filtrar',
                    'valor.max' => 'El Vvalor introducido no puede superar los 35 caracteres',
                ]
            );

        $informe_id = $request->input('informeId');
        $columna_id = $request->input('columna_id');
        $titulo = $request->input('titulo');
        $operador = $request->input('operador');
        $tipo = $request->input('tipo');
        $requerido = $request->input('requerido');
        $accion = $request->input('accion');
        $valor = $request->input('valor');
        $tipo_filtro = $request->input('tipo_filtro');
        $estado_id = 1;
        $urlRedireccion = $request->input('urlRedireccion');

        if($tipo_filtro == 'rendicion')
        {
            $columna_informe_id = NULL;
            $rendicion_recaudador_id = $informe_id;
        }else{
            $columna_informe_id = $informe_id;
            $rendicion_recaudador_id = NULL;
        }

        ColumnaInformeFiltro::create([
            'columna_informe_id' => $columna_informe_id,
            'rendicion_recaudador_id' => $rendicion_recaudador_id,
            'columna_id' => $columna_id,
            'titulo' => $titulo,
            'operador' => $operador,
            'valor' => $valor,
            'tipo' => $tipo,
            'requerido' => $requerido,
            'accion' => $accion,
            'tipo_filtro' => $tipo_filtro,
            'estado_id' => $estado_id,
            'created_at' => NOW(),
            'updated_at' => NOW()
        ]);

        if($tipo_filtro == 'rendicion')
        {
            return redirect()->route('recaudadores.rendiciones.index')->with('mensaje', 'Se ha guardado correctamente el nuevo filtro');
        }else{
            return redirect()->route('cobros.configuracion.filtro.listado', $informe_id)->with('mensaje', 'Se ha guardado correctamente el nuevo filtro');
        }

    }

    public function configuracionFiltroEditarUpdate(Request $request)
    {
        $request->validate(
                [
                    'columna_id' => ['required'],
                    'titulo' => ['required'], ['min:3'], ['max:30'],
                    'operador' => ['required'],
                    'tipo' => ['required'],
                    'requerido' => ['required'],
                    'estado_id' => ['required'],
                    'valor' => ['required_if:tipo_filtro,rendicion', 'max:35'],
                ],
                [
                    'columna_id.required' => 'El campo es requerida',
                    'titulo.required' => 'El título es requerido',
                    'operador.required' => 'El operador es requerido',
                    'tipo.required' => 'El tipo es requerido',
                    'requerido.required' => 'El requerido es requerido',
                    'estado_id.required' => 'El estado es requerido',
                    'valor.required_if' => 'Debes especificar el valor para filtrar',
                    'valor.max' => 'El Vvalor introducido no puede superar los 35 caracteres',                    
                ]
            );

        $filtro_id = $request->input('filtroId');
        $informe_id = $request->input('informeId');
        $columna_id = $request->input('columna_id');
        $titulo = $request->input('titulo');
        $operador = $request->input('operador');
        $tipo = $request->input('tipo');
        $requerido = $request->input('requerido');
        $accion = $request->input('accion');
        $valor = $request->input('valor');
        $tipo_filtro = $request->input('tipo_filtro');
        $estado_id = $request->input('estado_id');
        $urlRedireccion = $request->input('urlRedireccion');

        ColumnaInformeFiltro::where('id', '=', $filtro_id)
            ->update([
                'columna_id' => $columna_id,
                'titulo' => $titulo,
                'operador' => $operador,
                'valor' => $valor,
                'tipo' => $tipo,
                'requerido' => $requerido,
                'accion' => $accion,
                'estado_id' => $estado_id,
                'updated_at' => NOW()
            ]);

        if($tipo_filtro == 'rendicion')
        {
            return redirect()->route('recaudadores.rendiciones.index')->with('mensaje', 'Se ha modificado correctamente el nuevo filtro');
        }else{
            return redirect()->route('cobros.configuracion.filtro.listado', $informe_id)->with('mensaje', 'Se ha modificado correctamente el nuevo filtro');
        }
    }
}
