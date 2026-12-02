<?php

namespace App\Livewire\Cliente;

use App\Models\Contacto;
use Livewire\Component;
use Livewire\Attributes\Locked;

class InformacionContactabilidad extends Component
{
    public $user;
    public $contactos, $contacto;
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $idContacto;

    public $valor, $tipo, $codigo, $nombre, $destino, $comuna, $ciudad, $observacion, $estadoId;

    protected $listeners = [
        'actualizaClienteContactabilidadTable' => 'mount'
    ];

    protected $rules = [
        'nombre' => 'required',
        'codigo' => 'required',
        'valor' => 'required',
        'tipo' => 'required',
        'estadoId' => 'required',
        'observacion' => 'required_if:estadoId,2',
        ];

    public function mount()
    {
        $clientesIds = [];
        $userClientes = $this->user->clientes;
        foreach($userClientes as $userCliente)
        {
            array_push($clientesIds, $userCliente->cliente_id);
        }
        $this->contactos = Contacto::with(['estado'])->whereIn("contactos.cliente_id", $clientesIds)->orderBy("contactos.cliente_id", "asc")->get();
    }

    public function formModificarContacto($idContacto)
    {
        $this->idContacto = $idContacto;
        $this->contacto = Contacto::find($idContacto);

        $this->valor = $this->contacto->valor;
        $this->tipo = $this->contacto->tipo;
        $this->codigo = $this->contacto->codigo;
        $this->nombre = $this->contacto->nombre;
        $this->destino = $this->contacto->destino;
        $this->comuna = $this->contacto->comuna;
        $this->ciudad = $this->contacto->ciudad;
        $this->observacion = $this->contacto->observacion;
        $this->estadoId = $this->contacto->estado_id;
        
        $this->dispatch('abrir-modal');

    }

    public function modificarContacto()
    {

        $this->validate($this->rules);

        Contacto::where("id", "=", $this->idContacto)
            ->update([
                'codigo' => $this->codigo,
                'nombre' => $this->nombre,
                'valor' => $this->valor,
                'destino' => 'para',
                'tipo' => $this->tipo,
                'comuna' => $this->comuna,
                'ciudad' => $this->ciudad,
                'observacion' => $this->observacion,
                'estado_id' => $this->estadoId,
                'updated_at' => NOW()
            ]);

        $this->reset(['valor', 'codigo', 'nombre', 'destino', 'tipo', 'observacion', 'comuna', 'ciudad']);
        $this->dispatch('cerrar-modal');
        $this->dispatch('alert', ['titulo' => 'El contacto se modificó correctamente', 'icono' => 'success']);
        $this->mount();

    }

    public function render()
    {
        return view('livewire.cliente.informacion-contactabilidad');
    }
}
