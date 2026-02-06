<?php

namespace App\Livewire\MedioPago;

use App\Models\ClienteMedioPago;
use App\Models\Deuda;
use Livewire\Component;

class DetalleInscripcion extends Component
{
    public int $clienteId;
    public int $medioPagoClienteId;
    public object $medioPagoCliente;

    public function mount()
    {
        $this->medioPagoCliente = ClienteMedioPago::with(['user', 'estado', 'medio_pago', 'cliente', 'suscripcion', 'pagable'])->where("id", "=", $this->medioPagoClienteId)->first();
    }

    public function actualizarComponente()
    {
        return $this->mount();
    }

    public function render()
    {
        return view('livewire.medio-pago.detalle-inscripcion');
    }
}
