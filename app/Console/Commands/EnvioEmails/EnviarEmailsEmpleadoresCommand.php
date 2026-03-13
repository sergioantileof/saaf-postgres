<?php

namespace App\Console\Commands\EnvioEmails;

use App\Models\AgendaProceso;
use App\Http\Controllers\DeudaController;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class EnviarEmailsEmpleadoresCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:enviar-emails-empleadores-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Permite realizar el envío de los emails a empleadores con los documentos adjuntos.';

    /**
     * Execute the console command.
     */
    public function handle()
    {

        $fechaHoy = date("Y-m-d");
        $horaHoy = date("H:i:00");
        $proceso = AgendaProceso::where("agenda_procesos.estado_id", "=", 1)
                                            ->where("agenda_procesos.fecha", "=", $fechaHoy)
                                            ->where("agenda_procesos.proceso", "=", "envio-emails-empleadores")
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
            $ejecutar = true;
            $matriz = json_decode($proceso->matriz);

            if( empty($hora) || ($hora == $horaHoy)  )
            {
                $masivo = true;
                $enviarEmails = new DeudaController();
                $enviarEmails->emailProcesar($agenda_id, $masivo, $cobro_id, $subnomina_id, $periodo, (array)$matriz);
                
            }
        }
    }
}