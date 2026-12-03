<?php

namespace App\Livewire\Subnomina;

use App\Models\AgendaProceso;
use App\Models\CobrosParametro;
use App\Models\Proceso;
use App\Models\ProcesoSeleccionado;
use App\Models\Subnomina;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\Attributes\Locked;
use App\Livewire\Concerns\VerificaPermisos;

class SubnominaProcesos extends Component
{
    use VerificaPermisos;


    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $idSubnomina;
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $idNomina;
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $idProceso;
    public $tituloProceso;
    public $tituloSubnomina;

    public $periodos;
    public $nominas;
    public $users;
    public $estados;

    protected $listeners = [
        'actualizaTable' => 'mount'
    ];    

    public function formPoblarDatos($idProceso)
    {
        $this->exigirPermiso('nominas.subnominas.reejecutar.procesos'); // SEGURIDAD: permiso verificado en el servidor
        $this->resetValidation();

        $this->idProceso = $idProceso;

        $Proceso = Proceso::find($idProceso);
        $this->tituloProceso = $Proceso->titulo;

        $Subnomina = Subnomina::find($this->idSubnomina);
        $this->tituloSubnomina = $Subnomina->archivo;

        $this->dispatch('modal', id:'formReagendarProcesosModal', estado:'show');
    } 

    public function agendarPoblarDatos()
    {

        $fecha_entrega = date("Y-m-d");
        $archivo = "Proceso: " . $this->tituloProceso;
        $proceso = 'reejecutar-procesos';
        $fechaEjecucion = NULL;
        $horaEjecucion = NULL;
        $forzarImportacion = NULL;
        $archivoDefault = NULL;
        
        $user = Auth::user();
        $Proceso = $proceso;
        $UserId = $user->id;
        $EmpresaId = $user->empresa_id;
        $CobroId = $this->idNomina;
        $SubnominaId = $this->idSubnomina;
        $Fecha = (empty($fechaEjecucion)) ? date("Y-m-d") : $fechaEjecucion;
        $Archivo = (empty($archivo)) ? $archivoDefault : $archivo;
        $Periodo = $fecha_entrega;
        $FechaEntrega = $fecha_entrega;
        $Matriz = NULL;
        $Accion = 'ejecutar';
        $UserAsignaId = $UserId;
        $Parametro1 = $this->idProceso;
        $Parametro2 = $this->tituloProceso;
        $Parametro3 = NULL;
        $Observacion = NULL;
        $Hora = $horaEjecucion;
        $Estado = 1;
        
        list($aaaa, $mm, $dd) = explode("-", $Periodo);
        $aa = substr($aaaa, 2, 2);
        $ArchivoFinal = NULL;//str_replace(["[AA]", "[AAAA]", "[MM]", "[DD]"], [$aa, $aaaa, $mm, $dd], $Archivo);

        $agenda = AgendaProceso::createAgenda($Proceso, $UserId, $EmpresaId, $CobroId, $SubnominaId, $Fecha, $ArchivoFinal, $Periodo, $FechaEntrega, $UserAsignaId, $Parametro1, $Parametro2, $Parametro3, $Observacion, $Matriz, $Accion, $Hora, $Estado);
        $this->reset(['idProceso', 'tituloProceso']);
        $this->dispatch('actualizaTable');
        $this->dispatch('modal', id:'formReagendarProcesosModal', estado:'hide');
        $this->dispatch('alerta', titulo: 'Fue agendado el proceso '.ucfirst($this->tituloProceso).', id de agenda: ' . $agenda->id, icono:'success');

    }    

    public function render()
    {
        $this->nominas = Subnomina::with(['nomina'])->select("cobro_id")->groupBy("cobro_id")->orderBy("cobro_id", "asc")->get();
        $this->periodos = Subnomina::select("periodo")->groupBy("periodo")->orderBy("periodo", "desc")->get();
        $this->estados = Subnomina::with(['estado'])->select("estado_id")->groupBy("estado_id")->orderBy("estado_id", "asc")->get();
        $this->users = Subnomina::with(['user'])->select("user_id")->groupBy("user_id")->orderBy("user_id", "asc")->get();

        $niveles1 = CobrosParametro::select("agrupador_alto")->groupBy("agrupador_alto")->orderBy("agrupador_alto", "asc")->get();
        $niveles2 = CobrosParametro::select("agrupador_medio")->groupBy("agrupador_medio")->orderBy("agrupador_medio", "asc")->get();
        $niveles3 = CobrosParametro::select("agrupador_bajo")->groupBy("agrupador_bajo")->orderBy("agrupador_bajo", "asc")->get();                

        $procesos =  ProcesoSeleccionado::leftJoin("procesos", "procesos.id", "=", "proceso_seleccionados.proceso_id")
                                        ->select(
                                            "proceso_seleccionados.id",
                                            "proceso_seleccionados.modulo",
                                            "proceso_seleccionados.titulo",
                                            "proceso_seleccionados.estado_id",
                                            "proceso_seleccionados.proceso_id",
                                            "procesos.reejecucion",
                                        )
                                        ->where("cobro_id", "=", $this->idNomina)
                                        ->where("estado_id", "=", 1)
                                        ->where("procesos.reejecucion", "=", "1")
                                        ->get();
        $subnomina = Subnomina::where("id", "=", $this->idSubnomina)->get();

        return view('livewire.subnomina.subnomina-procesos', compact('procesos', 'subnomina', 'niveles1', 'niveles2', 'niveles3'));
    }
}