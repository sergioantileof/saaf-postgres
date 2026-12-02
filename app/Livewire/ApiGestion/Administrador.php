<?php

namespace App\Livewire\ApiGestion;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Livewire\Component;
use Livewire\Attributes\Locked;

class Administrador extends Component
{

    public $datos;
    public $urlApp;

    public $name;
    public $grant_type;
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $client_id;
    public $client_secret;
    public $username;
    public $password;
    
    protected $listeners = [
        'actualizaTable' => 'mount'
    ];

    protected $rules = 
    [
        'grant_type' => ['required'],
        'client_id' => ['required'],
        'client_secret' => ['required']
    ];

    public function mount()
    {
        $this->datos = DB::table("oauth_clients")->get();
        $this->urlApp = config('app.url');
    }

    public function formCrearToken($id)
    {
        $client = DB::table("oauth_clients")->find($id);
        $this->client_id = $client->id;
        $this->client_secret = $client->secret;
        $this->dispatch('abrirModal');
    }

    public function crearToken()
    {
        
        $this->validate($this->rules);

        $response = Http::post($this->urlApp.'oauth/token',
        [
            'grant_type' => $this->grant_type,
            'client_id' => $this->client_id,
            'client_secret' => $this->client_secret,
            //'username' => 'sergioantileo@k-leu.cl',
            //'password' => '12345678',
            'name' => $this->name,
            'scope' => ''
        ]);

        $resultado = $response->json();

        $token_type = $resultado['token_type'];
        $expires_in = $resultado['expires_in'];
        $access_token = $resultado['access_token'];
        
        // Antes: dd($response->json()), que mostraba la respuesta completa de la API.
        $this->dispatch('alerta', titulo: 'Token generado ('.$token_type.', expira en '.$expires_in.' s): '.$access_token, icono: 'success');
    }

    public function render()
    {
        return view('livewire.api-gestion.administrador');
    }
}
