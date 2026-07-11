<?php

namespace App\Livewire\Cliente;

use App\Models\Cliente;
use Livewire\Attributes\Url;
use Livewire\WithPagination;
use Livewire\Component;

class ClienteTable extends Component
{

    use WithPagination;

    public int $empresa_id;
    public int $registrosPaginas = 10;

    #[Url(as: 'r', except: NULL)]
    public ?int $rut = NULL;    
    #[Url(as: 'n', except: '')]
    public ?string $nombres = '';
    #[Url(as: 'ap', except: '')]
    public ?string $apellido_paterno = '';
    #[Url(as: 'am', except: '')]
    public ?string $apellido_materno = '';

    protected $listeners = [
        'actualizaClienteTable' => 'mount'
    ];

    public function filtrar()
    {
        $this->render();
    }

    public function borrarFiltro()
    {
        $this->reset(['rut', 'nombres', 'apellido_paterno', 'apellido_materno']);
        $this->render();
    }

    public function render()
    {
        $clientes = Cliente::where("empresa_id", "=", $this->empresa_id)
                ->when(!empty($this->rut), fn ($query) => 
                    $query->where("rut", "=", $this->rut)
                )
                ->when(!empty($this->nombres), fn ($query) => 
                    $query->where("nombres", "LIKE", "%{$this->nombres}%")
                )
                ->when(!empty($this->apellido_paterno), fn ($query) => 
                    $query->where("apellidos", "LIKE", "%{$this->apellido_paterno}%")
                )
                ->when(!empty($this->apellido_materno), fn ($query) => 
                    $query->where("apellido_materno", "LIKE", "%{$this->apellido_materno}%")
                )
                ->when(empty($this->rut) && empty($this->nombres) && empty($this->apellido_paterno) && empty($this->apellido_materno), fn ($query) => 
                    $query->where("id", "=", 0)
                )
                ->orderBy("id", "DESC")
                ->paginate($this->registrosPaginas);

        return view('livewire.cliente.cliente-table', compact('clientes'));
    }    

}
