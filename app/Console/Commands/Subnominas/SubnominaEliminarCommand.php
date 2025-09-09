<?php

namespace App\Console\Commands\Subnominas;

use App\Http\Controllers\SubnominaController;
use App\Models\AgendaProceso;
use Illuminate\Console\Command;

class SubnominaEliminarCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'subnomina:subnomina-eliminar-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Elimina la importación de la subnómina';

    /**
     * Execute the console command.
     */
    public function handle()
    {

        $fechaHoy = date("Y-m-d");
        $horaHoy = date("H:i:00");
        $proceso = AgendaProceso::where("agenda_procesos.estado_id", "=", 1)
                                            ->where("agenda_procesos.fecha", "=", $fechaHoy)
                                            ->where("agenda_procesos.proceso", "=", "subnomina-eliminar")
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

            $parametro1 = $proceso->parametro1;
            $parametro2 = $proceso->parametro2;

            if( empty($hora) || ($hora == $horaHoy)  )
            {
                $importar = new SubnominaController();
                $importar->eliminarSubnominaProceso($agenda_id, $parametro2, $parametro1);
            }
        }

    }
}
