<?php

namespace App\Livewire\Discos;

use App\Models\Disco;
use App\Models\Proceso;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Livewire\Component;

class DiscosCreate extends Component
{

    public $procesoId;
    public $driver;
    public $ruta;
    public $key;
    public $clave;
    public $nombre;
    public $region;
    public $url;
    public $puerto;
    public $tiempo;
    public $estadoId;
    public $user;
    public $procesos;

    protected $rules = [
            'procesoId' => 'required',
            'driver' => 'required',
            'ruta' => 'required',
            'key' => 'required',
            'clave' => 'required',
            'nombre' => 'required',
            'region' => 'required',
            'url' => 'required',
            'puerto' => 'required_if:driver,sftp',
            'tiempo' => 'required_if:driver,sftp',
    ];

    public function mount()
    {
        $this->user = Auth::user();
        $this->procesos = Proceso::orderBy("modulo", "asc")->orderBy("titulo", "asc")->get();
        $this->estadoId = 1;
    }

    public function create()
    {
        $this->validate($this->rules);

        Disco::create([
            'proceso_id' => $this->procesoId,
            'driver' => trim($this->driver),
            'ruta' => trim($this->ruta),
            'key' => trim($this->key),
            'clave' => Crypt::encryptString($this->clave),
            'nombre' => trim($this->nombre),
            'region' => trim($this->region),
            'url' => trim($this->url),
            'puerto' => (empty($this->puerto)) ? NULL : trim($this->puerto),
            'tiempo' => (empty($this->tiempo)) ? NULL : trim($this->tiempo),
            'estado_id' => trim($this->estadoId),
            'created_at' => NOW(),
            'updated_at' => NOW()
        ]);

        $this->reset([
            'procesoId',
            'driver',
            'ruta',
            'key',
            'clave',
            'nombre',
            'region',
            'url',
            'puerto',
            'tiempo',
            'estadoId'    
        ]);

        $this->dispatch('actualizaTable');
        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'El nuevo Disco se agregó correctamente');
    }

    public function render()
    {
        return view('livewire.discos.discos-create');
    }
}
