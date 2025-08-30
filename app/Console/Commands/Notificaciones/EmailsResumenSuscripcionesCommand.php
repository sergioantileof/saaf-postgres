<?php

namespace App\Console\Commands\Notificaciones;

use App\Http\Controllers\ComunicacionEmailController;
use App\Http\Controllers\EmailController;
use Illuminate\Console\Command;


class EmailsResumenSuscripcionesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:emails-resumen-suscripciones-campañas-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Envío de email con resumen de los casos de suscripción';

    /**
     * Execute the console command.
     */
    public function handle()
    {
       
        $emails = new ComunicacionEmailController();
        $emails->emailsResumenSuscripcionesResumenes();

    }
}
