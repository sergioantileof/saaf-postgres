<?php

namespace App\Livewire\Rendicion;

use App\Models\Auxiliar;
use App\Models\Deuda;
use App\Models\SaldoClienteResumen;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Url;
use Livewire\Component;

class Cuadratura2 extends Component
{

    #[Url(as: 'fecha', except: '')]
    public $fechaFiltro = '';
    
    #[Url(as: 'documento', except: '')]
    public $documentoFiltro = '';

    public $user;
    public $auxiliares;

    public function mount()
    {
        $this->user = Auth::user();
        $this->auxiliares = Auxiliar::where("grupo", "=", "entrada")->where("titulo", "=", "facturas")->where("estado_id", "=", 1)->orderBy("valor_1", "asc")->get();
    }

    public function borrarFiltros()
    {
        $this->fechaFiltro = '';
        return $this->render();
    }

    public function updatedFechaFiltro($value)
    {
        $this->render();
    }

    public function render()
    {

        set_time_limit(900);

        $diaAnterior = NULL;

        if(!empty($this->fechaFiltro) || !empty($this->documentoFiltro))
        {

            $diaSemanaNumero = date("w", strtotime($this->fechaFiltro));

            if($diaSemanaNumero == 1)
            {
                $diaAnterior = date("Y-m-d", strtotime($this->fechaFiltro . " -3 day"));
            }else{
                $diaAnterior = date("Y-m-d", strtotime($this->fechaFiltro . " -1 day"));
            }

            $cuadraturas = Deuda::leftJoin("auxiliares", "auxiliares.key", "=", "deudas.identificador")
                ->select(
                    "deudas.periodo as fecha",
                    "auxiliares.valor_2 as tipo",
                    "auxiliares.valor_3 as requiere_rendicion",
                    "auxiliares.valor_1 as titulo",
                    "deudas.identificador as documento",
                    DB::Raw("COUNT(*) as cantidad"),
                    DB::Raw("IF(auxiliares.valor_2 = 'cargo', SUM(deudas.total)*-1, SUM(deudas.total)) as total"),
                    DB::Raw("(SELECT COUNT(d1.id) FROM deudas AS d1 WHERE d1.identificador = deudas.identificador AND d1.periodo = deudas.periodo AND d1.estado_id = 28) AS cuadradacantidad"),
                    DB::Raw("(SELECT SUM(d2.total) FROM deudas AS d2 WHERE d2.identificador = deudas.identificador AND d2.periodo = deudas.periodo AND d2.estado_id = 28) AS cuadradatotal"),
                    DB::Raw("(SELECT COUNT(d3.id) FROM deudas AS d3 WHERE d3.identificador = deudas.identificador AND d3.periodo = deudas.periodo AND d3.estado_id = 1) AS nocuadradacantidad"),
                    DB::Raw("(SELECT SUM(d4.total) FROM deudas AS d4 WHERE d4.identificador = deudas.identificador AND d4.periodo = deudas.periodo AND d4.estado_id = 1) AS nocuadradatotal"),
                    DB::Raw("(SELECT COUNT(d5.id) FROM deudas AS d5 WHERE d5.identificador = deudas.identificador AND d5.estado_id = 1) AS nocuadradacantidadtodo"),
                    DB::Raw("(SELECT SUM(d6.total) FROM deudas AS d6 WHERE d6.identificador = deudas.identificador AND d6.estado_id = 1) AS nocuadradatotaltodo")                                    
                )
                ->when(!empty($this->fechaFiltro), fn($query) => 
                    $query->where("deudas.periodo", "=", $this->fechaFiltro)
                )
                ->when(!empty($this->documentoFiltro), fn($query) => 
                    $query->where("deudas.identificador", "=", $this->documentoFiltro)
                )
                ->groupBy(["deudas.periodo", "deudas.identificador", "auxiliares.valor_1", "auxiliares.valor_2", "auxiliares.valor_3"])
                ->orderBy("deudas.periodo", "asc")
                ->orderBy("auxiliares.valor_2", "asc")
                ->get();

            /*
            $cuadraturas = Deuda::leftJoin("auxiliares", "auxiliares.key", "=", "deudas.identificador")
                                ->select(
                                    "deudas.periodo as fecha",
                                    "auxiliares.valor_2 as tipo",
                                    "auxiliares.valor_3 as requiere_rendicion",
                                    "auxiliares.valor_1 as titulo",
                                    "deudas.identificador as documento",
                                    DB::Raw("COUNT(*) as cantidad"),
                                    DB::Raw("IF(auxiliares.valor_2 = 'cargo', SUM(deudas.total)*-1, SUM(deudas.total)) as total"),
                                    //DB::Raw("(SELECT COUNT(d1.id) FROM deudas AS d1 WHERE d1.identificador = deudas.identificador AND d1.periodo = deudas.periodo AND d1.estado_id = 28) AS cuadradacantidad"),
                                    //DB::Raw("(SELECT SUM(d2.total) FROM deudas AS d2 WHERE d2.identificador = deudas.identificador AND d2.periodo = deudas.periodo AND d2.estado_id = 28) AS cuadradatotal"),
                                    //DB::Raw("(SELECT COUNT(d3.id) FROM deudas AS d3 WHERE d3.identificador = deudas.identificador AND d3.periodo = deudas.periodo AND d3.estado_id = 1) AS nocuadradacantidad"),
                                    //DB::Raw("(SELECT SUM(d4.total) FROM deudas AS d4 WHERE d4.identificador = deudas.identificador AND d4.periodo = deudas.periodo AND d4.estado_id = 1) AS nocuadradatotal"),
                                    //DB::Raw("(SELECT COUNT(d5.id) FROM deudas AS d5 WHERE d5.identificador = deudas.identificador AND d5.estado_id = 1) AS nocuadradacantidadtodo"),
                                    //DB::Raw("(SELECT SUM(d6.total) FROM deudas AS d6 WHERE d6.identificador = deudas.identificador AND d6.estado_id = 1) AS nocuadradatotaltodo")                                    
                                )
                                ->when(!empty($this->fechaFiltro), fn($query) => 
                                    $query->where("deudas.periodo", "=", $this->fechaFiltro)
                                )
                                ->when(!empty($this->documentoFiltro), fn($query) => 
                                    $query->where("deudas.identificador", "=", $this->documentoFiltro)
                                )
                                ->groupBy(["deudas.periodo", "deudas.identificador", "auxiliares.valor_1", "auxiliares.valor_2", "auxiliares.valor_3"])
                                ->orderBy("deudas.periodo", "asc")
                                ->orderBy("auxiliares.valor_2", "asc")
                                ->get();
            */
            /*
            $matrizCuadraturas = [];
            foreach($cuadraturas as $a => $cuadratura)
            {
                $matrizCuadraturas[$a]['fecha'] = $cuadratura->fecha;
                $matrizCuadraturas[$a]['tipo'] = $cuadratura->tipo;
                $matrizCuadraturas[$a]['requiere_rendicion'] = $cuadratura->requiere_rendicion;
                $matrizCuadraturas[$a]['titulo'] = $cuadratura->titulo;
                $matrizCuadraturas[$a]['documento'] = $cuadratura->documento;
                $matrizCuadraturas[$a]['cantidad'] = $cuadratura->cantidad;
                $matrizCuadraturas[$a]['total'] = $cuadratura->total;

                $cuadradacantidad = Deuda::select(DB::Raw("COUNT(id) as dato"))->where("periodo", "=", $this->fechaFiltro)->where("estado_id", "=", 28)->first();
                $cuadradatotal = Deuda::select(DB::Raw("SUM(total) as dato"))->where("periodo", "=", $this->fechaFiltro)->where("estado_id", "=", 28)->first();
                $nocuadradacantidad = Deuda::select(DB::Raw("COUNT(id) as dato"))->where("periodo", "=", $this->fechaFiltro)->where("estado_id", "=", 1)->first();
                $nocuadradacantidad = Deuda::select(DB::Raw("SUM(total) as dato"))->where("periodo", "=", $this->fechaFiltro)->where("estado_id", "=", 1)->first(); 
                $nocuadradacantidadtodo = Deuda::select(DB::Raw("COUNT(id) as dato"))->where("estado_id", "=", 1)->first();
                $nocuadradatotaltodo = Deuda::select(DB::Raw("SUM(total) as dato"))->where("estado_id", "=", 1)->first();                 

                $matrizCuadraturas[$a]['cuadradacantidad'] = $cuadradacantidad->dato;
                $matrizCuadraturas[$a]['cuadradatotal'] = $cuadradacantidad->dato;
                $matrizCuadraturas[$a]['nocuadradacantidad'] = $cuadradacantidad->dato;
                $matrizCuadraturas[$a]['nocuadradacantidad'] = $cuadradacantidad->dato;
                $matrizCuadraturas[$a]['nocuadradacantidadtodo'] = $cuadradacantidad->dato;
                $matrizCuadraturas[$a]['nocuadradatotaltodo'] = $cuadradacantidad->dato;                
            }    
            dd($cuadraturas, $matrizCuadraturas);
            */

            /*   
            $cuadraturas = DB::select(
                            "SELECT
                                deudas.periodo as fecha,
                                auxiliares.valor_2 as tipo,
                                auxiliares.valor_3 as requiere_rendicion,
                                auxiliares.valor_1 as titulo,
                                deudas.identificador as documento,
                                COUNT(*) as cantidad,
                                IF(auxiliares.valor_2 = 'cargo', SUM(deudas.total)*-1, SUM(deudas.total)) as total,
                                (SELECT COUNT(d1.id) FROM deudas AS d1 WHERE d1.identificador = deudas.identificador AND d1.periodo = deudas.periodo AND d1.estado_id = 28) AS cuadradacantidad,
                                (SELECT SUM(d2.total) FROM deudas AS d2 WHERE d2.identificador = deudas.identificador AND d2.periodo = deudas.periodo AND d2.estado_id = 28) AS cuadradatotal,
                                (SELECT COUNT(d3.id) FROM deudas AS d3 WHERE d3.identificador = deudas.identificador AND d3.periodo = deudas.periodo AND d3.estado_id = 1) AS nocuadradacantidad,
                                (SELECT SUM(d4.total) FROM deudas AS d4 WHERE d4.identificador = deudas.identificador AND d4.periodo = deudas.periodo AND d4.estado_id = 1) AS nocuadradatotal,
                                (SELECT COUNT(d5.id) FROM deudas AS d5 WHERE d5.identificador = deudas.identificador AND d5.estado_id = 1) AS nocuadradacantidadtodo,
                                (SELECT SUM(d6.total) FROM deudas AS d6 WHERE d6.identificador = deudas.identificador AND d6.estado_id = 1) AS nocuadradatotaltodo
                        FROM deudas
                        LEFT JOIN auxiliares ON auxiliares.key = deudas.identificador
                        WHERE deudas.periodo = '2025-05-12'
                        -- AND deudas.identificador = '1027'
                        GROUP BY deudas.periodo, deudas.identificador, auxiliares.valor_1, auxiliares.valor_2, auxiliares.valor_3
                        ORDER BY auxiliares.valor_2 ASC
                        ");
            */
            //dd($cuadraturas);

            $cuadraturasTotales = Deuda::leftJoin("auxiliares", "auxiliares.key", "=", "deudas.identificador")
                ->select(
                    "auxiliares.valor_2 as tipo",
                    DB::Raw("COUNT(*) as cantidad"),
                    DB::Raw("IF(auxiliares.valor_2 = 'cargo', SUM(deudas.total)*-1, SUM(deudas.total)) as total")
                )
                ->when(!empty($this->fechaFiltro), fn($query) => 
                    $query->where("deudas.periodo", "=", $this->fechaFiltro)
                )
                ->when(!empty($this->documentoFiltro), fn($query) => 
                    $query->where("deudas.identificador", "=", $this->documentoFiltro)
                )
                ->groupBy(["auxiliares.valor_2"])
                ->orderBy("auxiliares.valor_2", "asc")
                ->get();
                
            $saldoClienteResumenDiaActual = SaldoClienteResumen::where("periodo", "=", $this->fechaFiltro)->first();
            $saldoClienteResumenDiaAnterior = SaldoClienteResumen::where("periodo", "=", $diaAnterior)->first();

            $disponible_total_pesosActual = (empty($saldoClienteResumenDiaActual)) ? 0 : $saldoClienteResumenDiaActual->disponible_total_pesos;
            $disponible_total_pesosAnterior = (empty($saldoClienteResumenDiaAnterior)) ? 0 : $saldoClienteResumenDiaAnterior->disponible_total_pesos;

        }else
        {

            $cuadraturas = [];
            $cuadraturasTotales = [];
            $saldoClienteResumen = [];
            $disponible_total_pesosActual = NULL;
            $disponible_total_pesosAnterior = NULL;
        }

        return view('livewire.rendicion.cuadratura', compact('cuadraturas', 'cuadraturasTotales', 'disponible_total_pesosActual', 'disponible_total_pesosAnterior'));
    }
}
