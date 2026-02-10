<?php

namespace App\Console\Commands\ExportarReportes;

use App\Http\Controllers\ExportarExcelController;
use App\Models\AgendaProceso;
use Illuminate\Console\Command;

class ExportarReporteInformeCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'exportar:exportar-reporte-informe-command';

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
                                            ->where("agenda_procesos.proceso", "=", "generar-reporte-informe-deudas")
                                            ->first();
        if( !empty($proceso) )
        {

        $user_id = $proceso->user->id;
        $cobro_id = $proceso->cobro_id;
        $email_user = $proceso->user->email;
        $agenda_id = $proceso->id;
        $archivo = $proceso->archivo   ;
        $periodo = $proceso->periodo;
        $fecha_entrega = $proceso->fecha_entrega;
        $subnomina_id = $proceso->subnomina_id;
        $matriz = $proceso->matriz;
        $informeId = $proceso->parametro1;
        $limitIninio = $proceso->parametro2;
        $limitDescarga = $proceso->parametro3;
        $salida = $proceso->salida;

            if( empty($hora) || ($hora == $horaHoy)  )
            {
                if( $cobro_id === 26 )
                {
                    $importar = New ExportarExcelController();
                    $importar->reporteInformeDeudaEspecial($agenda_id, $matriz, $limitDescarga, $cobro_id, $informeId, $limitIninio);
                }else
                {

                    if(strtolower($salida) == 'excel')
                    {
                        $importar = New ExportarExcelController();
                        $importar->reporteInformeDeuda($agenda_id, $matriz, $limitDescarga, $cobro_id, $informeId, $limitIninio);
                    }elseif(strtolower($salida) == 'txt')
                    {
                        $importar = New ExportarExcelController();
                        $importar->reporteInformeDeudaTxt($agenda_id, $matriz, $limitDescarga, $cobro_id, $informeId, $limitIninio);                        
                    }

                }

            }
        }

    }
}
