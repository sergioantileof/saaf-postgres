<?php

namespace App\Console\Commands\TransformacionArchivos;

use App\Http\Controllers\ExtraccionController;
use App\Models\AgendaProceso;
use Illuminate\Console\Command;

class ExtraccionDatosNominasCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'extraccion:extraccion-datos-nominas-command';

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
        $extraer = new ExtraccionController();
        $extraer->extraeDatosSFTP($cobro_id);


    }
}
