<?php

namespace App\Livewire\Deuda;

use App\Exports\DeudaAuditoriaExportar;
use App\Models\DeudaAuditoria;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Url;
use Livewire\WithPagination;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;
use Livewire\Attributes\Locked;

class DeudaAuditoriaTable extends Component
{

    use WithPagination;

    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public int $subnomina_id;
    public int $user_id;

    public object $categorias;
    public object $clasificaciones;

    public int $registrosPaginas = 40;

    #[Url(as: 'cat', except: '')]
    public ?string $categoria = '';
    #[Url(as: 'cla', except: '')]
    public ?string $clasificacion = '';
    #[Url(as: 'n', except: '')]
    public ?string $nombres = '';     
    #[Url(as: 'r', except: '')]
    public ?string $rut = '';            
    #[Url(as: 'p', except: '')]
    public ?string $poliza = '';
    
    public function mount()
    {
        $this->user_id = Auth::user()->id;
        $this->categorias = DeudaAuditoria::select(DB::Raw("DISTINCT categoria"))->where("subnomina_id", $this->subnomina_id)->get();
        $this->clasificaciones = DeudaAuditoria::select(DB::Raw("DISTINCT clasificacion"))->where("subnomina_id", $this->subnomina_id)->get();
    }

    public function exportarSelected()
    {
        if( empty($this->categoria) && empty($this->clasificacion) && empty($this->nombres) && empty($this->rut) && empty($this->poliza) )
        {

            $this->mount();
            $this->render();
            $this->dispatch("error", titulo:'Debes realizar algún filtro', icono:'error');

        }else{

            $deudasAuditorias = DeudaAuditoria::where("subnomina_id", "=", $this->subnomina_id)
                ->when(!empty($this->categoria), fn ($query) => 
                    $query->where("categoria", "=", $this->categoria)
                )
                ->when(!empty($this->clasificacion), fn ($query) => 
                    $query->where("clasificacion", "=", $this->clasificacion)
                )
                ->when(!empty($this->nombres), fn ($query) => 
                    $query->where("nombres", "LIKE", "%{$this->nombres}%")
                )
                ->when(!empty($this->rut), fn ($query) => 
                    $query->where("rut", "=", $this->rut)
                )
                ->when(!empty($this->poliza), fn ($query) => 
                    $query->where("poliza", "=", $this->poliza)
                )
                ->get();

            return Excel::download(new DeudaAuditoriaExportar($deudasAuditorias), 'Detalle_Comparacion_'.$this->subnomina_id.'.xlsx');
    
        }
    }    
        
    public function filtrar()
    {
        $this->mount();
        $this->render();
    }

    public function borrarFiltro()
    {
        $this->reset(['categoria', 'clasificacion', 'nombres', 'rut', 'poliza']);
        $this->mount();
        $this->render();
    }    

    public function render()
    {
        $deudasAuditorias = DeudaAuditoria::where("subnomina_id", "=", $this->subnomina_id)
                ->when(!empty($this->categoria), fn ($query) => 
                    $query->where("categoria", "=", $this->categoria)
                )
                ->when(!empty($this->clasificacion), fn ($query) => 
                    $query->where("clasificacion", "=", $this->clasificacion)
                )
                ->when(!empty($this->nombres), fn ($query) => 
                    $query->where("nombres", "LIKE", "%{$this->nombres}%")
                )
                ->when(!empty($this->rut), fn ($query) => 
                    $query->where("rut", "=", $this->rut)
                )
                ->when(!empty($this->poliza), fn ($query) => 
                    $query->where("poliza", "=", $this->poliza)
                )
                ->orderBy("id", "DESC")
                ->paginate($this->registrosPaginas);

        return view('livewire.deuda.deuda-auditoria-table', compact('deudasAuditorias'));
    }    

}
