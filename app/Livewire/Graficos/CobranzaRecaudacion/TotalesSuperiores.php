<?php

namespace App\Livewire\Graficos\CobranzaRecaudacion;

use App\Helpers\NumerosHelpers;
use App\Models\Deuda;
use Livewire\Component;

class TotalesSuperiores extends Component
{
    public string $corredor;
    public string $corredorF;
    public object|null $subnominaUltima;
    public object|null $subnominaAnterior;
    public int $cobroId;
    public string $periodoActual;
    public string $periodoAnterior;

    public int $recaudacionActual;
    public int $recaudacionAnterior;
    public int $recaudacionPorcentaje;
    public float $efectividadPorcentaje;
    public float $efectividadPorcentajeAnterior;

    public function mount()
    {
        $totalCobrado = (isset($this->subnominaUltima->total)) ? $this->subnominaUltima->total : 0;
        $totalCobradoAnterior = (isset($this->subnominaAnterior->total)) ? $this->subnominaAnterior->total : 0;
        $recaudacionActual = Deuda::where("cobro_id", "=", $this->cobroId)->where("periodo", "=", $this->periodoActual)->where("estado_id", "=", 32)->sum("abono");
        $recaudacionAnterior = Deuda::where("cobro_id", "=", $this->cobroId)->where("periodo", "=", $this->periodoAnterior)->where("estado_id", "=", 32)->sum("abono");
        $this->recaudacionActual = (isset($recaudacionActual)) ? $recaudacionActual : 0;
        $this->recaudacionAnterior = (isset($recaudacionAnterior)) ? $recaudacionAnterior : 0;
        $this->efectividadPorcentaje = ($totalCobrado > 0) ? round((($this->recaudacionActual / $totalCobrado) * 100), 2) : 0;
        $this->efectividadPorcentajeAnterior = ($totalCobradoAnterior > 0) ? round((($this->recaudacionAnterior / $totalCobradoAnterior) * 100), 2) : 0;
    }

    public function render()
    {
        return view('livewire.graficos.cobranza-recaudacion.totales-superiores');
    }
}
