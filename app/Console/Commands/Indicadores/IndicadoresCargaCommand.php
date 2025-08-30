<?php

namespace App\Console\Commands\Indicadores;

use App\Models\Indicadore;
use Illuminate\Console\Command;

class IndicadoresCargaCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'api-carga:indicadores-carga-command';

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

        $codigo = 'uf';
        $fecha_actual = date("10-m-Y");
        $fecha_fin = date("09-m-Y",strtotime($fecha_actual."+ 1 month"));
        $dias = (strtotime($fecha_actual)-strtotime($fecha_fin))/86400;
        $dias = abs($dias); 
        $dias = round(floor($dias), 0);

        for($f = 0 ; $f <= $dias ; $f++)
        {
            $fechaApi = date("d-m-Y",strtotime($fecha_actual."+ $f days"));
            $fechaGuardar = date("Y-m-d",strtotime($fecha_actual."+ $f days"));

            $url = "https://mindicador.cl/api/$codigo/$fechaApi";
            $curl = curl_init();
            curl_setopt($curl, CURLOPT_URL, $url);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($curl, CURLOPT_HEADER, false);
            $data = curl_exec($curl);
            curl_close($curl);
            $datos = json_decode($data, true);

            if( count($datos['serie']) > 0 )
            {
                $valor = $datos['serie'][0]['valor'];
                Indicadore::createIndicador($codigo, $fechaGuardar, $valor);
            }

        }

    }
}
