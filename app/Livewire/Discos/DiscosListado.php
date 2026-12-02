<?php

namespace App\Livewire\Discos;

use App\Models\Disco;
use App\Models\Proceso;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Livewire\Component;
use Livewire\Attributes\Locked;

class DiscosListado extends Component
{

    public $discos;

    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $id;
    public $procesoIdMod;
    public $driverMod;
    public $rutaMod;
    public $keyMod;
    public $claveMod;
    public $nombreMod;
    public $regionMod;
    public $urlMod;
    public $puertoMod;
    public $tiempoMod;
    public $estadoIdMod;
    public $user;
    public $procesos;

    protected $rules = [
        'procesoIdMod' => 'required',
        'driverMod' => 'required',
        'rutaMod' => 'required',
        'keyMod' => 'required',
        'nombreMod' => 'required',
        'regionMod' => 'required',
        'urlMod' => 'required',
        'estadoIdMod' => 'required',
        'puertoMod' => 'required_if:driverMod,sftp',
        'tiempoMod' => 'required_if:driverMod,sftp',
    ];

    protected $rules2 = [
        'claveMod' => 'required',
    ];

    protected $listeners = [
        'actualizaTable' => 'mount'
    ];
    
    public function mount()
    {
        $this->discos = Disco::all();
        $this->procesos = Proceso::orderBy("modulo", "asc")->orderBy("titulo", "asc")->get();
        $this->user = Auth::user();
    }

    public function formActualizar($ide)
    {

        $discoSele = Disco::find($ide);
        $this->id = $discoSele->id;
        $this->procesoIdMod = $discoSele->proceso_id;
        $this->driverMod = $discoSele->driver;
        $this->rutaMod = $discoSele->ruta;
        $this->keyMod = $discoSele->key;
        $this->nombreMod = $discoSele->nombre;
        $this->regionMod = $discoSele->region;
        $this->urlMod = $discoSele->url;
        $this->puertoMod = $discoSele->puerto;
        $this->tiempoMod = $discoSele->tiempo;
        $this->estadoIdMod = $discoSele->estado_id;

        $this->dispatch('abrir-modal');

    }

    public function formActualizarPassword($ide)
    {
        $this->id = $ide;
        $this->dispatch('abrir-modal-pass');
    }

    public function actualizar()
    {
        
        $this->validate($this->rules);

        Disco::where("id", "=", $this->id)->update([
            'proceso_id' => $this->procesoIdMod,
            'driver' => trim($this->driverMod),
            'ruta' => trim($this->rutaMod),
            'key' => trim($this->keyMod),
            'nombre' => trim($this->nombreMod),
            'region' => trim($this->regionMod),
            'url' => trim($this->urlMod),
            'puerto' => (empty($this->puertoMod)) ? NULL : trim($this->puertoMod),
            'tiempo' => (empty($this->tiempoMod)) ? NULL : trim($this->tiempoMod),
            'estado_id' => trim($this->estadoIdMod),
            'updated_at' => NOW()
        ]);

        $this->reset([
            'id',
            'procesoIdMod',
            'driverMod',
            'rutaMod',
            'keyMod',
            'nombreMod',
            'regionMod',
            'urlMod',
            'puertoMod',
            'tiempoMod',
            'estadoIdMod'    
        ]);

        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'El Disco se actualizó correctamente');
        $this->dispatch('actualizaTable');

    }

    public function actualizarPassword()
    {
        $this->validate($this->rules2);

        Disco::where("id", "=", $this->id)->update([
            'clave' => Crypt::encryptString($this->claveMod),
            'updated_at' => NOW()
        ]);

        $this->reset(['id', 'claveMod']);
        $this->dispatch('cerrar-modal-pass');
        $this->dispatch('alerta', titulo: 'La contraseña fue modificada con éxito');
    }

    public function render()
    {
        return view('livewire.discos.discos-listado');
    }
}
