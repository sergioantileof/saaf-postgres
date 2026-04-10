<?php

namespace App\Livewire\Graficos\CobranzaRecaudacion;

use Livewire\Component;

class Buscador extends Component
{

    public object $periodos;
    public string $titulo;
    public int $cobroId;
    public string $periodoActual;

    public function render()
    {
        return view('livewire.graficos.cobranza-recaudacion.buscador');
    }
}
