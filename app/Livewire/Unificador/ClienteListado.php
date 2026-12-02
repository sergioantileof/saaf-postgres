<?php

namespace App\Livewire\Unificador;

use App\Models\Cobro;
use App\Models\UnificadoresCliente;
use Livewire\Component;
use Livewire\Attributes\Locked;

class ClienteListado extends Component
{
    public $unificadoresClientes;
    public $nominas;

    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $id;
    public $titulo;
    public $cobro_id;

    protected $listeners = [
        'actualizaClienteListadoTable' => 'mount'
    ];
    
    protected $rules = [
        'titulo' => ['required', 'max:100'],
        'cobro_id' => ['required'],
    ];


    public function mount()
    {
        $this->unificadoresClientes = UnificadoresCliente::all();
        $this->nominas = Cobro::all();
    }

    public function formActualizar($id)
    {
        $this->resetValidation();

        $unificadorCliente = UnificadoresCliente::find($id);

        $this->id = $id;
        $this->titulo = $unificadorCliente->titulo;
        $this->cobro_id = $unificadorCliente->cobro_id;

        $this->dispatch('modal', id:'formModificarModal', estado:'show');

    }

    public function procesoActualizar()
    {

        $this->validate($this->rules);

        UnificadoresCliente::where("id", "=", $this->id)
            ->update([
                'titulo' => $this->titulo,
                'cobro_id' => $this->cobro_id,
                'updated_at' => NOW()
            ]);

        $this->reset(['id', 'titulo', 'cobro_id']);
        $this->dispatch('modal', id:'formModificarModal', estado:'hide');
        $this->dispatch('alerta', titulo: 'El Cliente fue actualizado correctamente.');
        $this->mount();

    }

    public function render()
    {
        return view('livewire.unificador.cliente-listado');
    }
}
