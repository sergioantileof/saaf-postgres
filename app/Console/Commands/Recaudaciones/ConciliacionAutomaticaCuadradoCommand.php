<?php

namespace App\Console\Commands\Recaudaciones;

use App\Http\Controllers\ConciliacionController;
use Illuminate\Console\Command;

class ConciliacionAutomaticaCuadradoCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'importador:conciliacion-automatica-cuadrado-command';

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
        $fecha_cartola = date("Y-d-m", time());
        $fecha_cartola = "2024-08-01";

        $automatica = new ConciliacionController();

        $automatica->conciliacionAutomaticaRut($fecha_cartola);

        $automatica->conciliacionAutomaticaGlosa($fecha_cartola);
    }
}
