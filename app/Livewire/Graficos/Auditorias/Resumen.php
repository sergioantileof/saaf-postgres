<?php

namespace App\Livewire\Graficos\Auditorias;

use App\Models\Deuda;
use App\Models\AuditoriasDetalle;
use App\Models\AlodeskLlamada;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Resumen extends Component
{
    public $fecha;

    public $auditadasCantidad;
    public $llamadasOutCantidad;
    public $llamadasOutCantidadTotales;
    public $llamadasInCantidad;
    public $periodoActual;
    public $llamadasInTiempo;

    public $porcentajeAvanceObjetivo;
    public $porcentajeEfectividadLlamado;    

    public function mount()
    {

        //Cantidad de llamados auditados
        $auditadas = AuditoriasDetalle::select(DB::Raw("COUNT(DISTINCT auditorias_detalles.clave) AS cantidad"))
                                ->where(DB::Raw("DATE_FORMAT(auditorias_detalles.created_at, '%Y-%m-01')"), "=", $this->periodoActual)
                                ->first();


        //Cantidad de llamadas efectivas
        $llamadasOut = AlodeskLlamada::select(DB::Raw("COUNT(alodesk_llamadas.id) AS cantidad"))
                                ->where(DB::Raw("DATE_FORMAT(alodesk_llamadas.calldate, '%Y-%m-01')"), "=", $this->periodoActual)
                                ->where("alodesk_llamadas.type", "=", "out")
                                ->where("alodesk_llamadas.estado", "=", "Contestada")
                                ->where("alodesk_llamadas.callduration", ">=", 10)
                                ->first();

        //Cantidad de llamadas salientes
        $llamadasOutTotales = AlodeskLlamada::select(DB::Raw("COUNT(alodesk_llamadas.id) AS cantidad"))
                                ->where(DB::Raw("DATE_FORMAT(alodesk_llamadas.calldate, '%Y-%m-01')"), "=", $this->periodoActual)
                                ->where("alodesk_llamadas.type", "=", "out")
                                //->where("alodesk_llamadas.estado", "=", "Contestada")
                                ->first();  

        //Cantidad de llamadas entrantes
        $llamadasIn = AlodeskLlamada::select(DB::Raw("COUNT(alodesk_llamadas.id) AS cantidad"))
                                ->where(DB::Raw("DATE_FORMAT(alodesk_llamadas.calldate, '%Y-%m-01')"), "=", $this->periodoActual)
                                ->where("alodesk_llamadas.type", "=", "in")
                                ->where("alodesk_llamadas.estado", "=", "Contestada")
                                ->first();   

        //Cantidad de llamadas entrantes
        $llamadasTiempo = AlodeskLlamada::select(DB::Raw("AVG(alodesk_llamadas.callduration) AS tiempo"))
                                ->where(DB::Raw("DATE_FORMAT(alodesk_llamadas.calldate, '%Y-%m-01')"), "=", $this->periodoActual)
                                ->where("alodesk_llamadas.type", "=", "in")
                                ->where("alodesk_llamadas.estado", "=", "Contestada")
                                ->where("alodesk_llamadas.callduration", ">=", 20)
                                ->first();

        $this->auditadasCantidad = $auditadas->cantidad;
        $this->llamadasOutCantidadTotales = $llamadasOutTotales->cantidad;
        $this->llamadasOutCantidad = $llamadasOut->cantidad;
        $this->llamadasInCantidad = $llamadasTiempo->tiempo;
        $this->llamadasInTiempo = $llamadasIn->cantidad;

        $this->porcentajeAvanceObjetivo = ceil(($this->auditadasCantidad / $this->llamadasOutCantidad)*100);  
        $this->porcentajeEfectividadLlamado = ceil(($this->llamadasOutCantidad / $this->llamadasOutCantidadTotales)*100);
    }

    public function render()
    {
        return view('livewire.graficos.auditorias.resumen');
    }
}
