<?php

namespace App\Console\Commands\Subnominas;

use App\Http\Controllers\SubnominaController;
use App\Models\AgendaProceso;
use Illuminate\Console\Command;

class SubnominaPoblarDatosCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'subnomina:subnomina-poblar-datos-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Consume una API para poblar datos de personas';

    /**
     * Execute the console command.
     */
    public function handle()
    {

        /*
        $fechaHoy = date("Y-m-d");
        $horaHoy = date("H:i:00");
        $proceso = AgendaProceso::where("agenda_procesos.estado_id", "=", 1)
                                            ->where("agenda_procesos.fecha", "=", $fechaHoy)
                                            ->where("agenda_procesos.proceso", "=", "subnomina-api-actualizar")
                                            ->first();
        */
        /*
        if( !empty($proceso) )
        {
            $accion = $proceso->accion;
            $email_user = $proceso->user->email;
            $agenda_id = $proceso->id;
            $archivo = $proceso->archivo   ;
            $cobro_id = $proceso->cobro_id;
            $subnomina_id = $proceso->subnomina_id;
            $periodo = $proceso->periodo;
            $fecha_entrega = $proceso->fecha_entrega;
            $hora = $proceso->hora;

            $matriz = $proceso->matriz;

            if( empty($hora) || ($hora == $horaHoy)  )
            {
        */
                $importar = new SubnominaController();
                $importar->poblarDatosSubnominaProceso();
        //    }
        //}

    }
}
