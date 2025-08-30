<?php

namespace App\Livewire\Graficos\Conciliacion;

use App\Models\Deuda;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Grafico7 extends Component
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
        $this->colores = ["#845adf", "#f5b849", "#23b7e5", "#49b6f5", "#e6533c"];
        $this->titulo = 'Transacciones por Fecha ($)';
        $this->espacio = 6;
        $this->alto = 500;
        $this->tituloX = "Fecha Transacción";
        $this->tituloY = "Monto";
        $this->tipografico = "bar";//donut, pie, bar, line

        $Querys = Deuda::select(DB::Raw("deudas.fecha_cargo AS campo"), DB::Raw("COUNT(deudas.total) AS total"))
                            ->where("deudas.periodo", "=", $this->fecha)
                            ->groupBy("deudas.fecha_cargo")
                            ->orderBy("deudas.fecha_cargo", "ASC")
                            ->get();

        if($Querys->count() > 0)
        {
            foreach($Querys as $Query)
            {
                    $this->arrayGrafico['campo'][] = $Query->campo;
                    $this->arrayGrafico['cantidad'][] = $Query->total;
            }
        
        }else{

            $this->arrayGrafico = [];

        }
    }

    public function render()
    {
        return view('livewire.graficos.conciliacion.grafico7');
    }
}
