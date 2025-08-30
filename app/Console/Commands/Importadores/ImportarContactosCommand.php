<?php

namespace App\Console\Commands\Importadores;

use App\Http\Controllers\ImportadorController;
use App\Models\AgendaProceso;
use Illuminate\Console\Command;

class ImportarContactosCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'importar:importar-contactos-command';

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
                                            ->where("agenda_procesos.proceso", "=", "importar-contactos")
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
            $matriz = $proceso->matriz;

            if( empty($hora) || ($hora == $horaHoy)  )
            {
                $importar = new ImportadorController();
                //$importar->importarContactosWSM($agenda_id, $archivo, $cobro_id);
                $importar->importarContactos($agenda_id, $archivo, $cobro_id, $matriz);

            }
        }
    }
}
