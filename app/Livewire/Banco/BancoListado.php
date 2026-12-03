<?php

namespace App\Livewire\Banco;

use App\Models\Banco;
use Livewire\Component;
use Livewire\Attributes\Locked;
use App\Livewire\Concerns\VerificaPermisos;

class BancoListado extends Component
{
    use VerificaPermisos;

    public $bancos;

    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $id;
    public $codigo;
    public $titulo;
    public $abreviado;

    public $disabled;

    protected $rules = [
            'codigo' => ['required', 'max:3'],
            'titulo' => 'required',
            'abreviado' => 'required'
    ];

    protected $listeners = [
        'actualizaTable' => 'mount'
    ];
    
    public function mount()
    {
        $this->bancos = Banco::all();
    }

    public function formActualizar($ide)
    {
        $this->exigirPermiso('configuracion.bancos.editar'); // SEGURIDAD: permiso verificado en el servidor

        $this->resetValidation();
        $this->disabled = "";
        $Select = Banco::find($ide);

        $this->id = $Select->id;
        $this->codigo = $Select->codigo; 
        $this->titulo = $Select->titulo; 
        $this->abreviado = $Select->abreviado;
        
        $this->dispatch('abrir-modal');

    }

    public function formVisualizar($ide)
    {

        $this->disabled = "disabled";
        $Select = Banco::find($ide);

        $this->id = $Select->id;
        $this->codigo = $Select->codigo; 
        $this->titulo = $Select->titulo; 
        $this->abreviado = $Select->abreviado;    

        $this->dispatch('abrir-modal');

    }

    public function actualizar()
    {
        $this->exigirPermiso('configuracion.bancos.editar'); // SEGURIDAD: permiso verificado en el servidor

        $this->validate($this->rules);

        Banco::where("id", "=", $this->id)
        ->update([
            'codigo' => $this->codigo,
            'titulo' => $this->titulo,
            'abreviado' => $this->abreviado
        ]);

        $this->reset(['id', 'codigo', 'titulo', 'abreviado']);

        $this->dispatch('actualizaTable');
        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'El Banco se actualizó correctamente');

    }

    public function render()
    {
        return view('livewire.banco.banco-listado');
    }
}
