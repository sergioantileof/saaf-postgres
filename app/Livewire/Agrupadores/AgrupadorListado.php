<?php

namespace App\Livewire\Agrupadores;

use App\Models\Agrupador;
use Livewire\Component;
use Livewire\Attributes\Locked;
use App\Livewire\Concerns\VerificaPermisos;

class AgrupadorListado extends Component
{
    use VerificaPermisos;


    public $agrupadores;

    public $disabled;
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $id;
    public $key;
    public $titulo;
    public $modulo;
    public $estadoId;
    public $userId;

    protected $rules = [
            'key' => 'required',
            'titulo' => 'required',
            'modulo' => 'required',
            'estadoId' => 'required'
    ];

    protected $listeners = [
        'actualizaTable' => 'mount'
    ];
    
    public function mount()
    {
        $this->agrupadores = Agrupador::all();
    }

    public function formActualizar($ide)
    {
        $this->exigirPermiso('configuracion.agrupador.editar'); // SEGURIDAD: permiso verificado en el servidor

        $this->resetValidation();
        $this->disabled = "";
        $agrupadorSelect = Agrupador::find($ide);

        $this->id = $agrupadorSelect->id;
        $this->titulo = $agrupadorSelect->titulo;
        $this->key = $agrupadorSelect->key;
        $this->modulo = $agrupadorSelect->modulo;
        $this->userId = $agrupadorSelect->user_id;
        $this->estadoId = $agrupadorSelect->estado_id;      

        $this->dispatch('abrir-modal');

    }

    public function formVisualizar($ide)
    {

        $this->disabled = "disabled";
        $agrupadorSelect = Agrupador::find($ide);

        $this->id = $agrupadorSelect->id;
        $this->titulo = $agrupadorSelect->titulo;
        $this->key = $agrupadorSelect->key;
        $this->modulo = $agrupadorSelect->modulo;
        $this->userId = $agrupadorSelect->user_id;
        $this->estadoId = $agrupadorSelect->estado_id;    

        $this->dispatch('abrir-modal');

    }

    public function actualizar()
    {
        $this->exigirPermiso('configuracion.agrupador.editar'); // SEGURIDAD: permiso verificado en el servidor

        $this->validate($this->rules);

        Agrupador::where("id", "=", $this->id)
        ->update([
            'titulo' => $this->titulo,
            'key' => $this->key,
            'modulo' => $this->modulo,
            'estado_id' => $this->estadoId
        ]);

        $this->reset([
            'key',
            'titulo',
            'modulo'         
        ]);

        $this->dispatch('actualizaTable');
        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'El Agrupador se actualizó correctamente');
    }

    public function render()
    {
        return view('livewire.agrupadores.agrupador-listado');
    }
}
