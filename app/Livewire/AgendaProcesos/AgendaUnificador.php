<?php

namespace App\Livewire\AgendaProcesos;

use App\Models\AgendaProceso;
use App\Models\UnificadoresArchivo;
use App\Models\UnificadoresCliente;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Livewire\Component;

class AgendaUnificador extends Component
{
    public $cobroId;
    public $unificadorClienteId;
    public $unificadorCliente;
    public $unificadoresClientes;
    public $unificadoresArchivos;
    public $archivosIds = [];

    public $fecha_entrega;
    public $proceso = "importar-archivos-unificadores";
    public $fecha_ejecucion;
    public $hora_ejecucion;
    public $url;

    public function mount()
    {
        $this->unificadoresClientes = UnificadoresCliente::all();
        $this->url = URL::current();
    }

    public function updatedUnificadorClienteId($value)
    {
        if(!empty($value))
        {
            $this->unificadorCliente = UnificadoresCliente::find($value);
            $this->cobroId = $this->unificadorCliente->cobro_id;
            $this->unificadoresArchivos = UnificadoresArchivo::with(['columnas'])->where("unificador_clientes_id", "=", $value)->get();
        }else
        {
            $this->unificadoresArchivos = NULL;
        }

    }

    public function agendaUnificadorProceso()
    {
        $reglas = [
            'unificadorClienteId' => ['required'],
            'fecha_entrega' => ['required'],
            'archivosIds' => ['required', 'array', 'min:1'],
        ];
        $mensajes = [
            'unificadorClienteId.required' => 'Debes seleccionar el cliente / proceso.',
            'fecha_entrega.required' => 'Fecha del proceso es obligatoria',
            'archivosIds.required' => 'Debes seleccionar el o los archivos.'
        ];

        $this->validate($reglas, $mensajes);

        $unificadorClienteId = $this->unificadorClienteId;
        $archivosIds = $this->archivosIds;
        $fecha_entrega = $this->fecha_entrega;
        $archivo = NULL;
        $proceso = $this->proceso;
        $fechaEjecucion = $this->fecha_ejecucion;
        $horaEjecucion = $this->hora_ejecucion;
        //$forzarImportacion = $this->forzar_importacion;

        $user = Auth::user();
        $Proceso = $proceso;
        $UserId = $user->id;
        $EmpresaId = $user->empresa_id;
        $CobroId = $this->cobroId;
        $SubnominaId = NULL;
        $Fecha = (empty($fechaEjecucion)) ? date("Y-m-d") : $fechaEjecucion;
        $Archivo = $archivo;
        $Periodo = $fecha_entrega;
        $FechaEntrega = $fecha_entrega;
        $Matriz = $archivosIds;
        $Accion = 'ejecutar';
        $UserAsignaId = $UserId;
        $Parametro1 = $unificadorClienteId;
        $Parametro2 = NULL;
        $Parametro3 = NULL;
        $Observacion = NULL;
        $Hora = $horaEjecucion;
        $ArchivoFinal = NULL;

        $agenda = AgendaProceso::createAgenda($Proceso, $UserId, $EmpresaId, $CobroId, $SubnominaId, $Fecha, $ArchivoFinal, $Periodo, $FechaEntrega, $UserAsignaId, $Parametro1, $Parametro2, $Parametro3, $Observacion, $Matriz, $Accion, $Hora);

        if(!empty($agenda))
        {
            return redirect()->route('monitor.index')->with('mensaje', 'Se agendó el proceso para importar los archivos a unificar.');
        }else
        {
            $this->dispatch('alerta', titulo: 'No se agendó el proceso para importar los archivos a unificar, inténtelo más tarde.', icono:'error');
        }

    }

    public function render()
    {
        return view('livewire.agenda-procesos.agenda-unificador');
    }
}