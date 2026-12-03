<?php

namespace App\Livewire\Cliente;

use App\Models\Cliente;
use App\Models\ClienteMedioPago;
use App\Models\Estado;
use App\Models\MedioPago;
use Livewire\Component;
use Livewire\Attributes\Locked;
use App\Livewire\Concerns\VerificaPermisos;

class MedioPagoTable extends Component
{
    use VerificaPermisos;

    public $cliente;
    public $cliente_id;
    public $clienteMediosPagos;
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $idMedioPago;
    public $infoEstados;
    public $mediosPagos;

    public $medio_pago_id;
    public $identificador;
    public $dia_cobro;
    public $secuencia = '1';
    public $comentario;
    public $user_id;
    public $estado_id;

    public $empresa_id;

    protected $listeners = [
        'actualizaClienteMedioPagoTable' => 'mount'
    ];

    protected $rules = [
        'medio_pago_id' => 'required',
        'identificador' => 'required|min:5|max:255',
        'dia_cobro' => 'required',
        'secuencia' => 'required'
    ];

    public function mount()
    {
        $this->cliente = Cliente::find($this->cliente_id);
        $this->clienteMediosPagos = ClienteMedioPago::where("cliente_id", "=", $this->cliente_id)->get();
        $this->mediosPagos = MedioPago::where("estado_id", "=", 1)->orderBy("titulo", "ASC")->get();
        $this->infoEstados = Estado::leftJoin("estado_modulos", "estado_modulos.estado_id", "estados.id")->select("estados.id", "estados.titulo")
                                ->where("estado_modulos.modulo", "general")->get();
        $this->empresa_id = $this->cliente->empresa_id;
    }

    public function formActualizaMedioPago($idMedioPago)
    {
        $this->exigirPermiso('clientes.modificar.mediospagos'); // SEGURIDAD: permiso verificado en el servidor
        $medioPago = ClienteMedioPago::find($idMedioPago);

        $this->idMedioPago = $idMedioPago;

        $this->medio_pago_id = $medioPago->medio_pago_id;
        $this->identificador = $medioPago->identificador;
        $this->dia_cobro = $medioPago->dia_cobro;
        $this->secuencia = $medioPago->secuencia;
        $this->comentario = $medioPago->comentario;

        $this->dispatch('abrirModal', id:'formActualizaMedioPagoModal', estado:'show');
    }

    public function modificaMedioPago()
    {

        $this->validate($this->rules);

        $medioPagoA = ClienteMedioPago::where("id", "<>", $this->idMedioPago)
                                        ->where("cliente_id", "=", $this->cliente_id)
                                        ->where("medio_pago_id", "=", $this->medio_pago_id)
                                        ->count();

        $medioPagoB = ClienteMedioPago::where("id", "<>", $this->idMedioPago)
                                        ->where("cliente_id", "=", $this->cliente_id)
                                        ->where("secuencia", "=", $this->secuencia)
                                        ->count();

        if($medioPagoA >= 1){

            $this->dispatch('alerta', titulo:'Ya existe el medio de pago, favor selecciona otro.');

        }elseif($medioPagoB >= 1){

            $this->dispatch('alerta', titulo:'Ya existe la secuencia, favor selecciona otra.');

        }elseif(($medioPagoA == 0) && ($medioPagoB == 0)){

            ClienteMedioPago::where("id", "=", $this->idMedioPago)
                                ->update([
                                    'medio_pago_id' => $this->medio_pago_id,
                                    'identificador' => $this->identificador,
                                    'dia_cobro' => $this->dia_cobro,
                                    'secuencia' => $this->secuencia,
                                    'comentario' => $this->comentario,
                                    //'estado_id' => $this->estado_id,
                                    'updated_at' => NOW()
                                ]);

            //$this->reset(['medio_pago_id', 'identificador', 'dia_cobro', 'secuencia', 'comentario']);
            //$this->dispatch('actualizaClienteMedioPagoTable');
            $this->dispatch('abrirModal', id:'formActualizaMedioPagoModal', estado:'hide');
            $this->dispatch('alerta', titulo:'El medio de pago del cliente se actualizó correctamente.');
            $this->mount();

        }

    }

    public function render()
    {
        return view('livewire.cliente.medio-pago-table');
    }
}
