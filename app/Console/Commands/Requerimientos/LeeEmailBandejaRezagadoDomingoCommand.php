<?php

namespace App\Console\Commands\Requerimientos;

use App\Http\Controllers\EmailController;
use Illuminate\Console\Command;

class LeeEmailBandejaRezagadoDomingoCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:lee-email-bandeja-rezagado-domingo-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Carga los emails que llegan a la bandeja especificada';

    /**
     * Execute the console command.
     */
    public function handle()
    {
       
        $fechaActual = date("Y-m-d");
        $diasResta = 1;
        $fecha = date("Y-m-d", strtotime($fechaActual . " - " . $diasResta . " days"));
        $lectura = new EmailController();
        $lectura->leerBandejasIMAP2($fecha);

    }
}