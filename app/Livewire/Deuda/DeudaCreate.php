<?php

namespace App\Livewire\Deuda;

use Livewire\Component;

class DeudaCreate extends Component
{
    public $cobro_id;
    public $empresa_id;

    public function render()
    {
        return view('livewire.deuda.deuda-create')->with('cobro_id', $this->cobro_id)->with('empresa_id', $this->empresa_id);
    }
}
