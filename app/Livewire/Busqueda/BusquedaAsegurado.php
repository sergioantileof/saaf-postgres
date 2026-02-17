<?php

namespace App\Livewire\Busqueda;

use App\Models\Cobro;
use App\Models\ColumnaNomina;
use App\Models\Deuda;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class BusquedaAsegurado extends Component
{
    use WithPagination;


    public $nominas;

    #[Url(as: 'r', except: '')]
    public $rut = '';
    #[Url(as: 'p', except: '')]
    public $poliza = '';
    #[Url(as: 'n', except: '')]
    public $nombres = '';
    #[Url(as: 'c', except: '')]
    public $cobro_id = '';

    public $registrosPaginas = 30;

    public function mount()
    {
        $this->nominas = Cobro::all();    
    }
    public function filtrar()
    {

        if(empty($this->cobro_id) )
        {
            $this->dispatch('alerta', titulo: 'Debes seleccionar la nómina donde deseas buscar.');

        }elseif(empty($this->rut) && empty($this->poliza) && empty($this->nombres))
        {
            $this->dispatch('alerta', titulo: 'Debes ingresar un rut, póliza/contrato o el nombre de la persona.');
        }else{
            $this->resetPage();
            $this->render();
        }

    }

    public function columnasCampos(): array
    {
        $matrizCampos = [];
        if(!empty($this->cobro_id) )
        {
            $columnaNominas = ColumnaNomina::getColunaNominaBusqueda($this->cobro_id);
            foreach ($columnaNominas as $columnaNomina)
            {
                array_push($matrizCampos, $columnaNomina->nombre);
            }
            array_push($matrizCampos, "id");
        }
        return $matrizCampos;
    }

    public function columnasTitulos(): array
    {
        $matrizTitulos = [];        
        if(!empty($this->cobro_id) )
        {
            $columnaNominas = ColumnaNomina::getColunaNominaBusqueda($this->cobro_id);
            foreach ($columnaNominas as $columnaNomina)
            {
                array_push($matrizTitulos, $columnaNomina->titulo);
            }
            array_push($matrizTitulos, "id");
        }
        return $matrizTitulos;
    }


    public function render()
    {

        $campos = $this->columnasCampos();
        $titulos = $this->columnasTitulos();

        $campos = (empty($campos)) ? ['id'] : $campos;

        $asegurados = Deuda::select($campos)->when(!empty($this->rut), fn ($query) => 
                    $query->where("deudas.rut_2", "=", $this->rut)->orWhere("deudas.rut", "=", $this->rut)
                )
                ->when(!empty($this->poliza), fn ($query) => 
                    $query->where("deudas.poliza", "=", $this->poliza)
                )
                ->when(!empty($this->nombres), fn ($query) => 
                    $query->where("deudas.nombres", "like", "%".$this->nombres."%")
                )
                ->when(empty($this->rut) && empty($this->poliza) && empty($this->nombres), fn ($query) => 
                    $query->where("deudas.estado_id", "=", 99)
                )
                ->paginate($this->registrosPaginas);



        return view('livewire.busqueda.busqueda-asegurado')->with('asegurados', $asegurados)->with('campos', $campos)->with('titulos', $titulos);
    }
}
