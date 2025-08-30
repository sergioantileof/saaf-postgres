<?php

namespace App\Http\Controllers;

use App\Models\Cobro;
use App\Models\Columna;
use App\Models\ColumnaNomina;
use Illuminate\Http\Request;

class ColumnaNominaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($cobro_id)
    {
        $cobro = Cobro::where('id', $cobro_id)->first();
        $titulo = $cobro->titulo;
        $cobro_id = $cobro->id;
        $empresa_id = $cobro->empresa_id;
        $url = NULL;
        $columnaNominas = ColumnaNomina::getColunaNomina($cobro_id);

        return View('web.columnanominas.index')
                            ->with('columnaNominas', $columnaNominas)
                            ->with('url', $url)
                            ->with('cobro_id', $cobro_id)
                            ->with('titulo', $titulo)
                            ->with('empresa_id', $empresa_id);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($tipo, $id, ColumnaNomina $columnaNomina)
    {

        $cobro = Cobro::where('id', $id)->first();
        $empresa_id = $cobro->empresa_id;

        $columnas = Columna::where('modulo', 'deudas')->orderBy("columnnas.titulo", "ASC")->get();

        $columnaNominas = ColumnaNomina::getColunaNomina($cobro->id);

        return View('web.columnanominas.create')
                            ->with('columnaNominas', $columnaNominas)
                            ->with('url', NULL)
                            ->with('cobro', $cobro)
                            ->with('empresa_id', $empresa_id)
                            ->with('tipo', $tipo)
                            ->with('columnas', $columnas);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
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
        $cobro_id = $request['cobro_id'];

        $id = $request['id'];
        $columna_id = $request['columna_id'];
        $indice = $request['indice'];
        $titulo = $request['titulo'];

        for ($i = 0 ; $i < count($columna_id) ; $i++)
        { 

            $formato = (!isset($request['formato'][$i])) ? NULL : $request['formato'][$i];
            $origen = (!isset($request['origen'][$i])) ? 'base' : $request['origen'][$i];
            $valor_fijo = (!isset($request['valor_fijo'][$i])) ? NULL : $request['valor_fijo'][$i];
            $ancho = (!isset($request['ancho'][$i])) ? NULL : $request['ancho'][$i];
            $grilla = (!isset($request['grilla'][$i])) ? NULL : $request['grilla'][$i];
            $key = (!isset($request['key'][$i])) ? NULL : $request['key'][$i];

            if( $id[$i] == 0 )
            {

                if( ($id[$i] == 0) && !empty($columna_id[$i]) && !empty($titulo[$i]) )
                {

                    ColumnaNomina::insert([
                        'modulo' => $modulo,
                        'tipo' => $tipo,
                        'cobro_id' => $cobro_id,
                        'columna_id' => $columna_id[$i],
                        'indice' => $indice[$i],
                        'titulo' => $titulo[$i],
                        'formato' => $formato,
                        'origen' => $origen,
                        'valor_fijo' => $valor_fijo,
                        'ancho' => $ancho,
                        'grilla' => $grilla,
                        'key' => $key,
                        'columnable_id' => $columna_id[$i],
                        'columnable_type' => $columnable_type,
                        'estado_id' => $estado_id,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);

                }

            }elseif( $id[$i] > 0 )
            {

                ColumnaNomina::where('id', $id[$i])
                    ->update([
                    'modulo' => $modulo,
                    'tipo' => $tipo,
                    'cobro_id' => $cobro_id,
                    'columna_id' => $columna_id[$i],
                    'indice' => $indice[$i],
                    'titulo' => $titulo[$i],
                    'formato' => $formato,
                    'origen' => $origen,
                    'valor_fijo' => $valor_fijo,
                    'ancho' => $ancho,
                    'grilla' => $grilla,
                    'key' => $key,
                    'columnable_id' => $columna_id[$i],
                    'columnable_type' => $columnable_type,
                    'estado_id' => $estado_id,
                    'updated_at' => now()
                ]);

            }


        }
                
        session()->flash('mensaje', 'Preferencias agregadas: ' . count($columna_id));

        if( !empty($url)){
            
            return redirect($url);

        }else{
            return redirect()->route('cobros', $empresa_id);
        }

    }

    /**
     * Display the specified resource.
     */
    public function show(ColumnaNomina $columnaNomina)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function editar($tipo, $id, ColumnaNomina $columnaNomina)
    {

        $cobro = Cobro::where('id', $id)->first();
        $titulo = $cobro->titulo;
        $cobro_id = $cobro->id;
        $empresa_id = $cobro->empresa_id;

        $columnaNominas = ColumnaNomina::getColunaNominaTipo($cobro_id, $tipo);

        return View('web.columnanominas.editar')
                            ->with('columnaNominas', $columnaNominas)
                            ->with('url', NULL)
                            ->with('cobro_id', $cobro_id)
                            ->with('titulo', $titulo)
                            ->with('tipo', $tipo)
                            ->with('empresa_id', $empresa_id);

    }

     public function edit(Request $request, ColumnaNomina $columnaNomina)
    {

        $request = $request->all();
        $cobro = Cobro::where('id', $request['cobro_id'])->first();
        $titulo = $cobro->titulo;
        $cobro_id = $cobro->id;
        $empresa_id = $cobro->empresa_id;
        $columnaNominas = ColumnaNomina::getColunaNomina($cobro_id);

        return View('web.columnanominas.edit')
                            ->with('columnaNominas', $columnaNominas)
                            ->with('url', $request['url'])
                            ->with('cobro_id', $cobro_id)
                            ->with('titulo', $titulo)
                            ->with('empresa_id', $empresa_id);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ColumnaNomina $columnaNomina)
    {
        $request = $request->all();

        $cobro_id = $request['cobro_id'];

        $cobro = Cobro::where('id', $cobro_id)->first();
        $empresa_id = $cobro->empresa_id;

        $url = $request['url'];

        $ids = $request['id'];
        $indices = $request['indice'];
        $titulos = $request['titulo'];
        $estado_ids = $request['estado_id'];

        for ($i = 0 ; $i < count($ids) ; $i++)
        { 
            ColumnaNomina::where('id', $ids[$i])
            ->update([
                'indice' => $indices[$i],
                'titulo' => $titulos[$i],
                'estado_id' => $estado_ids[$i],
                'updated_at' => now()
            ]);

        }

        $columnaNominas = ColumnaNomina::where('cobro_id', $request['cobro_id'])->where('estado_id', 2)->get();

            foreach ($columnaNominas as $columnaNomina) {
                ColumnaNomina::where('id', $columnaNomina->id)
                ->update([
                    'indice' => 0,
                    'updated_at' => now()
                ]);
            }
                
        session()->flash('mensaje', 'Empresa agregada: ' . count($ids));

        if( !empty($url)){
            
            return redirect($url);

        }else{
            return redirect()->route('cobros', $empresa_id);
        }

        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ColumnaNomina $columnaNomina)
    {
        //
    }

    
}
