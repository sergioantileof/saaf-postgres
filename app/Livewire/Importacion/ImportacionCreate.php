<?php

namespace App\Livewire\Importacion;

use Livewire\Component;
use App\Models\Importador;

class ImportacionCreate extends Component
{
    public $open = false;

    public $valor;
    public $tipo;
    public $cliente_ide;
    public $codigo;
    public $nombre;
    public $destino;

    public $cobro_id;
    public $empresa_id;

    protected $rules = [
        'codigo' => 'required',
        'valor' => 'required',
        'tipo' => 'required',
        'cliente_ide' => 'required'
        ];

    public function render()
    {
        return view('livewire.contacto.contacto-create')
                                ->with('cliente_ide', $this->cliente_ide)
                                ->with('cobro_id', $this->cobro_id)
                                ->with('empresa_id', $this->empresa_id);
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);    
    }

    public function createContacto()
    {

        $this->validate($this->rules);

        Importador::create([
            'codigo' => $this->codigo,
            'nombre' => $this->nombre,
            'valor' => $this->valor,
            'destino' => $this->destino,
            'tipo' => $this->tipo,
            'cliente_id' => $this->cliente_ide,
            'cobro_id' => $this->cobro_id,
            'empresa_id' => $this->empresa_id
        ]);

        $this->reset(['open', 'valor', 'tipo', 'cliente_ide']);
        $this->emit('actualizaContactoTable');
        $this->emit('alert', ['titulo' => 'El contacto se agregó correctamente', 'icono' => 'success']);

    }
}
