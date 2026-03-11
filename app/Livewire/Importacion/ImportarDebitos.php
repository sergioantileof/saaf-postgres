<?php

namespace App\Livewire\Importacion;

use App\Models\AgendaProceso;
use App\Models\Cobro;
use App\Models\Configuracion;
use App\Models\ProcesoSeleccionado;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ImportarDebitos extends Component
{
    public int $procesoId = 4;
    public string $grupo = "importar_debitos_plataforma";
    public $configuraciones;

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

    public $aprobacion_importacion;
    public $observacion_importacion;
    public $aprobacion = false;

    public function mount()
    {
        $this->nominas = Cobro::all();
    }

    public function updatedCobroId($value)
    {
        if(!empty($value))
        {
            $this->configuraciones = Configuracion::getConfiguraciones($this->grupo, (int)$value, $this->procesoId);
            $nomina = Cobro::with(['parametro'])->find($value);
            $proceso = ProcesoSeleccionado::where("proceso_id", "=", 4)->where("cobro_id", "=", $value)->first();
            $this->procesoDebito = $proceso->estado_id;
            $this->importar = $nomina->importar;
            $this->importar_formato = $nomina->importar_formato;
            $this->disco_archivo = $nomina->disco_archivo;
            $this->disco_ruta = $nomina->disco_ruta;
            $this->categoria = $nomina->categoria;
    
            $this->aprobacion_importacion = $nomina->parametro->aprobacion_importacion;
            $this->observacion_importacion = $nomina->parametro->observacion_importacion;

        }else{
            
            $this->configuraciones = [];
            $this->procesoDebito = NULL;
            $this->importar = NULL;
            $this->importar_formato = NULL;
            $this->disco_archivo = NULL;
            $this->disco_ruta = NULL;
            $this->categoria = NULL;
            $this->aprobacion_importacion = NULL;
            $this->observacion_importacion = NULL;
            
        }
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
        $Proceso = "importar-debito";

        $agenda = AgendaProceso::where("agenda_procesos.estado_id", "=", 1)->where("agenda_procesos.cobro_id", "=", $this->cobroId)->where("agenda_procesos.proceso", "=", $Proceso)->first();
        if( !empty($agenda) ) {
        $agendaEstado = $agenda->estado_id;
        }

        if( empty($CobroId) )
        {
            $this->dispatch('alerta', titulo: 'Debes seleccionar una nómina');

        }elseif( empty($Periodo) )
        {
            $this->dispatch('alerta', titulo: 'Debes especificar el período');
        }elseif( isset($FechaEntrega) && empty($FechaEntrega) )
        {
            $this->dispatch('alerta', titulo: 'Debes especificar la fecha de recepción');

        }elseif( !empty($agendaEstado) && $agendaEstado == 1 )
        {
            $this->dispatch('alerta', titulo: 'Existe un proceso agendado para esta nómina');

        }elseif( !empty($agendaEstado) && $agendaEstado == 16 )
        {
            $this->dispatch('alerta', titulo: 'Existe un proceso en ejecución para esta nómina');

        }elseif( ($this->aprobacion_importacion == '1') && ($this->aprobacion == false) )
        {
            $this->dispatch('alerta', titulo: 'Debes aprobar la importación del archivo');

        }else
        {
            $matrizConfiguraciones = [];

            foreach($this->configuraciones as $key => $configuracion)
            {
                $atributo = $key;
                $valor = $configuracion['valor'];
                $tipoDato = $configuracion['tipoDato'];
                $matrizConfiguraciones[$atributo] = $valor;
            }
                    

            $SubnominaId = NULL;
            $EmpresaId = $nomina->empresa_id;
            $Fecha = date("Y-m-d");
            $UserAsignaId = NULL;
            $Parametro1 = ( !isset($this->configuraciones['archivoMultiHoja']['valor'] ) ? false : $this->configuraciones['archivoMultiHoja']['valor'] );
            $Parametro2 = NULL;
            $Parametro3 = NULL;
            $Observacion = NULL;
            $Matriz = $matrizConfiguraciones;
            $Accion = 'ejecutar';
            $Hora = NULL;
            $Estado = 1;
            $Salida = NULL;

            $agenda = AgendaProceso::createAgenda($Proceso, $UserId, $EmpresaId, $CobroId, $SubnominaId, $Fecha, $Archivo, $Periodo, $FechaEntrega, $UserAsignaId, $Parametro1, $Parametro2, $Parametro3, $Observacion, $Matriz, $Accion, $Hora, $Estado, $Salida);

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