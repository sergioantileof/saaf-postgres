<?php

namespace App\Livewire\Subnomina;

use App\Models\AgendaProceso;
use App\Models\Cobro;
use App\Models\ColumnaNomina;
use App\Models\Configuracion;
use App\Models\Subnomina;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\Locked;
use App\Livewire\Concerns\VerificaPermisos;

class SubnominaListado extends Component
{
    use VerificaPermisos;

    public $cobro_id;
    public $empresa_id;
    public $subnominas;
    public $nomina;
    public $periodoActual;

    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $id;
    public $estado_id;

    public $accionEliminacion;

    public $apellidoPaterno = false;
    public $apellidoMaterno = false;
    public $nombres = false;
    public $sexo = false;
    public $fechaNacimiento = false;
    public $nacionalidad = false;

    public $camposSeleccionados = [];
    public $arrayCampos = [];
    public $campos;

    public array $procesoId = [16, 47];
    public array $configuraciones = [];

    public string|null $tratamientoArchivo;
    public int|null $idDiscoAlmacenamiento;
    public int|null $idDiscoAlmacenamientoServer;
    public string|null $rutaAlmacenamientoServer;
    public string|null $rutaAlmacenamiento;
    public string|null $atributoNombreArchivo;

    public string|null $senderEmail;
    public string|null $senderName;
    public string|null $replyToEmail;
    public string|null $replyToName;
    public int|null $idTemplateEnvio;
    public array|string|null $tagsEmail;
    public string|null $asuntoEmail;

    protected $rules = [
            'estado_id' => 'required'
    ];

    protected $rules2 = [
            'accionEliminacion' => 'required'
    ];    

    protected $listeners = [
        'actualizaTable' => 'mount'
    ];

    public function mount()
    {
        $this->subnominas = Subnomina::where("subnominas.cobro_id", $this->cobro_id)->orderBy("subnominas.periodo", "desc")->get();
        $this->nomina = Cobro::find($this->cobro_id);
        $this->periodoActual = date("Y-m", time());
        $this->configuraciones = Configuracion::getConfiguraciones((int)$this->cobro_id, $this->procesoId);

        $this->tratamientoArchivo = (isset($this->configuraciones['tratamientoArchivo']['valor'])) ? $this->configuraciones['tratamientoArchivo']['valor'] : NULL;
        $this->idDiscoAlmacenamiento = (isset($this->configuraciones['idDiscoAlmacenamiento']['valor'])) ? $this->configuraciones['idDiscoAlmacenamiento']['valor'] : NULL;
        $this->idDiscoAlmacenamientoServer = (isset($this->configuraciones['idDiscoAlmacenamientoServer']['valor'])) ? $this->configuraciones['idDiscoAlmacenamientoServer']['valor'] : NULL;
        $this->rutaAlmacenamiento = (isset($this->configuraciones['rutaAlmacenamiento']['valor'])) ? $this->configuraciones['rutaAlmacenamiento']['valor'] : NULL;
        $this->atributoNombreArchivo = (isset($this->configuraciones['atributoNombreArchivo']['valor'])) ? $this->configuraciones['atributoNombreArchivo']['valor'] : NULL;
        $this->rutaAlmacenamientoServer = (isset($this->configuraciones['rutaAlmacenamientoServer']['valor'])) ? $this->configuraciones['rutaAlmacenamientoServer']['valor'] : NULL;
        
        $this->senderEmail = (isset($this->configuraciones['senderEmail']['valor'])) ? $this->configuraciones['senderEmail']['valor'] : NULL;
        $this->senderName = (isset($this->configuraciones['senderName']['valor'])) ? $this->configuraciones['senderName']['valor'] : NULL;
        $this->replyToEmail = (isset($this->configuraciones['replyToEmail']['valor'])) ? $this->configuraciones['replyToEmail']['valor'] : NULL;
        $this->replyToName = (isset($this->configuraciones['replyToName']['valor'])) ? $this->configuraciones['replyToName']['valor'] : NULL;
        $this->idTemplateEnvio = (isset($this->configuraciones['idTemplateEnvio']['valor'])) ? $this->configuraciones['idTemplateEnvio']['valor'] : NULL;
        $this->tagsEmail = (isset($this->configuraciones['tagsEmail']['valor'])) ? $this->configuraciones['tagsEmail']['valor'] : NULL;
        $this->asuntoEmail = (isset($this->configuraciones['asuntoEmail']['valor'])) ? $this->configuraciones['asuntoEmail']['valor'] : NULL;

    }

    public function formEditar($ide)
    {
        $this->exigirPermiso('nominas.subnominas.editar'); // SEGURIDAD: permiso verificado en el servidor
        $this->resetValidation();
        $Select = Subnomina::find($ide);
        $this->id = $Select->id;
        $this->estado_id = $Select->estado_id;
        $this->dispatch('modal', id:'formActualizarModal', estado:'show');
    }

    public function actualizar()
    {
        $this->validate($this->rules);
        Subnomina::where("id", "=", $this->id)
        ->update([
            'estado_id' => $this->estado_id,
        ]);
        $this->reset(['id', 'estado_id']);
        $this->dispatch('actualizaTable');
        $this->dispatch('modal', id:'formActualizarModal', estado:'hide');
        $this->dispatch('alerta', titulo: 'La Subnómina se actualizó correctamente', icono:'success');
    }

    public function formEliminar($ide)
    {
        $this->exigirPermiso('nominas.subnominas.eliminar'); // SEGURIDAD: permiso verificado en el servidor
        $this->resetValidation();
        $Select = Subnomina::find($ide);
        $this->id = $Select->id;
        $this->cobro_id = $Select->cobro_id;
        $this->estado_id = $Select->estado_id;
        $this->dispatch('modal', id:'formEliminarModal', estado:'show');
    } 

    public function agendarEliminacion()
    {
        $this->validate($this->rules2);

        $fecha_entrega = date("Y-m-d");
        $archivo = NULL;
        $proceso = 'subnomina-eliminar';
        $fechaEjecucion = NULL;
        $horaEjecucion = NULL;
        $forzarImportacion = NULL;
        $archivoDefault = NULL;
        
        $user = Auth::user();
        $Proceso = $proceso;
        $UserId = $user->id;
        $EmpresaId = $user->empresa_id;
        $CobroId = $this->cobro_id;
        $SubnominaId = NULL;
        $Fecha = (empty($fechaEjecucion)) ? date("Y-m-d") : $fechaEjecucion;
        $Archivo = (empty($archivo)) ? $archivoDefault : $archivo;
        $Periodo = $fecha_entrega;
        $FechaEntrega = $fecha_entrega;
        $Matriz = NULL;
        $Accion = 'ejecutar';
        $UserAsignaId = $UserId;
        $Parametro1 = $this->accionEliminacion;
        $Parametro2 = $this->id;
        $Parametro3 = NULL;
        $Observacion = NULL;
        $Hora = $horaEjecucion;
        $Estado = 4;
        
        list($aaaa, $mm, $dd) = explode("-", $Periodo);
        $aa = substr($aaaa, 2, 2);
        $ArchivoFinal = NULL;//str_replace(["[AA]", "[AAAA]", "[MM]", "[DD]"], [$aa, $aaaa, $mm, $dd], $Archivo);

        $proceso = AgendaProceso::where("agenda_procesos.proceso", "=", $proceso)
                                            ->where("agenda_procesos.parametro2", "=", $Parametro2)
                                            ->where("agenda_procesos.parametro1", "=", $Parametro1)
                                            ->whereIn("agenda_procesos.estado_id", [1, 4, 16])//1=activo;4=pendiente;16=iniciado
                                            ->first();

        if(empty($proceso))
        {
        
            $agenda = AgendaProceso::createAgenda($Proceso, $UserId, $EmpresaId, $CobroId, $SubnominaId, $Fecha, $ArchivoFinal, $Periodo, $FechaEntrega, $UserAsignaId, $Parametro1, $Parametro2, $Parametro3, $Observacion, $Matriz, $Accion, $Hora, $Estado);
            $this->reset(['id', 'accionEliminacion']);
            $this->dispatch('actualizaTable');
            $this->dispatch('modal', id:'formEliminarModal', estado:'hide');
            $this->dispatch('alerta', titulo: 'Fue agendado el proceso de eliminación de Subnómina, id de agenda: ' . $agenda->id, icono:'success');

        }else
        {

            $this->dispatch('alerta', titulo: 'No fue agendado el proceso, ya existe un proceso para la subnómina y la acción seleccionada.', icono:'error');

        }
    }

    public function formPoblarDatos($ide)
    {
        $this->exigirPermiso('nominas.subnominas.proceso.api.personas'); // SEGURIDAD: permiso verificado en el servidor
        $this->reset(['arrayCampos']);
        $this->resetValidation();

        $Select = Subnomina::find($ide);
        $this->id = $Select->id;
        $this->cobro_id = $Select->cobro_id;
        $this->campos = ColumnaNomina::with(['columna'])->where("cobro_id", "=", $this->cobro_id)->where("tipo", "=", "entrada")->where("actualizar", "=", "1")->get();

        foreach($this->campos as $campo)
        {
            $campoId = $campo->columna->id;
            $titulo = $campo->titulo;
            $nombre = $campo->columna->nombre;
            $actualizar_campo = $campo->actualizar_campo;
            $this->arrayCampos[$campoId]['titulo'] = $titulo;
            $this->arrayCampos[$campoId]['nombre'] = $nombre;
            $this->arrayCampos[$campoId]['actualizar_campo'] = $actualizar_campo;
        }

        $this->dispatch('modal', id:'formPoblarDatosModal', estado:'show');
    } 

    public function agendarPoblarDatos()
    {

        $matrizCampos = [];

        foreach($this->camposSeleccionados as $campoSeleccionado)
        {

            $campoId = $campoSeleccionado;
            $titulo = $this->arrayCampos[$campoSeleccionado]['titulo'];
            $nombre = $this->arrayCampos[$campoSeleccionado]['nombre'];
            $actualizar_campo = $this->arrayCampos[$campoSeleccionado]['actualizar_campo'];

            $matrizCampos[] = ['id' =>$campoId, 'titulo' =>$titulo, 'nombre' =>$nombre, 'actualizar_campo' => $actualizar_campo];
        }

        if(count($this->camposSeleccionados) == 0)
        {

            $this->dispatch('alerta', titulo: 'Debes elegir a lo menos un campo para actualizar', icono:'error');

        }else
        {

            $fecha_entrega = date("Y-m-d");
            $archivo = NULL;
            $proceso = 'subnomina-api-actualizar';
            $fechaEjecucion = NULL;
            $horaEjecucion = NULL;
            $forzarImportacion = NULL;
            $archivoDefault = NULL;
            
            $user = Auth::user();
            $Proceso = $proceso;
            $UserId = $user->id;
            $EmpresaId = $user->empresa_id;
            $CobroId = $this->cobro_id;
            $SubnominaId = $this->id;
            $Fecha = (empty($fechaEjecucion)) ? date("Y-m-d") : $fechaEjecucion;
            $Archivo = (empty($archivo)) ? $archivoDefault : $archivo;
            $Periodo = $fecha_entrega;
            $FechaEntrega = $fecha_entrega;
            $Matriz = $matrizCampos;
            $Accion = 'ejecutar';
            $UserAsignaId = $UserId;
            $Parametro1 = $this->accionEliminacion;
            $Parametro2 = NULL;
            $Parametro3 = NULL;
            $Observacion = NULL;
            $Hora = $horaEjecucion;
            $Estado = 1;
            
            list($aaaa, $mm, $dd) = explode("-", $Periodo);
            $aa = substr($aaaa, 2, 2);
            $ArchivoFinal = NULL;//str_replace(["[AA]", "[AAAA]", "[MM]", "[DD]"], [$aa, $aaaa, $mm, $dd], $Archivo);

            $agenda = AgendaProceso::createAgenda($Proceso, $UserId, $EmpresaId, $CobroId, $SubnominaId, $Fecha, $ArchivoFinal, $Periodo, $FechaEntrega, $UserAsignaId, $Parametro1, $Parametro2, $Parametro3, $Observacion, $Matriz, $Accion, $Hora, $Estado);
            $this->reset(['id', 'camposSeleccionados', 'arrayCampos', 'campos']);
            $this->dispatch('actualizaTable');
            $this->dispatch('modal', id:'formPoblarDatosModal', estado:'hide');
            $this->dispatch('alerta', titulo: 'Fue agendado el proceso de actualización para la Subnómina, id de agenda: ' . $agenda->id, icono:'success');
        }
    }    

    public function render()
    {
        return view('livewire.subnomina.subnomina-listado');
    }
}