<?php

namespace App\Livewire\Graficos\Llamado;

use App\Models\AlodeskLlamada;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class ZonaGrafico01 extends Component
{

    public int $cobro_id;
    public int $subnominaId;
    public string $formato2;
    public string $funcion1;
    public string $inicioMesLlamas;

    public object $llamadasOUTEstados;
    public object $llamadasOUTFechas;

    public int $col;

    public function mount(string $formato2, string $funcion1, string $inicioMesLlamas, int $cobro_id, int $subnominaId)
    {
        $this->cobro_id = $cobro_id;
        $this->subnominaId = $subnominaId;
        $this->formato2 = $formato2;
        $this->funcion1 = $funcion1;
        $this->inicioMesLlamas = $inicioMesLlamas;
    }

    public function boot()
    {
        
        $this->llamadasOUTFechas = AlodeskLlamada::select(
                                                        DB::Raw("{$this->funcion1}(alodesk_llamadas.calldate, '{$this->formato2}') AS periodo"),
                                                        DB::Raw("(SUM(alodesk_llamadas.callduration)/60) AS cantidad"),
                                                        DB::Raw("COUNT(alodesk_llamadas.id) AS cantidad")
                                                )
                                                ->where("alodesk_llamadas.type", "=", "out")
                                                ->where("alodesk_llamadas.calldate", ">=", $this->inicioMesLlamas) 
                                                ->Where("alodesk_llamadas.cobro_id", "=", $this->cobro_id)
                                                ->Where("alodesk_llamadas.subnomina_id", "=", $this->subnominaId)
                                                ->groupBy(DB::Raw("{$this->funcion1}(alodesk_llamadas.calldate, '{$this->formato2}')"))
                                                ->orderBy(DB::Raw("{$this->funcion1}(alodesk_llamadas.calldate, '{$this->formato2}')"), "asc")
                                                ->get();

        $this->llamadasOUTEstados = AlodeskLlamada::select(
                                                        DB::Raw("alodesk_llamadas.estado"),
                                                        DB::Raw("(SUM(alodesk_llamadas.callduration)/60) AS minutos"),
                                                        DB::Raw("COUNT(alodesk_llamadas.id) AS cantidad")
                                                )
                                                ->where("alodesk_llamadas.type", "=", "out")
                                                ->Where("alodesk_llamadas.cobro_id", "=", $this->cobro_id)
                                                ->Where("alodesk_llamadas.subnomina_id", "=", $this->subnominaId)
                                                ->groupBy(DB::Raw("alodesk_llamadas.estado"))
                                                ->orderBy(DB::Raw("alodesk_llamadas.estado"), "asc")
                                                ->get();
        
        $cantidad = $this->llamadasOUTFechas->count();
        $this->col = ($cantidad <= 15) ? "8" : "12";

    }

    public function render()
    {
        return view('livewire.graficos.llamado.zona-grafico01');
    }
}
