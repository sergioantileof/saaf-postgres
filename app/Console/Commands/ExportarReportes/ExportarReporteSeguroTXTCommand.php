<?php

namespace App\Console\Commands\ExportarReportes;

use App\Http\Controllers\ExportarExcelController;
use App\Models\AgendaProceso;
use Illuminate\Console\Command;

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
                                            ->where("agenda_procesos.fecha", "=", $fechaHoy)
                                            ->where("agenda_procesos.proceso", "=", "exportar-reporte-seguros")
                                            ->first();
        if( !empty($proceso) )
        {

        $agenda_id = $proceso->id;
        $matriz = $proceso->matriz;

            if( empty($hora) || ($hora == $horaHoy)  )
            {
                $importar = New ExportarExcelController();
                $importar->exportarReporteSeguro($agenda_id, $matriz);
            }
        }
    }
}
