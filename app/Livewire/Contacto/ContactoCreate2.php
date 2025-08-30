<?php

namespace App\Livewire\Contacto;

use App\Models\Cliente;
use Livewire\Component;
use App\Models\Contacto;

class ContactoCreate2 extends Component
{
    public $open = false;

    public $rut;
    public $valor;
    public $tipo;
    public $codigo;
    public $nombre;
    public $destino;

    protected $rules = [
        'rut' => 'required',
        'nombre' => 'required',
        'codigo' => 'required',
        'valor' => 'required',
        'tipo' => 'required'
        ];

    public function render()
    {
        return view('livewire.contacto.contacto-create-2');
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);    
    }

    public function createContacto()
    {

        $this->validate($this->rules);

        $cliente = Cliente::where("rut", "=", $this->rut)->first();
        $cliente_ide = $cliente->id;
        $cobro_id = $cliente->cobro_id;
        $empresa_id = $cliente->empresa_id;

        Contacto::create([
            'codigo' => $this->codigo,
            'nombre' => $this->nombre,
            'valor' => $this->valor,
            'destino' => $this->destino,
            'tipo' => $this->tipo,
            'cliente_id' => $cliente_ide,
            'cobro_id' => $cobro_id,
            'empresa_id' => $empresa_id
        ]);

        $this->reset(['open', 'valor', 'codigo', 'nombre', 'destino', 'tipo']);
        $this->dispatch('actualizaContactoTable');
        $this->dispatch('cerrar-modal');
        $this->dispatch('alert', ['titulo' => 'El contacto se agregó correctamente', 'icono' => 'success']);

    }
}
