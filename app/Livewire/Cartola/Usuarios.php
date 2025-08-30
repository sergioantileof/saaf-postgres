<?php

namespace App\Livewire\Cartola;

use Livewire\Component;

class Usuarios extends Component
{
    public $user_id;

    public function render()
    {
        return view('livewire.cartola.usuarios');
    }
}
