<?php

namespace App\Livewire\Estado;

use App\Models\Estado;
use Livewire\Component;

class EstadoCreate extends Component
{
    public $titulo;

    protected $rules = [
            'titulo' => 'required'
    ];

    public function create()
    {

        $this->validate($this->rules);

        Estado::create([
            'titulo' => $this->titulo
        ]);

        $this->reset(['titulo']);

        $this->dispatch('actualizaTable');
        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'El nuevo Estado se agregó correctamente');
    }

    public function render()
    {
        return view('livewire.estado.estado-create');
    }
}
