<?php

namespace App\Livewire\Subnomina;

use App\Models\AgendaProceso;
use App\Models\Cobro;
use App\Models\Subnomina;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class SubnominaListado extends Component
{
    public $cobro_id;
    public $empresa_id;
    public $subnominas;
    public $nomina;
    public $periodoActual;

    public $id;
    public $estado_id;

    public $accionEliminacion;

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
        $this->periodoActual = date("Y-m-01", time());
    }

    public function formEditar($ide)
    {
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
        $EmpresaId = 1;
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

    public function render()
    {
        return view('livewire.subnomina.subnomina-listado');
    }
}