<?php

namespace App\Livewire\Codigos;

use App\Models\Codigo;
use Livewire\Component;

class CodigosCreate extends Component
{

    public $codigo;
    public $titulo;
    public $grupo;
    public $final;

    protected $rules = [
        'codigo' => 'required',
        'titulo' => 'required',
        'grupo' => 'required',
        'final' => 'required'
     ];

    public function mount()
    {
        $this->resetValidation();
    }

    public function create()
    {
        $this->validate($this->rules);
        
        Codigo::create([
                'codigo' => trim($this->codigo),
                'titulo' => trim($this->titulo),
                'grupo' => trim($this->grupo),
                'final' => trim($this->final)
        ]);

        $this->reset([
            'codigo',
            'titulo',
            'grupo',
            'final'
        ]);

        $this->dispatch('actualizaTable');
        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'El nuevo Código se agregó correctamente');
    }

    public function render()
    {
        return view('livewire.codigos.codigos-create');
    }
}
