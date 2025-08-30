<?php

namespace App\Livewire\Estado;

use App\Models\Estado;
use App\Models\EstadoModulo;
use Livewire\Component;

class EstadoModuloCreate extends Component
{
    public $estados;

    public $estado_id;
    public $modulo;
    public $color;

    protected $rules = [
            'estado_id' => 'required',
            'modulo' => 'required',
            'color' => 'required'
    ];

    public function create()
    {
        $this->validate($this->rules);

        EstadoModulo::create([
            'estado_id' => $this->estado_id,
            'modulo' => $this->modulo,
            'color' => $this->color
        ]);

        $this->reset(['estado_id', 'modulo', 'color']);

        $this->dispatch('actualizaTable');
        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'El estado fue asociado al módulo ' . ucwords($this->modulo));
    }
    
    public function mount()
    {
        $this->estados = Estado::all();
    }

    public function render()
    {
        return view('livewire.estado.estado-modulo-create');
    }
}
