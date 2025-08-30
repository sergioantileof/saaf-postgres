<?php

namespace App\Console\Commands\EnvioEmails;

use App\Http\Controllers\EmailController;
use App\Http\Controllers\PdfController;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use App\Mail\NotificacionProcesosMailable;
use App\Models\Cobro;
use Illuminate\Support\Facades\Mail;

class EnviaComprobantePagoCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'comprobante:envia-comprobante-pago-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Genera y envía comprobante de pago';

    /**
     * Execute the console command.
     */
    public function handle()
    {
       
        $nominas = Cobro::all();

        foreach($nominas as $nomina)
        {
            $cobro_id = $nomina->id;
            $comprobante = new PdfController();
            $comprobante->generarComprobantePago($cobro_id);
        }

    }
}
