<?php

namespace App\Livewire\Cliente;

use App\Models\ClienteMedioPago;
use App\Models\Deuda;
use App\Models\Suscripcion;
use Livewire\Component;
use Livewire\Attributes\Locked;

class InformacionMediosPagos extends Component
{
    public $user;
    public $clienteMediosPagos, $mediosPago, $suscipcion;
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $idMedioPago;
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $idSuscipcion;
    public $identificador, $dia_cobro, $secuencia, $comentario, $estadoId;

    protected $listeners = [
        'actualizaClienteMedioPagoTable' => 'mount'
    ];

    protected $rules = [
        'identificador' => 'required|min:5|max:255',
        'dia_cobro' => 'required',
        'secuencia' => 'required',
        'estadoId' => 'required'
    ];

    protected $rules2 = [
        'estadoId' => 'required'
    ];

    protected $messages = [
        'identificador.required' => 'Identificador es requerido',
        'identificador.min' => 'Identificador debe contener un mínimo de 5 catacteres',
        'identificador.max' => 'Identificador debe contener un máximo de 255 catacteres',
        'dia_cobro.required' => 'Día de Cobro es requerido',
        'secuencia.required' => 'Secuencia es requerida',
        'estadoId.required' => 'Estado es requerido'
    ];

    public function mount()
    {
        $clientesIds = [];
        $userClientes = $this->user->clientes;
        foreach($userClientes as $userCliente)
        {
            array_push($clientesIds, $userCliente->cliente_id);
        }
        
        $this->clienteMediosPagos = ClienteMedioPago::with(['estado', 'medio_pago', 'cliente', 'suscripcion'])->whereIn("cliente_id", $clientesIds)->orderBy("cliente_id", "asc")->get();

    }

    public function formModificarMedioPago($idMedioPago)
    {
        $this->idMedioPago = $idMedioPago;
        $this->mediosPago = ClienteMedioPago::find($idMedioPago);

         $this->identificador = $this->mediosPago->identificador;
        $this->dia_cobro = $this->mediosPago->dia_cobro;
        $this->secuencia = $this->mediosPago->secuencia;
        $this->comentario = $this->mediosPago->comentario;
        $this->estadoId = $this->mediosPago->estado_id;
        $this->dispatch('abrir-modal');

    }

    public function modificarMedioPago()
    {

        $this->validate($this->rules, $this->messages);

        ClienteMedioPago::where("id", "=", $this->idMedioPago)
            ->update([
                'identificador' => $this->identificador,
                'dia_cobro' => $this->dia_cobro,
                'secuencia' => $this->secuencia,
                'comentario' => $this->comentario,
                'estado_id' => $this->estadoId,
                'updated_at' => NOW()
            ]);

        $this->reset(['identificador', 'dia_cobro', 'secuencia', 'comentario', 'estadoId']);
        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta1', ['titulo' => 'El medio de pago se modificó correctamente', 'icono' => 'success']);
        $this->mount();

    }

    public function formModificarSuscripcion($idMedioPago, $idSuscip, $estadoId)
    {
 
        $this->idMedioPago = $idMedioPago;
        $this->idSuscipcion = $idSuscip;
        $this->mediosPago = ClienteMedioPago::with('suscripcion')->find($idMedioPago);
        $this->estadoId = $estadoId;
        $this->dispatch('abrir-modal-sus');

    }

    public function modificarSuscripcion()
    {

        $this->validate($this->rules2, $this->messages);

        Suscripcion::where("id", "=", $this->idSuscipcion)
            ->update([
                'estado_id' => $this->estadoId,
                'updated_at' => NOW()
            ]);

        $this->reset(['estadoId']);
        $this->dispatch('cerrar-modal-sus');
        $this->dispatch('alerta1', titulo:'La suscripción fue actualizada correctamente.', icono:'success');
        $this->mount();

    }

    public function render()
    {
        return view('livewire.cliente.informacion-medios-pagos');
    }
}
