<?php

namespace App\Livewire\Cliente;

use App\Models\Cliente;
use App\Models\ClienteMedioPago;
use App\Models\MedioPago;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class MedioPagoCreate extends Component
{

    public $open = false;

    public $cliente_id;
    public $medio_pago_id;
    public $codigo;
    public $identificador;
    public $dia_cobro;
    public $secuencia = '1';
    public $comentario;
    public $user_id;
    public $estado_id;

    public $mediosPagos, $clientes;
    public $user;

    protected $rules = [
        'medio_pago_id' => 'required',
        'codigo' => 'required|min:1|max:50',
        'identificador' => 'required|min:5|max:255',
        'dia_cobro' => 'required',
        'secuencia' => 'required'
    ];

    public function mount()
    {
        $this->user = Auth::user();
        $this->user_id = $this->user->id;
        $this->estado_id = 1;
        $this->mediosPagos = MedioPago::where("estado_id", "=", 1)->orderBy("titulo", "ASC")->get();

        if(empty($this->cliente_id))
        {
            $clientesIds = [];
            $userClientes = $this->user->clientes;
            foreach($userClientes as $userCliente)
            {
                array_push($clientesIds, $userCliente->cliente_id);
            }
            $this->clientes = Cliente::whereIn("id", $clientesIds)->get();
        }else{
            $this->clientes = [];
        }
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);    
    }

    public function createMedioPago()
    {

        $this->validate($this->rules);

        $medioPagoA = ClienteMedioPago::where("cliente_id", "=", $this->cliente_id)
                                        ->where("medio_pago_id", "=", $this->medio_pago_id)
                                        ->where("codigo", "=", $this->codigo)
                                        ->count();

        $medioPagoB = ClienteMedioPago::where("cliente_id", "=", $this->cliente_id)
                                        ->where("secuencia", "=", $this->secuencia)
                                        ->where("codigo", "=", $this->codigo)
                                        ->count();

        if($medioPagoA >= 1){

            $this->dispatch('alerta', titulo:'Ya existe el medio de pago, favor selecciona otro.');

        }elseif($medioPagoB >= 1){

            $this->dispatch('alerta', titulo:'Ya existe la secuencia, favor selecciona otra.');

        }elseif(($medioPagoA == 0) && ($medioPagoB == 0)){

            ClienteMedioPago::create([
                'cliente_id' => $this->cliente_id,
                'medio_pago_id' => $this->medio_pago_id,
                'codigo' => $this->codigo,
                'identificador' => $this->identificador,
                'dia_cobro' => $this->dia_cobro,
                'secuencia' => $this->secuencia,
                'comentario' => $this->comentario,
                'user_id' => $this->user_id,
                'estado_id' => $this->estado_id,
                'created_at' => NOW(),
                'updated_at' => NOW()
            ]);

            $this->reset(['open', 'cliente_id', 'medio_pago_id', 'codigo', 'identificador', 'dia_cobro', 'secuencia', 'comentario']);
            $this->dispatch('actualizaClienteMedioPagoTable');
            $this->dispatch('cerrar-modal');
            $this->dispatch('alerta', titulo:'El medio de pago del cliente se agregó correctamente.');

        }

    }

    public function render()
    {
        return view('livewire.cliente.medio-pago-create');
    }
}