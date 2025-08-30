<?php

namespace App\Livewire\Previsiones;

use App\Models\Prevision;
use Livewire\Component;

class PrevisionCreate extends Component
{

    public $codigo;
    public $titulo;
    public $estadoId;

    protected $rules = [
            'codigo' => 'required',
            'titulo' => 'required'
    ];

    public function mount()
    {
        $this->estadoId = 1;
    }

    public function create()
    {
        $this->validate($this->rules);

        Prevision::create([
            'codigo' => $this->codigo,
            'titulo' => $this->titulo,
            'estado_id' => $this->estadoId
        ]);

        $this->reset([
            'codigo',
            'titulo'         
        ]);

        $this->dispatch('actualizaTable');
        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'La nueva Previsión se agregó correctamente');
    }

    public function render()
    {
        return view('livewire.previsiones.prevision-create');
    }
}
