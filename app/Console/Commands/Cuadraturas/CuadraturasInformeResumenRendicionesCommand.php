<?php

namespace App\Console\Commands\Cuadraturas;

use App\Class\CuadraturaRendicion;
use App\Models\AgendaProceso;
use Illuminate\Console\Command;

class CuadraturasInformeResumenRendicionesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:cuadraturas-informe-resumen-rendiciones-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Proceso que genera el resumen de la rendición de cuadraturas';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $fechaHoy = date("Y-m-d");
        $horaHoy = date("H:i:00");
        $proceso = AgendaProceso::where("agenda_procesos.estado_id", "=", 1)
                                            ->where("agenda_procesos.fecha", "=", $fechaHoy)
                                            ->where("agenda_procesos.proceso", "=", "cuadratura-informe-resumen-rendicion")
                                            ->first();

        if( !empty($proceso) )
        {
            $email_user = $proceso->user->email;
            $agenda_id = $proceso->id;
            $archivo = $proceso->archivo   ;
            $cobro_id = $proceso->cobro_id;
            $periodo = $proceso->periodo;
            $fecha_entrega = $proceso->fecha_entrega;
            $hora = $proceso->hora;
            $user_id = $proceso->user_id;
            $parametro1 = $proceso->parametro1;
            $parametro2 = $proceso->parametro2;
            $ejecutar = true;

            if( empty($hora) || ($hora == $horaHoy)  )
            {
                $importar = new CuadraturaRendicion($agenda_id, $email_user, $periodo, $user_id, $parametro1, $parametro2);
                $importar->ejecutarInformeResumen();
            }
        }
    }
}
