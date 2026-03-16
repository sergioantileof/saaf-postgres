<?php

namespace App\Livewire\Graficos\Generales\Sponsor;

use Livewire\Component;

class Tabla2 extends Component
{
    public $titulo;
    public $espacio;
    public $datos;

    public object $subnominas;

    public function mount()
    {
        $this->titulo = 'Listado Subnóminas';
        $this->espacio = 7;
        $this->datos = $this->subnominas;
    }

    public function render()
    {
        return view('livewire.graficos.generales.sponsor.tabla2');
    }
}
