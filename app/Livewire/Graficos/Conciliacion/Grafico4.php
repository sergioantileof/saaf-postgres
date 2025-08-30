<?php

namespace App\Livewire\Graficos\Conciliacion;

use App\Models\Deuda;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Grafico4 extends Component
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
        $this->colores = ["#e6533c", "#845adf", "#23b7e5", "#f5b849", "#49b6f5"];
        $this->titulo = 'Cantidad Transacciones por Día y Estado';
        $this->espacio = 8;
        $this->alto = 450;
        $this->tituloX = "Fecha";
        $this->tituloY = "Cantidad";
        $this->tipografico = "bar";

        $Querys = Deuda::leftJoin("estados", "estados.id", "=", "deudas.estado_id")
                        ->select(DB::Raw("deudas.periodo"), DB::Raw("estados.titulo AS estado"), DB::Raw("COUNT(deudas.id) AS cantidad"))
                        ->groupBy(["deudas.periodo", "estados.titulo"])
                        ->orderBy("deudas.periodo", "ASC")
                        ->limit(12)
                        ->get();

        if($Querys->count() > 0)
        {
            $matrizEstados = [];
            $matrizDatos = [];
            $matrizTiempo = [];
            
            foreach($Querys as $Query)
            {
                $Periodo = $Query->periodo;
                $Estado = ucwords($Query->estado);
                $Cantidad = $Query->cantidad;

                $matrizDatos[$Estado][] = $Cantidad;

                if( !in_array($Estado, $matrizEstados) )
                {
                    $matrizEstados[] = $Estado;
                }
                if( !in_array($Periodo, $matrizTiempo) )
                {
                    $matrizTiempo[] =  $Periodo;
                }
            }
            $this->arrayGrafico['categorias'] = $matrizTiempo;
            foreach($matrizEstados as $matrizEstado)
            {
                $this->arrayGrafico['datos'][] = ["name" => $matrizEstado, "data" => $matrizDatos[$matrizEstado]];
            }
        }else
        {
            $this->arrayGrafico = [];
        }
    }

    public function render()
    {
        return view('livewire.graficos.conciliacion.grafico4');
    }
}
