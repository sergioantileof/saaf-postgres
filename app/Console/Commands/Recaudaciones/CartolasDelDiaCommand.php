<?php

namespace App\Console\Commands\Recaudaciones;

use App\Helpers\Fechas;
use App\Http\Controllers\ExportarExcelController;
use Illuminate\Console\Command;

class CartolasDelDiaCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'exportar:cartolas-del-dia-command';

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
        $diaLaboral = Fechas::diasLaboral();
        if($diaLaboral)
        {
            $exportar = new ExportarExcelController();
            $exportar->generarCartolaDelDia();
        }

    }
}
