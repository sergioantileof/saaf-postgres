<?php

namespace App\Console\Commands\Rendiciones;

use App\Http\Controllers\ImportadorController;
use App\Models\AgendaProceso;
use Illuminate\Console\Command;

class ImportarRendicionDinamicaCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'importar:importar-rendicion-dinamica-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Ejecuta la lectura e importación de las rendiciones configuradas';

    /**
     * Execute the console command.
     */
    public function handle()
    {

        $fechaHoy = date("Y-m-d");
        $horaHoy = date("H:i:00");
        $proceso = AgendaProceso::where("agenda_procesos.estado_id", "=", 1)
                                            ->where("agenda_procesos.fecha", "=", $fechaHoy)
                                            ->where("agenda_procesos.proceso", "=", "importar-rendicion-dinamica")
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
            $categoria = $proceso->parametro1;
            $procesoNombre = $proceso->parametro2;
            $user_asigna_id = $proceso->user_asigna_id;
            $user_id = $proceso->user_id;
            $accion = $proceso->accion;
            $rendicionRecaudadorId = (int)$proceso->parametro1;

            if( empty($hora) || ($hora == $horaHoy)  )
            {
                $rendicion = new ImportadorController();
                $rendicion->importarRendicionDinamica($agenda_id, $email_user, $archivo, $cobro_id, $periodo, $fecha_entrega, $accion, $rendicionRecaudadorId);
            }
        }

    }
}
