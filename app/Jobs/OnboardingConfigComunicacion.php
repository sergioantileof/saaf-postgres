<?php

namespace App\Jobs;

use App\Helpers\ExcepcionHelpers;
use App\Models\Comunicacion;
use App\Models\ComunicacionesCiclo;
use App\Models\ProductosPlanesDetalle;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Throwable;

class OnboardingConfigComunicacion implements ShouldQueue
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

            $matrizTipos = [
                4 => ["tipo" => "email", "asunto" => "Notificación de documentos"],
                5 => ["tipo" => "sms", "asunto" => "Notificación de documentos"],
                19 => ["tipo" => "email", "asunto" => "Notificación fuera de plazo"],
                20 => ["tipo" => "sms", "asunto" => "Notificación fuera de plazo"]
            ];  

            $user = User::with(['suscripcionMedioPago'])->find($userId);
            $empresaId = $user->empresa_id;
            $userSuscripcionMedioPago = $user->suscripcionMedioPago;
            $producto_plan_id = $userSuscripcionMedioPago->producto_plan_id;
            $nominaId = $user->nominas[0]->cobro_id;
            
            $productosDetalles = ProductosPlanesDetalle::where("producto_plan_id", "=", $producto_plan_id)->whereIn("producto_detalle_id", [4, 5, 19, 20])->get();

            foreach($productosDetalles as $productoDetalle)
            {

                $configComunicacion = (!empty($productoDetalle) && (is_numeric($productoDetalle->valor)) ) ? true : false;
                $productoDetalleId = $productoDetalle->producto_detalle_id;

                if( ($configComunicacion === true) && (key_exists($productoDetalleId, $matrizTipos) === true) && ((int)$productoDetalle->valor > 0))
                {

                    $cobroId = $nominaId;
                    $titulo = $matrizTipos[$productoDetalleId]['asunto'];
                    $tipo = $matrizTipos[$productoDetalleId]['tipo'];
                    $periodicidad = "mensual";
                    $accion = "automático";
                    $estado_id = 1;
                    $empresa_id = $empresaId;

                    $comunicacion = Comunicacion::create([
                        'cobro_id' => $cobroId,
                        'titulo' => $titulo,
                        'tipo' => $tipo,
                        'periodicidad' => $periodicidad,
                        'accion' => $accion,
                        'estado_id' => $estado_id,
                        'empresa_id' => $empresa_id,
                    ]);

                    $comunicacionId = $comunicacion->id;
                    $metodo = $tipo;
                    $accion = "manual";
                    $secuencia = 1;
                    $evento = "inicio";
                    $estados = NULL;
                    $espera_tipo = "no definido";
                    $espera_tiempo = NULL;
                    $template_id = 4;
                    $asunto = $titulo;
                    $envio_titulo = "andres@antileo.cl";
                    $envio_nombre = "Plataforma";
                    $respuesta_titulo = $envio_titulo;
                    $respuesta_nombre = $envio_nombre;
                    $proveedor = "brevo";
                    $variables = 0;
                    $variables_origen = NULL;
                    $estado_id = 1;
                    $archivos_adjuntos = NULL;
                    $archivos_dinamicos = 0;

                    ComunicacionesCiclo::create([
                        'comunicacion_id' => $comunicacionId,
                        'metodo' => $metodo,
                        'accion' => $accion,
                        'secuencia' => $secuencia,
                        'evento' => $evento,
                        'estados' => $estados,
                        'espera_tipo' => $espera_tipo,
                        'espera_tiempo' => $espera_tiempo,
                        'template_id' => $template_id,
                        'asunto' => $asunto,
                        'envio_titulo' => $envio_titulo,
                        'envio_nombre' => $envio_nombre,
                        'respuesta_titulo' => $respuesta_titulo,
                        'respuesta_nombre' => $respuesta_nombre,
                        'proveedor' => $proveedor,
                        'variables' => $variables,
                        'variables_origen' => $variables_origen,  
                        'estado_id' => $estado_id,
                        'archivos_adjuntos' => $archivos_adjuntos,
                        'archivos_dinamicos' => $archivos_dinamicos,
                        'empresa_id' => $empresa_id,
                    ]);

                }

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
