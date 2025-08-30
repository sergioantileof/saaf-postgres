<?php

namespace App\Livewire\Graficos\Conciliacion;

use App\Models\Deuda;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Grafico5 extends Component
{
    public $titulo;
    public $espacio;
    public $alto;
    public $cobroId;
    public $fecha;
    public $colores = [];

    public $tituloX;
    public $tituloY;
    public $tipografico;

    public $arrayGrafico;

    public function mount()
    {
        $this->colores = ["#f5b849", "#845adf", "#23b7e5", "#49b6f5", "#e6533c"];
        $this->titulo = 'Distribución Tipo Transacción';
        $this->espacio = 4;
        $this->alto = 500;
        $this->tituloX = "Fecha";
        $this->tituloY = "Monto";
        $this->tipografico = "donut";//donut, pie, bar, line

        $Querys = Deuda::select(DB::Raw("deudas.agrupador_2 AS tipotransaccion"), DB::Raw("SUM(deudas.total) AS total"))
                            ->where("deudas.periodo", "=", $this->fecha)
                            ->groupBy("deudas.agrupador_2")
                            ->orderBy("deudas.agrupador_2", "ASC")
                            ->limit(12)
                            ->get();

        if($Querys->count() > 0)
        {
            foreach($Querys as $Query)
            {
                    $this->arrayGrafico['campo'][] = $Query->tipotransaccion;
                    $this->arrayGrafico['cantidad'][] = $Query->total;
            }
        
        }else{

            $this->arrayGrafico = [];

        }
    }

    public function render()
    {
        return view('livewire.graficos.conciliacion.grafico5');
    }
}
