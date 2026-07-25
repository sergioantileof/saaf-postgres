<?php

namespace App\Livewire\Bitacora;

use App\Models\BitacoraProceso;
use Livewire\Attributes\Url;
use Livewire\WithPagination;
use Livewire\Component;

class BitacoraProcesoTable extends Component
{
  
    use WithPagination;

    #[Url(as: 'c', except: '')]
    public ?string $categoria = '';

    #[Url(as: 'g', except: '')]
    public ?string $glosa = '';
    
    public int $registrosPaginas = 30;

    protected $listeners = [
        'actualizaUserTable' => 'mount'
    ];

    public function mount()
    {

    }

    public function aplicarFiltros()
    {
        $this->render();
    }

    public function borrarFiltros()
    {
        $this->reset(['categoria','glosa']);
        $this->render();
    }

    public function render()
    {

        $bitacoraProcesos = BitacoraProceso::when(!empty($this->categoria), fn ($query) => 
                            $query->where("bitacora_procesos.categoria", "LIKE", "%{$this->categoria}%")
                        )
                        ->when(($this->glosa), fn ($query) => 
                            $query->where("bitacora_procesos.glosa", "LIKE", "%{$this->glosa}%")
                        )
                        ->orderBy("id", "DESC")
                        ->paginate($this->registrosPaginas);
                        
                        
        return view('livewire.bitacora_proceso.bitacora-proceso-table', compact('bitacoraProcesos'));
    }        

}
