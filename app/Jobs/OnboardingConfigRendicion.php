<?php

namespace App\Jobs;

use App\Helpers\ExcepcionHelpers;
use App\Models\Disco;
use App\Models\ProductosPlanesDetalle;
use App\Models\Recaudador;
use App\Models\RendicionRecaudador;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Throwable;

class OnboardingConfigRendicion implements ShouldQueue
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

            $matrizRecaudadores = [
                 9 => ["rut" => 96689310, "dv" => "9", "razon_social" => "transbank s.a.", "fila_inicio" => 2, "delimitador" => "punto coma", "formato" => "csv", "titulo" => "recaudador transbank pos"],
                11 => ["rut" => 96689310, "dv" => "9", "razon_social" => "transbank s.a.", "fila_inicio" => 2, "delimitador" => "punto coma", "formato" => "csv", "titulo" => "recaudador transbank webpay"],
                12 => ["rut" => 96689310, "dv" => "9", "razon_social" => "transbank s.a.", "fila_inicio" => 2, "delimitador" => "punto coma", "formato" => "csv", "titulo" => "recaudador transbank cuadratura comisión"],
                23 => ["rut" => 99999999, "dv" => "K", "razon_social" => "banco", "fila_inicio" => 2, "delimitador" => "punto coma", "formato" => "csv", "titulo" => "botones de pagos bancarios"]
            ];  

            $user = User::with(['suscripcionMedioPago'])->find($userId);
            $empresaId = $user->empresa_id;
            $userSuscripcionMedioPago = $user->suscripcionMedioPago;
            $producto_plan_id = $userSuscripcionMedioPago->producto_plan_id;
            $nominaId = $user->nominas[0]->cobro_id;

            $procesoId = 25;

            $discoExistente = Disco::where("proceso_id", "=", $procesoId)->where("empresa_id", "=", $empresaId)->first();

            if(empty($discoExistente))
            {

                $disco = Disco::create([
                    'proceso_id' => $procesoId,
                    'driver' => "s3",
                    'ruta' => "rendiciones/",
                    'key' => "KEY",
                    'clave' => Crypt::encryptString("12345678"),
                    'nombre' => "nombre",
                    'region' => "region",
                    'url' => "url",
                    'puerto' => 22,
                    'tiempo' => 30,
                    'estado_id' => 1,
                    'created_at' => NOW(),
                    'updated_at' => NOW(),
                    'empresa_id' => $empresaId,
                ]);

                $discoId = $disco->id;
            
            }elseif(!empty($discoExistente)){

                $discoId = $discoExistente->id;

            }

            $productosDetalles = ProductosPlanesDetalle::where("producto_plan_id", "=", $producto_plan_id)->whereIn("producto_detalle_id", [9, 11, 12, 13])->get();

            foreach($productosDetalles as $productoDetalle)
            {

                $configComunicacion = (!empty($productoDetalle) && (is_numeric($productoDetalle->valor)) ) ? true : false;
                $productoDetalleId = $productoDetalle->producto_detalle_id;

                if( ($configComunicacion === true) && (key_exists($productoDetalleId, $matrizRecaudadores) === true) && ((int)$productoDetalle->valor > 0))
                {

                    //Definición de recaudador
                    $recaudadorExistente = Recaudador::where("rut", "=", $matrizRecaudadores[$productoDetalleId]["rut"])->where("dv", "=", $matrizRecaudadores[$productoDetalleId]["dv"])->where("empresa_id", "=", $empresaId)->first();
                    
                    if(empty($recaudadorExistente))
                    {
                        
                        $recaudadorMatriz["rut"] = $matrizRecaudadores[$productoDetalleId]["rut"];
                        $recaudadorMatriz["dv"] = $matrizRecaudadores[$productoDetalleId]["dv"];
                        $recaudadorMatriz["razon_social"] = $matrizRecaudadores[$productoDetalleId]["razon_social"];
                        $recaudadorMatriz["tamano"] = "grande";
                        $recaudadorMatriz["region"] = "región metropolitana";
                        $recaudadorMatriz["ciudad"] = "santiago";
                        $recaudadorMatriz["comuna"] = "santiago";
                        $recaudadorMatriz["calle"] = NULL;
                        $recaudadorMatriz["numero"] = NULL;
                        $recaudadorMatriz["estado_id"] = 1; 
                        $recaudadorMatriz["created_at"] = NOW();
                        $recaudadorMatriz["updated_at"] = NOW();
                        $recaudadorMatriz["codigo"] = NULL;
                        $recaudadorMatriz["codigo_agrupador"] = NULL;
                        $recaudadorMatriz["categoria"] = NULL;
                        $recaudadorMatriz["empresa_id"] = $empresaId;
                        $recaudador = Recaudador::create($recaudadorMatriz);
                        $recaudadorId = $recaudador->id;

                    }elseif(!empty($recaudadorExistente)){
                        
                        $recaudadorId = $recaudadorExistente->id;

                    }

                    // Rendición asociada al recaudador
                    $rendRecaudadorMatriz["recaudador_id"] = $recaudadorId;
                    $rendRecaudadorMatriz["disco_id"] = 1;
                    $rendRecaudadorMatriz["formato"] = $matrizRecaudadores[$productoDetalleId]["formato"];
                    $rendRecaudadorMatriz["delimitador"] = $matrizRecaudadores[$productoDetalleId]["delimitador"];
                    $rendRecaudadorMatriz["fila_inicio"] = $matrizRecaudadores[$productoDetalleId]["fila_inicio"];
                    $rendRecaudadorMatriz["union"] = "rut";
                    $rendRecaudadorMatriz["titulo"] = $matrizRecaudadores[$productoDetalleId]["titulo"];
                    $rendRecaudadorMatriz["archivo"] = NULL;
                    $rendRecaudadorMatriz["validacion"] = "archivo";
                    $rendRecaudadorMatriz["observacion"] = NULL;
                    $rendRecaudadorMatriz["key_agenda_proceso"] = "importar-rendicion-dinamica";
                    $rendRecaudadorMatriz["genera_rendicion"] = "manual";
                    $rendRecaudadorMatriz["estado_id"] = 1;
                    $rendRecaudadorMatriz["user_id"] = $userId;
                    $rendRecaudadorMatriz["cobro_id"] = $nominaId;
                    $rendRecaudadorMatriz["created_at"] = NOW();
                    $rendRecaudadorMatriz["updated_at"] = NOW();
                    $rendRecaudadorMatriz["empresa_id"] = $empresaId;
                    $rendRecaudador = RendicionRecaudador::create($rendRecaudadorMatriz);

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
