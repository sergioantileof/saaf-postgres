<?php

namespace App\Console\Commands\Llamados;

use App\Http\Controllers\AloDeskController;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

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

        try{

            $fecha = date('Y-m-d');
            $type = 'report';
            $startDate = date('Y-m-d', strtotime('-2 day ' . $fecha));
            $endDate = date('Y-m-d', strtotime('+1 day ' . $fecha));
            $filter = 'todas';
            $callType = 'todas';
            $page = '0';
            $pageSize = '2000';
            $order = 'asc';
            $sentido = '';//out - in
            $aloDesk = new AloDeskController();
            $aloDesk->getReporteLlamadas($type, $startDate, $endDate, $sentido, $filter, $callType, $page, $pageSize, $order);

            return self::SUCCESS;

        }catch(Exception $e){
            
            Log::error('Error al ejecutar el comando AloDeskImportarReporteLlamadasCommand', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return self::FAILURE;

        }

    }
}
