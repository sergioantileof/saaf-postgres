<?php

namespace App\Console\Commands\Notificaciones;

use App\Http\Controllers\ComunicacionEmailController;
use App\Http\Controllers\EmailController;
use Illuminate\Console\Command;


class EmailsResumenEstadosCampañasCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:emails-resumen-estados-campañas-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Envío de email con resumen de los estados de campañas';

    /**
     * Execute the console command.
     */
    public function handle()
    {
       
        $emails = new ComunicacionEmailController();
        $emails->emailsResumenEstadosCampañas();

    }
}
