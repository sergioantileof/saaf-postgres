<?php

namespace App\Livewire\Requerimientos;

use App\Models\RequerimientoCategoria;
use App\Models\RequerimientoSubcategoria;
use Livewire\Component;

class RequerimientoAdminCreateSub extends Component
{
    public $titulo;
    public $sla_tipo;
    public $sla_valor;
    public $boton;
    public $palabras_claves;
    public $requerimiento_categoria_id;
    public $estado_id = 1;

    public $categorias;

    protected $listeners = [
        'actualizaSub' => 'mount'
    ];

    
    protected $rules = [
            'titulo' => 'required',
            'sla_tipo' => 'required',
            'sla_valor' => 'required',
            'boton' => 'required',
            'requerimiento_categoria_id' => 'required'
    ];

    public function create()
    {
        $this->validate($this->rules);

        RequerimientoSubcategoria::create([
            'titulo' => $this->titulo,
            'sla_tipo' => $this->sla_tipo,
            'sla_valor' => $this->sla_valor,
            'boton' => $this->boton,
            'palabras_claves' => $this->palabras_claves,
            'requerimiento_categoria_id' => $this->requerimiento_categoria_id,
            'estado_id' => $this->estado_id
        ]);

        $this->reset(['titulo', 'sla_tipo', 'sla_valor', 'boton', 'palabras_claves', 'requerimiento_categoria_id']);

        $this->dispatch('actualizaTable');
        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'La nueva Subcategoría fue asociada con éxito.');
    }

    public function mount()
    {
        $this->categorias = RequerimientoCategoria::all();
    }

    public function render()
    {
        return view('livewire.requerimientos.requerimiento-admin-create-sub');
    }
}
