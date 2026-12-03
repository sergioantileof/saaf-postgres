<?php

namespace App\Livewire\Bovedas;

use App\Models\Boveda;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Livewire\Component;
use Livewire\Attributes\Locked;
use App\Livewire\Concerns\VerificaPermisos;

class BovedasListado extends Component
{
    use VerificaPermisos;


    public $bovedas;
    public $user;

    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $id;
    public $titulo;
    public $subtitulo;
    public $tipo;
    public $url_externa;
    public $cliente_key;
    public $secret_key;
    public $expira_en;
    public $expira_fecha;
    public $limit;
    public $user_id;

    public $secret_keyMod;

    protected $rules = [
        'titulo' => 'required',
        'subtitulo' => 'required',
        'tipo' => 'required',
        'url_externa' => ['nullable', 'max:256'],
        'cliente_key' => 'required',
        'expira_en' => 'required',
        'expira_fecha' => 'required',
        'limit' => 'required'
    ];

    protected $rules2 = [
        'secret_keyMod' => 'required',
    ];

    protected $listeners = [
        'actualizaTable' => 'mount'
    ];
    
    public function mount()
    {
        $this->user = Auth::user();
        $this->bovedas = Boveda::orderBy("titulo", "asc")->get();
    }

    public function formActualizar($ide)
    {
        $this->exigirPermiso('configuracion.lateral.bovedas.modificar'); // SEGURIDAD: permiso verificado en el servidor

        $bovedaSele = Boveda::find($ide);
        $this->id = $bovedaSele->id;
        $this->titulo = $bovedaSele->titulo;
        $this->subtitulo = $bovedaSele->subtitulo;
        $this->tipo = $bovedaSele->tipo;
        $this->url_externa = $bovedaSele->url_externa;
        $this->cliente_key = $bovedaSele->cliente_key;
        $this->expira_en = $bovedaSele->expira_en;
        $this->expira_fecha = $bovedaSele->expira_fecha;
        $this->limit = $bovedaSele->limit;
        $this->user_id = $bovedaSele->user_id;

        $this->dispatch('abrir-modal');

    }

    public function formActualizarPassword($ide)
    {
        $this->id = $ide;
        $this->dispatch('abrir-modal-pass');
    }

    public function actualizar()
    {
        $this->exigirPermiso('configuracion.lateral.bovedas.modificar'); // SEGURIDAD: permiso verificado en el servidor
        
        $this->validate($this->rules);

        Boveda::where("id", "=", $this->id)->update([
            'titulo' => $this->titulo,
            'subtitulo' => trim($this->subtitulo),
            'url_externa' => trim($this->url_externa),
            'tipo' => trim($this->tipo),
            'cliente_key' => trim($this->cliente_key),
            'expira_en' => trim($this->expira_en),
            'expira_fecha' => $this->expira_fecha,
            'limit' => (empty($this->limit)) ? NULL : trim($this->limit)
        ]);

        $this->reset([
            'titulo',
            'subtitulo',
            'tipo',
            'url_externa',
            'cliente_key',
            'expira_en',
            'expira_fecha',
            'limit'    
        ]);

        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'La Bóveda se actualizó correctamente');
        $this->dispatch('actualizaTable');

    }

    public function actualizarPassword()
    {
        $this->exigirPermiso('configuracion.lateral.bovedas.modificar.password'); // SEGURIDAD: permiso verificado en el servidor
        $this->validate($this->rules2);

        Boveda::where("id", "=", $this->id)->update(['secret_key' => Crypt::encryptString($this->secret_keyMod)]);

        $this->reset(['id', 'secret_keyMod']);
        $this->dispatch('cerrar-modal-pass');
        $this->dispatch('alerta', titulo: 'La contraseña fue modificada con éxito');
    }

    public function render()
    {
        return view('livewire.bovedas.bovedas-listado');
    }
}
