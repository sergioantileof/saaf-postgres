<?php

namespace App\Console\Commands\Rendiciones;

use App\Models\AgendaProceso;
use App\Imports\CCAImportar;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ImportarRendicionCCACommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'importar:importar-rendicion-cca-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Permite cargar la rendición de reportes de CCA';

    /**
     * Execute the console command.
     */
    public function handle()
    {

        $fechaHoy = date("Y-m-d");
        $horaHoy = date("H:i:00");
        $proceso = AgendaProceso::where("agenda_procesos.estado_id", "=", 1)
                                            ->where("agenda_procesos.fecha", "=", $fechaHoy)
                                            ->where("agenda_procesos.proceso", "=", "importar-rendicion-cca")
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
            $ejecutar = true;

            if( empty($hora) || ($hora == $horaHoy)  )
            {
                $importar = new CCAImportar($agenda_id, $email_user, $archivo, $periodo, $cobro_id, $user_id, $parametro1, $ejecutar);
                $importar->generarRendicionDetalle();
            }
        }
    }
}