<?php

namespace App\Livewire\Banco;

use App\Models\Banco;
use Livewire\Component;

class BancoCreate extends Component
{
    public $codigo;
    public $titulo;
    public $abreviado;

    protected $rules = [
            'codigo' => 'required',
            'titulo' => 'required',
            'abreviado' => 'required'
    ];

    public function create()
    {
        $this->validate($this->rules);

        Banco::create([
            'codigo' => $this->codigo,
            'titulo' => $this->titulo,
            'abreviado' => $this->abreviado
        ]);

        $this->reset([
            'codigo',
            'titulo',
            'abreviado'         
        ]);

        $this->dispatch('actualizaTable');
        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'El nuevo Banco se agregó correctamente');
    }

    public function render()
    {
        return view('livewire.banco.banco-create');
    }
}
