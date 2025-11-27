<?php

namespace App\Console\Commands\ExportarReportes;

use App\Http\Controllers\ExportarExcelController;
use App\Models\AgendaProceso;
use Illuminate\Console\Command;

class ExportarReporteInformeDefaultCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'exportar:exportar-reporte-informe-default-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Comando que ejecuta la descarga del reporte';

    /**
     * Execute the console command.
     */
    public function handle()
    {

        $fechaHoy = date("Y-m-d");
        $horaHoy = date("H:i:00");
        $proceso = AgendaProceso::where("agenda_procesos.estado_id", "=", 1)
                                            ->where("agenda_procesos.fecha", "=", date("Y-m-d"))
                                            ->where("agenda_procesos.proceso", "=", "generar-reporte-informe-default")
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
                $importar->reporteInformeDeudaDefault($agenda_id, $matriz, $limitDescarga, $cobro_id, $limitIninio);
            }
        }

    }
}
