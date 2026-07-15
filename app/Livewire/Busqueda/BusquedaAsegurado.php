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

    #[Url(as: 'rc', except: NULL)]
    public ?int $rut = NULL;
    #[Url(as: 'ra', except: NULL)]
    public ?int $rut_asegurado = NULL;    
    #[Url(as: 'p', except: '')]
    public ?string $poliza = '';
    #[Url(as: 'n', except: '')]
    public ?string $nombres = '';
    #[Url(as: 'c', except: NULL)]
    public ?int $cobro_id = NULL;

    public int $registrosPaginas = 30;

    public function mount()
    {
        $this->nominas = Cobro::all();    
    }

    public function filtrar()
    {

        if(empty($this->rut_asegurado) && empty($this->rut) && empty($this->poliza) && empty($this->nombres)){

            $this->dispatch('alerta', titulo: 'Debes ingresar un rut, póliza/contrato o el nombre de la persona.');
        
        }else{

            $this->resetPage();
            $this->render();
        }

    }

    public function columnasCampos(): array
    {
        $matrizCampos = ["id", "cobro_id", "subnomina_id", "rut", "poliza", "razon_social", "periodo", "rut_2", "nombres", "apellidos_1", "total"];
        
        if(!empty($this->cobro_id) )
        {
            $columnaNominas = ColumnaNomina::getColunaNominaBusqueda($this->cobro_id);
            foreach ($columnaNominas as $columnaNomina)
            {
                array_push($matrizCampos, $columnaNomina->nombre);
            }
            array_push($matrizCampos, "id");
            array_push($matrizCampos, "cobro_id");
            array_push($matrizCampos, "subnomina_id");
        }

        return $matrizCampos;
    }

    public function columnasTitulos(): array
    {
        $matrizTitulos = ["Id", "CobroId", "SubnominaId","Rut", "Póliza", "Razón Social", "Periodo", "Rut Asegurado", "Nombres", "Apellidos", "Total"];

        if(!empty($this->cobro_id) )
        {
            $columnaNominas = ColumnaNomina::getColunaNominaBusqueda($this->cobro_id);
            foreach ($columnaNominas as $columnaNomina)
            {
                array_push($matrizTitulos, $columnaNomina->titulo);
            }
            array_push($matrizTitulos, "Id");
            array_push($matrizTitulos, "CobroId");
            array_push($matrizTitulos, "SubnominaId");
        }

        return $matrizTitulos;
    }

    public function render()
    {

        $campos = $this->columnasCampos();
        $titulos = $this->columnasTitulos();

        $asegurados = Deuda::select($campos)
                ->when(!empty($this->rut_asegurado), fn ($query) => 
                    $query->where("deudas.rut_2", "=", $this->rut_asegurado)
                )
                ->when(!empty($this->rut), fn ($query) => 
                    $query->where("deudas.rut", "=", $this->rut)
                )                
                ->when(!empty($this->poliza), fn ($query) => 
                    $query->where("deudas.poliza", "=", $this->poliza)
                )
                ->when(!empty($this->nombres), fn ($query) => 
                    $query->where("deudas.nombres", "like", "%".$this->nombres."%")
                )
                ->when(!empty($this->cobro_id), fn ($query) => 
                    $query->where("deudas.cobro_id", "=", $this->cobro_id)
                )                
                ->when(empty($this->rut_asegurado) && empty($this->rut) && empty($this->poliza) && empty($this->nombres) && empty($this->cobro_id), fn ($query) => 
                    $query->where("deudas.estado_id", "=", 99)
                )
                ->paginate($this->registrosPaginas);

        return view('livewire.busqueda.busqueda-asegurado', compact('asegurados', 'campos', 'titulos'));
    }
}
