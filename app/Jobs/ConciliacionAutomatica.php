<?php

namespace App\Jobs;

use App\Http\Controllers\ConciliacionController;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ConciliacionAutomatica implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $fecha;
    /**
     * Create a new job instance.
     */
    public function __construct($fecha)
    {
        $this->fecha = $fecha;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {

        $fecha_cartola = $this->fecha;

        $automatica = new ConciliacionController();

        $automatica->conciliacionAutomaticaRut($fecha_cartola);

        $automatica->conciliacionAutomaticaGlosa($fecha_cartola);
    }
}
