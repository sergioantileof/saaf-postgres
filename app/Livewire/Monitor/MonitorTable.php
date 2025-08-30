<?php

namespace App\Livewire\Monitor;

use App\Models\AgendaProceso;
use App\Models\AgendaProcesoDetalle;
use App\Models\Cobro;
use App\Models\EstadoModulo;
use Livewire\Attributes\Url;
use Livewire\Component;

class MonitorTable extends Component
{
    #[Url(as: 'p', except: '')]
    public $proceso = '';

    #[Url(as: 'n', except: '')]
    public $nomina = '';

    #[Url(as: 'f', except: '')]
    public $fecha = '';    

    #[Url(as: 'e', except: '')]
    public $estado_id = '';    
    
    public $procesos;
    public $nominas;
    public $agendas;
    public $detalles;
    public $estados;

    public function mount()
    {
        $this->estados = EstadoModulo::getEstadosModulos('agenda_procesos');
        $this->nominas = Cobro::all();
        $this->procesos = AgendaProceso::select("agenda_procesos.proceso")->groupBy("agenda_procesos.proceso")->get();

    }

    public function updatedProceso($value)
    {
        $this->proceso = $value;
        $this->mount();
    }

    public function updatedNomina($value)
    {
        $this->nomina = $value;
        $this->mount();
    }

    public function updatedFecha($value)
    {
        $this->fecha = $value;
        $this->mount();
    }    

    public function updatedEstadoId($value)
    {
        $this->estado_id = $value;
        $this->mount();
    }   

    public function actualizar()
    {   
        $this->mount();
        $this->render();
    }

    public function borrarFiltros()
    {
        $this->reset('proceso', 'nomina', 'fecha');
        $this->mount();
    }

    public function verDetalle($ide)
    {

        $this->detalles = AgendaProcesoDetalle::where('agenda_id', '=', $ide)->get();
        $this->dispatch('abrir-modal');

    }

    public function render()
    {
        $this->agendas = AgendaProceso::with(['agenda_detalles'])->when(!empty($this->proceso), fn ($query) => 
                                    $query->where("agenda_procesos.proceso", "=", $this->proceso)
                                )
                                ->when(!empty($this->nomina), fn ($query) => 
                                    $query->where("agenda_procesos.cobro_id", "=", $this->nomina)
                                )
                                ->when(!empty($this->fecha), fn ($query) => 
                                    $query->whereBetween("agenda_procesos.created_at", [$this->fecha . ' 00:00:00', $this->fecha . ' 23:59:59'])
                                )
                                ->when(!empty($this->estado_id), fn ($query) => 
                                    $query->where("agenda_procesos.estado_id", "=", $this->estado_id)
                                )
                                ->orderBy("agenda_procesos.id", "DESC")
                                ->get();

        return view('livewire.monitor.monitor-table');
    }
}
