<?php

namespace App\Console\Commands\Dashboard;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class RecaudacionHistoriaCommand extends Command
{

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:recaudacion-historia-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Proceso que genera el resumen de la recaudación para consumo de información en el Dasboard';

    /**
     * Execute the console command.
     */
    public function handle()
    {

        try{

            $this->line("Inicia");

            $columnas[] = DB::Raw("deudas.periodo");
            $columnas[] = DB::Raw("deudas.cobro_id");
            $columnas[] = DB::Raw("deudas.subnomina_id");
            $columnas[] = DB::Raw("cobros.titulo");
            $columnas[] = DB::Raw("SUM(deudas.total) as total");
            $columnas[] = DB::Raw("COUNT(deudas.id) as cantidad");
            $columnas[] = DB::Raw("(SELECT COUNT(*) FROM deudas d1 where d1.periodo = deudas.periodo AND d1.cobro_id = deudas.cobro_id AND d1.subnomina_id = deudas.subnomina_id AND d1.estado_id = 32) as recauda_cantidad");
            $columnas[] = DB::Raw("(SELECT SUM(d1.total) FROM deudas d1 where d1.periodo = deudas.periodo AND d1.cobro_id = deudas.cobro_id AND d1.subnomina_id = deudas.subnomina_id AND d1.estado_id = 32) as recauda_total");

            $wheres[] = ["deudas.periodo", ">=", "2025-12-01"];
            $wheres[] = ["deudas.cobro_id", ">=", 1];
            $wheres[] = ["cobros.panel", "=", "cobranza-recaudacion"];

            $groupBy[] = DB::Raw("deudas.periodo");
            $groupBy[] = DB::Raw("deudas.cobro_id");
            $groupBy[] = DB::Raw("deudas.subnomina_id");
            $groupBy[] = DB::Raw("cobros.titulo");

            $reorders[] = ["deudas.cobro_id", "desc"];
            $reorders[] = ["deudas.periodo", "asc"];

            $this->line("Query");

            $colecciones = DB::table("deudas")
                            ->leftJoin("cobros", "cobros.id", "=", "deudas.cobro_id")
                            ->select($columnas)
                            ->where($wheres)
                            ->groupBy($groupBy)
                            ->get();

            $matriz = [];
            $matrizTotalMes = [];

            $this->line("Inicio Iteración");

            foreach($colecciones as $i => $coleccion)
            {
                $periodo = $coleccion->periodo;
                $cobro_id = $coleccion->cobro_id;
                $subnomina_id = $coleccion->subnomina_id;
                $total = $coleccion->total;
                $cantidad = $coleccion->cantidad;
                $recauda_total = $coleccion->recauda_total;
                $recauda_cantidad = $coleccion->recauda_cantidad; 

                if(array_key_exists($periodo, $matrizTotalMes))
                {

                    $matrizTotalMes[$periodo]["total"] = $matrizTotalMes[$periodo]["total"] + $total;
                    $matrizTotalMes[$periodo]["cantidad"] = $matrizTotalMes[$periodo]["cantidad"] + $cantidad;
                    $matrizTotalMes[$periodo]["recauda_total"] = $matrizTotalMes[$periodo]["recauda_total"] + $recauda_total;
                    $matrizTotalMes[$periodo]["recauda_cantidad"] = $matrizTotalMes[$periodo]["recauda_cantidad"] + $recauda_cantidad;

                }else{

                    $matrizTotalMes[$periodo]["total"] = $total;
                    $matrizTotalMes[$periodo]["cantidad"] = $cantidad;
                    $matrizTotalMes[$periodo]["recauda_total"] = $recauda_total;
                    $matrizTotalMes[$periodo]["recauda_cantidad"] = $recauda_cantidad;

                }

                $matriz[$i]['periodo'] = $periodo;
                $matriz[$i]['cobro_id'] = $cobro_id;
                $matriz[$i]['subnomina_id'] = $subnomina_id;
                $matriz[$i]['total'] = $total;
                $matriz[$i]['cantidad'] = $cantidad;
                $matriz[$i]['recauda_total'] = $recauda_total;
                $matriz[$i]['recauda_cantidad'] = $recauda_cantidad; 
                $matriz[$i]['efectividad_total'] = ($recauda_total > 0) ? round((($recauda_total / $total) * 100), 2) : 0;
                $matriz[$i]['efectividad_cantidad'] = ($recauda_cantidad > 0) ? round((($recauda_cantidad / $cantidad) * 100), 2) : 0; 

            }

            $matrizTotalesMeses = [];

            foreach($matrizTotalMes as $periodo => $totalMes)
            {
                $matrizTotalesMeses[$periodo]["periodo"] = $periodo;
                $matrizTotalesMeses[$periodo]["total"] = $totalMes["total"];
                $matrizTotalesMeses[$periodo]["cantidad"] = $totalMes["cantidad"];
                $matrizTotalesMeses[$periodo]["recauda_total"] = $totalMes["recauda_total"];
                $matrizTotalesMeses[$periodo]["recauda_cantidad"] = $totalMes["recauda_cantidad"];
                $matrizTotalesMeses[$periodo]["efectividad_total"] = ($totalMes["recauda_total"] > 0) ? round((($totalMes["recauda_total"] / $totalMes["total"]) * 100), 2) : 0;
                $matrizTotalesMeses[$periodo]["efectividad_cantidad"] = ($totalMes["recauda_cantidad"] > 0) ? round((($totalMes["recauda_cantidad"] / $totalMes["cantidad"]) * 100), 2) : 0;

            }

            $this->line("Fin Iteración");

            $this->line("Mostrar");

            Cache::put('graficoRecaudacion-All', collect($matriz), now()->addMinutes(180));
            Cache::put('graficoRecaudacion-TotalMes', collect($matrizTotalesMeses), now()->addMinutes(180));

        }catch(\Exception $e)
        {

            \Illuminate\Support\Facades\Log::error('RecaudacionHistoriaCommand: '.$e->getMessage(), ['line' => $e->getLine(), 'file' => $e->getFile()]);
            $this->error($e->getMessage());

            return self::FAILURE;

        }
    
    }
}
