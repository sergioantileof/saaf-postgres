<?php

namespace App\Clases;

use App\Models\AgendaProceso;
use App\Models\RendicionEncabezado;
use App\Models\RendicionRecaudador;
use App\Models\ColumnaNomina;
use App\Models\ColumnaInformeFiltro;
use App\Models\Rendicion;
use App\Models\Deuda;
use App\Models\RendicionCuadratura;

class CuadraturaRendicion 
{
    public $agendaId;
    public $emailUser;
    public $userId;
    public $rendicionRecaudadorId;
    public $rendicionEncabezadoId;
    public $fecha;
    public $categoriaAgenda;
    public $estadoRendicion;
    public $estadoRendicionEncabezado;

    public function __construct($agendaId, $emailUser, $periodo, $userId, $rendicionRecaudadorId, $rendicionEncabezadoId)
    {
        AgendaProceso::updateAgenda($this->agendaId, 16, 'Proceso iniciado', 'inicio', $this->categoriaAgenda);

        $this->agendaId = $agendaId;
        $this->emailUser = $emailUser;
        $this->userId = $userId;
        $this->rendicionRecaudadorId = $rendicionRecaudadorId;
        $this->rendicionEncabezadoId = $rendicionEncabezadoId;
        $this->fecha = $periodo;
        $this->categoriaAgenda = 'cuadratura rendición';
        $this->estadoRendicion = 28;
        $this->estadoRendicionEncabezado = 28;

    }

    public function ejecutarCuadratura()
    {
        AgendaProceso::updateAgenda($this->agendaId, 16, 'Seleccionando rendición id ' . $this->rendicionEncabezadoId . ' de fecha ' . $this->fecha, 'encabezado', $this->categoriaAgenda);

        $rendicionEncabezados = RendicionEncabezado::where("id", "=", $this->rendicionEncabezadoId)
                                                ->where("fecha", "=", $this->fecha)
                                                ->where("estado_id", "=", 1)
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
                array_push($matrizWhere, ["rendiciones.estado_id", "=", 1]);

                foreach($columnas as $columna)
                {
                    $CampoDeuda = $columna->campo_cuadratura;
                    $CampoRendicion = $columna->nombre;
                    $matriz =  ["deudas.$CampoDeuda", "=", "rendiciones.$CampoRendicion"];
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
                            $renCuad = RendicionCuadratura::create([
                                'deuda_id' => $DeudaId,
                                'rendicion_id' => $RendicionId,
                                'rendicion_encabezado_id' => $rendicionEncabezadoId,
                                'rendicion_recaudador_id' => $rendicionRecaudadorId,
                                'periodo' => $fechaRendicion,
                                'created_at' => NOW(),
                                'updated_at' => NOW(),
                            ]);	    

                            if(!empty($renCuad))
                            {

                                Deuda::where('id', '=', $DeudaId)->update(['estado_id' => $this->estadoRendicion, 'updated_at' => NOW()]);
                                Rendicion::where('id', '=', $RendicionId)->update(['estado_id' => $this->estadoRendicion, 'updated_at' => NOW()]);
                                $cantidadActualizado++;
                                $montoActualizado += $Monto;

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
}