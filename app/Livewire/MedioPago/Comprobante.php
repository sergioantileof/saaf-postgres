<?php

namespace App\Livewire\MedioPago;

use App\Models\ClienteMedioPago;
use Livewire\Component;
use Livewire\Attributes\Locked;

class Comprobante extends Component
{
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public int $medioPagoClienteId;
    public object $medioPagoCliente;

    public function mount()
    {
        $this->medioPagoCliente = ClienteMedioPago::with(['estado', 'medio_pago', 'cliente', 'suscripcion'])->where("id", "=", $this->medioPagoClienteId)->first();
    }   

    public function render()
    {
        return view('livewire.medio-pago.comprobante');
    }
}
