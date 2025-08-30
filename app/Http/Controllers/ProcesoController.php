<?php

namespace App\Http\Controllers;

use App\Models\Cobro;
use App\Models\Proceso;
use App\Models\ProcesoSeleccionado;
use Illuminate\Http\Request;

class ProcesoController extends Controller
{

    public function edit($cobro_id, ProcesoSeleccionado $procesoSeleccionado)
    {
        $titulo = request()->input('titulo');
        $categoria = request()->input('categoria');

        $cobro = Cobro::find($cobro_id);

        $procesos = $procesoSeleccionado::with(['proceso', 'estado'])
                                    ->when(!empty($titulo), function($query) use($titulo){ 
                                        $query->where("proceso_seleccionados.titulo", "LIKE", "%".$titulo."%");
                                    })
                                    ->when(!empty($categoria), function($query) use($categoria){ 
                                        $query->where("proceso_seleccionados.modulo", "=", $categoria);
                                    })
                                    ->where('proceso_seleccionados.cobro_id', '=', $cobro_id)
                                    ->orderBy('proceso_seleccionados.modulo', 'asc')
                                    ->get();

        $modulos = $procesoSeleccionado::select('proceso_seleccionados.modulo')
                                    ->where('proceso_seleccionados.cobro_id', $cobro_id)
                                    ->distinct('proceso_seleccionados.modulo')
                                    ->orderBy('proceso_seleccionados.modulo', 'asc')
                                    ->get();

        $empresa_id = $cobro->empresa_id;
        $tituloNomina = $cobro->titulo;

        return view('web.procesos.edit', compact('titulo', 'categoria', 'tituloNomina', 'modulos', 'procesos'))
                            ->with('empresa_id', $empresa_id)
                            ->with('cobro_id', $cobro_id)
                            ->with('titulo', $titulo)
                            ->with('nomina', $cobro);

    }

    public function update(Request $request, Proceso $proceso)
    {
        $request = $request->all();

        $cobro_id = $request['cobro_id'];

        $cobro = Cobro::where('id', $cobro_id)->first();
        $empresa_id = $cobro->empresa_id;

        $ids = $request['id'];
        $estado_ids = $request['estado_id'];
        $estado_id_actuals = $request['estado_id_actual'];
        $contar = 0;

        dd($estado_ids, $estado_id_actuals);

        for ($i = 0 ; $i < count($ids) ; $i++)
        { 
            if($estado_ids[$i] <> $estado_id_actuals[$i])
            {
                ProcesoSeleccionado::where('id', $ids[$i])
                ->update([
                    'estado_id' => $estado_ids[$i],
                    'updated_at' => now()
                ]);
                $contar++;
            }
        }

        session()->flash('mensaje', 'Procesos actualizados: ' . $contar);
        return redirect()->route('cobros', $empresa_id);

    }

}
