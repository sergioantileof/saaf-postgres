<?php

namespace App\Livewire\Graficos\Conciliacion;

use App\Models\Deuda;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Grafico1 extends Component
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
        $this->colores = ["#845adf", "#23b7e5", "#f5b849", "#49b6f5", "#e6533c"];
        $this->titulo = 'Cantidad Transacciones por Día';
        $this->espacio = 6;
        $this->alto = 500;
        $this->tituloX = "Fecha";
        $this->tituloY = "Cantidad";
        $this->tipografico = "bar";

        $Querys = Deuda::select(DB::Raw("deudas.periodo"), DB::Raw("COUNT(deudas.id) AS cantidad"))
                            ->groupBy("deudas.periodo")
                            ->orderBy("deudas.periodo", "ASC")
                            ->limit(12)
                            ->get();

        if($Querys->count() > 0)
        {
            foreach($Querys as $Query)
            {
                    $this->arrayGrafico['campo'][] = $Query->periodo;
                    $this->arrayGrafico['cantidad'][] = $Query->cantidad;
            }
        
        }else{

            $this->arrayGrafico = [];

        }
    }

    public function render()
    {
        return view('livewire.graficos.conciliacion.grafico1');
    }
}
