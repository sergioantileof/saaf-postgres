<?php

namespace App\Livewire\Busqueda;

use App\Models\Debito;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class BusquedaDebito extends Component
{
    use WithPagination;

    #[Url(as: 'r', except: NULL)]
    public ?int $rut = NULL;
    #[Url(as: 'p', except: '')]
    public ?string $poliza = '';
    #[Url(as: 'n', except: '')]
    public ?string $nombres = '';
    #[Url(as: 'f', except: NULL)]
    public ?int $folio_documento = NULL;

    public int $registrosPaginas = 30;

    public function filtrar()
    {
        if(empty($this->rut) && empty($this->poliza) && empty($this->nombres))
        {
            $this->dispatch('alerta', titulo: 'Debes ingresar un rut, contrato o el nombre de la persona/empresa.');
        }else{
            $this->resetPage();
            $this->render();
        }
    }

    public function borrarFiltro()
    {
        $this->reset(['rut', 'poliza', 'nombres', 'folio_documento']);
        $this->render();
    }

    public function render()
    {
        $debitos = Debito::with(['estadoTable', 'nomina', 'subnomina'])
                ->when(!empty($this->rut), fn ($query) => 
                    $query->where("debitos.rut", "=", $this->rut)
                )
                ->when(!empty($this->poliza), fn ($query) => 
                    $query->where("debitos.contrato", "=", $this->poliza)
                )
                ->when(!empty($this->nombres), fn ($query) => 
                    $query->where("debitos.razon_social", "LIKE", "%".$this->nombres."%")
                )
                ->when(!empty($this->folio_documento), fn ($query) => 
                    $query->where("debitos.folio_documento", "=", $this->folio_documento)
                )
                ->when(empty($this->rut) && empty($this->poliza) && empty($this->nombres) && empty($this->folio_documento), fn ($query) => 
                    $query->where("debitos.estado_id", "=", 0)
                )
                ->paginate($this->registrosPaginas);
                
        return view('livewire.busqueda.busqueda-debito', compact('debitos'));
    }
}
