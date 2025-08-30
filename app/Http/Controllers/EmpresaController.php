<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use App\Models\EstadoModulo;
use Illuminate\Http\Request;

class EmpresaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('web.empresas.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('web.empresas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

       $request = $request->all();

       $empresas = Empresa::create([
                    'razon_social' => $request['razon_social'],
                    'rut' => $request['rut'],
                    'dv' => $request['dv'],
                    'persona' => $request['persona'],
                    'email' => $request['email'],
                    'telefono' => $request['telefono'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

       session()->flash('mensaje', 'Empresa agregada: ' . $empresas->razon_social);
       return redirect()->route('empresas');

    }

    /**
     * Display the specified resource.
     */
    public function show($id, Empresa $empresa)
    {
        $estados = EstadoModulo::leftJoin("estados", "estado_modulos.estado_id", "=", "estados.id")->where("estado_modulos.modulo", "=", "empresas")->get();
        return view('web.empresas.show')
                    ->with('empresa', $empresa->find($id))->with('estados', $estados);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id, Empresa $empresa)
    {
        $estados = EstadoModulo::leftJoin("estados", "estado_modulos.estado_id", "=", "estados.id")->where("estado_modulos.modulo", "=", "empresas")->get();
        return view('web.empresas.edit')
                    ->with('empresa', $empresa->find($id))->with('estados', $estados);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Empresa $empresa)
    {
        $request = $request->all();
        Empresa::where('id', $request['id'])
                    ->update([		
                        'razon_social' => $request['razon_social'],
                        'rut' => $request['rut'],
                        'dv' => $request['dv'],
                        'persona' => $request['persona'],
                        'email' => $request['email'],
                        'telefono' => $request['telefono'],
                        'estado_id' => $request['estado_id'],
                        'updated_at' => now()               
                    ]);

        $empresa = $empresa->find($request['id']);

        session()->flash('mensaje', 'Empresa actualizada: ' . $empresa->razon_social);
        return redirect()->route('empresas');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Empresa $empresa)
    {
        //
    }

}
