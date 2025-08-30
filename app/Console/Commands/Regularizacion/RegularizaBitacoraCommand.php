<?php

namespace App\Console\Commands\Regularizacion;

use App\Mail\NotificacionCargaDebitoFtpMailable;
use App\Models\Bitacora;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class RegularizaBitacoraCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'regulariza:bitacora-command';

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
            $msj = 'Ha iniciado el proceso de actualización WSM Código 1';
            Mail::mailer('smtp2')->to("s.antileofuentes@gmail.com")->send(new NotificacionCargaDebitoFtpMailable("2024-01-01", NULL, NULL, $msj, date("Y-m-d H:i:s")));
            $limit = 11000;
            $bitacoras = Bitacora::where("bitacora_tipo_id", "=", 1)->where("cambio", "=", 0)->limit($limit)->get();
            $contador = 0;
            foreach($bitacoras as $bitacora)
            {
                $id = $bitacora->id;
                $glosa = $bitacora->glosa;
                $created_at = $bitacora->created_at;
                $posicion = strpos($glosa, ": ", 0); 
                list($parte1, $parte2) = explode(":", $glosa);
        
                list($parte1_1, $parte2_2) = explode("$", $parte2);
                $glosa2 = $parte1_1.'$'.number_format($parte2_2, 0, ',', '.');
        
                $glosaNueva = str_replace(array("período", "monto"), array("Período:", "Monto:"), $glosa2);
        
                Bitacora::where("id", $id)->update(['cambio' => 1, 'glosa' => trim($glosaNueva), 'fecha' => $created_at]);
                $contador++;
    
            }

            $msj = 'Ha finalizado el proceso de actualización WSM Código 1, registros: '.$contador;
            Mail::mailer('smtp2')->to("s.antileofuentes@gmail.com")->send(new NotificacionCargaDebitoFtpMailable("2024-01-01", NULL, NULL, $msj, date("Y-m-d H:i:s")));

        } catch (Exception $e) {

            Log::info($e->getMessage());
            $msj = 'ERROR WSM Código 1: ' . $e->getMessage();
            Mail::mailer('smtp2')->to("s.antileofuentes@gmail.com")->send(new NotificacionCargaDebitoFtpMailable("2024-01-01", NULL, NULL, $msj, date("Y-m-d H:i:s")));
        }
    }
}
