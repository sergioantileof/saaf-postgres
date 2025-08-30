<?php

namespace App\Livewire\Subnomina;

use App\Models\Cobro;
use App\Models\Subnomina;
use Livewire\Component;

class SubnominaListado extends Component
{
    public $cobro_id;
    public $empresa_id;
    public $subnominas;
    public $nomina;
    public $periodoActual;

    public $id;
    public $estado_id;

    protected $rules = [
            'estado_id' => 'required'
    ];

    protected $listeners = [
        'actualizaTable' => 'mount'
    ];    

    public function mount()
    {
        $this->subnominas = Subnomina::where("subnominas.cobro_id", $this->cobro_id)->orderBy("subnominas.periodo", "desc")->get();
        $this->nomina = Cobro::find($this->cobro_id);
        $this->periodoActual = date("Y-m-01", time());
    }

    public function formEditar($ide)
    {

        $this->resetValidation();
        $Select = Subnomina::find($ide);

        $this->id = $Select->id;
        $this->estado_id = $Select->estado_id;
        
        $this->dispatch('abrir-modal');

    }

    public function actualizar()
    {

        $this->validate($this->rules);

        Subnomina::where("id", "=", $this->id)
        ->update([
            'estado_id' => $this->estado_id,
        ]);

        $this->reset(['id', 'estado_id']);

        $this->dispatch('actualizaTable');
        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'La Subnómina se actualizó correctamente');

    }    

    public function render()
    {
        return view('livewire.subnomina.subnomina-listado');
    }
}