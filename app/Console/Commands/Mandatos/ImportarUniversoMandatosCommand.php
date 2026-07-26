<?php

namespace App\Console\Commands\Mandatos;

use App\Http\Controllers\DeudaController;
use App\Http\Controllers\ImportadorController;
use App\Models\AgendaProceso;
use Illuminate\Console\Command;

class ImportarUniversoMandatosCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'mandatos:importar-universo-mandatos-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Permite importar los universos de mandatos bancarios de Transbank o un Banco';

    /**
     * Execute the console command.
     */
    public function handle()
    {

        $proceso = AgendaProceso::where("agenda_procesos.estado_id", "=", 1)
                                            ->where("agenda_procesos.fecha", "=", date("Y-m-d"))
                                            ->where("agenda_procesos.proceso", "=", "importar-universo-mandatos")
                                            ->first();

        $procesoEnCurso = AgendaProceso::where("agenda_procesos.estado_id", "=", 16)
                                            ->where("agenda_procesos.fecha", "=", date("Y-m-d"))
                                            ->where("agenda_procesos.proceso", "=", "importar-universo-mandatos")
                                            ->count();

        if( !empty($proceso) && $procesoEnCurso == 0)
        {

            $user_id = $proceso->user->id;
            $email_user = $proceso->user->email;
            $agenda_id = $proceso->id;
            $archivo = $proceso->archivo   ;
            $cobro_id = $proceso->cobro_id;
            $periodo = $proceso->periodo;
            $fecha_entrega = $proceso->fecha_entrega;
            $subnomina_id = $proceso->subnomina_id;
            $parametro1 = $proceso->parametro1;
            $parametro2 = $proceso->parametro2;
            $empresaId = $proceso->empresa_id;

            $proceso = new ImportadorController();

            $proceso->importarUniversoMandato($agenda_id, $email_user, $archivo, $parametro1, $parametro2, $empresaId);                

            
        }
    }
}