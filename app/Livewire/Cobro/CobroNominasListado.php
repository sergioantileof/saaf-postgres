<?php

namespace App\Livewire\Cobro;

use App\Models\Cliente;
use App\Models\Contacto;
use App\Models\Deuda;
use App\Models\UserAcceso;
use App\Models\UserCodigo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class CobroNominasListado extends Component
{
    public $ruts = [];
    public $codigos = [];
    public $user;
    public $userCodigos;

    //variables para el contacto
    public $contactos;
    public $clientes;
    public $codigosDeuda;

    //varianles para crear nuevo contacto
    public $codigo;
    public $nombre;
    public $valor;
    public $destino = 'para';
    public $tipo;
    public $cliente_id;
    public $cobro_id;
    public $empresa_id;

    protected $rules = 
    [
        'nombre' => 'required',
        'valor' => 'required',
        'tipo' => 'required',
        'cliente_id' => 'required'
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);    
    }

    public function createContacto()
    {

        $this->validate($this->rules);

        $cliente = Cliente::find($this->cliente_id);

        Contacto::create([
            'codigo' => $this->codigo,
            'nombre' => $this->nombre,
            'valor' => $this->valor,
            'destino' => $this->destino,
            'tipo' => $this->tipo,
            'cliente_id' => $this->cliente_id,
            'cobro_id' => $cliente->cobro_id,
            'empresa_id' => $cliente->empresa_id
        ]);

        $this->dispatch('modal', id:'formNuevoContactoModal', estado:'show');
        $this->reset(['codigo', 'nombre', 'valor', 'destino', 'tipo', 'cliente_id']);
        $this->dispatch('alerta', titulo:'El contacto se agregó correctamente');
        $this->cargarCodigos();
        $this->verContactos();
    }

    public function cargarCodigos()
    {
        $this->user = Auth::user();
        $this->userCodigos = UserCodigo::where("user_codigos.user_id", "=", $this->user->id)->where("user_codigos.estado_id", "=", 1)->get();
        foreach($this->userCodigos as $userCodigo)
        {
            array_push($this->ruts, $userCodigo->rut);
            array_push($this->codigos, $userCodigo->codigo);
        }
    }

    public function mount()
    {
        $this->cargarCodigos();
        $this->clientes = Cliente::whereIn("clientes.rut", $this->ruts)->get();
        $ids = Cliente::select("clientes.id")->whereIn("clientes.rut", $this->ruts)->get();
        $this->codigosDeuda = Contacto::whereIn("contactos.cliente_id", $ids)->distinct("contactos.codigo")->orderBy("contactos.codigo", "ASC")->get();
    }

    public function verContactos()
    {
        $ids = Cliente::select("clientes.id")->whereIn("clientes.rut", $this->ruts)->get();
        $this->contactos = Contacto::whereIn("contactos.cliente_id", $ids)->get();
        $this->dispatch('modal', id:'detalleModal', estado:'show');
    }

    public function formAgregarContactos()
    {
        $this->dispatch('modal', id:'detalleModal', estado:'hide');
        $this->contactos = NULL;
        $this->dispatch('modal', id:'formNuevoContactoModal', estado:'show');
    }

    public function render()
    {
        $user = Auth::user();
        $acceso = UserAcceso::where("user_id", "=", $user->id)->first();
        $codigos = UserCodigo::select("codigo")->where("user_id", "=", $user->id)->get();
        $acceso_tipo = (!isset($acceso->tipo) || empty($acceso->tipo)) ? 'rut' : $acceso->tipo;
        $nominas = [];

        if($codigos->count() > 0)
        {
            $nominas = Deuda::select(
                            "deudas.poliza", 
                            "deudas.rut",
                            "deudas.periodo",
                            "deudas.razon_social",
                            DB::Raw("ROUND(SUM(deudas.total),0) as total")
                )
                ->whereIn("deudas.$acceso_tipo", $codigos)
                ->groupBy([
                        "deudas.poliza", 
                        "deudas.rut",
                        "deudas.periodo",
                        "deudas.razon_social",
                ])
                ->orderBy("deudas.periodo", "DESC")
                ->orderBy("deudas.poliza", "ASC")
                ->limit(20)
                ->get();
        }

        return view('livewire.cobro.cobro-nominas-listado', compact('nominas'));
    }
}
