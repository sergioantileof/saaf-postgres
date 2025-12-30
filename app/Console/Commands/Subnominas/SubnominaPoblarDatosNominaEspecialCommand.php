<?php

namespace App\Console\Commands\Subnominas;

use App\Http\Controllers\SubnominaController;
use Illuminate\Console\Command;

class SubnominaPoblarDatosNominaEspecialCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'subnomina:subnomina-poblar-datos-nomina-especial-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Consume una API para poblar datos de personas de la nómina espacial id 26';

    /**
     * Execute the console command.
     */
    public function handle()
    {

        $cliente = "sura";
        $nombreApi = "api personas";

        $importar = new SubnominaController();
        $importar->poblarDatosSubnominaEspecialProceso($cliente, $nombreApi);

    }

}
