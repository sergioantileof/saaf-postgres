<?php

namespace App\Livewire\Bitacora;

use App\Models\BitacoraProceso;
use Livewire\Component;

class BitacoraLineaTiempo extends Component
{
    public $bitacorasProcesos;

    public function render()
    {
        $this->bitacorasProcesos = BitacoraProceso::orderBy("id", "DESC")->get();
        return view('livewire.bitacora.bitacora-linea-tiempo');
    }
}
