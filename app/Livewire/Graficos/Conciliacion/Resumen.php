<?php

namespace App\Livewire\Graficos\Conciliacion;

use App\Models\Deuda;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Resumen extends Component
{
    public $fecha;

    public $registrosCantidad;
    public $registrosTotal;
    public $pendientesCantidad;
    public $pendientesTotal;
    public $cuadradosCantidad;
    public $cuadradosTotal;
    public $historicosCantidad;
    public $historicosTotal;        

    public function mount()
    {

        $registros = Deuda::select(DB::Raw("COUNT(deudas.id) AS cantidad"), DB::Raw("SUM(deudas.total) AS total"))
                                ->where("deudas.periodo", "=", $this->fecha)
                                ->first();

        $pendientes = Deuda::select(DB::Raw("COUNT(deudas.id) AS cantidad"), DB::Raw("SUM(deudas.total) AS total"))
                                ->where("deudas.periodo", "=", $this->fecha)
                                ->where("deudas.estado_id", "=", 4)
                                ->first();
        
        $cuadrados = Deuda::select(DB::Raw("COUNT(deudas.id) AS cantidad"), DB::Raw("SUM(deudas.total) AS total"))
                                ->where("deudas.periodo", "=", $this->fecha)
                                ->where("deudas.estado_id", "=", 28)
                                ->first();

        $historicos = Deuda::select(DB::Raw("COUNT(deudas.id) AS cantidad"), DB::Raw("SUM(deudas.total) AS total"))
                                ->where("deudas.periodo", "<=", $this->fecha)
                                ->where("deudas.estado_id", "=", 4)
                                ->first();

        $this->registrosCantidad = $registros->cantidad;
        $this->registrosTotal = $registros->total;
        $this->pendientesCantidad = $pendientes->cantidad;
        $this->pendientesTotal = $pendientes->total;
        $this->cuadradosCantidad = $cuadrados->cantidad;
        $this->cuadradosTotal = $cuadrados->total;
        $this->historicosCantidad = $historicos->cantidad;
        $this->historicosTotal = $historicos->total; 

    }

    public function render()
    {

        return view('livewire.graficos.conciliacion.resumen');
    }
}
