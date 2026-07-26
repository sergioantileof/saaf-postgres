<?php

namespace App\Class;

use App\Models\AgendaProceso;
use App\Models\RendicionEncabezado;
use App\Models\RendicionRecaudador;
use App\Models\ColumnaNomina;
use App\Models\ColumnaInformeFiltro;
use App\Models\Rendicion;
use App\Models\Deuda;
use App\Models\RendicionCuadratura;
use App\Models\RendicionCierre;
use Illuminate\Support\Facades\DB;

class CuadraturaRendicion 
{
    public int $agendaId;
    public string $emailUser;
    public int $userId;
    public ?int $rendicionRecaudadorId;
    public ?int $rendicionEncabezadoId;
    public string $fecha;
    public string $categoriaAgenda;
    public int $estadoRendicion;
    public int $estadoRendicionEncabezado;

    public function __construct(int $agendaId, string $emailUser, string $periodo, int $userId, int|null $rendicionRecaudadorId, int|null $rendicionEncabezadoId)
    {
        
        $this->agendaId = $agendaId;
        $this->emailUser = $emailUser;
        $this->userId = $userId;
        $this->rendicionRecaudadorId = $rendicionRecaudadorId;
        $this->rendicionEncabezadoId = $rendicionEncabezadoId;
        $this->fecha = $periodo;
        $this->categoriaAgenda = 'cuadratura rendición';
        $this->estadoRendicion = 28;
        $this->estadoRendicionEncabezado = 28;
        AgendaProceso::updateAgenda($this->agendaId, 16, 'Proceso iniciado', 'inicio', $this->categoriaAgenda);

    }

    public function ejecutarCuadratura()
    {
        AgendaProceso::updateAgenda($this->agendaId, 16, 'Seleccionando rendición id ' . $this->rendicionEncabezadoId . ' de fecha ' . $this->fecha, 'encabezado', $this->categoriaAgenda);

        $rendicionEncabezados = RendicionEncabezado::where("id", "=", $this->rendicionEncabezadoId)
                                                ->where("fecha", "=", $this->fecha)
                                                ->whereIn("estado_id", [1, 4, 29])
                                                ->get();

        if($rendicionEncabezados->count() > 0)
        {
            foreach($rendicionEncabezados as $rendicionEncabezado)
            {
                $cantidadActualizado = 0;
                $montoActualizado = 0;
                $rendicionEncabezadoId = $rendicionEncabezado->id;
                $fechaRendicion = $rendicionEncabezado->fecha;
                $rendicionRecaudadorId = $rendicionEncabezado->rendicion_recaudador_id;
                $rendicionArchivo = $rendicionEncabezado->archivo;
                $empresa_id = $rendicionEncabezado->empresa_id;

                AgendaProceso::updateAgenda($this->agendaId, 16, 'Inicia iteración de rendición ' . $rendicionEncabezadoId, 'encabezado', $this->categoriaAgenda);

                $rendicionRecaudador = RendicionRecaudador::find($rendicionRecaudadorId);
                $rendicionRecaudadorUnion = $rendicionRecaudador->union;
                
                $SumaDeuda = 0;
                $SumaRendicion = 0;

                $columnas = ColumnaNomina::getColunaCuadraturasRendiciones($rendicionRecaudadorId);
                $columnasFiltros = ColumnaInformeFiltro::getColumnaFiltrosRendiciones($rendicionRecaudadorId);

                $matrizJoin = [];
                $matrizWhere = [];
                $matrizWhereInNombre1 = NULL;
                $matrizWhereInValores1 = [];
                $matrizWhereInNombre2 = NULL;
                $matrizWhereInValores2 = [];
                $matrizWhereInNombre3 = NULL;
                $matrizWhereInValores3 = [];            
                $Select = [];
                $matrizBusqueda = ["[AAAA-MM-DD]", "[REN_REC_ID]"];
                $matrizReemplazo = [$fechaRendicion, $rendicionRecaudadorId];

                array_push($Select, "deudas.id as deudaId");
                array_push($Select, "rendiciones.id as rendicionId");
                array_push($Select, "deudas.estado_id as estadoDeudaId");
                array_push($Select, "rendiciones.estado_id as estadoRendicionId");

                array_push($matrizJoin, ["deudas.estado_id", "=", "rendiciones.estado_id"]);
                
                if($rendicionRecaudadorUnion == "rut")
                {
                    array_push($matrizJoin, ["deudas.poliza", "=", "polizas.codigo"]);
                }

                array_push($matrizWhere, ["rendiciones.rendicion_encabezado_id", "=", $rendicionEncabezadoId]);
                array_push($matrizWhere, ["rendiciones.estado_id", "=", 4]);

                foreach($columnas as $columna)
                {
                    $CampoDeuda = $columna->campo_cuadratura;
                    $CampoRendicion = $columna->nombre;
                    
                    if($CampoDeuda === "numero_documento")
                    {
                        $campo1 = DB::Raw("CAST(deudas.$CampoDeuda AS INT)");                        
                    }else
                    {
                        $campo1 = DB::Raw("deudas.$CampoDeuda");
                    }

                    if($CampoRendicion === "codigo_autorizacion")
                    {
                        $campo2 = DB::Raw("CAST(rendiciones.$CampoRendicion AS INT)");                        
                    }else
                    {
                        $campo2 = DB::Raw("rendiciones.$CampoRendicion");
                    }
                    
                    $matriz =  [$campo1, "=", $campo2];

                    array_push($Select, "deudas.$CampoDeuda");
                    array_push($Select, "rendiciones.$CampoRendicion");
                    array_push($matrizJoin, $matriz);
                }

                $contarIn = 1;

                foreach($columnasFiltros as $columnaFiltro)
                {
                    $FiltroModulo = $columnaFiltro->modulo;
                    $FiltroNombre = $FiltroModulo.".".$columnaFiltro->nombre;
                    $FiltroOperador = $columnaFiltro->operador;
                    $FiltroValor =  str_replace($matrizBusqueda, $matrizReemplazo, $columnaFiltro->valor);
                    if($FiltroOperador == 'in')
                    {
                        if(empty($matrizWhereInValores1) && ($contarIn == 1))
                        {
                            $matrizWhereInValores1 = explode(",", str_replace(" ", "", $FiltroValor));
                            $matrizWhereInNombre1 = $FiltroNombre;
                        }
                        if(empty($matrizWhereInValores2) && ($contarIn == 2))
                        {
                            $matrizWhereInValores2 = explode(",", str_replace(" ", "", $FiltroValor));
                            $matrizWhereInNombre2 = $FiltroNombre;
                        }
                        if(empty($matrizWhereInValores3) && ($contarIn == 3))
                        {
                            $matrizWhereInValores3 = explode(",", str_replace(" ", "", $FiltroValor));
                            $matrizWhereInNombre3 = $FiltroNombre;
                        }
                        $contarIn++;
                    }else
                    {
                        $matrizFiltro = [$FiltroNombre, $FiltroOperador, $FiltroValor];
                        array_push($matrizWhere, $matrizFiltro);
                    }
                }

                AgendaProceso::updateAgenda($this->agendaId, 16, 'Seleccionando datos para cuadratura de rendición ' . $rendicionEncabezadoId, 'rendición', $this->categoriaAgenda);

                $rendiciones = Rendicion::leftJoin("rendicion_encabezados", "rendicion_encabezados.id", "=", "rendiciones.rendicion_encabezado_id")
                        ->when($rendicionRecaudadorUnion == "rut", fn($query) => 
                            $query->leftJoin("polizas", "polizas.contratante_rut", "=", "rendiciones.rut")
                        )
                        ->leftJoin("deudas", function($join) use($matrizJoin){$join->on($matrizJoin);})
                        ->select($Select)
                        ->where($matrizWhere)
                        ->when(!empty($matrizWhereInNombre1), fn($query) => 
                            $query->whereIn($matrizWhereInNombre1, $matrizWhereInValores1)
                        )
                        ->when(!empty($matrizWhereInNombre2), fn($query) => 
                            $query->whereIn($matrizWhereInNombre2, $matrizWhereInValores2)
                        )
                        ->when(!empty($matrizWhereInNombre3), fn($query) => 
                            $query->whereIn($matrizWhereInNombre3, $matrizWhereInValores3)
                        )
                        ->orderBy("rendiciones.id", "ASC")
                        ->get();

                $totalRegistros = $rendiciones->count();
                $ultimoRegistro = ($totalRegistros - 1);
                
                if($totalRegistros > 0)
                {
                    foreach($rendiciones as $k => $rendicion)
                    {
                        if($k == 0)
                        {
                            AgendaProceso::updateAgenda($this->agendaId, 16, 'Inicia iteración de registros para cuadratura', 'rendición', $this->categoriaAgenda);
                        }
                        
                        $RendicionId = $rendicion->rendicionId;
                        $Monto = $rendicion->monto;
                        $DeudaId = $rendicion->deudaId;
                        $Neto = $rendicion->neto;

                        $SumaDeuda += $Neto;
                        $SumaRendicion += $Monto;

                        if( !empty($DeudaId) && !empty($RendicionId) )
                        {
                            $existeCuadratura = RendicionCuadratura::where("deuda_id", "=", $DeudaId)->where("rendicion_id", "=", $RendicionId)->count();

                            if($existeCuadratura == 0)
                            {

                                $renCuad = RendicionCuadratura::create([
                                    'deuda_id' => $DeudaId,
                                    'rendicion_id' => $RendicionId,
                                    'rendicion_encabezado_id' => $rendicionEncabezadoId,
                                    'rendicion_recaudador_id' => $rendicionRecaudadorId,
                                    'periodo' => $fechaRendicion,
                                    'created_at' => NOW(),
                                    'updated_at' => NOW(),
                                    'empresa_id' => $empresa_id
                                ]);	    

                                if(!empty($renCuad))
                                {

                                    Deuda::where('id', '=', $DeudaId)->update(['estado_id' => $this->estadoRendicion, 'updated_at' => NOW()]);
                                    Rendicion::where('id', '=', $RendicionId)->update(['estado_id' => $this->estadoRendicion, 'updated_at' => NOW()]);
                                    $cantidadActualizado++;
                                    $montoActualizado += $Monto;

                                }
                            }

                        }

                        if($k == $ultimoRegistro)
                        {
                            AgendaProceso::updateAgenda($this->agendaId, 16, 'Finaliza iteración de registros para cuadratura, registros procesados: ' . $totalRegistros, 'rendición', $this->categoriaAgenda);
                        }
                    }

                    //Actualizar Rendición Encabezado
                    if($montoActualizado > 0 && $cantidadActualizado > 0)
                    {

                        $infoRendicion = Rendicion::select(
                                                DB::Raw("SUM(rendiciones.monto) as total"), 
                                                DB::Raw("COUNT(rendiciones.id) as cantidad")
                                            )
                                            ->where("rendicion_encabezado_id", "=", $this->rendicionEncabezadoId)
                                            ->where("estado_id", "=", 28)
                                            ->first();
                        
                        $montoActualizado = $infoRendicion->total;
                        $cantidadActualizado = $infoRendicion->cantidad;

                        RendicionEncabezado::where("id", "=", $rendicionEncabezadoId)->update([
                            'total_cuadrado' => $montoActualizado,
                            'cantidad_cuadrado' => $cantidadActualizado,
                            'estado_id' => $this->estadoRendicionEncabezado,
                            'updated_at' => NOW()
                        ]);

                        AgendaProceso::updateAgenda($this->agendaId, 16, 'Actualización de encabezado de rendición ' . $rendicionEncabezadoId, $this->categoriaAgenda);
                    }

                    AgendaProceso::updateAgenda($this->agendaId, 7, 'Proceso finalizado con éxito', 'termino', $this->categoriaAgenda);
                    
                }else
                {
                    AgendaProceso::updateAgenda($this->agendaId, 7, 'Proceso finalizado, no existen registros para procesar', 'termino', $this->categoriaAgenda);
                }

            }

        }else
        {
            AgendaProceso::updateAgenda($this->agendaId, 7, 'Proceso finalizado, no existen rendición en estado activo para procesar', 'termino', $this->categoriaAgenda);
        }
    }

    public function ejecutarInformeResumen()
    {
        AgendaProceso::updateAgenda($this->agendaId, 16, 'Seleccionando datos', $this->categoriaAgenda);

        $cuadraturas = Deuda::leftJoin("auxiliares", "auxiliares.key", "=", "deudas.identificador")
                ->select(
                    "deudas.periodo as periodo",
                    "auxiliares.valor_2 as tipo",
                    "auxiliares.valor_3 as requiere_rendicion",
                    "auxiliares.valor_1 as titulo",
                    "deudas.identificador as documento",
                    "deudas.empresa_id as empresa_id",
                    DB::Raw("COUNT(*) as cantidad"),
                    DB::Raw("CASE 
                                WHEN auxiliares.valor_2 = 'debito' THEN SUM(deudas.total*-1)
                                ELSE SUM(deudas.total)
                            END AS total"),
                    DB::Raw("(SELECT COUNT(d1.id) FROM deudas AS d1 WHERE d1.identificador = deudas.identificador AND d1.periodo = deudas.periodo AND d1.estado_id = 28) AS cuadrada_cantidad"),
                    DB::Raw("(SELECT SUM(d2.total) FROM deudas AS d2 WHERE d2.identificador = deudas.identificador AND d2.periodo = deudas.periodo AND d2.estado_id = 28) AS cuadrada_pesos"),
                    DB::Raw("(SELECT COUNT(d3.id) FROM deudas AS d3 WHERE d3.identificador = deudas.identificador AND d3.periodo = deudas.periodo AND d3.estado_id = 4) AS no_cuadrada_cantidad"),
                    DB::Raw("(SELECT SUM(d4.total) FROM deudas AS d4 WHERE d4.identificador = deudas.identificador AND d4.periodo = deudas.periodo AND d4.estado_id = 4) AS no_cuadrada_pesos"),
                    DB::Raw("(SELECT COUNT(d5.id) FROM deudas AS d5 WHERE d5.identificador = deudas.identificador AND d5.estado_id = 4) AS historico_cantidad"),
                    DB::Raw("(SELECT SUM(d6.total) FROM deudas AS d6 WHERE d6.identificador = deudas.identificador AND d6.estado_id = 4) AS historico_pesos")                                    
                )
                ->when(!empty($this->fecha), fn($query) => 
                    $query->where("deudas.periodo", "=", $this->fecha)
                )
                ->groupBy(["deudas.periodo", "deudas.identificador", "auxiliares.valor_1", "auxiliares.valor_2", "auxiliares.valor_3"])
                ->orderBy("deudas.periodo", "asc")
                ->orderBy("auxiliares.valor_2", "asc")
                ->get();

        $cuadraturasTotales =  $cuadraturas->count();
        $rendicionesCierres = RendicionCierre::select("id")->where("estado_id", "=", 1)->where("periodo", "=", $this->fecha)->get();

        //Si existen registros de un cierre para la fecha, se iteran para anular y cargar el nuevo
        if($rendicionesCierres->count() > 0)
        {
            foreach($rendicionesCierres as $rendicionCierre)
            {
                $IdRenCierre = $rendicionCierre->id;
                RendicionCierre::where("id", "=", $IdRenCierre)->update(['estado_id' => 12, 'updated_at' => NOW()]);
            }
        }

        if($cuadraturasTotales > 0)
        {
            foreach($cuadraturas as $cuadratura)
            {
                $periodo = $cuadratura->periodo;
                $empresa_id = $cuadratura->empresa_id;
                $tipo = $cuadratura->tipo;
                $documento = $cuadratura->documento;
                $titulo = $cuadratura->titulo;
                $cantidad = !empty($cuadratura->cantidad) ? $cuadratura->cantidad : '0';
                $total = !empty($cuadratura->total) ? $cuadratura->total : '0';
                $cuadrada_cantidad = !empty($cuadratura->cuadrada_cantidad) ? $cuadratura->cuadrada_cantidad : '0';
                $cuadrada_pesos = !empty($cuadratura->cuadrada_pesos) ? $cuadratura->cuadrada_pesos : '0';
                $no_cuadrada_cantidad = !empty($cuadratura->no_cuadrada_cantidad) ? $cuadratura->no_cuadrada_cantidad : '0';
                $no_cuadrada_pesos = !empty($cuadratura->no_cuadrada_pesos) ? $cuadratura->no_cuadrada_pesos : '0';
                $historico_cantidad = !empty($cuadratura->historico_cantidad) ? $cuadratura->historico_cantidad : '0';
                $historico_pesos = !empty($cuadratura->historico_pesos) ? $cuadratura->historico_pesos : '0';
                $estado_id = 1;
                $created_at = NOW();
                $updated_at = NOW();

                RendicionCierre::create([
                    'periodo' => $periodo,
                    'tipo' => $tipo,
                    'documento' => $documento,
                    'titulo' => $titulo,
                    'cantidad' => $cantidad,
                    'total' => $total,
                    'cuadrada_cantidad' => $cuadrada_cantidad,
                    'cuadrada_pesos' => $cuadrada_pesos,
                    'no_cuadrada_cantidad' => $no_cuadrada_cantidad,
                    'no_cuadrada_pesos' => $no_cuadrada_pesos,
                    'historico_cantidad' => $historico_cantidad,
                    'historico_pesos' => $historico_pesos,
                    'estado_id' => $estado_id,
                    'created_at' => $created_at,
                    'updated_at' => $updated_at,
                    'empresa_id' => $empresa_id
                ]);
            }

            AgendaProceso::updateAgenda($this->agendaId, 7, 'Proceso finalizado, se procesaron '.$cuadraturasTotales.' registros de cierre.', 'termino', $this->categoriaAgenda);

        }else
        {
            AgendaProceso::updateAgenda($this->agendaId, 7, 'Proceso finalizado, no existen rendición en estado activo para procesar', 'termino', $this->categoriaAgenda);
        }
    }    
}