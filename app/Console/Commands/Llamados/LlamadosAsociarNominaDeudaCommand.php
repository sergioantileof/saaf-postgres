<?php

namespace App\Console\Commands\Llamados;

use App\Http\Controllers\AloDeskController;
use App\Models\AlodeskLlamada;
use App\Models\Contacto;
use App\Models\Deuda;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class LlamadosAsociarNominaDeudaCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'importar:llamados-asociar-nomina-deuda-command';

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

        $limit = 200;

        try{
            

            $llamadas = AlodeskLlamada::where("type", "=", "out")
                            ->whereNull("cliente_id")
                            ->where("alodesk_llamadas.calldate", ">=", "2026-11-01 00:00:00")
                            ->where("alodesk_llamadas.id", ">=", 154629)
                            ->orderBy("id", "asc")
                            //->offset($offset)
                            ->limit($limit)
                            ->get();

            // $llamadas = AlodeskLlamada::select("alodesk_llamadas.id", "deudas.id as deuda_id", "deudas.cliente_id", "deudas.subnomina_id", "deudas.cobro_id")
            //                 ->leftJoin("deudas", "deudas.id", "=", "alodesk_llamadas.deuda_id")
            //                 ->whereNotNull("alodesk_llamadas.deuda_id")
            //                 ->where("alodesk_llamadas.type", "=", "out")
            //                 ->where("alodesk_llamadas.calldate", ">=", "2026-11-01 00:00:00")
            //                 ->whereNull("alodesk_llamadas.cliente_id")
            //                 ->orderBy("alodesk_llamadas.id", "desc")
            //                 ->limit($limit)
            //                 ->get();

            foreach($llamadas as $llamada)
            {

                // $id = $llamada->id;
                // $deuda_id = $llamada->deuda_id;
                // $cliente_id = $llamada->cliente_id;
                // $subnomina_id = $llamada->subnomina_id;
                // $cobro_id = $llamada->cobro_id;

                // $this->line("ID: " . $id . " Subnómina: " . $subnomina_id);
                
                // if(!empty($deuda_id))
                // {
                    
                //     AlodeskLlamada::where("id", "=", $id)->update(["cliente_id" => $cliente_id, "deuda_id" => $deuda_id, "subnomina_id" => $subnomina_id, "cobro_id" => $cobro_id]);
                //     $this->line("Modificado: " . $id);

                // }




                $numero = $llamada->callerId;
                $id = $llamada->id;

                $contacto = Contacto::where("valor", "=", $numero)->first();
                $clienteId = (!empty($contacto)) ? $contacto->cliente_id : NULL;

                $this->line("ID: " . $id);
                Log::info("ID: " . $id);

                if(!empty($clienteId))
                {
                    $deuda = Deuda::where("cliente_id", "=", $clienteId)->orderBy("id", "desc")->first();
                    $deudaId = (!empty($deuda)) ? $deuda->id : NULL;
                    $cobroId = (!empty($deuda)) ? $deuda->cobro_id : NULL;
                    $subnominaId = (!empty($deuda)) ? $deuda->subnomina_id : NULL;
                    $cliente_id =  (!empty($deuda)) ? $deuda->cliente_id : NULL;

                    if(!empty($deudaId))
                    {
                        AlodeskLlamada::where("id", "=", $id)->update(["cliente_id" => $cliente_id, "deuda_id" => $deudaId, "subnomina_id" => $subnominaId, "cobro_id" => $cobroId]);

                        $this->line("Modificado: " . $id);
                        Log::info("Modificado: " . $id);
                    }

                } 

            }

            $this->line("Resultado: " . $llamadas->count());

            return self::SUCCESS;

        }catch(Exception $e){
            
            Log::error('Error al ejecutar el comando LlamadosAsociarNominaDeudaCommand', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return self::FAILURE;

        }

    }
}
