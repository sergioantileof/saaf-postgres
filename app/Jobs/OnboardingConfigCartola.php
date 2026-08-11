<?php

namespace App\Jobs;

use App\Helpers\ExcepcionHelpers;
use App\Models\Cartola;
use App\Models\ProductosPlanesDetalle;
use App\Models\User;
use App\Models\UserCartola;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Throwable;

class OnboardingConfigCartola implements ShouldQueue
{
    use Queueable;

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

        try{

            $user = User::with(['suscripcionMedioPago'])->find($userId);
            $empresaId = $user->empresa_id;
            $userSuscripcionMedioPago = $user->suscripcionMedioPago;
            $producto_plan_id = $userSuscripcionMedioPago->producto_plan_id;
            $nominaId = $user->nominas[0]->cobro_id;
            
            $productoDetalle = ProductosPlanesDetalle::where("producto_plan_id", "=", $producto_plan_id)->where("producto_detalle_id", "=", 8)->first();
            $configCartola = (!empty($productoDetalle) && (is_numeric($productoDetalle->valor)) ) ? true : false;

            if(($configCartola === true) && ((int)$productoDetalle->valor > 0))
            {

                $banco_id = 1;
                $cta_cte = "0000000000";
                $cargo_abono = "A,C";
                $frecuencia = "[1,2,3,4,5]";
                $distribucion = "1";
                $moneda = "clp";
                $ejecucion = "upload";
                $formato = "excel";
                $descripcion = "cartola bancaria";
                $tolerancia_porcentaje = 0;
                $tolerancia_pesos = 0;
                $retroactivo = 1;
                $plazo_sla = 10;
                $estado_id = 1;
                $user_cajero_id = $userId;
                $user_id = $userId;
                $empresa_id = $empresaId;
                $cobro_id = $nominaId;

                $cartola = Cartola::create([
                    'banco_id' => $banco_id,
                    'cta_cte' => $cta_cte,
                    'ctacte' => $cta_cte,
                    'cargo_abono' => $cargo_abono,
                    'frecuencia' => $frecuencia,
                    'distribucion' => $distribucion,
                    'moneda' => $moneda,
                    'ejecucion' => $ejecucion,
                    'formato' => $formato,
                    'descripcion' => $descripcion,
                    'tolerancia_porcentaje' => $tolerancia_porcentaje,
                    'tolerancia_pesos' => $tolerancia_pesos,
                    'retroactivo' => $retroactivo,
                    'plazo_sla' => $plazo_sla,
                    'estado_id' => $estado_id,
                    'user_cajero_id' => $user_cajero_id,
                    'user_id' => $user_id,
                    'empresa_id' => $empresa_id,
                    'cobro_id' => $cobro_id,
                    'created_at' => NOW(),
                    'updated_at' => NOW()
                ]);

                $cartolaId = $cartola->id;

                UserCartola::create(['user_id' => $userId, 'cartola_id' => $cartolaId, 'estado_id' => 1, 'created_at' => NOW(), 'updated_at' => NOW()]);

            }

        }catch(\Exception $e){

            $msj = ExcepcionHelpers::getExcepcion($e, "Usuario ID: " . $this->userId);
            Log::info($msj);

        }

    }

    public function failed(Throwable $e): void
    {

        $msj = ExcepcionHelpers::getExcepcion($e, "Usuario ID: " . $this->userId);
        Log::info($msj);
        
    }

}
