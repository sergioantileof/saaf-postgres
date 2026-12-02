<?php

namespace App\Livewire\Deuda;

use App\Models\Deuda;
use Livewire\Component;
use Livewire\Attributes\Locked;

class DeudaImagenes extends Component
{
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $deudaId;
    public $detalle;
    public $imagen;
    public $cobroId;

    public function mount()
    {
        $this->detalle = Deuda::find($this->deudaId);
        $this->cobroId = $this->detalle->cobro_id;
    }

    public function verImagen($img)
    {
        $this->imagen = $img;
        $this->dispatch('abrir-modal');


    }

    public function render()
    {
        return view('livewire.deuda.deuda-imagenes');
    }
}
