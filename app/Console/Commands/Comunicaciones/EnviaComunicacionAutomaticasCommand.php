<?php

namespace App\Console\Commands\Comunicaciones;

use App\Http\Controllers\ComunicacionController;
use App\Models\ConfiguracionesGlobal;
use Illuminate\Console\Command;

class EnviaComunicacionAutomaticasCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'comunicaciones:envia-comunicacion-automaticas-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Proceso que evalúa y envía las comunicaciones automáticas y programadas';

    /**
     * Execute the console command.
     */
    public function handle()
    {

        $comunicacionesAutomaticas = ConfiguracionesGlobal::getConfiguracionAtributo("comunicacionesAutomaticas");
        if($comunicacionesAutomaticas)
        {
            $comunicacion = new ComunicacionController();
            $comunicacion->ejecutaEnviosEmail();
            $comunicacion->ejecutaEnviosSms();
            $comunicacion->ejecutaEnviosWhatsapp();
        }

    }
}
