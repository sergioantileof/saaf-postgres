<?php

namespace App\Livewire\Graficos\Llamado;

use App\Models\AlodeskLlamada;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class BoxInformacion02 extends Component
{

    public string $funcion1; 
    public string $formato1;
    public string $periodoFiltroCall;
    public string $periodoAnterior;

    public int $cobro_id;
    public int $subnominaId;

    public object $llamadasINVolumenMesActual;
    public object $llamadasOUTVolumenContestadaMesActual;
    public object $llamadasINVolumenMesAnterior;
    public object $llamadasOUTVolumenTodoMesActual;
    public object $llamadasOUTVolumenTodoMesAnterior;

    public function mount(string $funcion1, string $formato1, string $periodoFiltroCall, string $periodoAnterior, int $cobro_id, int $subnominaId)
    {

        $this->funcion1 = $funcion1;
        $this->formato1 = $formato1;
        $this->periodoFiltroCall = $periodoFiltroCall;
        $this->periodoAnterior = $periodoAnterior;

        $this->cobro_id = $cobro_id;
        $this->subnominaId = $subnominaId;

    }

    public function boot()
    {

        $this->llamadasOUTVolumenTodoMesActual = AlodeskLlamada::select(
                                                        DB::Raw("(SUM(alodesk_llamadas.callduration)/60) AS minutos"),
                                                        DB::Raw("COUNT(alodesk_llamadas.id) AS cantidad")
                                                )
                                                //->where(DB::Raw($this->funcion1."(alodesk_llamadas.calldate, '{$this->formato1}')"), "=", $this->periodoFiltroCall)
                                                ->where("alodesk_llamadas.cobro_id", "=", $this->cobro_id)
                                                ->where("alodesk_llamadas.subnomina_id", "=", $this->subnominaId)
                                                ->where("alodesk_llamadas.type", "=", "out")
                                                ->first();

        $this->llamadasOUTVolumenContestadaMesActual = AlodeskLlamada::select(
                                                        DB::Raw("(SUM(alodesk_llamadas.callduration)/60) AS minutos"),
                                                        DB::Raw("COUNT(alodesk_llamadas.id) AS cantidad")
                                                )
                                                //->where(DB::Raw($this->funcion1."(alodesk_llamadas.calldate, '{$this->formato1}')"), "=", $this->periodoFiltroCall)
                                                ->where("alodesk_llamadas.estado", "=", "Contestada")
                                                ->where("alodesk_llamadas.cobro_id", "=", $this->cobro_id)
                                                ->where("alodesk_llamadas.subnomina_id", "=", $this->subnominaId)
                                                ->where("alodesk_llamadas.type", "=", "out")
                                                ->first();                                                

        $this->llamadasOUTVolumenTodoMesAnterior = AlodeskLlamada::select(
                                                        DB::Raw("(SUM(alodesk_llamadas.callduration)/60) AS minutos"),
                                                        DB::Raw("COUNT(alodesk_llamadas.id) AS cantidad")
                                                )
                                                //->where(DB::Raw("{$this->funcion1}(alodesk_llamadas.calldate, '{$this->formato1}')"), "=", $this->periodoAnterior)
                                                ->where("alodesk_llamadas.cobro_id", "=", $this->cobro_id)
                                                ->where("alodesk_llamadas.subnomina_id", "=", $this->subnominaId)                                                
                                                ->where("alodesk_llamadas.type", "=", "out")
                                                ->first();

        $this->llamadasINVolumenMesActual = AlodeskLlamada::select(
                                                        DB::Raw("(SUM(alodesk_llamadas.callduration)/60) AS minutos"),
                                                        DB::Raw("COUNT(alodesk_llamadas.id) AS cantidad")
                                                )
                                                //->where(DB::Raw("{$this->funcion1}(alodesk_llamadas.calldate, '{$this->formato1}')"), "=", $this->periodoFiltroCall)
                                                ->where("alodesk_llamadas.cobro_id", "=", $this->cobro_id)
                                                ->where("alodesk_llamadas.subnomina_id", "=", $this->subnominaId)                                                
                                                ->where("alodesk_llamadas.type", "=", "in")
                                                ->first();

        $this->llamadasINVolumenMesAnterior = AlodeskLlamada::select(
                                                        DB::Raw("(SUM(alodesk_llamadas.callduration)/60) AS minutos"),
                                                        DB::Raw("COUNT(alodesk_llamadas.id) AS cantidad")
                                                )
                                                //->where(DB::Raw("{$this->funcion1}(alodesk_llamadas.calldate, '{$this->formato1}')"), "=", $this->periodoAnterior)
                                                ->where("alodesk_llamadas.cobro_id", "=", $this->cobro_id)
                                                ->where("alodesk_llamadas.subnomina_id", "=", $this->subnominaId)                                                
                                                ->where("alodesk_llamadas.type", "=", "in")
                                                ->first();           

    }

    public function render()
    {
        return view('livewire.graficos.llamado.box-informacion02');
    }
}
