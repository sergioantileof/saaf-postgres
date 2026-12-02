<?php

namespace App\Livewire\Sucursales;

use App\Models\Sucursal;
use Livewire\Component;
use Livewire\Attributes\Locked;

class SucursalesListado extends Component
{
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $id;
    public $sucursales;

    public $titulo;
    public $codigo;

    protected $listeners = [
        'actualizaTable' => 'mount'
    ];

    protected $rules = [
        'titulo' => 'required',
        'codigo' => 'required'
    ];
    
    public function mount()
    {
        $this->sucursales = Sucursal::all();
    }

    public function formActualizar($id)
    {
        $sucursal = Sucursal::find($id);
        $this->id = $id;
        $this->titulo = $sucursal->titulo;
        $this->codigo = $sucursal->codigo;

        $this->dispatch('modal', id:'formModificarModal', estado:'show');

    }

    public function procesoActualizar()
    {

        $this->validate($this->rules);

        Sucursal::where("id", "=", $this->id)
            ->update([
                'titulo' => $this->titulo,
                'codigo' => $this->codigo
            ]);

        $this->reset(['titulo', 'codigo']);
        $this->dispatch('modal', id:'formModificarModal', estado:'hide');
        $this->dispatch('alerta', titulo: 'La Sucursal fue actualizada correctamente.');
        $this->mount();

    }

    public function render()
    {
        return view('livewire.sucursales.sucursales-listado');
    }
}
