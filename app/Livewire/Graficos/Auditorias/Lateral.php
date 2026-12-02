<?php

namespace App\Livewire\Graficos\Auditorias;

use App\Models\Deuda;
use App\Models\AuditoriasDetalle;
use App\Models\AlodeskLlamada;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Lateral extends Component
{
    public $fecha;

    public $llamadasOutTotalesAgentes;
    public $actualLlamadasOutTotalesAgentes;
    public $anteriorLlamadasOutTotalesAgentes;

    public $porcentajes = [];
    public $actualPorcentajes = [];
    public $anteriorPorcentajes = [];

    public $periodoActual;
    public $colores = [];
    public $hoy;
    public $ayer;

    public $tiempoLlamadaEfectiva = 5;

    public function mount()
    {

        if(\App\Support\SqlCompat::driver() === 'mysql')
        {
            $funcion1 = "DATE_FORMAT";
            $formato1 = "%Y-%m-01";
            $formato2 = "%Y-%m-%d";
        }elseif(\App\Support\SqlCompat::driver() === 'pgsql')
        {
            $funcion1 = "TO_CHAR";
            $formato1 = "YYYY-MM-01";
            $formato2 = "YYYY-MM-DD";
        }else{
            $funcion1 = "TO_CHAR";
            $formato1 = "YYYY-MM-01";
            $formato2 = "YYYY-MM-DD";
        }

        $this->hoy = date("Y-m-d");
        $this->ayer = date("Y-m-d", strtotime($this->hoy . "-1 day"));
        $this->colores = ["primary", "secondary", "success", "warning", "danger", "teal", "black"];

        //Cantidad de llamadas efectivas
        $this->llamadasOutTotalesAgentes = AlodeskLlamada::select(
                                    "alodesk_llamadas.cs_agent as agente",
                                    DB::Raw("COUNT(alodesk_llamadas.id) AS cantidad")
                                )
                                ->where(DB::Raw("$funcion1(alodesk_llamadas.calldate, '$formato1')"), "=", $this->periodoActual)
                                ->where("alodesk_llamadas.type", "=", "out")
                                ->where("alodesk_llamadas.estado", "=", "Contestada")
                                ->where("alodesk_llamadas.callduration", ">=", $this->tiempoLlamadaEfectiva)
                                ->groupBy(["alodesk_llamadas.cs_agent"])
                                ->get();

        $llamadasOutTotales = AlodeskLlamada::select(
                                    DB::Raw("COUNT(alodesk_llamadas.id) AS cantidad")
                                )
                                ->where(DB::Raw("$funcion1(alodesk_llamadas.calldate, '$formato1')"), "=", $this->periodoActual)
                                ->where("alodesk_llamadas.type", "=", "out")
                                ->where("alodesk_llamadas.estado", "=", "Contestada")
                                ->where("alodesk_llamadas.callduration", ">=", $this->tiempoLlamadaEfectiva)
                                ->first();

        foreach($this->llamadasOutTotalesAgentes as $l => $llamadaOutTotalAgente)
        {
            $this->porcentajes[] = round(($llamadaOutTotalAgente->cantidad / $llamadasOutTotales->cantidad), 2)*100;
        }

        //Cantidad de llamadas efectivasdel día
        $this->actualLlamadasOutTotalesAgentes = AlodeskLlamada::select(
                                    "alodesk_llamadas.cs_agent as agente",
                                    DB::Raw("COUNT(alodesk_llamadas.id) AS cantidad")
                                )
                                ->where(DB::Raw("$funcion1(alodesk_llamadas.calldate, '$formato2')"), "=", $this->hoy)
                                ->where("alodesk_llamadas.type", "=", "out")
                                ->where("alodesk_llamadas.estado", "=", "Contestada")
                                ->where("alodesk_llamadas.callduration", ">=", $this->tiempoLlamadaEfectiva)
                                ->groupBy(["alodesk_llamadas.cs_agent"])
                                ->get();

        $actualLlamadasOutTotales = AlodeskLlamada::select(
                                    DB::Raw("COUNT(alodesk_llamadas.id) AS cantidad")
                                )
                                ->where(DB::Raw("$funcion1(alodesk_llamadas.calldate, '$formato2')"), "=", $this->hoy)
                                ->where("alodesk_llamadas.type", "=", "out")
                                ->where("alodesk_llamadas.estado", "=", "Contestada")
                                ->where("alodesk_llamadas.callduration", ">=", $this->tiempoLlamadaEfectiva)
                                ->first();

        foreach($this->actualLlamadasOutTotalesAgentes as $l => $actualLlamadaOutTotal)
        {
            $this->actualPorcentajes[] = round(($actualLlamadaOutTotal->cantidad / $actualLlamadasOutTotales->cantidad), 2)*100;
        }

        //Cantidad de llamadas efectivasdel anterior
        $this->anteriorLlamadasOutTotalesAgentes = AlodeskLlamada::select(
                                    "alodesk_llamadas.cs_agent as agente",
                                    DB::Raw("COUNT(alodesk_llamadas.id) AS cantidad")
                                )
                                ->where(DB::Raw("$funcion1(alodesk_llamadas.calldate, '$formato2')"), "=", $this->ayer)
                                ->where("alodesk_llamadas.type", "=", "out")
                                ->where("alodesk_llamadas.estado", "=", "Contestada")
                                ->where("alodesk_llamadas.callduration", ">=", 10)
                                ->groupBy(["alodesk_llamadas.cs_agent"])
                                ->get();

        $anteriorLlamadasOutTotales = AlodeskLlamada::select(
                                    DB::Raw("COUNT(alodesk_llamadas.id) AS cantidad")
                                )
                                ->where(DB::Raw("$funcion1(alodesk_llamadas.calldate, '$formato2')"), "=", $this->ayer)
                                ->where("alodesk_llamadas.type", "=", "out")
                                ->where("alodesk_llamadas.estado", "=", "Contestada")
                                ->where("alodesk_llamadas.callduration", ">=", 10)
                                ->first();

        foreach($this->anteriorLlamadasOutTotalesAgentes as $l => $anteriorLlamadaOutTotalAgente)
        {
            $this->anteriorPorcentajes[] = round(($anteriorLlamadaOutTotalAgente->cantidad / $anteriorLlamadasOutTotales->cantidad), 2)*100;
        }
    }

    public function render()
    {
        return view('livewire.graficos.auditorias.lateral');
    }
}
