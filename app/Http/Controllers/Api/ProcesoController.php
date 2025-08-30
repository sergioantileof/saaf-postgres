<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ProcesoSeleccionado;

class ProcesoController extends Controller
{

    public function update($idProceso, $estado)
    {
        $resultado = NULL;
        $estadoNuevo = ($estado == 1) ? 2 : 1;
        $e = ProcesoSeleccionado::where("id", "=", $idProceso)->update(['estado_id' => $estadoNuevo]);

        if($e)
        {
            $resultado['status'] = 1;
            $resultado['mensaje'] = 'El estado de modificó correctamente.';
        }else{
            $resultado['status'] = 0;
            $resultado['mensaje'] = 'No se pudo modificar el estado.';
        }

        return response()->json($resultado);

    }
}
