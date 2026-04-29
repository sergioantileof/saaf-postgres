<?php

namespace App\Console\Commands\Comunicaciones;

use App\Http\Controllers\ComunicacionController;
use App\Models\AgendaProceso;
use Illuminate\Console\Command;

class EnviaComunicacionAgendadasCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'comunicaciones:envia-comunicacion-agendadas-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Proceso que evalúa y envía las comunicaciones agendadas';

    /**
     * Execute the console command.
     */
    public function handle()
    {

        $fechaHoy = date("Y-m-d");
        $horaHoy = date("H:i:00");
        $proceso = AgendaProceso::where("agenda_procesos.estado_id", "=", 1)
                                            ->where("agenda_procesos.fecha", "=", $fechaHoy)
                                            ->where("agenda_procesos.proceso", "=", "envio-comunicacion-agendada")
                                            ->first();

        if( !empty($proceso) )
        {
            $email_user = $proceso->user->email;
            $agenda_id = $proceso->id;
            $archivo = $proceso->archivo   ;
            $cobro_id = $proceso->cobro_id;
            $subnomina_id = $proceso->subnomina_id;
            $periodo = $proceso->periodo;
            $fecha_entrega = $proceso->fecha_entrega;
            $hora = $proceso->hora;
            $user_id = $proceso->user_id;
            $parametro1 = $proceso->parametro1;
            $parametro2 = $proceso->parametro2;
            $matriz = json_decode($proceso->matriz);
            $ejecutar = true;

            if( empty($hora) || ($hora == $horaHoy)  )
            {
                $idAgenda = $agenda_id;
                $comunicacionCicloId = (int)$parametro1;
                $subnominaId = $subnomina_id;
                $configuraciones = $matriz;
                $userId = $user_id;
                $comunicacion = new ComunicacionController();
                $comunicacion->ejecutarEnvioComunicacionesProgramadas($idAgenda, $comunicacionCicloId, $subnominaId, $configuraciones, $userId);
            }
        }
    }
}
