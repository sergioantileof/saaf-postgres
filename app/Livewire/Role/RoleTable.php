<?php

namespace App\Livewire\Role;

use Spatie\Permission\Models\Role;
use Livewire\Attributes\Url;
use Livewire\Component;

class RoleTable extends Component 
{
    public int $registrosPaginas = 10;

    #[Url(as: 'n', except: '')]
    public ?string $nombre = '';

    protected $listeners = [
        'actualizaUserTable' => 'mount'
    ];

    public function mount()
    {
    }

    public function render()
    {
        $roles = Role::when(!empty($this->nombre), fn ($query) => 
                    $query->where("name", "LIKE", "%{$this->nombre}%")
                )
                ->orderBy("id", "ASC")
                ->get();

        return view('livewire.role.role-table', compact('roles'));
    }

}
