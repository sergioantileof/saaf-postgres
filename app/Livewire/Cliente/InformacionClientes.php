<?php

namespace App\Livewire\Cliente;

use App\Models\Cliente;
use Livewire\Component;

class InformacionClientes extends Component
{
    public $user;
    public $clientes, $cliente;

    public $idCliente, $nombres, $apellidos, $estadoId;

    protected $rules = [
        'nombres' => 'required',
        'apellidos' => 'required',
        'estadoId' => 'required'
    ];

    public function mount()
    {
        $clientesIds = [];
        $userClientes = $this->user->clientes;
        foreach($userClientes as $userCliente)
        {
            array_push($clientesIds, $userCliente->cliente_id);
        }
        $this->clientes = Cliente::with(['estado'])->whereIn("clientes.id", $clientesIds)->orderBy("clientes.id", "asc")->get();
    
    }

    public function formModificarCliente($idCliente)
    {
        $this->idCliente = $idCliente;
        $this->cliente = Cliente::find($idCliente);

        $this->nombres = $this->cliente->nombres;
        $this->apellidos = $this->cliente->apellidos;
        $this->estadoId = $this->cliente->estado_id;
        $this->dispatch('abrir-modal');

    }

    public function modificarCliente()
    {

        $this->validate($this->rules);

        Cliente::where("id", "=", $this->idCliente)
            ->update([
                'nombres' => $this->nombres,
                'apellidos' => $this->apellidos,
                'estado_id' => $this->estadoId,
                'updated_at' => NOW()
            ]);

        $this->reset(['nombres', 'apellidos', 'estadoId']);
        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', ['titulo' => 'El cliente se modificó correctamente', 'icono' => 'success']);
        $this->mount();

    }

    public function render()
    {
        return view('livewire.cliente.informacion-clientes');
    }
}
