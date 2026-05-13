<?php

namespace App\Console\Commands\Requerimientos;

use App\Http\Controllers\EmailController;
use Illuminate\Console\Command;

class LeeEmailBandejaAPICommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:lee-email-bandeja-api-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Carga los emails que llegan a la bandeja especificada con conexión a través de API como los correos de Microsoft';

    /**
     * Execute the console command.
     */
    public function handle()
    {
       
        $fechaActual = date("Y-m-d");
        $hora = date("H");
        $minuto = date("i");
        $diaSemana = date("N");
        $diasResta = ($diaSemana == 1) ? 3 : 1;
        if(($hora == "08" && $minuto == "10") || ($hora == "08" && $minuto == "30"))
        {
            $diasResta = ($diaSemana == 1) ? 3 : 1;
        }else{
            $diasResta = 0;
        }
        $fecha = date("Y-m-d", strtotime($fechaActual . " - " . $diasResta . " days"));

        $lectura = new EmailController();
        $lectura->leerBandejasAPI($fecha);

    }
}