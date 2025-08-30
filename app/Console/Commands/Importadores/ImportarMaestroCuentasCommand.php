<?php

namespace App\Console\Commands\Importadores;

use App\Models\AgendaProceso;
use App\Imports\MaestroCuentasImportar;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ImportarMaestroCuentasCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'importar:importar-maestro-cuentas-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Permite cargar la base de maestro de clientes';

    /**
     * Execute the console command.
     */
    public function handle()
    {

        $fechaHoy = date("Y-m-d");
        $horaHoy = date("H:i:00");
        $proceso = AgendaProceso::where("agenda_procesos.estado_id", "=", 1)
                                            ->where("agenda_procesos.fecha", "=", $fechaHoy)
                                            ->where("agenda_procesos.proceso", "=", "importar-maestro-cuentas")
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

            if( empty($hora) || ($hora == $horaHoy)  )
            {
                $importar = new MaestroCuentasImportar($agenda_id, $email_user, $archivo, $periodo, $cobro_id);
                $importar->generarImportacion();
            }
        }
    }
}