<?php

namespace App\Livewire\Role;

use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Livewire\Component;

class RoleCreate extends Component
{
    public $name;
    public $guard_name;

    protected $rules = [
                        'name' => 'required',
                        'guard_name' => 'required',
                        ];

    public function mount()
    {
    }

    public function render()
    {
        return view('livewire.role.role-create');
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);    
    }

    public function createRol()
    {

        $this->validate($this->rules);

        Role::create([
            'name' => $this->name,
            'guard_name' => $this->guard_name
        ]);

        $this->reset(['name', 'guard_name']);
        $this->dispatch('actualizaTable');
        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'El rol se agregó correctamente');
    }
}
