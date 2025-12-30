<?php

namespace App\Console\Commands\ExportarReportes;

use App\Helpers\Fechas;
use App\Http\Controllers\ExportarExcelController;
use App\Http\Controllers\ImportadorController;
use App\Models\AgendaProceso;
use Illuminate\Console\Command;

class ExportarCartolaDiaCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'exportar:exportar-cartola-dia-command';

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

        $proceso = AgendaProceso::where("agenda_procesos.estado_id", "=", 1)
                                            ->where("agenda_procesos.fecha", "=", date("Y-m-d"))
                                            ->where("agenda_procesos.proceso", "=", "exportar-cartola-dia")
                                            ->first();

        if( !empty($proceso) )
        {

            $user_id = $proceso->user->id;
            $email_user = $proceso->user->email;
            $agenda_id = $proceso->id;
            $archivo = $proceso->archivo   ;
            $cobro_id = $proceso->cobro_id;
            $periodo = $proceso->periodo;
            $fecha_entrega = $proceso->fecha_entrega;
            $subnomina_id = $proceso->subnomina_id;
            $matriz = $proceso->matriz;

            $diaLaboral = Fechas::diasLaboral();

            if($diaLaboral)
            {
                $exportar = new ExportarExcelController();
                $exportar->generarCartolaDelDia($fecha_entrega, $agenda_id);
            }
        }

    }
}
