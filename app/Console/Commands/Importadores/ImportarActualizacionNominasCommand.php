<?php

namespace App\Console\Commands\Importadores;

use App\Http\Controllers\ImportadorController;
use App\Models\AgendaProceso;
use Illuminate\Console\Command;

class ImportarActualizacionNominasCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'importar:importar-actualizacion-nominas-command';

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

        //$proceso = AgendaProceso::where("agenda_procesos.estado_id", "=", 1)
        //                                    ->where("agenda_procesos.fecha", "=", date("Y-m-d"))
        //                                    ->where("agenda_procesos.proceso", "=", "importar-debito")
        //                                    ->first();
            
            $cobro_id = 1;
            $nomina_nueva_id = 2;
            $importar = new ImportadorController();
            $importar->importarActualizacionNominas($cobro_id, $nomina_nueva_id);

    }
}
