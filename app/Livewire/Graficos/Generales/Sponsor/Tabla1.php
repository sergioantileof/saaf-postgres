<?php

namespace App\Livewire\Graficos\Generales\Sponsor;

use Livewire\Component;

class Tabla1 extends Component
{
    public $titulo;
    public $espacio;
    public $datos;

    public object $nominas;
    public array $nominasEstados;

    public function mount()
    {
        $this->titulo = 'Listado Nóminas';
        $this->espacio = 5;
        $this->datos = $this->nominas;
    }

    public function render()
    {
        return view('livewire.graficos.generales.sponsor.tabla1');
    }
}
