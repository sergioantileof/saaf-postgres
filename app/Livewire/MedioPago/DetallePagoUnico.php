<?php

namespace App\Livewire\MedioPago;

use App\Models\Deuda;
use Livewire\Component;

class DetallePagoUnico extends Component
{
    public object $deuda;
    public int $deudaId;
    public int $estadoId = 4;

    public function mount()
    {
        $this->deuda = Deuda::with(['user', 'estadoTitulo', 'medioPago', 'cliente', 'nomina'])->where("id", "=", $this->deudaId)->first();
    }

    public function actualizarComponente()
    {
        return $this->mount();
    }

    public function render()
    {
        return view('livewire.medio-pago.detalle-pago-unico');
    }
}
