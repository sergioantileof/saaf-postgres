<?php

namespace App\Livewire\Subnomina;

use App\Models\Documento;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Url;
use Livewire\WithPagination;
use Livewire\Component;

class SubnominaArchivoTable extends Component
{

    use WithPagination;

    public int $empresa_id;
    public int $user_id;

    public int $registrosPaginas = 40;

    #[Url(as: 'p1', except: '')]
    public ?string $parametro1 = '';
    #[Url(as: 'p2', except: '')]
    public ?string $parametro3 = '';
    #[Url(as: 'p3', except: '')]
    public ?string $parametro2 = '';        

    protected $listeners = [
        'actualizaContactoTable' => 'mount'
    ];

    public function mount()
    {
        $this->user_id = Auth::user()->id;
    }

    public function filtrar()
    {
        $this->render();
    }

    public function borrarFiltro()
    {
        $this->reset(['parametro1', 'parametro2', 'parametro3']);
        $this->render();
    }

    public function render()
    {
        $documentos = Documento::where("empresa_id", "=", $this->empresa_id)
                ->when(!empty($this->parametro1), fn ($query) => 
                    $query->where("parametro1", "LIKE", "%{$this->parametro1}%")
                )
                ->when(!empty($this->parametro2), fn ($query) => 
                    $query->where("parametro2", "LIKE", "%{$this->parametro2}%")
                )
                ->when(!empty($this->parametro3), fn ($query) => 
                    $query->where("parametro3", "LIKE", "%{$this->parametro3}%")
                )
                ->orderBy("id", "DESC")
                ->paginate($this->registrosPaginas);

        return view('livewire.subnomina.subnomina-documento-table', compact('documentos'));
    }

}
