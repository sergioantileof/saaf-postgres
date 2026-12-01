<?php

namespace App\Livewire\Monitor;

use App\Models\AgendaProceso;
use App\Models\AgendaProcesoDetalle;
use App\Models\Cobro;
use App\Models\EstadoModulo;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Url;
use Livewire\Component;

class MonitorTable extends Component
{
    #[Url(as: 'p', except: '')]
    public string  $proceso = '';

    #[Url(as: 'n', except: NULL)]
    public ?int $nomina = NULL;

    #[Url(as: 'f', except: '')]
    public string $fecha = '';    

    #[Url(as: 'e', except: NULL)]
    public ?int $estado_id = NULL;    
    
    public object $procesos;
    public object $nominas;
    public object $agendas;
    public object $detalles;
    public object $estados;

    public object $user;

    public ?int $existenEnProceso = 0;

    public function mount()
    {
        $this->user = Auth::user();
        $this->nominas = Cobro::all();
        $this->procesos = AgendaProceso::select("agenda_procesos.proceso")->groupBy("agenda_procesos.proceso")->get();
        $this->fecha = (empty($this->fecha)) ? date('Y-m-d') : $this->fecha;
    }

    public function updatedProceso(string $value)
    {
        $this->proceso = $value;
        $this->mount();
    }

    public function updatedNomina(string $value)
    {
        $this->nomina = $value;
        $this->mount();
    }

    public function updatedFecha(string $value)
    {
        $this->fecha = $value;
        $this->mount();
    }    

    public function updatedEstadoId(?string $value)
    {
        $this->estado_id = (!empty($value)) ? $value : NULL;
        $this->mount();
    }   

    public function actualizar()
    {   
        $this->render();
        $this->mount();
    }

    public function borrarFiltros()
    {
        $this->reset('proceso', 'nomina', 'fecha');
    }

    public function verDetalle(int $ide)
    {
        $this->detalles = AgendaProcesoDetalle::where('agenda_id', '=', $ide)->orderBy('id', 'desc')->get();
        $this->dispatch('abrir-modal');
    }

    public function cambioEstadoProceso(int $ide, int $estado, string $observacion)
    {
        $usuario = ucwords($this->user->name) . ' ' . ucwords($this->user->lastname);
        $mensaje = ucwords($observacion) . ' ' . $usuario;
        $categoriaAgenda = 'autorización';
        
        AgendaProceso::updateAgenda($ide, $estado, $mensaje, 'autorización', $categoriaAgenda);
        $this->dispatch('alerta', titulo: $mensaje, icono:'success');
        $this->mount();
    }

    public function render()
    {
        $this->existenEnProceso = AgendaProceso::whereIn("agenda_procesos.estado_id", [1,16])
                                    ->whereBetween("agenda_procesos.fecha", [date("Y-m-d") . ' 00:00:00', date("Y-m-d") . ' 23:59:59'])
                                    ->count();

        $this->agendas = AgendaProceso::with(['agenda_detalles'])->when(!empty($this->proceso), fn ($query) => 
                                    $query->where("agenda_procesos.proceso", "=", $this->proceso)
                                )
                                ->when(!empty($this->nomina), fn ($query) => 
                                    $query->where("agenda_procesos.cobro_id", "=", $this->nomina)
                                )
                                // ->when(!empty($this->fecha), fn ($query) => 
                                //     $query->whereBetween("agenda_procesos.created_at", [$this->fecha . ' 00:00:00', $this->fecha . ' 23:59:59'])
                                // )
                                ->when(!empty($this->fecha), fn ($query) => 
                                    $query->whereBetween("agenda_procesos.fecha", [$this->fecha, $this->fecha])
                                )
                                ->when(!empty($this->estado_id), fn ($query) => 
                                    $query->where("agenda_procesos.estado_id", "=", $this->estado_id)
                                )
                                ->orderBy("agenda_procesos.id", "DESC")
                                ->limit(50)
                                ->get();

        $this->estados = EstadoModulo::getEstadosModulos('agenda_procesos');
                                        
        return view('livewire.monitor.monitor-table');
    }
}
