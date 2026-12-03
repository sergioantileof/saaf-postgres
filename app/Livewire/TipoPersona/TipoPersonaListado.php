<?php

namespace App\Livewire\TipoPersona;

use App\Models\TipoPersona;
use Livewire\Component;
use Livewire\Attributes\Locked;
use App\Livewire\Concerns\VerificaPermisos;

class TipoPersonaListado extends Component
{
    use VerificaPermisos;

    public $personatipos;

    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $id;
    public $titulo;

    public $disabled;

    protected $rules = [
            'titulo' => 'required'
    ];

    protected $listeners = [
        'actualizaTable' => 'mount'
    ];
    
    public function mount()
    {
        $this->personatipos = TipoPersona::all();
    }

    public function formActualizar($ide)
    {
        $this->exigirPermiso('configuracion.tipo.personas.editar'); // SEGURIDAD: permiso verificado en el servidor

        $this->resetValidation();
        $this->disabled = "";
        $Select = TipoPersona::find($ide);

        $this->id = $Select->id;
        $this->titulo = $Select->titulo; 
        
        $this->dispatch('abrir-modal');

    }

    public function formVisualizar($ide)
    {

        $this->disabled = "disabled";
        $Select = TipoPersona::find($ide);

        $this->id = $Select->id;
        $this->titulo = $Select->titulo; 

        $this->dispatch('abrir-modal');

    }

    public function actualizar()
    {
        $this->exigirPermiso('configuracion.tipo.personas.editar'); // SEGURIDAD: permiso verificado en el servidor

        $this->validate($this->rules);

        TipoPersona::where("id", "=", $this->id)
        ->update([
            'titulo' => $this->titulo
        ]);

        $this->reset(['id', 'titulo']);

        $this->dispatch('actualizaTable');
        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'El Tipo Persona se actualizó correctamente');

    }

    public function render()
    {
        return view('livewire.tipo-persona.tipo-persona-listado');
    }
}
