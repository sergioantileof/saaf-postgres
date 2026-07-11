<?php

namespace App\Livewire\Role;

use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Livewire\Attributes\Url;
use Livewire\WithPagination;
use Livewire\Component;

class PermisoTable extends Component
{
    use WithPagination;

    public int $registrosPaginas = 30;
    public int|null $rol_id;
    public object $roles;
    public array $selectedIds = [];

    #[Url(as: 'n', except: '')]
    public ?string $nombre = '';

    #[Url(as: 'd', except: '')]
    public ?string $descripcion = '';

    #[Url(as: 'm', except: '')]
    public ?string $modulo = '';    

    protected $listeners = [
        'actualizaTable' => 'mount'
    ];

    public function mount()
    {
        $this->roles = Role::all();
    }

    public function asignarRol()
    {
        $contar = 0;
        $permisos_ids = $this->selectedIds;

        if(empty($this->rol_id))
        {
            $this->dispatch('alerta', titulo:'Debes seleccionar un Rol', icono:'error');
            return false;
        }

        if(count($permisos_ids) === 0)
        {
            $this->dispatch('alerta', titulo:'Debes seleccionar a lo menos 1 permiso para asociar al Rol', icono:'error');
            return false;
        }

        $role = Role::find($this->rol_id);

        foreach($permisos_ids as $permiso_id)
        {
            $permiso = Permission::find($permiso_id);
            $existe = $role->hasPermissionTo($permiso->name);
            if(!$existe)
            {
                $role->givePermissionTo($permiso->name);
                $contar++;
            }
        }

        if($contar > 0)
        {
            $this->dispatch('alerta', titulo:'La asignación de '.$contar.' registro(s) se realizó con éxito', icono:'success');
        }else{
            $this->dispatch('alerta', titulo:'No se realizó ninguna asignación', icono:'error');
        }
        $this->reset(['selectedIds']);

    }

    public function render()
    {
        $permisos = Permission::when(!empty($this->nombre), fn ($query) => 
                    $query->where("name", "LIKE", "%{$this->nombres}%")
                )
                ->when(!empty($this->descripcion), fn ($query) => 
                    $query->where("descripcion", "LIKE", "%{$this->descripcion}%")
                )
                ->when(!empty($this->modulo), fn ($query) => 
                    $query->where("modulo", "LIKE", "%{$this->modulo}%")
                )
                ->orderBy("id", "ASC")
                ->paginate($this->registrosPaginas);

        return view('livewire.role.permisos-table', compact('permisos'));
    }

}
