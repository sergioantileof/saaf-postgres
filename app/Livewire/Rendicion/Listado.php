<?php

namespace App\Livewire\Rendicion;

use App\Exports\PendientesRendicionesExportar;
use App\Exports\PendientesTransaccionesExportar;
use App\Exports\RendicionesEncabezadosExportar;
use App\Models\AgendaProceso;
use App\Models\Deuda;
use App\Models\Estado;
use App\Models\Rendicion;
use App\Models\RendicionEncabezado;
use App\Models\User;
use App\Models\UserRendicion;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;
use Livewire\Attributes\Locked;
use App\Livewire\Concerns\VerificaPermisos;

class Listado extends Component
{
    use WithPagination, VerificaPermisos;

    protected $idEstadoFinal = 7;
    public $selectedIds = [];
    #[Url(as: 'fe', except: '')]
    public $fechaFiltro = '';
    #[Url(as: 'es', except: '')]
    public $estadoFiltro = '';
    #[Url(as: 'op', except: '')]
    public $operadorFiltro = '';//ig, ma, me

    public $user;
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $idEncabezadoActualizar;
    public $idEstadoActualizar;
    public $rendicionesEncabezados;
    public $rendicionEncabezadoMod;
    public $usersEncabezados;
    public $infoUsers;
    public $userId;
    public $procesoMod;
    public $categoriaMod;
    public $fechaMod;
    public $totalMod;
    public $cantidadMod;
    public $comentarioMod;
    public $mensajeRespuesta;
    public $fechaProcesoSinRendicion;
    public $fechaProcesoInformeResumen;
    public $hoy;

    public object $pendientesDeudas;
    public object $pendientesRendiciones;
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public int $encabezadoId;

    public array $estados;    

    protected $rules = [
                'procesoMod' => 'required',
                'categoriaMod' => 'required',
                'fechaMod' => 'required',
                'totalMod' => 'required',
                'cantidadMod' => 'required',
                'comentarioMod' => 'required'
            ];

    protected $messages = [
                'procesoMod.required' => 'Debes seleccionar un Proceso',
                'categoriaMod.required' => 'Debes seleccionar una Categoría',
                'fechaMod.required' => 'Debes ingresar una Fecha',
                'totalMod.required' => 'Debes ingresar el Total',
                'cantidadMod.required' => 'Debes ingresar la Cantidad',
                'comentarioMod.required' => 'Debes ingresar un motivo de la modificación'
            ];

    protected $rules2 = [
                'fechaProcesoSinRendicion' => 'required|date|date_format:Y-m-d|before_or_equal:hoy'
            ];

    protected $messages2 = [
                'fechaProcesoSinRendicion.required' => ['Debes ingresar una fecha'],
                'fechaProcesoSinRendicion.before_or_equal' => ['La fecha debe ser igual o menor a hoy']
            ];

    protected $rules3 = [
                'fechaProcesoInformeResumen' => 'required|date|date_format:Y-m-d|before_or_equal:hoy'
            ];

    protected $messages3 = [
                'fechaProcesoInformeResumen.required' => ['Debes ingresar una fecha'],
                'fechaProcesoInformeResumen.before_or_equal' => ['La fecha debe ser igual o menor a hoy']
            ];                       

    public function mount()
    {
        $this->user = Auth::user();
        $this->hoy = date("Y-m-d");
    }

    public function resetMensajeRespuesta()
    {
        return $this->mensajeRespuesta = NULL;
    }

    public function exportarExcelFinal()
    {
        $this->exigirPermiso('rendicion.detalle.exportar.excel.final'); // SEGURIDAD: permiso verificado en el servidor

        if(count($this->selectedIds) == 0){

            $this->dispatch('alerta', titulo:'Debes seleccionar una rendición.');

        }elseif(count($this->selectedIds) > 1){
    
                $this->dispatch('alerta', titulo:'Debes seleccionar sólo una rendición.');

        }elseif(count($this->selectedIds) == 1){

            return redirect()->route('rendiciones.descargar', $this->selectedIds);
        
        }

    }

    public function abrirFormFiltros()
    {
        $this->dispatch('abrirModal', id:'filtrosModal', estado:'show');
    }

    public function formCambioEstadoModal($idEncabezadoActivo)
    {
        $this->exigirPermiso('rendicion.detalle.modificar.estado'); // SEGURIDAD: permiso verificado en el servidor
        $this->idEncabezadoActualizar = $idEncabezadoActivo;
        $this->dispatch('abrirModal', id:'formCambioEstadoModal', estado:'show');
    }
    
    public function actualizarEstado()
    {
        $matrizUpdate['estado_id'] = $this->idEstadoActualizar;
        $matrizUpdate['updated_at'] = now();
        RendicionEncabezado::updateRendicionEncabezado($this->idEncabezadoActualizar, $matrizUpdate);
        $this->reset(['idEncabezadoActualizar', 'idEstadoActualizar']);
        $this->dispatch('abrirModal', id:'formCambioEstadoModal', estado:'hide');
        $this->mount();

    }

    public function formModificarEncabezado($idEncabezadoActivo)
    {
        $this->exigirPermiso('rendicion.detalle.encabezado.modificar'); // SEGURIDAD: permiso verificado en el servidor
        $this->resetMensajeRespuesta();
        $this->resetValidation();
        $this->idEncabezadoActualizar = $idEncabezadoActivo;
        $this->rendicionEncabezadoMod = RendicionEncabezado::find($idEncabezadoActivo);
        $this->procesoMod = $this->rendicionEncabezadoMod->proceso;
        $this->categoriaMod = $this->rendicionEncabezadoMod->categoria;
        $this->fechaMod = $this->rendicionEncabezadoMod->fecha;
        $this->totalMod = $this->rendicionEncabezadoMod->total;
        $this->cantidadMod = $this->rendicionEncabezadoMod->cantidad;
        $this->comentarioMod = $this->rendicionEncabezadoMod->comentario;
        $this->dispatch('abrirModal', id:'formActualizarEncabezadoModal', estado:'show');
    }

    public function actualizarEncabezado()
    {
        $this->resetValidation();
        $this->resetMensajeRespuesta();
        $val = $this->validate($this->rules, $this->messages);

        $renEncActual = RendicionEncabezado::where("proceso", "=", $this->procesoMod)
                                        ->where("categoria", "=", $this->categoriaMod)
                                        ->where("fecha", "=", $this->fechaMod)
                                        ->where("id", "=", $this->idEncabezadoActualizar)
                                        ->count();

        $renEnc = RendicionEncabezado::where("proceso", "=", $this->procesoMod)
                                        ->where("categoria", "=", $this->categoriaMod)
                                        ->where("fecha", "=", $this->fechaMod)
                                        ->whereNotIn("id", [$this->idEncabezadoActualizar])
                                        ->count();


        $matrizUpdate['proceso'] = $this->procesoMod;
        $matrizUpdate['categoria'] = $this->categoriaMod;
        $matrizUpdate['fecha'] = $this->fechaMod;
        $matrizUpdate['total'] = $this->totalMod;
        $matrizUpdate['cantidad'] = $this->cantidadMod;
        $matrizUpdate['comentario'] = $this->comentarioMod;
        $matrizUpdate['updated_at'] = now();

        if(($renEncActual == 1) && ($renEnc == 0) && !empty($val))
        {

            RendicionEncabezado::updateRendicionEncabezado($this->idEncabezadoActualizar, $matrizUpdate);
            $this->reset(['idEncabezadoActualizar', 'procesoMod', 'categoriaMod', 'fechaMod', 'totalMod', 'cantidadMod', 'comentarioMod']);
            $this->dispatch('abrirModal', id:'formActualizarEncabezadoModal', estado:'hide');
            $this->dispatch('alerta', titulo:'La modificación se realizó con éxito.');

        }elseif(($renEncActual == 0) && ($renEnc == 1) && !empty($val))
        {

            $this->mensajeRespuesta = 'Ya existe una rendición con estos parámetros, no puedes realizar la modificación.';
            $this->dispatch('abrirModal', id:'formActualizarEncabezadoModal', estado:'show');

        }

        $this->mount();
    }

    public function borrarFiltros()
    {

        $this->fechaFiltro = '';
        $this->estadoFiltro = '';
        $this->operadorFiltro = '';

        $this->dispatch('abrirModal', id:'filtrosModal', estado:'hide');

        return $this->render();

    }

    public function formReasignarUsuarios()
    {
        $this->exigirPermiso('rendicion.detalle.reasignar'); // SEGURIDAD: permiso verificado en el servidor
        if(count($this->selectedIds) == 0){

            $this->dispatch('alerta', titulo:'Debes seleccionar una rendición.');

        }elseif(count($this->selectedIds) >= 1){
            
            $usersIds = [];
            
            $this->rendicionesEncabezados = RendicionEncabezado::whereIn("id", $this->selectedIds)->get();

            $this->usersEncabezados = UserRendicion::leftJoin("users", "users.id", "=", "user_rendiciones.user_id")->whereIn("rendicion_id", $this->selectedIds)->get();
            
            foreach($this->usersEncabezados as $userEncabezado)
            {
                $usersIds[] = $userEncabezado->user_id;
            }
            $this->infoUsers = User::where("estado_id", "=", 1)->whereNotIn("id", $usersIds)->get();

            $this->dispatch('abrirModal', id:'formReasignarUsuariosModal', estado:'show');
        
        }
    }

    public function procesoReasignarUsuarios()
    {

        foreach ($this->selectedIds as $selectedId)
        {
            UserRendicion::insert([
                'user_id' => $this->userId,
                'rendicion_id' => $selectedId
            ]);

        }

        $this->dispatch('abrirModal', id:'formReasignarUsuariosModal', estado:'hide');
        $this->dispatch('alerta', titulo:'Se ha ejecutado el proceso de asignación de usuarios a rendiciones.');
        $this->reset(['selectedIds', 'userId', 'rendicionesEncabezados', 'usersEncabezados', 'infoUsers']);
        $this->mount();

    }

    public function procesoAgendarCuadratura(int $idRenEnc)
    {
        $rendicionEncabezado = RendicionEncabezado::find($idRenEnc);

        $estadoIdAgendado = 29;
        $fecha_entrega = $rendicionEncabezado->fecha;
        $archivo = NULL;
        $rendicionRecaudadorId = $rendicionEncabezado->rendicion_recaudador_id;
        $rendicionEncabezadoId = $rendicionEncabezado->id;
        $proceso = 'cuadratura-rendicion';
        $fechaEjecucion = NULL;
        $horaEjecucion = NULL;
        $forzarImportacion = NULL;
        $archivoDefault = NULL;
        
        $user = Auth::user();
        $Proceso = $proceso;
        $UserId = $user->id;
        $EmpresaId = $user->empresa_id;
        $CobroId = 1;
        $SubnominaId = NULL;
        $Fecha = (empty($fechaEjecucion)) ? date("Y-m-d") : $fechaEjecucion;
        $Archivo = (empty($archivo)) ? $archivoDefault : $archivo;
        $Periodo = $fecha_entrega;
        $FechaEntrega = $fecha_entrega;
        $Matriz = NULL;
        $Accion = 'ejecutar';
        $UserAsignaId = $UserId;
        $Parametro1 = $rendicionRecaudadorId;
        $Parametro2 = $rendicionEncabezadoId;
        $Parametro3 = NULL;
        $Observacion = NULL;
        $Hora = $horaEjecucion;
        
        list($aaaa, $mm, $dd) = explode("-", $Periodo);
        $aa = substr($aaaa, 2, 2);
        $ArchivoFinal = NULL;//str_replace(["[AA]", "[AAAA]", "[MM]", "[DD]"], [$aa, $aaaa, $mm, $dd], $Archivo);

        $agenda = AgendaProceso::createAgenda($Proceso, $UserId, $EmpresaId, $CobroId, $SubnominaId, $Fecha, $ArchivoFinal, $Periodo, $FechaEntrega, $UserAsignaId, $Parametro1, $Parametro2, $Parametro3, $Observacion, $Matriz, $Accion, $Hora);

        if(!empty($agenda))
        {
            RendicionEncabezado::where("id", "=", $idRenEnc)->update(['estado_id' => $estadoIdAgendado, 'updated_at' => NOW()]);
        }

        $this->dispatch('alerta', titulo:'Se agendó el proceso de cuadratura, agenda id ' . $agenda->id);

    }

    public function formAgendarCuadraturaSinRendicion()
    {
        $this->exigirPermiso('rendicion.agenda.cuadratura.sin.rendicion'); // SEGURIDAD: permiso verificado en el servidor
        $this->dispatch('abrirModal', id:'formAgendarCuadraturaSinRendicionModal', estado:'show');
    }

    public function procesoAgendarCuadraturaSinRendicion()
    {

        $this->resetValidation();
        $this->resetMensajeRespuesta();
        $this->validate($this->rules2, $this->messages2);

        $fecha_entrega = $this->fechaProcesoSinRendicion;
        $archivo = NULL;
        $rendicionRecaudadorId = NULL;
        $rendicionEncabezadoId = NULL;
        $proceso = 'cuadratura-sin-rendicion';
        $fechaEjecucion = NULL;
        $horaEjecucion = NULL;
        $forzarImportacion = NULL;
        $archivoDefault = NULL;
        
        $user = Auth::user();
        $Proceso = $proceso;
        $UserId = $user->id;
        $EmpresaId = $user->empresa_id;
        $CobroId = 1;
        $SubnominaId = NULL;
        $Fecha = (empty($fechaEjecucion)) ? date("Y-m-d") : $fechaEjecucion;
        $Archivo = (empty($archivo)) ? $archivoDefault : $archivo;
        $Periodo = $fecha_entrega;
        $FechaEntrega = $fecha_entrega;
        $Matriz = NULL;
        $Accion = 'ejecutar';
        $UserAsignaId = $UserId;
        $Parametro1 = $rendicionRecaudadorId;
        $Parametro2 = $rendicionEncabezadoId;
        $Parametro3 = NULL;
        $Observacion = NULL;
        $Hora = $horaEjecucion;
        
        list($aaaa, $mm, $dd) = explode("-", $Periodo);
        $aa = substr($aaaa, 2, 2);
        $ArchivoFinal = NULL;//str_replace(["[AA]", "[AAAA]", "[MM]", "[DD]"], [$aa, $aaaa, $mm, $dd], $Archivo);

        $agenda = AgendaProceso::createAgenda($Proceso, $UserId, $EmpresaId, $CobroId, $SubnominaId, $Fecha, $ArchivoFinal, $Periodo, $FechaEntrega, $UserAsignaId, $Parametro1, $Parametro2, $Parametro3, $Observacion, $Matriz, $Accion, $Hora);

        $this->dispatch('abrirModal', id:'formAgendarCuadraturaSinRendicionModal', estado:'hide');
        $this->dispatch('alerta', titulo:'Se agendó el proceso de cuadratura, agenda id ' . $agenda->id);

    }

    public function formAgendarCuadraturaInformeResumen()
    {
        $this->exigirPermiso('rendicion.agenda.cuadratura.informe.cierre'); // SEGURIDAD: permiso verificado en el servidor
        $this->dispatch('abrirModal', id:'formAgendarCuadraturaInformeResumenModal', estado:'show');
    }

    public function procesoAgendarCuadraturaInformeResumen()
    {

        $this->resetValidation();
        $this->resetMensajeRespuesta();
        $this->validate($this->rules3, $this->messages3);

        $fecha_entrega = $this->fechaProcesoInformeResumen;
        $archivo = NULL;
        $rendicionRecaudadorId = NULL;
        $rendicionEncabezadoId = NULL;
        $proceso = 'cuadratura-informe-resumen-rendicion';
        $fechaEjecucion = NULL;
        $horaEjecucion = NULL;
        $forzarImportacion = NULL;
        $archivoDefault = NULL;
        
        $user = Auth::user();
        $Proceso = $proceso;
        $UserId = $user->id;
        $EmpresaId = $user->empresa_id;
        $CobroId = 1;
        $SubnominaId = NULL;
        $Fecha = (empty($fechaEjecucion)) ? date("Y-m-d") : $fechaEjecucion;
        $Archivo = (empty($archivo)) ? $archivoDefault : $archivo;
        $Periodo = $fecha_entrega;
        $FechaEntrega = $fecha_entrega;
        $Matriz = NULL;
        $Accion = 'ejecutar';
        $UserAsignaId = $UserId;
        $Parametro1 = $rendicionRecaudadorId;
        $Parametro2 = $rendicionEncabezadoId;
        $Parametro3 = NULL;
        $Observacion = NULL;
        $Hora = $horaEjecucion;
        
        list($aaaa, $mm, $dd) = explode("-", $Periodo);
        $aa = substr($aaaa, 2, 2);
        $ArchivoFinal = NULL;//str_replace(["[AA]", "[AAAA]", "[MM]", "[DD]"], [$aa, $aaaa, $mm, $dd], $Archivo);

        $agenda = AgendaProceso::createAgenda($Proceso, $UserId, $EmpresaId, $CobroId, $SubnominaId, $Fecha, $ArchivoFinal, $Periodo, $FechaEntrega, $UserAsignaId, $Parametro1, $Parametro2, $Parametro3, $Observacion, $Matriz, $Accion, $Hora);

        $this->dispatch('abrirModal', id:'formAgendarCuadraturaInformeResumenModal', estado:'hide');
        $this->dispatch('alerta', titulo:'Se agendó el proceso de generación de resumen de cuadratura, agenda id ' . $agenda->id);

    }

    public function actualizarCompronente()
    {
        $this->exigirPermiso('rendicion.lateral.detalle'); // SEGURIDAD: permiso verificado en el servidor
        return $this->render();
    }

    public function showPendienteConciliacionTransaccion(int $encabezadoId)
    {

        $this->encabezadoId = $encabezadoId;
        $this->pendientesDeudas = Deuda::select(
                        "deudas.id", 
                        "deudas.poliza",
                        "deudas.razon_social",
                        "deudas.identificador",
                        "deudas.fecha_cargo",
                        "deudas.periodo",
                        "deudas.numero_documento",
                        "deudas.total"
                    )
                    ->where("deudas.identificador", "=", "11080")
                    ->where("deudas.estado_id", "=", 4)
                    ->get();

        $this->dispatch('abrirModal', id:'showPendienteConciliacionTransaccionModal', estado:'show');

    }

    public function showPendienteConciliacionRendicion(int $encabezadoId)
    {

        $this->encabezadoId = $encabezadoId;
        $this->pendientesRendiciones = Rendicion::select(
                        "rendiciones.id", 
                        "rendiciones.rut",
                        "rendiciones.transaccion_codigo",
                        "rendiciones.transaccion_codigo_2",
                        "rendiciones.pago_fecha",
                        "rendiciones.fecha_validada",
                        "rendiciones.codigo_autorizacion",
                        "rendiciones.monto"
                    )
                    ->where("rendiciones.rendicion_encabezado_id", "=", $encabezadoId)
                    ->where("rendiciones.estado_id", "=", 4)
                    ->get();

        $this->dispatch('abrirModal', id:'showPendienteConciliacionRendicionModal', estado:'show');

    }    

    public function exportarTransaccionesPendientes()
    {

            $pendientesDeudas = Deuda::select(
                        "deudas.id", 
                        "deudas.poliza",
                        "deudas.razon_social",
                        "deudas.identificador",
                        "deudas.fecha_cargo",
                        "deudas.periodo",
                        "deudas.numero_documento",
                        "deudas.total"
                    )
                    ->where("deudas.identificador", "=", "11080")
                    ->where("deudas.estado_id", "=", 4)
                    ->get();

        $this->dispatch('abrirModal', id:'showPendienteConciliacionTransaccionModal', estado:'hide');
        $this->reset(['pendientesDeudas', 'encabezadoId']);
        return Excel::download(new PendientesTransaccionesExportar($pendientesDeudas), 'Transacciones_Pendientes_'.date("YmdHis").'.xlsx');
    }

    public function exportarRendicionesPendientes()
    {

        $pendientesRendiciones = Rendicion::select(
                        "rendiciones.id", 
                        "rendiciones.rut",
                        "rendiciones.transaccion_codigo",
                        "rendiciones.transaccion_codigo_2",
                        "rendiciones.pago_fecha",
                        "rendiciones.fecha_validada",
                        "rendiciones.codigo_autorizacion",
                        "rendiciones.monto"
                    )
                    ->where("rendiciones.rendicion_encabezado_id", "=", $this->encabezadoId)
                    ->where("rendiciones.estado_id", "=", 4)
                    ->get();

        $this->dispatch('abrirModal', id:'showPendienteConciliacionRendicionModal', estado:'hide');
        $this->reset(['pendientesRendiciones', 'encabezadoId']);
        return Excel::download(new PendientesRendicionesExportar($pendientesRendiciones), 'Rendiciones_Pendientes_'.date("YmdHis").'.xlsx');
    }

    public function exportarRendicionesEncabezados()
    {
        $this->exigirPermiso('rendicion.encabezados.exportar.excel'); // SEGURIDAD: permiso verificado en el servidor
        $this->estados = [];
        $infoEstados = Estado::leftJoin("estado_modulos", "estado_modulos.estado_id", "estados.id")
                                    ->select("estados.id")
                                    ->where("estado_modulos.modulo", "rendicion")
                                    ->get();

        foreach($infoEstados as $infoEstado)
        {
            $this->estados[] = $infoEstado->id;
        }

        $operador = '=';

        if($this->operadorFiltro == 'ig'){

            $operador = '=';
        
        }elseif($this->operadorFiltro == 'ma'){

            $operador = '>=';

        }elseif($this->operadorFiltro == 'me'){

            $operador = '<=';

        }

        $encabezados = RendicionEncabezado::with(['estado', 'user'])
                                            ->when(!empty($this->fechaFiltro), fn ($query) => 
                                                $query->where("rendicion_encabezados.fecha", $operador, $this->fechaFiltro)
                                            )
                                            ->when(!empty($this->estadoFiltro), fn ($query) => 
                                                $query->where("rendicion_encabezados.estado_id", "=", $this->estadoFiltro)
                                            )
                                            ->when(empty($this->estadoFiltro), fn ($query)  => 
                                                $query->whereIn("rendicion_encabezados.estado_id", $this->estados)
                                            )
                                            ->get();
        $this->reset(['estados']);
        return Excel::download(new RendicionesEncabezadosExportar($encabezados), 'RendicionesEncabezados_'.date("YmdHis").'.xlsx');
    }  
        
    public function render()
    {
        $rendicionesIds = [];
        $rendiciones = UserRendicion::where("user_id", "=", $this->user->id)->get();

        foreach($rendiciones as $rendicion)
        {
            $rendicionesIds[] = $rendicion->rendicion_id;
        }

        $operador = '=';

        if($this->operadorFiltro == 'ig'){

            $operador = '=';
        
        }elseif($this->operadorFiltro == 'ma'){

            $operador = '>=';

        }elseif($this->operadorFiltro == 'me'){

            $operador = '<=';

        }

        $infoEstados = Estado::leftJoin("estado_modulos", "estado_modulos.estado_id", "estados.id")
                                        ->select("estados.id", "estados.titulo")
                                        ->where("estado_modulos.modulo", "rendicion")
                                        ->get();

       
        $encabezados = RendicionEncabezado::select(
                                                "rendicion_encabezados.*",
                                                DB::Raw("(SELECT COUNT(*) FROM rendiciones WHERE rendiciones.rendicion_encabezado_id = rendicion_encabezados.id AND rendiciones.estado_id = 4) AS pendientes")
                                            )
                                            //->when($this->user->tipo_persona_id != 1, fn ($query) => 
                                            //    $query->whereIn("rendicion_encabezados.id", $rendicionesIds)
                                            //)
                                            ->when(!empty($this->fechaFiltro), fn ($query) => 
                                                $query->where("rendicion_encabezados.fecha", $operador, $this->fechaFiltro)
                                            )
                                            ->when(!empty($this->estadoFiltro), fn ($query) => 
                                                $query->where("rendicion_encabezados.estado_id", "=", $this->estadoFiltro)
                                            )
                                            ->when(empty($this->estadoFiltro), fn ($query) => 
                                                $query->where("rendicion_encabezados.estado_id", "!=", $this->idEstadoFinal)
                                            )
                                            ->paginate(15);

        return view('livewire.rendicion.listado', compact('encabezados', 'infoEstados'));
    }
}
