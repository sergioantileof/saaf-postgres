<?php

namespace App\Console\Commands\Ejemplo;

use App\Models\ApisRut;
use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;

class MyCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:mi-comando';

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

        $rutaDescarga = storage_path('app/public/ruts_cargar.txt');
        $fileSistem = new Filesystem;
        $contenido = $fileSistem->get($rutaDescarga);
        $filas = explode("\n", $contenido);

        foreach($filas as $i => $fila)
        {

            if($i > 0)
            {
                $campos = explode(";", $fila);
                ApisRut::create(['rut' => $campos[0], 'dv' => $campos[1], 'estado' => '0', 'fecha' => NULL]);
            }

        }

    }
}
