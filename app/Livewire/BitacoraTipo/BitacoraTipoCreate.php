<?php

namespace App\Livewire\BitacoraTipo;

use App\Models\BitacoraTipo;
use App\Models\Cobro;
use Livewire\Component;
use Illuminate\Support\Str;

class BitacoraTipoCreate extends Component
{
    public $nominas;

    public $clasificacion;
    public $descripcion;
    public $modulo;
    public $cobro_id;
    public $estado_id = 1;

    protected $rules = [
            'clasificacion' => 'required',
            'descripcion' => 'required',
            'modulo' => 'required',
            'cobro_id' => 'required'
    ];

    public function create()
    {
        $this->validate($this->rules);

        $cobro = Cobro::find($this->cobro_id);
        $empresa_id = $cobro->empresa_id;

        BitacoraTipo::create([
            'clasificacion' => Str::slug($this->clasificacion),
            'descripcion' => $this->descripcion,
            'modulo' => ucwords($this->modulo),
            'estado_id' => $this->estado_id,
            'cobro_id' => $this->cobro_id,
            'empresa_id' => $empresa_id
        ]);

        $this->reset(['clasificacion', 'descripcion', 'modulo', 'cobro_id']);

        $this->dispatch('actualizaTable');
        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'La nueva Bitácora fue registrada con éxito.');
    }

    public function mount()
    {
        $this->nominas = Cobro::all();
    }

    public function render()
    {
        return view('livewire.bitacora-tipo.bitacora-tipo-create');
    }
}
