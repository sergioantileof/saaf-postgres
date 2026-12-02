<?php

namespace App\Livewire\MedioPago;

use App\Models\Deuda;
use Livewire\Component;
use Livewire\Attributes\Locked;

class DetallePagoUnico extends Component
{
    public object $deuda;
    #[Locked] // SEGURIDAD: no modificable desde el navegador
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
