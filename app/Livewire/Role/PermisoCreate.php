<?php

namespace App\Livewire\Role;

use Livewire\Component;
use Spatie\Permission\Models\Permission;

class PermisoCreate extends Component
{
    public $name;
    public $guard_name;
    public $descripcion;
    public $modulo;

    protected $rules = [
                        'name' => 'required',
                        'descripcion' => 'required',
                        'guard_name' => 'required',
                        'modulo' => 'required',
                        ];

    public function mount()
    {
    }

    public function render()
    {
        return view('livewire.role.permiso-create');
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);    
    }

    public function createPermiso()
    {

        $this->validate($this->rules);

        Permission::create([
            'name' => $this->name,
            'descripcion' => $this->descripcion,
            'modulo' => $this->modulo,            
            'guard_name' => $this->guard_name
        ]);

        $this->reset(['name', 'descripcion', 'modulo', 'guard_name']);
        $this->dispatch('actualizaTable');
        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'El permiso se agregó correctamente');
    }
}
