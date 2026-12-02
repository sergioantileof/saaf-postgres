<?php

namespace App\Livewire\Deuda;

use App\Exports\DeudaAuditoriaExportar;
use App\Exports\DeudaReporteExportar;
use App\Helpers\ExcelHelpers;
use App\Models\ColumnaNomina;
use App\Models\Deuda;
use App\Models\Subnomina;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Url;
use Livewire\WithPagination;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use Livewire\Attributes\Locked;

class DeudaTable extends Component
{

    use WithPagination;

    public int $cobro_id;
    public string $corredor;
    public int $nomina;
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public ?int $idSub;

    public object $subnominas;

    protected $listeners = [
        'actualizaDeudaTable' => 'mount'
    ];

    public int $registrosPaginas = 40;

    #[Url(as: 'rz', except: '')]
    public ?string $razon_social = '';
    #[Url(as: 'n', except: '')]
    public ?string $nombres = '';     
    #[Url(as: 'r1', except: '')]
    public ?string $rut = ''; 
    #[Url(as: 'r2', except: '')]
    public ?string $rut_2 = '';     
    #[Url(as: 'p', except: '')]
    public ?string $poliza = '';
    #[Url(as: 'pe', except: '')]
    public ?string $periodo = '';    
    
    public function mount()
    {
        $this->subnominas = Subnomina::where("cobro_id", "=", $this->cobro_id)->orderBy("periodo", "DESC")->get();
    }

    public function exportarSelected()
    {
        if( empty($this->razon_social) && empty($this->nombres) && empty($this->rut) && empty($this->rut_2) && empty($this->poliza) && empty($this->periodo) )
        {

            $this->mount();
            $this->render();
            $this->dispatch("error", titulo:'Debes realizar algún filtro', icono:'error');

        }else{

            $columnaNominas = ColumnaNomina::getColunaNominaGrilla($this->cobro_id);

            $matrizTitulos = [];
            $matrizColumnas = [];

            foreach($columnaNominas as $columnaNomina)
            {
                $matrizTitulos[] = $columnaNomina->titulo;
                $matrizColumnas[] = $columnaNomina->nombre;
            }

            $deudas = Deuda::where("cobro_id", "=", $this->cobro_id)
                    ->when(!empty($this->corredor), fn($query) =>
                        $query->where("deudas.intermediario", "=", $this->corredor)
                    )
                    ->when(!empty($this->idSub), fn($query) =>
                        $query->where("deudas.subnomina_id", "=", $this->idSub)
                    )
                    ->when(!empty($this->poliza), fn ($query) => 
                        $query->where("poliza", "=", $this->poliza)
                    )
                    ->when(!empty($this->rut), fn ($query) => 
                        $query->where("rut", "=", $this->rut)
                    )
                    ->when(!empty($this->razon_social), fn ($query) => 
                        $query->where("razon_social", "LIKE", "%{$this->razon_social}%")
                    )
                    ->when(!empty($this->rut_2), fn ($query) => 
                        $query->where("rut_2", "=", $this->rut_2)
                    )
                    ->when(!empty($this->nombres), fn ($query) => 
                        $query->where("nombres", "LIKE", "%{$this->nombres}%")
                    )
                    ->when(!empty($this->periodo), fn ($query) => 
                        $query->where("periodo", "=", $this->periodo)
                    )
                    ->get();

            return Excel::download(new DeudaReporteExportar($deudas, $matrizTitulos, $matrizColumnas), 'Detalle_'.date('YmdHis').'.xlsx');
    
        }
    }    

    public function filtrar()
    {
        $this->mount();
        $this->render();
    }

    public function borrarFiltro()
    {
        $this->reset(['razon_social', 'nombres', 'rut', 'rut_2', 'poliza', 'periodo']);
        $this->mount();
        $this->render();
    }    

    public function render()
    {

        $columnaNominas = ColumnaNomina::getColunaNominaGrilla($this->cobro_id);

        $matrizTitulos = [];
        $matrizColumnas = [];

        foreach($columnaNominas as $columnaNomina)
        {
            $matrizTitulos[] = $columnaNomina->titulo;
            $matrizColumnas[] = $columnaNomina->nombre;
        }

        $deudas = Deuda::where("cobro_id", "=", $this->cobro_id)
                ->when(!empty($this->corredor), fn($query) =>
                    $query->where("deudas.intermediario", "=", $this->corredor)
                )
                ->when(!empty($this->idSub), fn($query) =>
                    $query->where("deudas.subnomina_id", "=", $this->idSub)
                )
                ->when(!empty($this->poliza), fn ($query) => 
                    $query->where("poliza", "=", $this->poliza)
                )
                ->when(!empty($this->rut), fn ($query) => 
                    $query->where("rut", "=", $this->rut)
                )
                ->when(!empty($this->razon_social), fn ($query) => 
                    $query->where("razon_social", "LIKE", "%{$this->razon_social}%")
                )
                ->when(!empty($this->rut_2), fn ($query) => 
                    $query->where("rut_2", "=", $this->rut_2)
                )
                ->when(!empty($this->nombres), fn ($query) => 
                    $query->where("nombres", "LIKE", "%{$this->nombres}%")
                )
                ->when(!empty($this->periodo), fn ($query) => 
                    $query->where("periodo", "=", $this->periodo)
                )
                ->orderBy("id", "DESC")
                ->paginate($this->registrosPaginas);

        return view('livewire.deuda.deuda-table', compact('deudas', 'matrizTitulos', 'matrizColumnas'));
    }    

}
