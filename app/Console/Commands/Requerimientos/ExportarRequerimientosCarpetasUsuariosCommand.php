<?php

namespace App\Console\Commands\Requerimientos;

use App\Http\Controllers\AloDeskController;
use App\Http\Controllers\ExtraccionController;
use App\Http\Controllers\ImportadorController;
use App\Models\AgendaProceso;
use Illuminate\Console\Command;

class ExportarRequerimientosCarpetasUsuariosCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'exportar:exportar-requerimientos-carpetas-usuarios-command';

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

        $fechaHoy = date("Y-m-d");
        $horaHoy = date("H:i:00");
        $proceso = AgendaProceso::where("agenda_procesos.estado_id", "=", 1)
                                            ->where("agenda_procesos.fecha", "=", $fechaHoy)
                                            ->where("agenda_procesos.proceso", "=", "exportar-requerimientos-usuarios")
                                            ->first();

        if( !empty($proceso) )
        {
            $email_user = $proceso->user->email;
            $agenda_id = $proceso->id;
            $archivo = $proceso->archivo   ;
            $cobro_id = $proceso->cobro_id;
            $periodo = $proceso->periodo;
            $fecha_entrega = $proceso->fecha_entrega;
            $hora = $proceso->hora;
            $categoria = $proceso->parametro1;
            $procesoNombre = $proceso->parametro2;
            $user_asigna_id = $proceso->user_asigna_id;
            $user_id = $proceso->user_id;
            $parametro1 = $proceso->parametro1;

            if( empty($hora) || ($hora == $horaHoy)  )
            {
                $importar = new ExtraccionController();
                $importar->extraeRequerimientosEmails($agenda_id, $fecha_entrega, $parametro1);
            }
        }
    }
}
