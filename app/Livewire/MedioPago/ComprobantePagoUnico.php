<?php

namespace App\Livewire\MedioPago;

use App\Models\Deuda;
use Livewire\Component;

class ComprobantePagoUnico extends Component
{
    public int $deudaId;
    public object $deuda;

    public function mount()
    {
        $this->deuda = Deuda::with(['estadoTitulo', 'medioPago'])->where("id", "=", $this->deudaId)->first();
    }   

    public function render()
    {
        return view('livewire.medio-pago.comprobante-pago-unico');
    }
}
