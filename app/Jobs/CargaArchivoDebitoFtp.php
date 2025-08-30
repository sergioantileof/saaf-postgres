<?php

namespace App\Jobs;

use App\Http\Controllers\ImportadorController;
use App\Mail\NotificacionCargaDebitoFtpMailable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class CargaArchivoDebitoFtp implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $archivo, $cobro_id, $periodo, $fecha_entrega;
    /**
     * Create a new job instance.
     */
    public function __construct($archivo, $cobro_id, $periodo, $fecha_entrega)
    {
        $this->archivo = $archivo;
        $this->cobro_id = $cobro_id;
        $this->periodo = $periodo;
        $this->fecha_entrega = $fecha_entrega;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
       
        $importar = new ImportadorController();
        $importar->importarDebito($this->archivo, $this->cobro_id, $this->periodo, $this->fecha_entrega);

    }
}
