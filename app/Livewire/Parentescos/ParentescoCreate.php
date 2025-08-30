<?php

namespace App\Livewire\Parentescos;

use App\Models\Parentesco;
use Livewire\Component;

class ParentescoCreate extends Component
{

    public $codigo;
    public $titulo;
    public $categoria;
    public $estadoId;

    protected $rules = [
            'codigo' => 'required',
            'titulo' => 'required',
            'categoria' => 'required'
    ];

    public function mount()
    {
        $this->estadoId = 1;
    }

    public function create()
    {
        $this->validate($this->rules);

        Parentesco::create([
            'codigo' => $this->codigo,
            'titulo' => $this->titulo,
            'categoria' => $this->categoria,
            'estado_id' => $this->estadoId
        ]);

        $this->reset([
            'codigo',
            'titulo',
            'categoria'        
        ]);

        $this->dispatch('actualizaTable');
        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'El nuevo Parentesco se agregó correctamente');
    }

    public function render()
    {
        return view('livewire.parentescos.parentesco-create');
    }
}
