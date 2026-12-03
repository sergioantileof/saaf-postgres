<?php

namespace App\Livewire\Cobro;

use App\Models\AgendaProceso;
use App\Models\Cobro;
use App\Models\Comunicacion;
use App\Models\ComunicacionesCiclo;
use App\Models\Subnomina;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\Attributes\Locked;
use App\Livewire\Concerns\VerificaPermisos;

class ComunicacionTable extends Component
{
    use VerificaPermisos;

    public int $cobroId;
    public object $comunicaciones;
    public object $nomina;
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public int $idComunicacion;
    public int $cobro_id;
    public string $titulo;
    public string $tipo;
    public string $periodicidad;
    public string $accion;
    public int $estado_id;
    public object $comunicacionesCiclos;
    public object $subnominas;

    //Formulario de agendar envío
    public int $comunicacionCicloId;
    public int $subnominaId;
    public int $nominaId;
    public string $fechaEnvio;
    public string $horaEnvio;

    protected array $rules = [
        'titulo' => 'required',
        'tipo' => 'required',
        'periodicidad' => 'required',
        'accion' => 'required',
        'estado_id' => 'required'
    ];

    public function mount()
    {
        $this->comunicaciones = Comunicacion::where("cobro_id", "=", $this->cobroId)->get();
        $this->nomina = Cobro::where("id", "=", $this->cobroId)->first();
    }

    #[On('actualizaCobroComunicacionTable')]
    public function refreshTable()
    {
        $this->mount();
        $this->render();
    }

    public function formActualizaMedioPago(int $idComunicacion)
    {
        $this->exigirPermiso('nominas.comunicaciones.modificar'); // SEGURIDAD: permiso verificado en el servidor

        $comunicacion = Comunicacion::find($idComunicacion);

        $this->idComunicacion = $idComunicacion;
        $this->cobro_id = $comunicacion->cobro_id;
        $this->titulo = $comunicacion->titulo;
        $this->tipo = $comunicacion->tipo;
        $this->periodicidad = $comunicacion->periodicidad;
        $this->accion = $comunicacion->accion;
        $this->estado_id = $comunicacion->estado_id;
        $this->dispatch('abrirModal', id:'modificarCobroComunicacionModal', estado:'show');

    }

    public function modificarCobroComunicacion()
    {

        $this->validate($this->rules);
        Comunicacion::where("id", "=", $this->idComunicacion)
            ->update([
                'cobro_id' => $this->cobro_id,
                'titulo' => $this->titulo,
                'tipo' => $this->tipo,
                'periodicidad' => $this->periodicidad,
                'accion' => $this->accion,
                'estado_id' => $this->estado_id,
            ]);

        $this->reset(['cobro_id', 'titulo', 'idComunicacion']);
        
        $this->dispatch('abrirModal', id:'modificarCobroComunicacionModal', estado:'hide');
        $this->dispatch('alerta', titulo:'La comunicación fue modificada correctamente.');
        $this->mount();

    }

    public function formAgendarEnvio(int $idComunicacion)
    {
        $this->exigirPermiso('nominas.comunicaciones.agendar'); // SEGURIDAD: permiso verificado en el servidor

        $this->idComunicacion = $idComunicacion;
        $comunicacion = Comunicacion::find($idComunicacion);
        $this->nominaId = $comunicacion->cobro_id;
        $this->comunicacionesCiclos = ComunicacionesCiclo::where("comunicacion_id", "=", $idComunicacion)->get();
        $this->subnominas = Subnomina::where("subnominas.cobro_id", "=", $this->nominaId)->get();
        
        $this->dispatch('abrirModal', id:'formAgendarEnvioComunicacionModal', estado:'show');

    }

    public function procesoAgendarEnvio()
    {

        $this->validate(['comunicacionCicloId' => 'required', 'subnominaId' => 'required', 'fechaEnvio' => 'required', 'horaEnvio' => 'required']);

        $fecha_entrega = date("Y-m-d");
        $archivo = NULL;
        $proceso = 'envio-comunicacion-agendada';
        $fechaEjecucion = $this->fechaEnvio;
        $horaEjecucion = $this->horaEnvio;
        $archivoDefault = NULL;
        
        $user = Auth::user();
        $Proceso = $proceso;
        $UserId = $user->id;
        $EmpresaId = $user->empresa_id;
        $CobroId = $this->nominaId;
        $SubnominaId = $this->subnominaId;
        $Fecha = (empty($fechaEjecucion)) ? date("Y-m-d") : $fechaEjecucion;
        $Archivo = NULL;
        $Periodo = $fecha_entrega;
        $FechaEntrega = $fecha_entrega;
        $Matriz = NULL;
        $Accion = 'ejecutar';
        $UserAsignaId = $UserId;
        $Parametro1 = $this->comunicacionCicloId;
        $Parametro2 = NULL;
        $Parametro3 = NULL;
        $Observacion = NULL;
        $Hora = $horaEjecucion;
        $Estado = 1;

        $proceso = AgendaProceso::where("agenda_procesos.proceso", "=", $proceso)
                                            ->where("agenda_procesos.subnomina_id", "=", $SubnominaId)
                                            ->where("agenda_procesos.parametro1", "=", $Parametro1)
                                            ->whereIn("agenda_procesos.estado_id", [1])//1=activo;4=pendiente;16=iniciado
                                            ->first();

        if(empty($proceso))
        {
        
            $agenda = AgendaProceso::createAgenda($Proceso, $UserId, $EmpresaId, $CobroId, $SubnominaId, $Fecha, $Archivo, $Periodo, $FechaEntrega, $UserAsignaId, $Parametro1, $Parametro2, $Parametro3, $Observacion, $Matriz, $Accion, $Hora, $Estado);
            $this->reset(['comunicacionCicloId', 'subnominaId', 'idComunicacion', 'fechaEnvio', 'horaEnvio']);
            $this->dispatch('abrirModal', id:'formAgendarEnvioComunicacionModal', estado:'hide');
            $this->dispatch('alerta', titulo:'El envío de la comunicación fue agendada correctamente, id de agenda: ' . $agenda->id);

        }else
        {

            $this->dispatch('alerta', titulo: 'No fue agendado el proceso, ya existe un proceso para la subnómina y el ciclo seleccionado.', icono:'error');

        }
    }

    public function render()
    {
        return view('livewire.cobro.comunicacion-table');
    }
}
