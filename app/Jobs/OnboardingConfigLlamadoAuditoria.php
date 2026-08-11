<?php

namespace App\Jobs;

use App\Helpers\ExcepcionHelpers;
use App\Models\Auditoria;
use App\Models\AuditoriasConcepto;
use App\Models\Cobro;
use App\Models\ProductosPlanesDetalle;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Throwable;

class OnboardingConfigLlamadoAuditoria implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */

    public int $userId;
    /**
     * Create a new job instance.
     */
    public function __construct(int $userId)
    {        
        $this->userId = $userId;    
    }

    /**
     * Execute the job.
     */    
    public function handle(): void
    {
        
        $userId = $this->userId;
        
        $matrizConceptos = [
            ["titulo" => "saludo", "tipo_valor" => "unitario", "valores" => "igual,parecido,distinto"],
            ["titulo" => "mensaje", "tipo_valor" => "unitario", "valores" => "igual,parecido,distinto"],
            ["titulo" => "despedida", "tipo_valor" => "unitario", "valores" => "igual,parecido,distinto"],
        ];
        
        try{

            $user = User::with(['suscripcionMedioPago', 'nominas'])->find($userId);
            $empresaId = $user->empresa_id;
            $userNominas = $user->nominas;
            $userSuscripcionMedioPago = $user->suscripcionMedioPago;
            $producto_plan_id = $userSuscripcionMedioPago->producto_plan_id;
         
            $productoDetalle = ProductosPlanesDetalle::where("producto_plan_id", "=", $producto_plan_id)->where("producto_detalle_id", "=", 25)->first();
            $configNomina = (!empty($productoDetalle) && (is_numeric($productoDetalle->valor)) ) ? true : false;

            if(($configNomina === true) && ((int)$productoDetalle->valor > 0))
            {

                $nomina = Cobro::where("categoria", "=", "campaña")->where("panel", "=", "campaña-cobranza")->where("user_id", "=", $userId)->first();
                $nominaId = $nomina->id;

                $auditoria = Auditoria::create([
                    'titulo' => "llamados recupero facturas",
                    'tipo' => "call center",
                    'estado_id' => 1,
                    'cobro_id' => $nominaId,
                    'user_id' => $userId,  
                    'empresa_id' => $empresaId,
                    'created_at' => NOW(),
                    'updated_at' => NOW(),
                ]);

                $auditoriaId = $auditoria->id;

                if(!empty($auditoria))
                {

                    $obligatorio = 2;
                    $estadoId = 1;
                    foreach($matrizConceptos as $matrizConcepto)
                    {
                        AuditoriasConcepto::create([
                            'titulo' => $matrizConcepto["titulo"],
                            'tipo_valor' => $matrizConcepto["tipo_valor"],
                            'valores' => $matrizConcepto["valores"],
                            'valor_default' => NULL,
                            'obligatorio' => $obligatorio,
                            'auditoria_id' => $auditoriaId,
                            'estado_id' => $estadoId,
                            'cobro_id' => $nominaId,
                            'user_id' => $userId,
                            'empresa_id' => $empresaId,
                            'created_at' => NOW(),
                            'updated_at' => NOW()
                        ]);                    
                    }

                }     

            }

        }catch(\Exception $e){

            $msj = ExcepcionHelpers::getExcepcion($e, "Usuario ID: " . $userId);
            Log::info($msj);

        }         
   
    }

    public function failed(Throwable $e): void
    {

        $msj = ExcepcionHelpers::getExcepcion($e, "Usuario ID: " . $this->userId);
        Log::info($msj);
        
    }
}
