<?php

namespace App\Jobs;

use App\Models\Cobro;
use App\Models\Deuda;
use App\Models\DeudaAuditoria;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class CargaDebitoResumenCliente implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $cobro_id;
    public $empresa_id;
    public $subnomina_id;
    public $periodo;
    public $periodoAnterior;
    /**
     * Create a new job instance.
     */
    public function __construct($cobro_id, $empresa_id, $subnomina_id, $periodo)
    {
        $this->cobro_id = $cobro_id;
        $this->empresa_id = $empresa_id;
        $this->subnomina_id = $subnomina_id;
        $this->periodo = $periodo;
        $this->periodoAnterior = date("Y-m-d", strtotime($periodo . "- 1 month")); 
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $Fila = "Rut Cliente;Clientre;Póliza;Periodo1;Periodo2;Clasificación;Variación\r\n";

        $deudas = Deuda::select(
                        DB::Raw("deudas.rut_2 AS rut_cliente"),
                        DB::Raw("deudas.nombres AS cliente"),
                        DB::Raw("deudas.poliza AS poliza"),
                        DB::Raw("SUM(ROUND(deudas.total, 0)) AS periodo2"),
                    )
                    ->where("deudas.cobro_id",  $this->cobro_id)
                    ->where("deudas.empresa_id",  $this->empresa_id)
                    ->where("deudas.subnomina_id",  $this->subnomina_id)
                    ->where("deudas.periodo",  $this->periodo)
                    ->groupBy("deudas.rut_2", "deudas.poliza", "deudas.nombres")
                    //->limit(15) 
                    ->get();


        foreach($deudas as $deuda)
        {

            $deuP1 = Deuda::select(DB::Raw("SUM(ROUND(deudas.total, 0)) periodo1"))
                                        ->where("deudas.rut_2",  $deuda->rut_cliente)
                                        ->where("deudas.poliza",  $deuda->poliza)
                                        ->where("deudas.cobro_id",  $this->cobro_id)
                                        ->where("deudas.empresa_id",  $this->empresa_id)
                                        ->where("deudas.periodo",  $this->periodoAnterior)
                                        ->first();


            $clasificacion = NULL;
            $variacion = 0;

            if( $deuP1->periodo1 > 0 && $deuda->periodo2 > 0  )
            {
                
                $clasificacion = "antiguo";
                $variacion = round( (($deuda->periodo2-$deuP1->periodo1) / $deuda->periodo2), 3);

            }elseif( $deuP1->periodo1 > 0 && $deuda->periodo2 == ""  )
            {
                
                $clasificacion = "anterior";
                $variacion = 0;
            
            }elseif( $deuP1->periodo1 == "" && $deuda->periodo2 > 0  )
            {
            
                $clasificacion = "nuevo";
                $variacion = 1;
            
            }else
            {
            
                $clasificacion = "no definido";
                $variacion = NULL;
            
            }

            $Fila .= $deuda->rut_cliente.";".$deuda->cliente.";".$deuda->poliza.";".$deuP1->periodo1.";".$deuda->periodo2.";".$clasificacion.";".$variacion."\r\n";

            $key = $deuda->rut_cliente.'-'.$deuda->poliza.'-'.$this->periodo.'-'.$deuda->periodo2.'-'.$this->subnomina_id.'-'.$this->cobro_id.'-'.$this->empresa_id;

            DeudaAuditoria::create([
                'key' => $key,
                'categoria' => 'persona',
                'clasificacion' => $clasificacion,
                'rut' => $deuda->rut_cliente,
                'nombres' => strtolower($deuda->cliente),
                'poliza' => $deuda->poliza,
                'periodo' => $this->periodo,
                'total_subanterior' => NULL,
                'total_anterior' => $deuP1->periodo1,
                'total_actual' => $deuda->periodo2,
                'porcentaje' => $variacion,
                'subnomina_id' => $this->subnomina_id,
                'cobro_id' => $this->cobro_id,
                'empresa_id' => $this->empresa_id
            ]);
           
        }

        Log::build([
            'driver' => 'single',
            'path' => storage_path('logs/CargaDebitoResumenCliente.log'),
          ])->info($Fila);
    }
}
