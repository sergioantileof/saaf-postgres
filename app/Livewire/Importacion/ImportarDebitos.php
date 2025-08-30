<?php

namespace App\Livewire\Importacion;

use App\Models\AgendaProceso;
use App\Models\Cobro;
use App\Models\ProcesoSeleccionado;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class ImportarDebitos extends Component
{
    public $procesoDebito;
    public $nominas;
    public $cobroId;
    public $importar;
    public $importar_formato;
    public $disco_archivo;
    public $disco_ruta;
    public $categoria;

    public $fecha_entrega;
    public $periodo;
    public $archivo;
    public $accion = 'ejecutar';

    public $agendas;

    public function mount()
    {
        $this->nominas = Cobro::all();
        $this->agendas = AgendaProceso::select(
                                    "agenda_procesos.*",
                                    DB::Raw("(
                                        SELECT 
                                            COUNT(deudas.id) 
                                        FROM deudas 
                                        WHERE deudas.cobro_id = agenda_procesos.cobro_id 
                                        AND deudas.periodo = agenda_procesos.periodo
                                        ) as total_detalle"
                                    ),
                                    DB::Raw("(
                                        SELECT 
                                            COUNT(debitos.id) 
                                        FROM debitos
                                        WHERE debitos.cobro_id = agenda_procesos.cobro_id 
                                        AND debitos.periodo = agenda_procesos.periodo
                                        ) as total_debito"
                                    )
                                    )
                                    ->orderBy("agenda_procesos.id", "DESC")->limit(15)->get();
    }

    public function updatedCobroId($value)
    {

        $nomina = Cobro::find($value);
        $proceso = ProcesoSeleccionado::where("proceso_id", "=", 4)->where("cobro_id", "=", $value)->first();
        $this->procesoDebito = $proceso->estado_id;
        $this->importar = $nomina->importar;
        $this->importar_formato = $nomina->importar_formato;
        $this->disco_archivo = $nomina->disco_archivo;
        $this->disco_ruta = $nomina->disco_ruta;
        $this->categoria = $nomina->categoria;

    }

    public function agendarCargaDebito()
    {
        $agendaEstado = 7;
        $nomina = Cobro::find($this->cobroId);
        $UserId = Auth::user()->id;
        $Archivo = $this->archivo; 
        $CobroId = $this->cobroId;
        $Periodo = $this->periodo;
        $Accion = $this->accion;
        $FechaEntrega = $this->fecha_entrega;
        
        $agenda = AgendaProceso::where("agenda_procesos.estado_id", "=", 1)->where("agenda_procesos.cobro_id", "=", $this->cobroId)->first();
        if( !empty($agenda) ) {
        $agendaEstado = $agenda->estado_id;
        }

        if( empty($CobroId) )
        {
            $this->dispatch('alerta', titulo: 'Debes seleccionar una nómina');

        }elseif( empty($Periodo) ){
            $this->dispatch('alerta', titulo: 'Debes especificar el período');
        }elseif( isset($FechaEntrega) && empty($FechaEntrega) ){
            $this->dispatch('alerta', titulo: 'Debes especificar la fecha de recepción');

        }elseif( !empty($agendaEstado) && $agendaEstado == 1 ){
            $this->dispatch('alerta', titulo: 'Existe un proceso agendado para esta nómina');

        }elseif( !empty($agendaEstado) && $agendaEstado == 16 ){
            $this->dispatch('alerta', titulo: 'Existe un proceso en ejecución para esta nómina');
        }else{


            $Proceso = "importar-debito";
            $SubnominaId = NULL;
            $EmpresaId = $nomina->empresa_id;
            $Fecha = date("Y-m-d");

            $agenda = AgendaProceso::createAgenda($Proceso, $UserId, $EmpresaId, $CobroId, $SubnominaId, $Fecha, $Archivo, $Periodo, $FechaEntrega, NULL, NULL, NULL, NULL, NULL, NULL, $Accion);

            if( !empty($agenda) )
            {
                $this->reset(['importar', 'cobroId', 'periodo', 'archivo', 'accion', 'importar_formato', 'disco_archivo', 'disco_ruta', 'categoria']);
                $this->dispatch('alerta', titulo: 'El proceso de carga de ha agendado con éxito, ID: '.$agenda->id);
                $this->mount();
            }else{
                $this->dispatch('alerta', titulo: 'El proceso de carga no se puedo agendar, inténtalo más tarde.');
            }

        }

    }

    public function render()
    {
        return view('livewire.importacion.importar-debitos');
    }
}
