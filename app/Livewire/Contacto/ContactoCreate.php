<?php

namespace App\Livewire\Contacto;

use App\Models\Cliente;
use Livewire\Component;
use App\Models\Contacto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Locked;

class ContactoCreate extends Component
{
    public $open = false;

    public $vista;
    public $valor;
    public $tipo;
    public $cliente_ide;
    public $codigo;
    public $nombre;
    public $destino;
    public $comuna;
    public $ciudad;
    public $observacion;
    public $cobro_id;
    public $empresa_id;
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $idDeuda;
    public $clientes;
    public $user;

    protected $rules = [
        'nombre' => 'required',
        'codigo' => 'required',
        'valor' => 'required',
        'tipo' => 'required',
        'cliente_ide' => 'required',
        'comuna' => 'required_if:tipo,dirección',
        'ciudad' => 'required_if:tipo,dirección',
        ];

    public function mount()
    {
        $request = Request();
        $this->idDeuda = $request->input('idde');
        $this->user = Auth::user();

        if(!empty($this->vista) && ($this->vista == 'informacion-contactabilidad'))
        {
            $clientesIds = [];
            $userClientes = $this->user->clientes;
            foreach($userClientes as $userCliente)
            {
                array_push($clientesIds, $userCliente->cliente_id);
            }
            $this->clientes = Cliente::with(['estado'])->whereIn("clientes.id", $clientesIds)->orderBy("clientes.id", "asc")->get();
        }
    }

    public function render()
    {
        return view('livewire.contacto.contacto-create')
                                ->with('cliente_ide', $this->cliente_ide)
                                ->with('cobro_id', $this->cobro_id)
                                ->with('empresa_id', $this->empresa_id)
                                ->with('idDeuda', $this->idDeuda);
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);    
    }

    public function createContacto()
    {

        $this->validate($this->rules);

        if(empty($this->cobro_id) || empty($this->empresa_id))
        {
            $clienteSeleccionado = Cliente::find($this->cliente_ide);
            $this->cobro_id = $clienteSeleccionado->cobro_id;
            $this->empresa_id = $clienteSeleccionado->empresa_id;

        }

        Contacto::create([
            'codigo' => $this->codigo,
            'nombre' => $this->nombre,
            'valor' => $this->valor,
            'destino' => 'para',
            'tipo' => $this->tipo,
            'comuna' => $this->comuna,
            'ciudad' => $this->ciudad,
            'observacion' => $this->observacion,
            'cliente_id' => $this->cliente_ide,
            'cobro_id' => $this->cobro_id,
            'empresa_id' => $this->empresa_id
        ]);

        $this->reset(['open', 'valor', 'codigo', 'nombre', 'destino', 'tipo', 'observacion']);

        if(!empty($this->vista) && ($this->vista == 'informacion-contactabilidad')){
            $this->reset(['cliente_ide']);
        }

        $this->dispatch('actualizaClienteContactabilidadTable');
        $this->dispatch('cerrar-modal');
        $this->dispatch('alert', ['titulo' => 'El contacto se agregó correctamente', 'icono' => 'success']);

    }
}
