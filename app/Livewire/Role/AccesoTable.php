<?php

namespace App\Livewire\Role;

use App\Models\RoleHasPermission;
use Livewire\Component;

class AccesoTable extends Component
{
    public $rol_id;
    public $datos;
    public $disabled;
    public $registrosPaginas = 15;

    public function mount()
    {

        $this->datos = RoleHasPermission::leftJoin("permissions", "permissions.id", "=", "role_has_permissions.permission_id")
                                            ->where("role_has_permissions.role_id", "=", $this->rol_id)
                                            ->get();
    }

    public function render()
    {
        return view('livewire.role.acceso-table');
    }    
}
