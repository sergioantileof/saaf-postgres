<?php

namespace App\Class;

use App\Models\AgendaProceso;
use App\Models\Deuda;
use App\Models\Subnomina;
use Exception;
use Illuminate\Support\Facades\DB;

class SubNominaClass 
{

    static public function generarSubNomina($IdAgenda, $cobroId, $empresaId, $periodoForm, $userId, $archivo, $categoriaAgenda)
    {

        if($IdAgenda > 0)
        {
            AgendaProceso::updateAgenda($IdAgenda, 16, 'Generando subnómina', 'subnomina', $categoriaAgenda);
        }

        $subnominaActual = Subnomina::where("cobro_id", $cobroId)->where("empresa_id", $empresaId)->where("periodo", $periodoForm)->first();

        if( !empty($subnominaActual) )
        {

            $subnomina_id = $subnominaActual->id;

        }else{
            $subnomina = Subnomina::create([
                'periodo' => $periodoForm,
                'archivo' => $archivo,
                'cantidad' => NULL,
                'total' => NULL,
                'asegurados' => NULL,
                'empresas' => NULL,
                'user_id' => $userId,
                'cobro_id' => $cobroId,
                'empresa_id' => $empresaId,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            $subnomina_id = $subnomina->id;

        }

        return $subnomina_id;
    }

    static public function actualizaSubNomina($IdAgenda, $subnominaId, $cobroId, $periodoForm, $categoriaAgenda)
    {

        if($IdAgenda > 0)
        {
            AgendaProceso::updateAgenda($IdAgenda, 16, 'Inicia actualización de subnómina.', 'subnomina', $categoriaAgenda);
        }

        if(config("database.default") === "pgsql")
        {
            $campo1 = "SUM(deudas.total)::numeric";
        }else{
            $campo1 = "SUM(deudas.total)";
        }

        $deudaDatos = Deuda::select(
                                DB::Raw("COUNT(deudas.id) as cantidad"),                        
                                DB::Raw("ROUND($campo1, 0) as total"),
                                DB::Raw("COUNT(DISTINCT deudas.rut_2) AS asegurados"),
                                DB::Raw("COUNT(DISTINCT deudas.rut) AS empresas"),
                                DB::Raw("COUNT(DISTINCT deudas.poliza) AS polizas")
                                )
                            ->where('deudas.cobro_id', $cobroId)
                            ->where('deudas.periodo', $periodoForm)
                            ->first();

        Subnomina::where('id', $subnominaId)->update([
            'cantidad' => $deudaDatos->cantidad,
            'total' =>  $deudaDatos->total,
            'asegurados' => $deudaDatos->asegurados,
            'polizas' => $deudaDatos->polizas,
            'empresas' => $deudaDatos->empresas,
            'updated_at' => now()
        ]);

        return true;
    
    }
}