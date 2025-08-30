<?php

namespace App\Livewire\Cliente;

use Livewire\Component;

class InformacionPersonal extends Component
{
    public $user;

    public $name, $lastname, $email, $profile_photo_path;

    public function mount()
    {
        $this->name = $this->user->name;
        $this->lastname = $this->user->lastname;
        $this->email = $this->user->email;
        $this->profile_photo_path = $this->user->profile_photo_path;
    }

    public function render()
    {
        return view('livewire.cliente.informacion-personal');
    }
}
