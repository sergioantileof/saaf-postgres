<?php

namespace App\Livewire\Sucursales;

use App\Models\Sucursal;
use Livewire\Component;

class SucursalesCreate extends Component
{
    public $titulo;
    public $codigo;

    protected $rules = [
            'titulo' => 'required',
            'codigo' => 'required'
    ];

    public function create()
    {
        $this->validate($this->rules);

        Sucursal::create([
            'titulo' => $this->titulo,
            'codigo' => $this->codigo
        ]);

        $this->reset(['titulo', 'codigo']);
        $this->dispatch('actualizaTable');
        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'La nueva Sucursal se agregó correctamente');
    }

    public function render()
    {
        return view('livewire.sucursales.sucursales-create');
    }
}
