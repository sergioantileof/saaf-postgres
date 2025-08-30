<?php

namespace App\Console\Commands\Llamados;

use App\Http\Controllers\AloDeskController;
use App\Http\Controllers\ImportadorController;
use App\Models\AgendaProceso;
use Illuminate\Console\Command;

class AloDeskImportarReporteLlamadasCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'importar:alodesk-importar-reporte-llamadas-command';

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

        $fecha = date('Y-m-d');
        $type = 'report';
        $startDate = date('Y-m-d', strtotime('-4 day ' . $fecha));
        $endDate = date('Y-m-d', strtotime('+2 day ' . $fecha));
        $filter = 'todas';
        $callType = 'todas';
        $page = '0';
        $pageSize = '2000';
        $order = 'asc';
        $sentido = '';//out - in
        $aloDesk = new AloDeskController();
        $aloDesk->getReporteLlamadas($type, $startDate, $endDate, $sentido, $filter, $callType, $page, $pageSize, $order);

    }
}
