<?php

namespace App\Livewire\Graficos\Conciliacion;

use App\Models\Deuda;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Grafico2 extends Component
{
    public $titulo;
    public $espacio;
    public $alto;
    public $cobroId;
    public $fecha;
    public $fechaOrigen;
    public $colores = [];

    public $tituloX;
    public $tituloY;
    public $tipografico;

    public $total;

    //public $arrayGrafico;

    public function mount()
    {
        $this->colores = ["#23b7e5", "#f5b849", "#49b6f5", "#e6533c", "#845adf"];
        $this->titulo = 'Facturas del día ' . $this->fecha;
        $this->espacio = 12;
        $this->alto = 500;
        $this->tituloX = "Fecha";
        $this->tituloY = "Cantidad";
        $this->tipografico = "bar";
        /*
        $Querys = Deuda::select(DB::Raw("deudas.observacion AS factura"), DB::Raw("COUNT(deudas.id) AS cantidad"))
                            ->where("deudas.periodo", "=", $this->fecha)
                            ->groupBy("deudas.observacion")
                            ->orderBy("deudas.observacion", "ASC")
                            ->get();

        if($Querys->count() > 0)
        {
            foreach($Querys as $Query)
            {
                    $this->arrayGrafico['campo'][] = $Query->factura;
                    $this->arrayGrafico['cantidad'][] = $Query->cantidad;
            }
        
        }else{

            $this->arrayGrafico = [];

        }
            */

    }

    public function updatedFecha($value)
    {
        $this->dispatch('actualizarGrafico');
        $this->render();
    }

    public function render()
    {
        $this->titulo = 'Facturas del día ' . $this->fecha;

        $Querys = Deuda::select(DB::Raw("deudas.observacion AS factura"), DB::Raw("COUNT(deudas.id) AS cantidad"))
                            ->where("deudas.periodo", "=", $this->fecha)
                            ->groupBy("deudas.observacion")
                            ->orderBy("deudas.observacion", "ASC")
                            ->get();

        $this->total = $Querys->count();

        if($Querys->count() > 0)
        {
            foreach($Querys as $Query)
            {
                    $arrayGrafico['campo'][] = ucwords(strtolower($Query->factura));
                    $arrayGrafico['cantidad'][] = $Query->cantidad;
            }
        
        }else{

            $arrayGrafico = [];

        }

        return view('livewire.graficos.conciliacion.grafico2', compact('arrayGrafico'));
    }
}
