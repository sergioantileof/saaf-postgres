<?php

namespace App\Class;

use App\Models\AgendaProceso;
use App\Models\Auxiliar;
use App\Models\ColumnaNomina;
use App\Models\Deuda;
use App\Models\Poliza;

class AuxiliarClass 
{
    static public function generarActualizacionCampos($IdAgenda, $tipo, $cobroId, $subnominaId, $categoriaAgenda)
    {

        $TablasAuxiliares = Auxiliar::all();
        $matrizTablaAuxiliar = [];
        foreach($TablasAuxiliares as $t => $TablaAuxiliare)
        {
            $KeyAux = strtoupper($TablaAuxiliare->key);
            $matrizTablaAuxiliar[$KeyAux]['valor_1'] = $TablaAuxiliare->valor_1;
            $matrizTablaAuxiliar[$KeyAux]['valor_2'] = $TablaAuxiliare->valor_2;
            $matrizTablaAuxiliar[$KeyAux]['valor_3'] = $TablaAuxiliare->valor_3;
            $matrizTablaAuxiliar[$KeyAux]['valor_4'] = $TablaAuxiliare->valor_4;
        }

        AgendaProceso::updateAgenda($IdAgenda, 16, 'Inicia actualización de tabla auxiliar.', 'actualización tabla auxiliar', $categoriaAgenda);

        $columnas = ColumnaNomina::getColunaNominaActivo($cobroId, $tipo, ['tabla-auxiliar-actualiza']);

        $CamposSelect = [];
        $CamposDeuda = [];
        $update = [];
        $Campos = [];

        foreach($columnas as $columna)
        {
            $NombreCampo = $columna->nombre;
            $BaseCampo = $columna->base_campo;
            $CamposDeuda[$BaseCampo] = $NombreCampo;
            $CamposSelect[] = $BaseCampo;
            $Campos[] = $BaseCampo;
        }

        $CamposSelect[] = "codigo";

        $polizasCargas = Deuda::select("poliza")->where("subnomina_id", "=", $subnominaId)->groupBy("poliza")->get();

        $polizas = Poliza::select($CamposSelect)->whereIn("codigo", $polizasCargas)->get();

        foreach($polizas as $poliza)
        {
            foreach($Campos as $Campo)
            {
                $update[$CamposDeuda[$Campo]] = $poliza->$Campo;
            }
            
            Deuda::where('poliza', '=', $poliza->codigo)->where('subnomina_id', '=', $subnominaId)->update($update);
        }

        AgendaProceso::updateAgenda($IdAgenda, 16, 'Finalización actualización de cartera póliza.', 'actualización base póliza', $categoriaAgenda);

        return true;
    }
}