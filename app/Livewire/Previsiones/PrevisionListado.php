<?php

namespace App\Livewire\Previsiones;

use App\Models\Prevision;
use Livewire\Component;
use Livewire\Attributes\Locked;
use App\Livewire\Concerns\VerificaPermisos;

class PrevisionListado extends Component
{
    use VerificaPermisos;


    public $previsiones;

    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $id;
    public $codigo;
    public $titulo;
    public $estado_id;

    public $disabled;

    protected $rules = [
            'codigo' => 'required',
            'titulo' => 'required'
    ];

    protected $listeners = [
        'actualizaTable' => 'mount'
    ];
    
    public function mount()
    {
        $this->previsiones = Prevision::all();
    }

    public function formActualizar($ide)
    {
        $this->exigirPermiso('configuracion.parentesco.editar'); // SEGURIDAD: permiso verificado en el servidor

        $this->resetValidation();
        $this->disabled = "";
        $Select = Prevision::find($ide);

        $this->id = $Select->id;
        $this->codigo = $Select->codigo; 
        $this->titulo = $Select->titulo; 
        $this->estado_id = $Select->estado_id;
        
        $this->dispatch('abrir-modal');

    }

    public function actualizar()
    {
        $this->exigirPermiso('configuracion.parentesco.editar'); // SEGURIDAD: permiso verificado en el servidor

        $this->validate($this->rules);

        Prevision::where("id", "=", $this->id)
        ->update([
            'codigo' => $this->codigo,
            'titulo' => $this->titulo,
            'estado_id' => $this->estado_id
        ]);

        $this->reset(['id', 'codigo', 'titulo', 'estado_id']);

        $this->dispatch('actualizaTable');
        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'La Previsión se actualizó correctamente');

    }

    public function render()
    {
        return view('livewire.previsiones.prevision-listado');
    }
}
