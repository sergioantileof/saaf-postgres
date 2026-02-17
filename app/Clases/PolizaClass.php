<?php

namespace App\Clases;

use App\Models\AgendaProceso;
use App\Models\ColumnaNomina;
use App\Models\Deuda;
use App\Models\Poliza;

class PolizaClass 
{

    static public function generarActualizacionCartera($IdAgenda, $subnominaId, $actualizaCartera, $categoria, $camposActualizar = [], $categoriaAgenda)
    {
        if( $actualizaCartera == 1 )
        {

            AgendaProceso::updateAgenda($IdAgenda, 16, 'Actualización de cartera.', 'actualización cartera', $categoriaAgenda);
            $deudasSubnominas = Deuda::leftJoin("polizas", "deudas.poliza", "=", "polizas.poliza")
                            ->select(
                                    "deudas.id", 
                                    "deudas.rut", 
                                    "deudas.poliza", 
                                    "polizas.intermediario_nombre"
                            )
                            ->where("deudas.subnomina_id", $subnominaId)
                            ->get();

            foreach ($deudasSubnominas as $key => $deudasSubnomina)
            {
                Deuda::where('id', $deudasSubnomina->id)
                        ->update([
                            'intermediario' => $deudasSubnomina->intermediario_nombre,
                            'updated_at' => now()               
                ]);
            }
        }

        return $key;
    }

    static public function generarActualizacionCampos($IdAgenda, $tipo, $cobroId, $subnominaId, $categoriaAgenda)
    {

        $chunk = 2000;
        AgendaProceso::updateAgenda($IdAgenda, 16, 'Inicia actualización de cartera póliza.', 'actualización base póliza', $categoriaAgenda);

        $columnas = ColumnaNomina::getColunaNominaActivo($cobroId, $tipo, ['base-poliza']);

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

        $polizasCargas = Deuda::select("poliza")->where("subnomina_id", "=", $subnominaId)->whereNull("rut_2")->groupBy("poliza")->get();

        Poliza::select($CamposSelect)->whereIn("codigo", $polizasCargas)
            ->chunk($chunk, function($polizas) use($Campos, $CamposDeuda, $subnominaId, $IdAgenda, $categoriaAgenda)
            {
                foreach($polizas as $q => $poliza)
                {
                    foreach($Campos as $Campo)
                    {
                        $update[$CamposDeuda[$Campo]] = $poliza->$Campo;
                    }
                    Deuda::where('poliza', '=', $poliza->codigo)->where('subnomina_id', '=', $subnominaId)->update($update);
                }
    
                AgendaProceso::updateAgenda($IdAgenda, 16, 'Filas procesadas ' . ($q+1), 'actualización base póliza', $categoriaAgenda);
            }
         );

        AgendaProceso::updateAgenda($IdAgenda, 16, 'Finalización actualización de cartera póliza.', 'actualización base póliza', $categoriaAgenda);

        return true;
    }
}