<?php

namespace App\Livewire\Bovedas;

use App\Models\Boveda;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Livewire\Component;
use Livewire\Attributes\Locked;

class BovedasCreate extends Component
{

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

    protected $rules = [
        'titulo' => 'required',
        'subtitulo' => 'required',
        'tipo' => 'required',
        'url_externa' => ['nullable', 'max:256'],
        'cliente_key' => 'required',
        'secret_key' => 'required',
        'expira_en' => 'required',
        'expira_fecha' => 'required',
        'limit' => 'required'
    ];

    public function mount()
    {
        $this->user = Auth::user();
    }

    public function create()
    {
        $this->validate($this->rules);

        Boveda::create([
            'titulo' => $this->titulo,
            'subtitulo' => trim($this->subtitulo),
            'tipo' => trim($this->tipo),
            'url_externa' => trim($this->url_externa),
            'cliente_key' => trim($this->cliente_key),
            'secret_key' => Crypt::encryptString($this->secret_key),
            'expira_en' => trim($this->expira_en),
            'expira_fecha' => $this->expira_fecha . ' 00:00:00',
            'limit' => (empty($this->limit)) ? NULL : trim($this->limit),
            'user_id' => (empty($this->user->id)) ? NULL : $this->user->id
        ]);

        $this->reset([
            'titulo',
            'subtitulo',
            'tipo',
            'url_externa',
            'cliente_key',
            'secret_key',
            'expira_en',
            'expira_fecha',
            'limit',
            'user_id'  
        ]);

        $this->dispatch('actualizaTable');
        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'La nueva Bóveda se agregó correctamente');
    }

    public function render()
    {
        return view('livewire.bovedas.bovedas-create');
    }
}
