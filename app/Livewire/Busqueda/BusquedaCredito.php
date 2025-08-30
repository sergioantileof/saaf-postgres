<?php

namespace App\Livewire\Busqueda;

use App\Models\Credito;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class BusquedaCredito extends Component
{
    use WithPagination;

    #[Url(as: 'r', except: '')]
    public $rut = '';
    #[Url(as: 'f', except: '')]
    public $fecha = '';
    #[Url(as: 'n', except: '')]
    public $nombres = '';
    #[Url(as: 'm', except: '')]
    public $monto = '';

    public $registrosPaginas = 30;

    public function filtrar()
    {
        if(empty($this->rut) && empty($this->poliza) && empty($this->monto) && empty($this->nombres))
        {
            $this->dispatch('alerta', titulo: 'Debes ingresar un rut, fecha, monto o la glosa.');
        }else{
            $this->resetPage();
            $this->render();
        }

    }

    public function render()
    {
        $creditos = Credito::when(!empty($this->rut), fn ($query) => 
                        $query->where("creditos.rut", "=", $this->rut)
                    )
                    ->when(!empty($this->fecha), fn ($query) => 
                        $query->where("creditos.fecha", "=", $this->fecha)
                    )
                    ->when(!empty($this->nombres), fn ($query) => 
                        $query->where("creditos.descripcion_movimiento", "like", "%".$this->nombres."%")
                    )
                    ->when(!empty($this->monto), fn ($query) => 
                        $query->where("creditos.monto", "=", $this->monto)
                    )
                    ->when(empty($this->rut) && empty($this->poliza) && empty($this->monto) && empty($this->nombres), fn ($query) => 
                        $query->where("creditos.estado_id", "=", 99)
                    )
                    ->paginate($this->registrosPaginas);

        return view('livewire.busqueda.busqueda-credito')->with('creditos', $creditos);
    }
}
