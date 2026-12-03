<?php

namespace App\Livewire\Subnomina;

use App\Models\AgendaProceso;
use App\Models\Cobro;
use App\Models\CobrosParametro;
use App\Models\ColumnaNomina;
use App\Models\Deuda;
use App\Models\Subnomina;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\Attributes\Locked;
use App\Livewire\Concerns\VerificaPermisos;

class SubnominaListadoActivas extends Component
{
    use VerificaPermisos;

    #[Url(as: 'n', except: '')]
    public $nominaIdFiltro = '';
    #[Url(as: 'p', except: '')]
    public $periodoFiltro = '';
    #[Url(as: 'e', except: '')]
    public $estadoIdFiltro = '1';
    #[Url(as: 'u', except: '')]
    public $userIdFiltro = '';
    #[Url(as: 'n1', except: '')]
    public $nivel1Filtro = '';
    #[Url(as: 'n2', except: '')]
    public $nivel2Filtro = '';
    #[Url(as: 'n3', except: '')]
    public $nivel3Filtro = '';

    public $estado_id = 1;
    public $estado_idMod;
    public $cobro_id;
    public $empresa_id;
    //public $subnominas;
    public $nomina;
    public $periodoActual;
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $id;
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

    public $periodos;
    public $nominas;
    public $users;
    public $estados;

    public $estadosDeudas;
    public $registros;
    public object $subnominaResumen;

    protected $rules = [
            'estado_idMod' => 'required'
    ];

    protected $rules2 = [
            'accionEliminacion' => 'required'
    ];    

    protected $listeners = [
        'actualizaTable' => 'mount'
    ];    

    public function mount()
    {
        $this->periodoActual = date("Y-m-01", time());
    }

    public function formEditar($ide)
    {
        $this->exigirPermiso('nominas.subnominas.editar'); // SEGURIDAD: permiso verificado en el servidor
        $this->resetValidation();
        $Select = Subnomina::find($ide);
        $this->id = $Select->id;
        $this->estado_idMod = $Select->estado_id;
        $this->dispatch('modal', id:'formActualizarModal', estado:'show');
    }

    public function actualizar()
    {
        $this->validate($this->rules);
        Subnomina::where("id", "=", $this->id)->update(['estado_id' => $this->estado_idMod]);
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

    public function formResumen($ide)
    {
        $this->subnominaResumen = Subnomina::find($ide);
        $this->registros = Deuda::select("id")->where("subnomina_id", "=", $ide)->count();
        $this->estadosDeudas = Deuda::with(['estado'])->select("estado_id", DB::Raw("COUNT(*) as cantidad"))->where("subnomina_id", "=", $ide)->groupBy("estado_id")->orderBy("estado_id", "asc")->get();
        $this->dispatch('modal', id:'formResumenModal', estado:'show');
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
        $SubnominaId = $this->id;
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
        $this->nominas = Subnomina::with(['nomina'])->select("cobro_id")->groupBy("cobro_id")->orderBy("cobro_id", "asc")->get();
        $this->periodos = Subnomina::select("periodo")->groupBy("periodo")->orderBy("periodo", "desc")->get();
        $this->estados = Subnomina::with(['estado'])->select("estado_id")->groupBy("estado_id")->orderBy("estado_id", "asc")->get();
        $this->users = Subnomina::with(['user'])->select("user_id")->groupBy("user_id")->orderBy("user_id", "asc")->get();

        $niveles1 = CobrosParametro::select("agrupador_alto")->groupBy("agrupador_alto")->orderBy("agrupador_alto", "asc")->get();
        $niveles2 = CobrosParametro::select("agrupador_medio")->groupBy("agrupador_medio")->orderBy("agrupador_medio", "asc")->get();
        $niveles3 = CobrosParametro::select("agrupador_bajo")->groupBy("agrupador_bajo")->orderBy("agrupador_bajo", "asc")->get();                

        $subnominas = Subnomina::with(['estado'])
                            ->leftJoin("cobros_parametros", "cobros_parametros.cobro_id", "=", "subnominas.cobro_id")
                            ->select(
                                "subnominas.id",
                                "subnominas.periodo",
                                "subnominas.archivo",
                                "subnominas.cantidad",
                                "subnominas.total",
                                "subnominas.asegurados",
                                "subnominas.polizas",
                                "subnominas.empresas",
                                "subnominas.user_id",
                                "subnominas.cobro_id",
                                "subnominas.empresa_id",
                                "subnominas.estado_id",
                                "cobros_parametros.aprobacion_importacion",
                                "cobros_parametros.agrupador_alto",
                                "cobros_parametros.agrupador_medio",
                                "cobros_parametros.agrupador_bajo",
                                "cobros_parametros.limite_descarga",
                            )
                            ->when(!empty($this->nominaIdFiltro), fn($query) => 
                                $query->where("subnominas.cobro_id", "=", $this->nominaIdFiltro)
                            )
                            ->when(!empty($this->periodoFiltro), fn($query) => 
                                $query->where("subnominas.periodo", "=", $this->periodoFiltro)
                            )
                            ->when(!empty($this->estadoIdFiltro), fn($query) => 
                                $query->where("subnominas.estado_id", "=", $this->estadoIdFiltro)
                            )
                            ->when(!empty($this->userIdFiltro), fn($query) => 
                                $query->where("subnominas.user_id", "=", $this->userIdFiltro)
                            )
                            ->when(!empty($this->nivel1Filtro), fn($query) => 
                                $query->where("cobros_parametros.agrupador_alto", "=", $this->nivel1Filtro)
                            )
                            ->when(!empty($this->nivel2Filtro), fn($query) => 
                                $query->where("cobros_parametros.agrupador_medio", "=", $this->nivel2Filtro)
                            )
                            ->when(!empty($this->nivel3Filtro), fn($query) => 
                                $query->where("cobros_parametros.agrupador_bajo", "=", $this->nivel3Filtro)
                            )                                                                                    
                            ->orderBy("subnominas.id", "desc")
                            ->get();

        return view('livewire.subnomina.subnomina-listado-activas', compact('subnominas', 'niveles1', 'niveles2', 'niveles3'));
    }
}