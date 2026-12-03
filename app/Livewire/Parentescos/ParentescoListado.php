<?php

namespace App\Livewire\Parentescos;

use App\Models\Parentesco;
use Livewire\Component;
use Livewire\Attributes\Locked;
use App\Livewire\Concerns\VerificaPermisos;

class ParentescoListado extends Component
{
    use VerificaPermisos;


    public $parentescos;

    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $id;
    public $codigo;
    public $titulo;
    public $categoria;
    public $estado_id;

    public $disabled;

    protected $rules = [
            'codigo' => 'required',
            'titulo' => 'required',
            'categoria' => 'required',
            'estado_id' => 'required'
    ];
    
    protected $listeners = [
        'actualizaTable' => 'mount'
    ];
    
    public function mount()
    {
        $this->parentescos = Parentesco::all();
    }

    public function formActualizar($ide)
    {
        $this->exigirPermiso('configuracion.parentesco.editar'); // SEGURIDAD: permiso verificado en el servidor

        $this->resetValidation();
        $this->disabled = "";
        $Select = Parentesco::find($ide);

        $this->id = $Select->id;
        $this->codigo = $Select->codigo; 
        $this->titulo = $Select->titulo; 
        $this->categoria = $Select->categoria;
        $this->estado_id = $Select->estado_id;
        
        $this->dispatch('abrir-modal');

    }

    public function actualizar()
    {
        $this->exigirPermiso('configuracion.parentesco.editar'); // SEGURIDAD: permiso verificado en el servidor

        $this->validate($this->rules);

        Parentesco::where("id", "=", $this->id)
        ->update([
            'codigo' => $this->codigo,
            'titulo' => $this->titulo,
            'categoria' => $this->categoria,
            'estado_id' => $this->estado_id
        ]);

        $this->reset(['id', 'codigo', 'titulo', 'categoria', 'estado_id']);

        $this->dispatch('actualizaTable');
        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'El Parentesco se actualizó correctamente');

    }

    public function render()
    {
        return view('livewire.parentescos.parentesco-listado');
    }
}
