<?php

namespace App\Livewire\User;

use App\Models\User;
use Livewire\Attributes\Url;
use Livewire\WithPagination;
use Livewire\Component;

class UserTable extends Component 
{
    use WithPagination;

    public int $registrosPaginas = 10;

    #[Url(as: 'n', except: '')]
    public ?string $nombres = '';

    #[Url(as: 'a', except: '')]
    public ?string $apellidos = '';    
    
    protected $listeners = [
        'actualizaUserTable' => 'mount'
    ];

    public function mount()
    {
    }

    public function render()
    {
        $users = User::when(!empty($this->nombres), fn ($query) => 
                    $query->where("name", "LIKE", "%{$this->nombres}%")
                )
                ->when(!empty($this->apellidos), fn ($query) => 
                    $query->where("lastname", "LIKE", "%{$this->apellidos}%")
                )
                ->orderBy("id", "ASC")
                ->paginate($this->registrosPaginas);

        return view('livewire.user.user-table', compact('users'));
    }

}
