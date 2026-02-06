<?php

namespace App\Console\Commands\Subnominas;

use App\Class\ActualizacionEstadosDeudasClass;
use App\Class\ClienteClass;
use App\Class\OrigenHistoricoClass;
use App\Models\AgendaProceso;
use Illuminate\Console\Command;

class SubnominaReejecutarProcesosCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'subnomina:subnomina-reejecutar-procesos-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Reejecuta procesos agendados relacionados a la importación de datos';

    /**
     * Execute the console command.
     */
    public function handle()
    {

        $fechaHoy = date("Y-m-d");
        $horaHoy = date("H:i:00");
        $proceso = AgendaProceso::where("agenda_procesos.estado_id", "=", 1)
                                            ->where("agenda_procesos.fecha", "=", $fechaHoy)
                                            ->where("agenda_procesos.proceso", "=", "reejecutar-procesos")
                                            ->first();

        if( !empty($proceso) )
        {
            $accion = $proceso->accion;
            $email_user = $proceso->user->email;
            $agenda_id = $proceso->id;
            $archivo = $proceso->archivo;
            $cobro_id = $proceso->cobro_id;
            $subnomina_id = $proceso->subnomina_id;
            $periodo = $proceso->periodo;
            $fecha_entrega = $proceso->fecha_entrega;
            $hora = $proceso->hora;

            $parametro1 = (int)$proceso->parametro1;
            $parametro2 = $proceso->parametro2;

            if( empty($hora) || ($hora == $horaHoy)  )
            {
                if( $parametro1 == 37)
                {
                    ClienteClass::generarProcesoActualizarClientes($agenda_id, $subnomina_id, $parametro2, $estadoFinal = 7);

                }elseif( $parametro1 == 39)
                {
                    
                    $tipo = 'entrada';
                    $baseHistorica = new OrigenHistoricoClass($agenda_id, $tipo, $cobro_id, $subnomina_id, $parametro2);
                    $baseHistorica->generarConsumo();

                }elseif( $parametro1 == 40)
                {
                    
                    $actualizacionEstado = new ActualizacionEstadosDeudasClass($agenda_id, $cobro_id, $subnomina_id, $parametro2);
                    $actualizacionEstado->generarConsumo(7);

                }
            }
        }

    }

}
