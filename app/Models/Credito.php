<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Credito extends Model
{
    use HasFactory;

    protected $table = 'creditos';

    protected $fillable = [
        'key',
        'rut',
        'dv',
        'cta_cte',
        'rut_empresa',
        'fecha_cartola',
        'hora_cartola',
        'moneda',
        'sucursal_1',
        'fecha_desde',
        'fecha_hasta',
        'monto',
        'descripcion_movimiento',
        'fecha',
        'saldo',
        'documento',
        'sucursal',
        'cargo_abono',
        'clasificacion',
        'cartola_archivo',
        'estado_id',
        'cartola_id',
        'user_id',
        'empresa_id',
        'created_at',
        'updated_at'
    ];

    protected static function booted()
    {
        $user = Auth::user();
        static::addGlobalScope('filtroUsers', function($query) use ($user){
            if(!empty($user))
            {
                $userCartolas = $user->cartolas;
                if(!empty($userCartolas))
                {
                    $cartolasFiltros = [];
                    foreach ($userCartolas as $userCartola) {
                        $cartolasFiltros[] = $userCartola->cartola_id;
                    }
                    $query->whereIn('creditos.cartola_id', $cartolasFiltros);
                }
            }
        });

        if(Auth::check()) {
            $empresaId = Auth::user()->empresa_id;
            static::addGlobalScope('empresa', function (Builder $builder) use($empresaId) {
                $columnas = array_column($builder->getQuery()->wheres, 'column');
                if(!in_array("creditos.empresa_id", $columnas))
                {
                    $builder->where('creditos.empresa_id', '=', $empresaId);
                }
            });
        }        
    }

    public function comprobanteDetalle(){
        return $this->hasOne(ComprobanteDetalle::class, "credito_id", "id");
    }

    public function estado(){
        return $this->hasOne(Estado::class, "id", "estado_id");
    }

    public function user(){
        return $this->hasOne(User::class, "id", "user_id");
    }

    public function cartola(){
        return $this->hasOne(Cartola::class, "id", "cartola_id");
    }

    public function empresa() {
        return $this->hasOne(Empresa::class, "id", "empresa_id");
    }

    public static function updateEstadoSla($credito_id, $estado_id, $fecha = NULL, $sla_plazo = 0)
    {
       
        if( empty($fecha) )
        {
            $sla = NULL;
            $sla_estado = NULL;
        }else{
            $fechaActual = date('Y-m-d'); 
            $datetimeFechaAbono = date_create($fecha);
            $datetimeFechaActual = date_create($fechaActual);
            $tiempo = date_diff($datetimeFechaAbono, $datetimeFechaActual);
            $differenceFormat = '%a';
            $sla = $tiempo->format($differenceFormat);

            if($sla_plazo == 0)
            {
                $sla_estado = "cumple";
            }else{
                if($sla <= $sla_plazo)
                {
                    $sla_estado = "cumple";
                }else{
                    $sla_estado = "no cumple";
                }
            }
        }

        $est = Credito::where('id', $credito_id)
                    ->update([		
                        'sla' => $sla,
                        'sla_estado' => $sla_estado,
                        'estado_id' => $estado_id,
                        'updated_at' => now()
        ]);

        return $est;

    }

    public static function updateCreditoCierreCaja($caja_id)
    {
        $creditos = ComprobanteDetalle::leftJoin("creditos", "creditos.id", "=", "comprobante_detalles.credito_id")
                                            ->leftJoin("cartolas", "cartolas.id", "=", "creditos.cartola_id")
                                            ->select(
                                                "comprobante_detalles.credito_id", 
                                                "comprobante_detalles.fecha",
                                                "creditos.cartola_id",
                                                "cartolas.plazo_sla"
                                            )->where("caja_id", "=", $caja_id)->whereNull("debito_id")->get();
        $fechaActual = date('Y-m-d'); 
        $estado_id = 7;//Finalizado

        foreach($creditos as $credito)
        {
            $fecha = $credito->fecha;
            $credito_id = $credito->credito_id;
            $sla_plazo = $credito->plazo_sla;

            $datetimeFechaAbono = date_create($fecha);
            $datetimeFechaActual = date_create($fechaActual);
            $tiempo = date_diff($datetimeFechaAbono, $datetimeFechaActual);
            $differenceFormat = '%a';
            $sla = $tiempo->format($differenceFormat);

            if($sla_plazo == 0)
            {
                $sla_estado = "cumple";
            }else{
                if($sla <= $sla_plazo)
                {
                    $sla_estado = "cumple";
                }else{
                    $sla_estado = "no cumple";
                }
            }

            $est = Credito::where('id', $credito_id)
                        ->update([		
                            'sla' => $sla,
                            'sla_estado' => $sla_estado,
                            'estado_id' => $estado_id,
                            'updated_at' => now()
            ]);

        }
        return $est;

    }

    public static function updateEstadoCredito(array $datoCredito)
    {
       
        if( !isset($datoCredito['fecha']) )
        {
            $sla = NULL;
        }else{
            $fechaActual = date('Y-m-d'); 
            $datetimeFechaAbono = date_create($datoCredito['fecha']);
            $datetimeFechaActual = date_create($fechaActual);
            $tiempo = date_diff($datetimeFechaAbono, $datetimeFechaActual);
            $differenceFormat = '%a';
            $sla = $tiempo->format($differenceFormat);
        }

        $est = Credito::where('id', $datoCredito['credito_id'])
                    ->update([		
                        'sla' => $sla,
                        'estado_id' => $datoCredito['estado_id'],
                        'user_id' => $datoCredito['user_id'],
                        'updated_at' => now()
        ]);

        return $est;

    }

    public static function getCreditosMasivos(array $creditosId, array $filtros)
    {

        $user = Auth::user();
        $retroactivo = 0;
        $fecha =  date("Y-m-01");
        $cartola = Cartola::where("cartolas.cta_cte", "=",  $filtros['cta_cte'])->first();
        if($cartola)
        {
            $retroactivo = ($cartola->retroactivo == 0) ? 0 : ($cartola->retroactivo*-1);
        }
        $periodo = date('Y-m-d', strtotime( $fecha."$retroactivo month"));

        $empresa_id = (!isset($filtros['empresa_id'])) ? $user->empresa_id : $filtros['empresa_id'];
        $cartola_archivo = (!isset($filtros['cartola_archivo'])) ? NULL : $filtros['cartola_archivo'];

        if( count($creditosId) > 0 )
        {

            $creditos = Credito::leftJoin("estados", "estados.id", "creditos.estado_id")
            ->leftJoin("cartolas", "cartolas.id", "creditos.cartola_id")
            ->leftJoin("bancos", "bancos.id", "cartolas.banco_id")
            ->leftJoin("debitos", function($join) {
                $join->on("debitos.rut", "=", "creditos.rut")->on("debitos.total", "=", "creditos.monto");
            })
            ->select(
                "creditos.id",
                "creditos.rut",
                "creditos.dv",
                "creditos.fecha",
                "creditos.cta_cte",
                "creditos.descripcion_movimiento",
                "creditos.monto",
                "creditos.clasificacion",
                "creditos.cartola_id",
                "estados.titulo",
                "bancos.abreviado",
                "debitos.id as debito_id",
                "debitos.folio_documento",
                "debitos.total",
                "debitos.periodo",
                "debitos.tipo_documento"//disponible_3
            )
            ->whereIn("creditos.id", $creditosId)
            ->where("creditos.empresa_id", $empresa_id)
            ->where("creditos.estado_id", 4)
            ->whereNotNull("creditos.rut")
            ->whereNotNull("debitos.folio_documento")
            ->where("debitos.folio_documento", ">", 0)
            ->where("debitos.periodo", ">=", $periodo)
            ->groupBy(["creditos.id",
                    "creditos.rut",
                    "creditos.dv",
                    "creditos.fecha",
                    "creditos.descripcion_movimiento",
                    "creditos.monto",
                    "creditos.clasificacion",
                    "creditos.cta_cte",
                    "creditos.cartola_id",
                    "estados.titulo",
                    "bancos.abreviado",
                    "debitos.id",
                    "debitos.folio_documento",
                    "debitos.total",
                    "debitos.periodo",
                    "debitos.tipo_documento"//disponible_3
                ])
            ->orderBy("creditos.rut", "ASC")
            ->get();

        }else{

            $creditos = Credito::leftJoin("estados", "estados.id", "creditos.estado_id")
            ->leftJoin("cartolas", "cartolas.id", "creditos.cartola_id")
            ->leftJoin("bancos", "bancos.id", "cartolas.banco_id")
            ->leftJoin("debitos", function($join) {
                $join->on("debitos.rut", "=", "creditos.rut")->on("debitos.total", "=", "creditos.monto");
            })
            ->select(
                "creditos.id",
                "creditos.rut",
                "creditos.dv",
                "creditos.fecha",
                "creditos.cta_cte",
                "creditos.descripcion_movimiento",
                "creditos.monto",
                "creditos.clasificacion",
                "creditos.cartola_id",
                "estados.titulo",
                "bancos.abreviado",
                "debitos.id as debito_id",
                "debitos.folio_documento",
                "debitos.total",
                "debitos.periodo",
                "debitos.tipo_documento"//disponible_3
            )
            ->where("creditos.empresa_id", $empresa_id)
            ->where("creditos.estado_id", 4)
            ->whereNotNull("creditos.rut")
            ->where("debitos.folio_documento", ">", 0)
            ->where("debitos.periodo", ">=", $periodo)
            ->where("debitos.estado_id", "=", 1)
            ->when(!empty($filtros['cartola_archivo']), fn ($query) => 
                $query->where("creditos.cartola_archivo", "=", $filtros['cartola_archivo'])
            )
            ->when(!empty($filtros['cta_cte']), fn ($query) => 
            $query->where("creditos.cta_cte", "=", $filtros['cta_cte'])
            )
            ->when(!empty($filtros['estado']), fn ($query) => 
                $query->where("creditos.estado_id", "=", $filtros['estado'])
            )
            ->when(!empty($filtros['monto']), fn ($query) => 
                $query->where("creditos.monto", "like", "%".$filtros['monto']."%")
            )
            ->when(!empty($filtros['glosa']), fn ($query) => 
                $query->where("creditos.descripcion_movimiento", "like", "%".$filtros['glosa']."%")
            )
            ->when(!empty($filtros['banco']), fn ($query) => 
                $query->where("bancos.id", "=", $filtros['banco'])
            )
            ->when(!empty($filtros['sucursal']), fn ($query) => 
                $query->where("creditos.sucursal", "like", "%".$filtros['sucursal']."%")
            )
            ->when(!empty($filtros['sucursal1F']), fn ($query) => 
                $query->where("creditos.sucursal_1", "like", "%".$filtros['sucursal1F']."%")
            )
            ->when(!empty($filtros['fecha']) && !empty($filtros['fecha_fin']), fn ($query) => 
                $query->where("creditos.fecha", ">=", $filtros['fecha'])
                ->where("creditos.fecha",  "<=", $filtros['fecha_fin'])
            )
            ->when(!empty($filtros['fecha']), fn ($query) => 
                $query->where("creditos.fecha", "=", $filtros['fecha'])
            )
            ->groupBy(["creditos.id",
                        "creditos.rut",
                        "creditos.dv",
                        "creditos.fecha",
                        "creditos.descripcion_movimiento",
                        "creditos.monto",
                        "creditos.clasificacion",
                        "creditos.cta_cte",
                        "creditos.cartola_id",
                        "estados.titulo",
                        "bancos.abreviado",
                        "debitos.id",
                        "debitos.folio_documento",
                        "debitos.total",
                        "debitos.periodo",
                        "debitos.tipo_documento"//disponible_3
                    ])
            ->orderBy("creditos.rut", "ASC")
            ->get();

        }

       return $creditos;

    }

    public static function getCreditosMasivosContar(array $creditosId, array $filtros)
    {

        if( count($creditosId) > 0 )
        {

            $creditos = Credito::leftJoin("estados", "estados.id", "creditos.estado_id")
            ->leftJoin("cartolas", "cartolas.id", "creditos.cartola_id")
            ->leftJoin("bancos", "bancos.id", "cartolas.banco_id")
            ->select(
                "creditos.*",
                "estados.titulo",
                "bancos.abreviado",
            )
            ->whereIn("creditos.id", $creditosId)
            ->where("creditos.empresa_id", $filtros['empresa_id'])
            ->where("creditos.estado_id", 4)
            ->whereNotNull("creditos.rut")
            ->get();

        }else{

            $creditos = Credito::leftJoin("estados", "estados.id", "creditos.estado_id")
            ->leftJoin("cartolas", "cartolas.id", "creditos.cartola_id")
            ->leftJoin("bancos", "bancos.id", "cartolas.banco_id")
            ->select(
                "creditos.*",
                "estados.titulo",
                "bancos.abreviado"
            )
            ->where("creditos.empresa_id", $filtros['empresa_id'])
            ->where("creditos.estado_id", 4)
            ->whereNotNull("creditos.rut")
            ->when(!empty($filtros['cta_cte']), fn ($query) => 
                $query->where("creditos.cta_cte", "=", $filtros['cta_cte'])
            )
            ->when(!empty($filtros['estado']), fn ($query) => 
                $query->where("creditos.estado_id", "=", $filtros['estado'])
            )
            ->when(!empty($filtros['monto']), fn ($query) => 
                $query->where("creditos.monto", "like", "%".$filtros['monto']."%")
            )
            ->when(!empty($filtros['glosa']), fn ($query) => 
                $query->where("creditos.descripcion_movimiento", "like", "%".$filtros['glosa']."%")
            )
            ->when(!empty($filtros['banco']), fn ($query) => 
                $query->where("bancos.id", "=", $filtros['banco'])
            )
            ->when(!empty($filtros['sucursal']), fn ($query) => 
                $query->where("creditos.sucursal", "like", "%".$filtros['sucursal']."%")
            )
            ->when(!empty($filtros['sucursal1F']), fn ($query) => 
                $query->where("creditos.sucursal_1", "like", "%".$filtros['sucursal1F']."%")
            )
            ->when(!empty($filtros['fecha']) && !empty($filtros['fecha_fin']), fn ($query) => 
                $query->where("creditos.fecha", ">=", $filtros['fecha'])
                ->where("creditos.fecha",  "<=", $filtros['fecha_fin'])
            )
            ->when(!empty($filtros['fecha']), fn ($query) => 
                $query->where("creditos.fecha", "=", $filtros['fecha'])
            )
            ->get();
        
        }

       return $creditos->count();
       

    }
}
