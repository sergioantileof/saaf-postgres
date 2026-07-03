<?php

namespace App\Console\Commands\Importadores;

use App\Http\Controllers\ImportadorController;
use App\Models\AgendaProceso;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class ImportarFormularioDigitaccionCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'importar:importar-formulario-digitaccion-command';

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
                                            ->where("agenda_procesos.proceso", "=", "importar-formulario")
                                            ->first();

        try{

            if( !empty($proceso) )
            {
                $email_user = $proceso->user->email;
                $agenda_id = $proceso->id;
                $archivo = $proceso->archivo;
                $cobro_id = $proceso->cobro_id;
                $periodo = $proceso->periodo;
                $fecha_entrega = $proceso->fecha_entrega;
                $hora = $proceso->hora;

                if( empty($hora) || ($hora == $horaHoy)  )
                {
                    $importar = new ImportadorController();
                    $importar->importarDocumentoColectivo($agenda_id, $fecha_entrega, $cobro_id);
                }
            }

        }catch(Exception $e){

            Log::info($e->getMessage() . PHP_EOL . $e->getFile() . PHP_EOL . $e->getLine() . PHP_EOL . $e->getTraceAsString());

        }

    }
}