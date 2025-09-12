<?php

namespace App\Livewire\ApiGestion;

use Livewire\Component;
use Illuminate\Support\Facades\Http;

class CreateCliente extends Component
{
    public $name;
    public $redirect;
    public $tokenCsrf;

    protected $rules = [
            'name' => 'required',
            'redirect' => 'required',
        ];

    public function createCliente()
    {
        $this->validate($this->rules);
        $this->dispatch('createClient', name: $this->name, redirect: $this->redirect);
        $this->dispatch('actualizaUserTable');
        $this->dispatch('cerrar-modal');
    }

    public function render()
    {
        return view('livewire.api-gestion.create-cliente');
    }
}
