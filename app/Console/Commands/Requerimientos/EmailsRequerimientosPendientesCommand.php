<?php

namespace App\Console\Commands\Requerimientos;

use App\Http\Controllers\ComunicacionEmailController;
use App\Http\Controllers\EmailController;
use Illuminate\Console\Command;


class EmailsRequerimientosPendientesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:emails-requerimientos-pendientes-command';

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
       
        $emails = new ComunicacionEmailController();
        $emails->emailsRequerimientosPendientes();

    }
}
