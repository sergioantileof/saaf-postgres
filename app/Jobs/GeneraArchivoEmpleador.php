<?php

namespace App\Jobs;

use App\Http\Controllers\DeudaController;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GeneraArchivoEmpleador implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $cobro_id;
    public $subnomina_id;
    public $periodo;
    public $user_id;

    /**
     * Create a new job instance.
     */
    public function __construct($cobro_id, $subnomina_id, $periodo, $user_id)
    {
        $this->cobro_id = $cobro_id;
        $this->subnomina_id = $subnomina_id;
        $this->periodo = $periodo;
        $this->user_id = $user_id;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        //$proceso = new DeudaController();
        //$proceso->generarArchivoEmpleador($this->cobro_id, $this->subnomina_id, $this->periodo, $this->user_id);

    }
}
