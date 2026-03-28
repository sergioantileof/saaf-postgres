<?php

namespace App\Livewire\Cobro;

use App\Models\Cobro;
use App\Models\Comunicacion;
use App\Models\Estado;
use App\Models\Template;
use Livewire\Component;

class ComunicacionCreate extends Component
{

    public $cobroId;
    public $titulo;
    public $tipo;
    public $periodicidad;
    public $accion;
    public $estado_id;

    protected $rules = [
        'cobroId' => 'required',
        'titulo' => 'required',
        'tipo' => 'required',
        'periodicidad' => 'required',
        'accion' => 'required',
        'estado_id' => 'required'
    ];

    public function mount()
    {

    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);    
    }

    public function createComunicacion()
    {

        $this->validate($this->rules);
        Comunicacion::create([
            'cobro_id' => $this->cobroId,
            'titulo' => $this->titulo,
            'tipo' => $this->tipo,
            'periodicidad' => $this->periodicidad,
            'accion' => $this->accion,
            'estado_id' => $this->estado_id,
        ]);

        $this->reset(['titulo', 'tipo', 'estado_id']);
        $this->dispatch('actualizaCobroComunicacionTable');
        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo:'La comunicación se agregó correctamente.');

    }

    public function render()
    {
        return view('livewire.cobro.comunicacion-create');
    }
}
