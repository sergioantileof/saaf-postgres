<?php

namespace App\Livewire\Graficos\CobranzaRecaudacion;

use App\Models\Deuda;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\Attributes\Locked;

class EvolucionRecaudacion extends Component
{

    public string $periodoActual;
    public int $cobroId;
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public string $graficoId;

    public string $titulo;
    public int $espacio;
    public int $alto;
    public string $fecha;
    public array $colores = [];

    public string $tituloX;
    public string $tituloY;
    public string $tipografico;

    public array $arrayGrafico;

    public function mount()
    {

        $this->colores = ["#845adf", "#23b7e5", "#f5b849", "#49b6f5", "#e6533c"];
        $this->titulo = "Evolución de Recaudación Mensual";
        $this->espacio = 6;
        $this->alto = 500;
        $this->tituloX = "Período";
        $this->tituloY = "Cantidad";
        $this->tipografico = "line";
        $this->graficoId = "grafico-evolucion-recaudacion";


        $select[] = "deudas.periodo as label";
        $select[] = DB::raw("SUM(deudas.abono) as total");
        $select[] = DB::raw("COUNT(deudas.id) as cantidad");

        $groupBy[] = "deudas.periodo";
        
        $orderBy[] = ["deudas.periodo", "ASC"];

        $where[] = ["deudas.cobro_id", "=", $this->cobroId];
        //$where[] = ["deudas.periodo", "=", $this->periodoActual];
        //$where[] = ["deudas.estado_id", "=", 7];

        $Querys = Deuda::select($select)->where($where)->orderBy("deudas.periodo", "ASC")->groupBy($groupBy)->get();


        if($Querys->count() > 0)
        {
            foreach($Querys as $Query)
            {
                    $this->arrayGrafico['campo'][] = $Query->label;
                    $this->arrayGrafico['cantidad'][] = $Query->cantidad;
                    $this->arrayGrafico['total'][] = $Query->total;
            }
        
        }else{

            $this->arrayGrafico = [];

        }
    }
    
    public function render()
    {
        return view('livewire.graficos.cobranza-recaudacion.evolucion-recaudacion');
    }
}
