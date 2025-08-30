<?php

namespace App\Livewire\Agrupadores;

use App\Models\Agrupador;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class AgrupadorCreate extends Component
{

    public $key;
    public $titulo;
    public $modulo;
    public $estadoId;
    public $user;

    protected $rules = [
            'key' => 'required',
            'titulo' => 'required',
            'modulo' => 'required'
    ];

    public function mount()
    {
        $this->user = Auth::user();
        $this->estadoId = 1;
    }

    public function create()
    {
        $this->validate($this->rules);

        Agrupador::create([
            'titulo' => $this->titulo,
            'key' => $this->key,
            'modulo' => $this->modulo,
            'user_id' => $this->user->id,
            'estado_id' => $this->estadoId
        ]);

        $this->reset([
            'key',
            'titulo',
            'modulo'         
        ]);

        $this->dispatch('actualizaTable');
        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'El nuevo Agrupador se agregó correctamente');
    }

    public function render()
    {
        return view('livewire.agrupadores.agrupador-create');
    }
}
