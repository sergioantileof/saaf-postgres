<?php

namespace App\Livewire\Mandatos;

use App\Exports\UniversoMandatosExportar;
use App\Models\UniversoMandato;
use Livewire\Attributes\Url;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class UniversoResumen extends Component
{
    
    #[Url(as: 'e', except: NULL)]
    public string|null $estado = NULL;

    #[Url(as: 'ep', except: NULL)]    
    public string|null $estadoProceso = NULL;
    
    #[Url(as: 'fai', except: NULL)]
    public string|null $fechaActivacionInicio = NULL;

    #[Url(as: 'faf', except: NULL)]
    public string|null $fechaActivacionFin = NULL;   
    
    #[Url(as: 'fui', except: NULL)]
    public string|null $fechaActualizacionInicio = NULL;

    #[Url(as: 'fuf', except: NULL)]
    public string|null $fechaActualizacionFin = NULL;   
    
    protected $rules = [
        //'identificador' => 'required',
        //'estado' => 'required',
        'fechaActualizacionInicio' => 'required',
        'fechaActivacionInicio' => 'required_if:fechaActualizacionInicio,null',
    ];    

    public function filtrarMandato()
    {
        $this->validate($this->rules);

        $this->fechaActivacionFin = (empty($this->fechaActivacionFin)) ? $this->fechaActivacionInicio : $this->fechaActivacionFin; 

        $this->render();
        
    }

    public function resetearFiltro()
    {

        $this->reset(['identificador']);

        $this->render();

    }

    public function exportarFiltro()
    {
        $this->validate($this->rules);

        $universos = $this->getQuery();

        return Excel::download(new UniversoMandatosExportar($universos), 'Detalle_Mandatos_'.date("YmdHis").'.xlsx');

    }

    public function getQuery()
    {
        $query = UniversoMandato::when(!empty($this->estado), fn ($query) => 
                $query->where("universo_mandatos.estado", "=", $this->estado)
            )
            ->when(!empty($this->fechaActivacionInicio), fn ($query) => 
                $query->whereBetween("universo_mandatos.fecha_activacion", [$this->fechaActivacionInicio." 00:00:00", $this->fechaActivacionFin." 23:59:59"])
            )
            ->when(!empty($this->fechaActualizacionInicio), fn ($query) => 
                $query->whereBetween("universo_mandatos.updated_at", [$this->fechaActualizacionInicio." 00:00:00", $this->fechaActualizacionFin." 23:59:59"])
            )            
            ->when(!empty($this->estadoProceso), fn ($query) => 
                $query->where("universo_mandatos.estado_proceso", "=", $this->estadoProceso)
            )
            ->when(empty($this->estado) && empty($this->fechaActivacionInicio) && empty($this->estadoProceso) && empty($this->fechaActualizacionInicio), fn ($query) => 
                $query->where("universo_mandatos.id", "=", "0")
            )
            ->orderBy("universo_mandatos.fecha_activacion", "desc")
            ->get();

        return $query;
    }

    public function render()
    {
        $universos = $this->getQuery();

        $totalRegistros = $universos->count();

        return view('livewire.mandatos.universo-resumen', compact('universos', 'totalRegistros'));
    }
}
