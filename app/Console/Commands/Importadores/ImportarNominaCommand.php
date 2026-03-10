<?php

namespace App\Console\Commands\Importadores;

use App\Http\Controllers\ImportadorController;
use App\Models\AgendaProceso;
use Illuminate\Console\Command;

class ImportarNominaCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'importar:importar-nomina-command';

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

        $fechaHoy = date("Y-m-d");
        $horaHoy = date("H:i:00");
        $proceso = AgendaProceso::where("agenda_procesos.estado_id", "=", 1)
                                            ->where("agenda_procesos.fecha", "=", $fechaHoy)
                                            ->where("agenda_procesos.proceso", "=", "importar-debito")
                                            ->first();

        if( !empty($proceso) )
        {
            $accion = $proceso->accion;
            $email_user = $proceso->user->email;
            $agenda_id = $proceso->id;
            $archivo = $proceso->archivo   ;
            $cobro_id = $proceso->cobro_id;
            $periodo = $proceso->periodo;
            $fecha_entrega = $proceso->fecha_entrega;
            $hora = $proceso->hora;
            $parametro1 = (boolean)$proceso->parametro1;
            $matriz = json_decode($proceso->matriz);

            if( empty($hora) || ($hora == $horaHoy)  )
            {

                if( $parametro1 )
                {

                    $importar = new ImportadorController();
                    $importar->importarDebitoMultiHojas($agenda_id, $email_user, $archivo, $cobro_id, $periodo, $fecha_entrega, $accion, $matriz);

                }elseif( !$parametro1)
                {

                    $importar = new ImportadorController();
                    $importar->importarDebito($agenda_id, $email_user, $archivo, $cobro_id, $periodo, $fecha_entrega, $accion, $matriz);
                
                }

            }
        }

    }
}