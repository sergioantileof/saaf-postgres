<?php

namespace App\Console\Commands\Regularizacion;

use App\Mail\NotificacionCargaDebitoFtpMailable;
use App\Models\Bitacora;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class RegularizaBitacora2Command extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'regulariza:bitacora2-command';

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

        $msj = 'Ha iniciado el proceso de actualización WSM Código 2';
        Mail::mailer('smtp2')->to("s.antileofuentes@gmail.com")->send(new NotificacionCargaDebitoFtpMailable("2024-01-01", NULL, NULL, $msj, date("Y-m-d H:i:s")));
        try {
            $limit = 12000;
            $bitacoras = Bitacora::where("bitacora_tipo_id", "=", 2)->where("cambio", "=", 0)->limit($limit)->get();
            $contador = 0;
            foreach($bitacoras as $bitacora)
            {
                $id = $bitacora->id;
                $rut = $bitacora->rut;
                $glosa = $bitacora->glosa;
                $created_at = $bitacora->created_at;
                        
                $posicion = strpos($glosa, ": ", 0); 
                list($parte1, $parte2) = explode(":", $glosa);
                $partes = explode(" ", $parte2);
                $monto = str_replace("$", "", $partes[4]);
                $glosaNueva = ucwords(trim($partes[1])).': '.trim($partes[2]).' '.ucwords(trim($partes[3])).': $'.number_format(trim($monto), 0, ',', '.').' '.ucwords($partes[5]).' '.ucwords($partes[6]).': '.$partes[7];
                
                Bitacora::where("id", $id)->update(['cambio' => 1, 'glosa' => $glosaNueva, 'fecha' => $created_at]);
                $contador++;
            }

            $msj = 'Ha finalizado el proceso de actualización WSM Código 2, registros: '.$contador;
            Mail::mailer('smtp2')->to("s.antileofuentes@gmail.com")->send(new NotificacionCargaDebitoFtpMailable("2024-01-01", NULL, NULL, $msj, date("Y-m-d H:i:s")));
        } catch (Exception $e) {

            Log::info($e->getMessage());
            $msj = 'ERROR WSM Código 2: ' . $e->getMessage();
            Mail::mailer('smtp2')->to("s.antileofuentes@gmail.com")->send(new NotificacionCargaDebitoFtpMailable("2024-01-01", NULL, NULL, $msj, date("Y-m-d H:i:s")));
        }

    }
}
