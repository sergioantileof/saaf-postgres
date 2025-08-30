<?php

namespace App\Console\Commands\Importadores;

use App\Http\Controllers\ImportadorController;
use App\Models\AgendaProceso;
use Illuminate\Console\Command;

class ImportarPolizasCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'importar:importar-polizas-command';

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

        $proceso = AgendaProceso::where("agenda_procesos.estado_id", "=", 1)
                        ->where("agenda_procesos.fecha", "=", date("Y-m-d"))
                        ->where("agenda_procesos.proceso", "=", "importar-polizas")
                        ->first();
    
        if( !empty($proceso) )
        {
            $agenda_id = $proceso->id;
            $email_user = $proceso->user->email;
            $archivo = $proceso->archivo;
            $cobro_id = $proceso->cobro_id;
            $user_asigna_id = $proceso->user_asigna_id;
            $user_codigos = new ImportadorController();
            $user_codigos->importarPolizas($agenda_id, $email_user, $archivo, $cobro_id, $user_asigna_id);
        }

    }
}
