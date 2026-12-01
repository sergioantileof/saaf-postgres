<?php

namespace App\Livewire\Graficos\Llamado;

use Livewire\Component;

class HeaderFiltro extends Component
{

    public int $cobro_id;
    public object $periodos;
    public string $periodoActual;
    public object $nomina;
    public object $subnomina;
    public int $posicionA;
    public object $subnominaAnterior;
    public int $posicionB;

    public string $subnominaTitulo;
    public string $subnominaPeriodo;

    public ?string $subnominaAnteriorTitulo;
    public ?string $subnominaAnteriorPeriodo;

    public function mount(int $cobro_id, object $periodos, string $periodoActual, object $nomina, object $subnomina, int $posicionA, object $subnominaAnterior, int $posicionB)
    {
        $this->cobro_id = $cobro_id;
        $this->periodos = $periodos;
        $this->periodoActual = $periodoActual;
        $this->nomina = $nomina;
        $this->subnomina = $subnomina;
        $this->posicionA = $posicionA;
        $this->subnominaAnterior = $subnominaAnterior;
        $this->posicionB = $posicionB;

    }

    public function boot()
    {
        $this->subnominaTitulo = ($this->subnomina->has($this->posicionA)) ? $this->subnomina[$this->posicionA]->archivo : NULL;
        $this->subnominaPeriodo = ($this->subnomina->has($this->posicionA)) ? $this->subnomina[$this->posicionA]->periodo : NULL;
        
        $this->subnominaAnteriorTitulo = ($this->subnominaAnterior->has($this->posicionB)) ? $this->subnominaAnterior[$this->posicionB]->archivo : NULL;
        $this->subnominaAnteriorPeriodo = ($this->subnominaAnterior->has($this->posicionB)) ? $this->subnominaAnterior[$this->posicionB]->periodo : NULL;
    }

    public function render()
    {
        return view('livewire.graficos.llamado.header-filtro');
    }
}
