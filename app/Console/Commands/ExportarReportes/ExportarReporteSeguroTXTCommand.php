<?php

namespace App\Console\Commands\ExportarReportes;

use App\Http\Controllers\ExportarExcelController;
use App\Models\AgendaProceso;
use App\Models\ApisConsumo;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ExportarReporteSeguroTXTCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'exportar:exportar-reporte-seguro-txt-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generar la exportación de datos a un archivo TXT correspondiente al formato específico de seguros';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $fechaHoy = date("Y-m-d");
        $horaHoy = date("H:i:00");
        $proceso = AgendaProceso::where("agenda_procesos.estado_id", "=", 1)
                                            ->where("agenda_procesos.fecha", "=", date("Y-m-d"))
                                            ->where("agenda_procesos.proceso", "=", "exportar-reporte-seguros")
                                            ->first();
        if( !empty($proceso) )
        {

        $user_id = $proceso->user->id;
        $cobro_id = $proceso->cobro_id;
        $email_user = $proceso->user->email;
        $agenda_id = $proceso->id;
        $archivo = $proceso->archivo   ;
        $cobro_id = $proceso->cobro_id;
        $periodo = $proceso->periodo;
        $fecha_entrega = $proceso->fecha_entrega;
        $subnomina_id = $proceso->subnomina_id;
        $matriz = $proceso->matriz;
        $cobroId = $proceso->parametro1;
        $limitIninio = $proceso->parametro2;
        $limitDescarga = $proceso->parametro3;

            if( empty($hora) || ($hora == $horaHoy)  )
            {
                $importar = New ExportarExcelController();
                $importar->exportarReporteSeguro($agenda_id, $matriz, $limitDescarga, $cobro_id, $limitIninio);
            }
        }
    }
}
