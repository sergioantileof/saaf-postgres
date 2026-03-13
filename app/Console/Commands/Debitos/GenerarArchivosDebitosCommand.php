<?php

namespace App\Console\Commands\Debitos;

use App\Http\Controllers\DeudaController;
use App\Models\AgendaProceso;
use Illuminate\Console\Command;

class GenerarArchivosDebitosCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'generar:generar-archivos-debitos-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {

        $proceso = AgendaProceso::where("agenda_procesos.estado_id", "=", 1)
                                            ->where("agenda_procesos.fecha", "=", date("Y-m-d"))
                                            ->where("agenda_procesos.proceso", "=", "genera-archivo-debito")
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
            $parametro1 = $proceso->parametro1;
            $matriz = json_decode($proceso->matriz);

            $proceso = new DeudaController();
            
            if( $parametro1 == 'generacion')
            {

                $proceso->generarArchivoEmpleador($agenda_id, $cobro_id, $subnomina_id, $periodo, $user_id, $matriz);

            }elseif( $parametro1 == 'asignacion')
            {

                $proceso->asignacionArchivoEmpleador($agenda_id, $cobro_id, $subnomina_id, $periodo, $user_id, (array)$matriz);

            }
        }
    }
}