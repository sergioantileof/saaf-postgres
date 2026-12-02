<?php

namespace App\Livewire\Graficos\CobranzaRecaudacion;

use App\Models\Deuda;
use App\Models\Estado;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\Attributes\Locked;

class RecaudacionEfectividad extends Component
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

        $estados = Estado::orderBy("id", "asc")->get();

        foreach($estados as $estado)
        {
            $matrizEstados[$estado->id] = ucwords($estado->titulo);
        }

        $this->colores = ["#49b6f5", "#e6533c", "#845adf", "#23b7e5", "#f5b849"];
        $this->titulo = "Efectividad de Recaudación";
        $this->espacio = 4;
        $this->alto = 500;
        $this->tituloX = "Período";
        $this->tituloY = "Cantidad";
        $this->tipografico = "donut";//donut, pie
        $this->graficoId = "grafico-recaudacion-efectividad";


        $select[] = "deudas.estado_id as label";
        $select[] = DB::raw("SUM(deudas.total) as total");
        $select[] = DB::raw("COUNT(deudas.id) as cantidad");

        $groupBy[] = "deudas.estado_id";
        
        $orderBy[] = ["deudas.estado_id", "ASC"];

        $where[] = ["deudas.cobro_id", "=", $this->cobroId];
        $where[] = ["deudas.periodo", "=", $this->periodoActual];
        //$where[] = ["deudas.estado_id", "=", 7];

        $Querys = Deuda::select($select)->where($where)->orderBy("deudas.estado_id", "ASC")->groupBy($groupBy)->get();

        if($Querys->count() > 0)
        {
            foreach($Querys as $Query)
            {
                    $this->arrayGrafico['campo'][] = $matrizEstados[$Query->label];
                    $this->arrayGrafico['cantidad'][] = $Query->cantidad;
                    $this->arrayGrafico['total'][] = $Query->total;
            }
        
        }else{

            $this->arrayGrafico = [];

        }
    }

    public function render()
    {
        return view('livewire.graficos.cobranza-recaudacion.recaudacion-efectividad');
    }
}
