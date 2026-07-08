<?php

namespace App\Console\Commands\Recaudaciones;

use App\Helpers\Fechas;
use App\Http\Controllers\ImportadorController;
use App\Models\AgendaProceso;
use Illuminate\Console\Command;

class CargaCartolaSantanderCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'importador:carga-cartola-santander-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Comando que ejecuta la carga de las cartolas';

    /**
     * Execute the console command.
     */
    public function handle()
    {

        $proceso = AgendaProceso::where("agenda_procesos.estado_id", "=", 1)
                                            ->where("agenda_procesos.fecha", "=", date("Y-m-d"))
                                            ->where("agenda_procesos.proceso", "=", "cartola-bancaria")
                                            ->first();

        if( !empty($proceso) )
        {

        $user_id = $proceso->user->id;
        $email_user = $proceso->user->email;
        $agenda_id = $proceso->id;
        $archivo = $proceso->archivo;
        $cobro_id = $proceso->cobro_id;
        $periodo = $proceso->periodo;
        $fecha_entrega = $proceso->fecha_entrega;
        $subnomina_id = $proceso->subnomina_id;
        $parametro1 = $proceso->parametro1;
        $diaLaboral = Fechas::diasLaboral();

            if($diaLaboral)
            {
                $importar = New ImportadorController();
                if($parametro1 === "unico")
                {
                    $importar->importarCartolaAutomaticaArchivoUnicoJobs($agenda_id, $fecha_entrega, $archivo);
                }elseif($parametro1 === "multiples")
                {
                    $importar->importarCartolaAutomaticaJobs($agenda_id, $periodo, $fecha_entrega);
                }
            }
        }
    }
}
