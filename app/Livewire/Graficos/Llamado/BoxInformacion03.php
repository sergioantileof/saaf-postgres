<?php

namespace App\Livewire\Graficos\Llamado;

use Livewire\Component;

class BoxInformacion03 extends Component
{

    public object $subnomina;
    public int $posicionA;
    public ?int $cantidades;
    public ?int $totales;
    public ?int $polizas;
    public ?int $ruts;

    public function mount(object $subnomina, int $posicionA)
    {
        $this->subnomina = $subnomina;
        $this->posicionA = $posicionA;
    }

    public function boot()
    {

        $this->cantidades = $this->subnomina[$this->posicionA]->cantidad;
        $this->totales = $this->subnomina[$this->posicionA]->total;
        $this->polizas = $this->subnomina[$this->posicionA]->polizas;
        $this->ruts = $this->subnomina[$this->posicionA]->empresas;

    }

    public function render()
    {
        return view('livewire.graficos.llamado.box-informacion03');
    }
}
