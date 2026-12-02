<?php

namespace App\Livewire\MedioPago;

use App\Models\ClienteMedioPago;
use Livewire\Component;
use Livewire\Attributes\Locked;

class DetalleInscripcion extends Component
{
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public int $clienteId;
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public int $medioPagoClienteId;
    public object $medioPagoCliente;
    public int|null $folio;
    public int|null $folioCodigo;
    public int $estadoId = 28;//Validado
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public int $estadoActualId;

    public string|null $mensaje;
    public string|null $status;


    public function mount()
    {
        $this->medioPagoCliente = ClienteMedioPago::with(['user', 'estado', 'medio_pago', 'cliente', 'suscripcion', 'pagable'])->where("id", "=", $this->medioPagoClienteId)->first();
        $this->folio = $this->medioPagoCliente->folio;
        $this->estadoActualId = $this->medioPagoCliente->estado_id;
    }

    public function actualizarComponente()
    {
        return $this->mount();
        $this->resetValidation();
    }

    public function finalizarProceso()
    {
        $this->status = '';
        $this->mensaje = '';        

        $this->validate(
        [
            'folioCodigo' => ['required', 'integer'] 
        ], 
        [
            'folioCodigo.required' => 'El código es obligatorio', 
            'folioCodigo.integer' => 'El código debe ser un número'
        ]);

        $this->resetValidation();

        if( $this->folio === $this->folioCodigo )
        {
            ClienteMedioPago::where("id", "=", $this->medioPagoClienteId)->update(['estado_id' => $this->estadoId, 'updated_at' => NOW()]);
            $this->mensaje = 'Proceso finalizado con éxito';
            $this->status = 'success';         
        }else
        {
            $this->status = 'danger';
            $this->mensaje = 'El código ingresado no es correcto';
        }
        $this->reset(['folioCodigo']);
        $this->mount();
    }

    public function render()
    {
        return view('livewire.medio-pago.detalle-inscripcion');
    }
}
