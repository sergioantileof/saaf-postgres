<?php

namespace App\Livewire\TipoPersona;

use App\Models\TipoPersona;
use Livewire\Component;

class TipoPersonaCreate extends Component
{
    public $titulo;

    protected $rules = [
            'titulo' => 'required'
    ];

    public function create()
    {
        $this->validate($this->rules);

        TipoPersona::create([
            'titulo' => $this->titulo
        ]);

        $this->reset(['titulo']);

        $this->dispatch('actualizaTable');
        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'El nuevo Tipo de Persona se agregó correctamente');
    }

    public function render()
    {
        return view('livewire.tipo-persona.tipo-persona-create');
    }
}
