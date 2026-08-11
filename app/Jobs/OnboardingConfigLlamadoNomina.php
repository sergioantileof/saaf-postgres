<?php

namespace App\Jobs;

use App\Helpers\ExcepcionHelpers;
use App\Models\Cobro;
use App\Models\CobrosParametro;
use App\Models\Columna;
use App\Models\ColumnaNomina;
use App\Models\Configuracion;
use App\Models\ConfiguracionesBase;
use App\Models\ProductosPlanesDetalle;
use App\Models\User;
use App\Models\UserCobro;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class OnboardingConfigLlamadoNomina implements ShouldQueue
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
        $insert = [];

        try{

            $user = User::with(['suscripcionMedioPago', 'nominas'])->find($userId);
            $empresaId = $user->empresa_id;
            $userNominas = $user->nominas;
            $userSuscripcionMedioPago = $user->suscripcionMedioPago;
            $producto_plan_id = $userSuscripcionMedioPago->producto_plan_id;
         
            $productoDetalle = ProductosPlanesDetalle::where("producto_plan_id", "=", $producto_plan_id)->where("producto_detalle_id", "=", 24)->first();
            $configNomina = (!empty($productoDetalle) && (is_numeric($productoDetalle->valor)) ) ? true : false;

            if(($configNomina === true) && ((int)$productoDetalle->valor > 0))
            {

                $nominaIdInicio = $userNominas[0]->cobro_id;

                $insert["uuid"] = (string) Str::uuid();
                $insert["titulo"] = "nómina gestión llamado";
                $insert["desde"] = date("Y-m-d");
                $insert["hasta"] = "2050-12-31";
                $insert["importar"] = "upload";
                $insert["importar_formato"] = "excel";
                $insert["importar_delimitador"] = NULL;
                $insert["disco_archivo"] = NULL;
                $insert["disco_ruta"] = NULL;
                $insert["disco_key"] = NULL;
                $insert["disco_clave"] = NULL;
                $insert["disco_nombre"] = NULL;
                $insert["disco_region"] = NULL;
                $insert["disco_url"] = NULL;
                $insert["categoria"] = "campaña";
                $insert["respuesta"] = "upload";
                $insert["respuesta_formato"] = "excel";
                $insert["respuesta_delimitador"] = NULL;
                $insert["reintento"] = 0;
                $insert["agrupa"] = "no";
                $insert["agrupa_por"] = NULL;
                $insert["panel"] = "campaña-cobranza";
                $insert["email_empresa"] = "1";
                $insert["email_cliente"] = "1";
                $insert["email_cliente_tipo"] = NULL;
                $insert["email_intermediario"] = "0";
                $insert["actualiza_cartera"] = "0";
                $insert["plazo_sla"] = 30;
                $insert["plazo_vencimiento"] = 30;
                $insert["tipo_documento"] = "factura";
                $insert["recauda"] = "1";
                $insert["imagenes"] = "0";
                $insert["imagenes_ruta"] = NULL;
                $insert["driver_email"] = "brevo";
                $insert["driver_sms"] = "sentraland";
                $insert["estado_id"] = 1;
                $insert["empresa_id"] = $empresaId;
                $insert["created_at"] = NOW();
                $insert["updated_at"] = NOW();
                $insert["user_id"] = $userId;

                $nomina = Cobro::create($insert);
                $nominaId = $nomina->id;

                CobrosParametro::create([
                    "cobro_id" => $nominaId,
                    "aprobacion_importacion" => "0",
                    "observacion_importacion" => NULL,
                    "agrupador_alto" => NULL,
                    "agrupador_medio" => NULL,
                    "agrupador_bajo" => NULL,
                    "limite_descarga" => NULL,
                    "created_at" => NOW(),
                    "updated_at" => NOW(),
                    "empresa_id" => $empresaId
                ]);

                UserCobro::create(['user_id' => $userId, 'cobro_id' => $nominaId, 'estado_id' => 1, 'created_at' => NOW(), 'updated_at' => NOW()]);

                $configuraciones = ConfiguracionesBase::where("modulo", "=", "nominas")->get();

                foreach($configuraciones as $configuracion)
                {

                    Configuracion::create([
                        'grupo' =>  $configuracion->grupo,
                        'subgrupo' =>  $configuracion->subgrupo,
                        'tipo_dato' => $configuracion->tipo_dato,
                        'titulo' => $configuracion->titulo,
                        'atributo' => $configuracion->atributo,
                        'valor' => $configuracion->valor,
                        'proceso_id' => $configuracion->proceso_id,
                        'cobro_id' => $nominaId,
                        'nomina_id' => NULL,
                        'empresa_id' => $empresaId,
                    ]);
                }
                                
                $columnas = Columna::where("modulo", "=", "cobranzas")->where("procesar", "=", "s")->get();

                foreach($columnas as $columna)
                {
                    ColumnaNomina::create([
                        'modulo' => $columna->modulo,
                        'tipo' => "entrada",
                        'cobro_id' => $nominaId,
                        'columna_id' => $columna->id,
                        'indice' => $columna->indice,
                        'titulo' => $columna->titulo,
                        'formato' => $columna->formato,
                        'origen' => $columna->origen,
                        'valor_fijo' => NULL,
                        'valor_matriz' => NULL,
                        'ancho' => NULL,
                        'grilla' => "si",
                        'key' => "no",
                        'nulo' => "no",
                        'tipo_input' => "text",
                        'enlace_sql' => NULL,
                        'editable' => "1",
                        'formateo_entrada' => "General",
                        'formateo_salida' => NULL,
                        'base_campo' => NULL,
                        'auxiliar_nombre' => NULL,
                        'auxiliar_campo' => NULL,
                        'actualizar' => "0",
                        'actualizar_campo' => NULL,                    
                        'estado_id' => 1,
                        'columnable_id' => $columna->id,
                        'columnable_type' => "App\Models\Columna",
                        'filtro_exportar' => "0",
                        'created_at' => NOW(),
                        'updated_at' => NOW(),
                        'empresa_id' => $empresaId,
                    ]);                
                }

                //Ajustar configuración de nómina origen
                $idNominaAsignacion = Configuracion::where("grupo", "=", "generación_campañas_llamado_rebotes")->where("subgrupo", "=", "inicio")->where("atributo", "=", "idNominaAsignacion")->where("cobro_id", "=", $nominaIdInicio)->first();
                $idUserDefault = Configuracion::where("grupo", "=", "generación_campañas_llamado_rebotes")->where("subgrupo", "=", "inicio")->where("atributo", "=", "idUserDefault")->where("cobro_id", "=", $nominaIdInicio)->first();
                $idUserGestion = Configuracion::where("grupo", "=", "generación_campañas_llamado_rebotes")->where("subgrupo", "=", "inicio")->where("atributo", "=", "idUserGestion")->where("cobro_id", "=", $nominaIdInicio)->first();

                $idNominaAsignacion->update(['valor' => $nominaId]);
                $idUserDefault->update(['valor' => $userId]);
                $idUserGestion->update(['valor' => $userId]);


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
