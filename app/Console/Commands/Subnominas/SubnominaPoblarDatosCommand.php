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

        $cliente = "sura";
        $nombreApi = "api personas";

        $importar = new SubnominaController();
        //$importar->poblarDatosSubnominaProceso();
        $importar->poblarDatosEspecial($cliente, $nombreApi);
    }
}
