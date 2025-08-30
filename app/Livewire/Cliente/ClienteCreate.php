<?php

namespace App\Livewire\Cliente;

use App\Models\Cliente;
use App\Models\Cobro;
use Livewire\Component;

class ClienteCreate extends Component
{

    public $open = false;

    public $nombres;
    public $apellidos;
    public $rut;
    public $dv;
    public $tipo_persona;
    public $empresa_ide;
    public $cobro_id;

    protected $rules = [
        'nombres' => 'required',
        'apellidos' => 'required',
        'rut' => 'required',
        'dv' => 'required',
        'tipo_persona' => 'required',
        'cobro_id' => 'required',
        'empresa_ide' => 'required'
    ];

    public function render()
    {
        $nominas = Cobro::all();
        return view('livewire.cliente.cliente-create')->with('empresa_ide', $this->empresa_ide)->with('nominas', $nominas);
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);    
    }

    public function createCliente()
    {

        $this->validate($this->rules);

        Cliente::create([
            'nombres' => $this->nombres,
            'apellidos' => $this->apellidos,
            'rut' => $this->rut,
            'dv' => $this->dv,
            'tipo_persona' => $this->tipo_persona,
            'empresa_id' => $this->empresa_ide,
            'cobro_id' => $this->cobro_id
        ]);

        $this->reset(['open', 'nombres', 'apellidos', 'rut', 'dv', 'tipo_persona', 'empresa_ide', 'cobro_id']);
        $this->dispatch('actualizaClienteTable');
        $this->dispatch('cerrar-modal');
        $this->dispatch('alert', ['titulo' => 'El cliente se agregó correctamente', 'icono' => 'success']);

    }    
}
