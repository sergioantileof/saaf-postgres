<?php

namespace App\Console\Commands\Regularizacion;

use App\Mail\NotificacionCargaDebitoFtpMailable;
use App\Models\Bitacora;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class RegularizaBitacora9Command extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'regulariza:bitacora9-command';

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
        try {
            $msj = 'Ha iniciado el proceso de actualización WSM Código 9';
            Mail::mailer('smtp2')->to("s.antileofuentes@gmail.com")->send(new NotificacionCargaDebitoFtpMailable("2024-01-01", NULL, NULL, $msj, date("Y-m-d H:i:s")));
            $limit = 11000;
            $bitacoras = Bitacora::where("bitacora_tipo_id", "=", 9)->where("cambio", "=", 0)->limit($limit)->get();
            $contador = 0;
            foreach($bitacoras as $bitacora)
            {
                $id = $bitacora->id;
                $rut = $bitacora->rut;
                $glosa = $bitacora->glosa;
                $created_at = $bitacora->created_at;
                        
                $id = $bitacora->id;
                $rut = $bitacora->rut;
                $glosa = $bitacora->glosa;
                $created_at = $bitacora->created_at;
        
                $glosaResto = substr($glosa, 31);
                $matriz = explode(" ", $glosaResto);
                $a = substr($matriz[2], 0, 4);
                $m = substr($matriz[2], 4, 2);
                $d = substr($matriz[2], 6, 2);
                $glosaNueva = 'Período: '.$a.'-'.$m.'-'.$d.' Cantidad: '.$matriz[4].' Archivo: '.trim($matriz[6]);
                Bitacora::where("id", $id)->update(['cambio' => 1, 'glosa' => trim($glosaNueva), 'fecha' => $created_at]);
                $contador++;
    
            }

            $msj = 'Ha finalizado el proceso de actualización WSM Código 9, registros: '.$contador;
            Mail::mailer('smtp2')->to("s.antileofuentes@gmail.com")->send(new NotificacionCargaDebitoFtpMailable("2024-01-01", NULL, NULL, $msj, date("Y-m-d H:i:s")));

        } catch (Exception $e) {

            Log::info($e->getMessage());
            $msj = 'ERROR WSM Código 9: ' . $e->getMessage();
            Mail::mailer('smtp2')->to("s.antileofuentes@gmail.com")->send(new NotificacionCargaDebitoFtpMailable("2024-01-01", NULL, NULL, $msj, date("Y-m-d H:i:s")));
        }
    }
}
