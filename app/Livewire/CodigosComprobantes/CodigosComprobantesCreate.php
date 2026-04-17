<?php

namespace App\Livewire\CodigosComprobantes;

use App\Models\ComprobanteConcepto;
use Livewire\Component;

class CodigosComprobantesCreate extends Component
{

    public $codigo;
    public $titulo;
    public $estado_id;
    public $cuenta_contable;
    public $cuenta_origen;

    protected $rules = [
            'codigo' => 'required',
            'titulo' => 'required',
            'estado_id' => 'required',
            'cuenta_contable' => 'required',
            'cuenta_origen' => 'required'
    ];

    public function create()
    {

        $this->validate($this->rules);

        ComprobanteConcepto::create([
            'codigo' => $this->codigo,
            'titulo' => $this->titulo,
            'estado_id' => $this->estado_id,
            'cuenta_contable' => $this->cuenta_contable,
            'cuenta_origen' => $this->cuenta_origen,
        ]);

        $this->reset(['codigo', 'titulo', 'estado_id', 'cuenta_contable', 'cuenta_origen']);

        $this->dispatch('actualizaTable');
        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'El nuevo Estado se agregó correctamente');
    }
    
    public function render()
    {
        return view('livewire.codigos-comprobantes.codigos-comprobantes-create');
    }
}
