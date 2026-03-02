<?php

namespace App\Http\Controllers;

use App\Models\Cobro;
use App\Models\Configuracion;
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

        $configuraciones = Configuracion::where("cobro_id", "=", $cobro_id)->orderBy("id", 'asc')->get();

        $empresa_id = $cobro->empresa_id;
        $tituloNomina = $cobro->titulo;

        return view('web.procesos.edit', compact('titulo', 'categoria', 'tituloNomina', 'modulos', 'procesos', 'configuraciones'))
                            ->with('empresa_id', $empresa_id)
                            ->with('cobro_id', $cobro_id)
                            ->with('titulo', $titulo)
                            ->with('nomina', $cobro);

    }

    public function update(Request $request)
    {
        $request = $request->all();

        $cobro_id = $request['cobro_id'];

        $cobro = Cobro::where('id', $cobro_id)->first();
        $empresa_id = $cobro->empresa_id;

        $ids = $request['id'];
        $estado_ids = $request['estado_id'];
        $estado_id_actuals = $request['estado_id_actual'];
        $contar = 0;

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
    
    public function editarConfiguraciones(int $procesoId, int $cobroId)
    {

        $nomina = Cobro::find($cobroId);
        $configuraciones = Configuracion::where("proceso_id", "=", $procesoId)->where("cobro_id", "=", $cobroId)->orderBy("id", 'asc')->get();

        return view('web.procesos.editar-configuraciones', compact('procesoId', 'cobroId', 'nomina', 'configuraciones'));
    }

    public function updateConfiguraciones(Request $request)
    {
        
        $ids = $request->input('ids');
        $valores = $request->input('valores');
        $cobroId = $request->input('cobroId');
        $procesoId = $request->input('procesoId');
        
        $cobro = Cobro::find($cobroId);
        $empresa_id = $cobro->empresa_id;
        $contar = 0;

        for ($i = 0 ; $i < count($ids) ; $i++)
        { 
            Configuracion::where('id', $ids[$i])->update(['valor' => $valores[$i]]);
            $contar++;
        }

        session()->flash('mensaje', 'Configuraciones actualizadas: ' . $contar);
        return redirect()->route('procesos.edit', $cobroId);

    }
}