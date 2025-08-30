<?php

namespace App\Livewire\Busqueda;

use App\Models\Debito;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class BusquedaDebito extends Component
{
    use WithPagination;

    #[Url(as: 'r', except: '')]
    public $rut = '';
    #[Url(as: 'p', except: '')]
    public $poliza = '';
    #[Url(as: 'n', except: '')]
    public $nombres = '';

    public $registrosPaginas = 30;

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

    public function render()
    {
        $debitos = Debito::when(!empty($this->rut), fn ($query) => 
                    $query->where("debitos.rut", "=", $this->rut)
                )
                ->when(!empty($this->poliza), fn ($query) => 
                    $query->where("debitos.contrato", "=", $this->poliza)
                )
                ->when(!empty($this->nombres), fn ($query) => 
                    $query->where("debitos.razon_social", "like", "%".$this->nombres."%")
                )
                ->when(empty($this->rut) && empty($this->poliza) && empty($this->nombres), fn ($query) => 
                    $query->where("debitos.estado_id", "=", 99)
                )
                ->paginate($this->registrosPaginas);
                
        return view('livewire.busqueda.busqueda-debito')->with('debitos', $debitos);
    }
}
