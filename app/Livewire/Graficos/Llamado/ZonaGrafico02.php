<?php

namespace App\Livewire\Graficos\Llamado;

use App\Models\Bitacora;
use App\Models\Deuda;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class ZonaGrafico02 extends Component
{

    public int $cobro_id;
    public string $periodoBitacoraInicio;
    public string $periodoBitacoraFin;
    public string $periodoActual;

    public object $estadosHistorico;
    public object $bitacoraAccionesClasificacion;

    public function mount(string $periodoBitacoraInicio, string $periodoBitacoraFin, string $periodoActual, int $cobro_id)
    {
        $this->cobro_id = $cobro_id;
        $this->periodoBitacoraInicio = $periodoBitacoraInicio;
        $this->periodoBitacoraFin = $periodoBitacoraFin;
        $this->periodoActual = $periodoActual;
    }

    public function boot()
    {
        
        $this->estadosHistorico = Deuda::select(
                                        DB::Raw("deudas.estado AS estado"),
                                        DB::Raw("COUNT(deudas.id) as cantidad")
                                        )
                                ->where("deudas.cobro_id", "=", $this->cobro_id)
                                ->where("deudas.periodo", "=", $this->periodoActual)
                                ->groupBy("deudas.estado")
                                ->orderBy("deudas.estado", "asc")
                                ->get();

        $this->bitacoraAccionesClasificacion = Bitacora::select(
                                        DB::Raw("bitacoras.clasificacion as estado"),
                                        DB::Raw("COUNT(bitacoras.id) AS cantidad"),
                                )
                                ->where("bitacoras.cobro_id", "=", $this->cobro_id)
                                ->whereBetween("bitacoras.created_at", [$this->periodoBitacoraInicio, $this->periodoBitacoraFin])
                                ->whereNotIn("bitacoras.clasificacion", ['proceso', 'masivo'])
                                ->groupBy("bitacoras.clasificacion")
                                ->orderBy("bitacoras.clasificacion", "ASC")
                                ->get();

    }

    public function render()
    {
        return view('livewire.graficos.llamado.zona-grafico02');
    }
}
