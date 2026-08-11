<?php

namespace App\Jobs;

use App\Helpers\ExcepcionHelpers;
use App\Models\EmailBandeja;
use App\Models\ProductosPlanesDetalle;
use App\Models\User;
use App\Models\UserBandeja;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Throwable;

class OnboardingConfigEmailBandeja implements ShouldQueue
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

            $matrizEmailBandejas = [
                15 => ["titulo" => "email ejemplo@dominio.cl"]
            ];  

            $user = User::with(['suscripcionMedioPago'])->find($userId);
            $empresaId = $user->empresa_id;
            $userSuscripcionMedioPago = $user->suscripcionMedioPago;
            $producto_plan_id = $userSuscripcionMedioPago->producto_plan_id;
            $nominaId = $user->nominas[0]->cobro_id;

            $productosDetalles = ProductosPlanesDetalle::where("producto_plan_id", "=", $producto_plan_id)->whereIn("producto_detalle_id", [15])->get();

            foreach($productosDetalles as $productoDetalle)
            {

                $configComunicacion = (!empty($productoDetalle) && (is_numeric($productoDetalle->valor)) ) ? true : false;
                $productoDetalleId = $productoDetalle->producto_detalle_id;

                if( ($configComunicacion === true) && (key_exists($productoDetalleId, $matrizEmailBandejas) === true) && ((int)$productoDetalle->valor > 0))
                {

                    $emailBandejaMatriz['titulo'] = $matrizEmailBandejas[$productoDetalleId]['titulo']; 
                    $emailBandejaMatriz['servidor'] = "dominio.cl"; 
                    $emailBandejaMatriz['puerto'] = 993; 
                    $emailBandejaMatriz['encriptacion'] = "imap";
                    $emailBandejaMatriz['protocolo'] = "INBOX"; 
                    $emailBandejaMatriz['bandeja'] = "usuario@dominio.cl"; 
                    $emailBandejaMatriz['usuario'] = "usuario"; 
                    $emailBandejaMatriz['password'] = "password"; 
                    $emailBandejaMatriz['smtp'] = NULL; 
                    $emailBandejaMatriz['visible'] = 1; 
                    $emailBandejaMatriz['sla_tipo'] = "días"; 
                    $emailBandejaMatriz['sla_valor'] = 5; 
                    $emailBandejaMatriz['tipo'] = "email"; 
                    $emailBandejaMatriz['cobro_id'] = $nominaId; 
                    $emailBandejaMatriz['estado_id'] = 2; 
                    $emailBandejaMatriz['empresa_id'] = $empresaId; 
                    $emailBandejaMatriz['label_parametro_1'] = NULL; 
                    $emailBandejaMatriz['label_parametro_2'] = NULL; 
                    $emailBandejaMatriz['label_parametro_3'] = NULL; 
                    $emailBandejaMatriz['label_parametro_4'] = NULL; 
                    $emailBandejaMatriz['label_parametro_5'] = NULL; 
                    $emailBandejaMatriz['label_parametro_6'] = NULL; 
                    $emailBandejaMatriz['label_parametro_7'] = NULL; 
                    $emailBandejaMatriz['label_parametro_8'] = NULL;

                    $emailBandeja = EmailBandeja::create($emailBandejaMatriz);
                    $emailBandejaId = $emailBandeja->id;
                    
                    UserBandeja::create(['user_id' => $userId, 'bandeja_id' => $emailBandejaId, 'estado_id' => 1, 'created_at' => NOW(), 'updated_at' => NOW()]);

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
