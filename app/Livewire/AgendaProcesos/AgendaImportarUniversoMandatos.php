<?php

namespace App\Livewire\AgendaProcesos;

use App\Models\AgendaProceso;
use App\Models\Banco;
use App\Models\ConfiguracionesGlobal;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\Locked;

class AgendaImportarUniversoMandatos extends Component
{

    public object $bancos;
    public $fecha_entrega;
    public string $proceso = "importar-universo-mandatos";
    public $fecha_ejecucion;
    public $hora_ejecucion;
    public array $tiposUniversos = [];
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public int $idDiscoUniversos;
    public string $rutaAlmacenamiento;

    public string $archivo;
    public string $categoria;
    public string $bancoCodigo;

    public function mount()
    {

        $this->bancos = Banco::orderBy("codigo", "asc")->get();
        $configGlobales = [];
        $configGlobales = ConfiguracionesGlobal::getConfiguraciones("universo_mandatos", "importar");
        $this->tiposUniversos = (isset($configGlobales["tiposUniversos"]["valor"]) ) ? $configGlobales["tiposUniversos"]["valor"] : NULL;
        $this->idDiscoUniversos = (isset($configGlobales["idDiscoUniversos"]["valor"]) ) ? $configGlobales["idDiscoUniversos"]["valor"] : NULL;
        $this->rutaAlmacenamiento = (isset($configGlobales["rutaAlmacenamiento"]["valor"]) ) ? $configGlobales["rutaAlmacenamiento"]["valor"] : NULL;
    }

    public function agendarProceso()
    {

        $reglas = [
            'archivo' => ['required'],
            'categoria' => ['required'],
            'bancoCodigo' => ['required'],
        ];

        $this->validate($reglas);

        $archivo = $this->archivo;
        $categoria = $this->categoria;
        $bancoCodigo = $this->bancoCodigo;

        $fecha_entrega = date("Y-m-d");
        $proceso = $this->proceso;
        $fechaEjecucion = $this->fecha_ejecucion;
        $horaEjecucion = $this->hora_ejecucion;
        //$forzarImportacion = $this->forzar_importacion;

        $user = Auth::user();
        $Proceso = $proceso;
        $UserId = $user->id;
        $EmpresaId = $user->empresa_id;
        $CobroId = 1;
        $SubnominaId = NULL;
        $Fecha = (empty($fechaEjecucion)) ? date("Y-m-d") : $fechaEjecucion;
        $Archivo = $archivo;
        $Periodo = $fecha_entrega;
        $FechaEntrega = $fecha_entrega;
        $Matriz = NULL;
        $Accion = 'ejecutar';
        $UserAsignaId = $UserId;
        $Parametro1 = $categoria;
        $Parametro2 = $bancoCodigo;
        $Parametro3 = NULL;
        $Observacion = NULL;
        $Hora = $horaEjecucion;

        $agendaExiste = AgendaProceso::where("proceso", "=", $proceso)->where("parametro1", "=", $Parametro1)->whereIn("estado_id", [1, 16])->count();

        if( $agendaExiste === 0 )
        {
           
            $agenda = AgendaProceso::createAgenda($Proceso, $UserId, $EmpresaId, $CobroId, $SubnominaId, $Fecha, $Archivo, $Periodo, $FechaEntrega, $UserAsignaId, $Parametro1, $Parametro2, $Parametro3, $Observacion, $Matriz, $Accion, $Hora);
    
            if(!empty($agenda))
            {
                return redirect()->route('monitor.index')->with('mensaje', 'Se agendó el proceso para importar el reporte TXT.');
            }else
            {
                $this->dispatch('alerta', titulo: 'No se agendó el proceso para importar el archivo, inténtelo más tarde.', icono:'error');
            }
        
        }else
        {

                $this->dispatch('alerta', titulo: 'No se agendó el proceso ya que existe uno agendado o en ejecución.', icono:'error');        

        }
    }

    public function render()
    {
        return view('livewire.agenda-procesos.agenda-importar-universo-mandatos');
    }
}