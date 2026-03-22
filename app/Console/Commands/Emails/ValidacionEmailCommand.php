<?php

namespace App\Console\Commands\Emails;

use App\Http\Controllers\ValidacionesController;
use Illuminate\Console\Command;

class ValidacionEmailCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:validacion-email-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Proceso para validar los correos que ingresen a la tabla de contactos';

    /**
     * Execute the console command.
     */
    public function handle()
    {

        $validacion = new ValidacionesController();
        $validacion->ValidacionContactosEmails();
 
    }
}
