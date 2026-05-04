<?php

namespace App\Livewire\Monitor;

use App\Models\MallasEncabezado;
use Livewire\Component;

class MallaCreate extends Component
{

    public string $titulo;
    public int $estado_id;

    protected array $rules = [
        'titulo' => 'required',
        'estado_id' => 'required'
    ];

    public function createMallaEncabezado()
    {

        $this->validate($this->rules);

        MallasEncabezado::create([
            'titulo' => $this->titulo,
            'estado_id' => $this->estado_id,
            'created_at' => NOW(),
            'updated_at' => NOW()
        ]);

        $this->reset(['titulo', 'estado_id']);
        $this->dispatch('actualizarMallaTable');
        $this->dispatch('modal', id: 'crearUsuarioModal', estado: 'hide');
        $this->dispatch('alerta', titulo: 'La malla se agregó correctamente',icono:'success');
    }

    public function render()
    {
        return view('livewire.monitor.malla-create');
    }
}
