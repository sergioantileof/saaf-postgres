<?php

namespace App\Livewire\MedioPago;

use App\Models\Deuda;
use Livewire\Component;
use Livewire\Attributes\Locked;

class ComprobantePagoUnico extends Component
{
    #[Locked] // SEGURIDAD: no modificable desde el navegador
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
