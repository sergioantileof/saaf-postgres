<?php

namespace App\Livewire\Monitor;

use App\Models\AgendaProceso;
use App\Models\Base;
use App\Models\Cobro;
use App\Models\MallasDetalle;
use App\Models\MallasEncabezado;
use App\Models\MallasProceso;
use App\Models\RendicionRecaudador;
use DateTime;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\Attributes\Locked;

class MallaTable extends Component
{

    public object $mallasEncabezados;
    public object $mallasProcesos;
    public object $mallasDetalles;
    public object $mallaDetalle;

    public int $userId;

    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public int $idMallaEncabezado;
    public string $titulo;
    public int $estado_id;

    public int $secuencia;
    public string $periodicidad;
    public int $estadoId;
    public int $malla_proceso_id;

    public string $hora;
    public string $fechaInicio;
    public string $fechaFin;

    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public int $idMallaDetalle;

    public ?int $nominaId;
    public ?string $archivo;
    public ?string $validacion;
    public ?int $recaudadorId;
    public ?int $subnominaId;
    public ?string $procesoSlug;

    public array $matrizProcesos = [];

    public object $nominas;
    public object $recaudadores;
    public object $subnominas;
    public ?object $base;

    #[On('actualizarMallaTable')]
    public function mount()
    {
        $this->userId = Auth::user()->id;
        $this->nominas = Cobro::orderBy("titulo", "ASC")->get()->pluck('titulo', 'id');
        $this->recaudadores = RendicionRecaudador::orderBy("titulo", "ASC")->get()->pluck('titulo', 'id');
        $this->mallasEncabezados = MallasEncabezado::with(['mallasDetalles'])->orderBy("titulo")->get();
        $this->mallasProcesos = MallasProceso::orderBy("titulo")->get();
        $this->matrizProcesos = [
            'importar-maestro-cuentas' => [
                'archivo',
                'nominaId'
            ],
            'importar-base-transacciones' => [
                'archivo',
                'nominaId'
            ],
            'importar-rendicion-dinamica' => [
                'archivo',
                'nominaId',
                'recaudadorId'
            ],
            'cuadratura-rendicion' => [
                'nominaId',
                'recaudadorId',
                'encabezadoId'
            ]
        ];
    }

    public function updatedNominaId(int $value)
    {

    
    } 
    
    public function updatedRecaudadorId(int $value)
    {
        $recaudador = RendicionRecaudador::find($value);
        $this->archivo = (!empty($recaudador)) ? $recaudador->archivo : null;
        $this->validacion = (!empty($recaudador)) ? $recaudador->validacion : null;
    }

    public function formActualizarMallaEncabezado(int $idMallaEncabezado)
    {
        $mallaEncabezado = MallasEncabezado::find($idMallaEncabezado);
        $this->idMallaEncabezado = $mallaEncabezado->id;
        $this->titulo = $mallaEncabezado->titulo;
        $this->estado_id = $mallaEncabezado->estado_id;

        $this->dispatch('modal', id: 'formActualizarMallaEncabezadoModal', estado: 'show');
       
    }

    public function actualizarMallaEncabezado()
    {
        $this->validate([
            'titulo' => 'required',
            'estado_id' => 'required'
        ]);

        MallasEncabezado::find($this->idMallaEncabezado)
            ->update([
                'titulo' => $this->titulo,
                'estado_id' => $this->estado_id,
                'updated_at' => NOW()
            ]);

        $this->reset(['idMallaEncabezado', 'titulo', 'estado_id']);
        $this->dispatch('actualizarMallaTable');
        $this->dispatch('modal', id: 'formActualizarMallaEncabezadoModal', estado: 'hide');
        $this->dispatch('alerta', titulo: 'La malla se actualizó correctamente', icono:'success');
    }

    public function formAsignarProceso(int $idMallaEncabezado)
    {

        $mallaEncabezado = MallasEncabezado::find($idMallaEncabezado);
        $this->idMallaEncabezado = $mallaEncabezado->id;

        $this->dispatch('modal', id: 'formAsignarProcesoModal', estado: 'show');
    }

    public function crearMallaDetalle()
    {
        $this->validate([
            'secuencia' => 'required',
            'periodicidad' => 'required',
            'estadoId' => 'required',
            'malla_proceso_id' => 'required',
            'idMallaEncabezado' => 'required',
        ]);

        MallasDetalle::create([
                'secuencia' => $this->secuencia,
                'periodicidad' => $this->periodicidad,
                'estado_id' => $this->estadoId,
                'malla_proceso_id' => $this->malla_proceso_id,
                'malla_encabezado_id' => $this->idMallaEncabezado,
                'created_at' => NOW(),
                'updated_at' => NOW()
            ]);

        $this->reset(['idMallaEncabezado', 'secuencia', 'periodicidad', 'estadoId', 'malla_proceso_id']);
        $this->dispatch('actualizarMallaTable');
        $this->dispatch('modal', id: 'formAsignarProcesoModal', estado: 'hide');
        $this->dispatch('alerta', titulo: 'Se agregó correctamente el proceso a la malla', icono:'success');
    }

    public function detalleMallaProceso(int $idMallaEncabezado)
    {
        $this->mallasDetalles = MallasDetalle::with(['mallaEncabezado', 'mallaProceso', 'estado'])->where('malla_encabezado_id', '=', $idMallaEncabezado)->get();
        $this->dispatch('modal', id: 'detalleMallaProcesoModal', estado: 'show');
    }

    public function formCrearAgenda(int $idMallaDetalle)
    {

        $this->dispatch('modal', id: 'detalleMallaProcesoModal', estado: 'hide');

        $this->mallaDetalle = MallasDetalle::with(['mallaEncabezado', 'mallaProceso', 'estado'])->find($idMallaDetalle);
        $this->procesoSlug = $this->mallaDetalle->mallaProceso->slug;
        $this->base = Base::where("bases.proceso", "=", $this->procesoSlug)->first();
        $this->archivo = (!empty($this->base)) ? $this->base->archivo_default : null;

        $this->dispatch('modal', id: 'formCrearAgendaModal', estado: 'show');
    }

    public function crearAgenda()
    {

        $cantidadGuardado = 0;
        $cantidadNoGuardado = 0;
        $empresaId = Auth::user()->empresa_id;

        $diasHabiles = [1,2,3,4,5];

        $userId = $this->userId;
        $procesoSlug = $this->procesoSlug;
        $hora = $this->hora;

        $fechaInicio = $this->fechaInicio;
        $diaInicio = (int)date('j', strtotime($fechaInicio));

        $fechaFin = $this->fechaFin;
        $diaFin = (int)date('j', strtotime($fechaFin));
        
        $nominaId = $this->nominaId;
        $archivo = (!empty($this->archivo)) ? $this->archivo : null;
        $recaudadorId = (!empty($this->recaudadorId)) ? $this->recaudadorId : null;
        $subnominaId = (!empty($this->subnominaId)) ? $this->subnominaId : null;

        //Proceso la primera fecha
        $fecha = $fechaInicio;
        $diaSemanal = (int)date('w', strtotime($fecha));
        $diaValido = in_array($diaSemanal, $diasHabiles);
        list($y, $m, $d) = explode('-', $fecha);
        $stringArchivo = str_replace(["[AAAA]", "[MM]", "[DD]"], [$y, $m, $d], $archivo);
        

        if($procesoSlug == 'importar-rendicion-dinamica')
        {
            $Parametro1 = $recaudadorId;
            $Parametro2 = NULL;
            $Parametro3 = NULL;
        }else
        {
            $Parametro1 = NULL;
            $Parametro2 = NULL;
            $Parametro3 = NULL;            
        }

        if($diaValido)
        {
            $resp = $this->agendarProceso($userId, $stringArchivo, $nominaId, $fecha, $hora, $procesoSlug, $subnominaId, $empresaId, $Parametro1, $Parametro2, $Parametro3);
            if($resp)
            {
                $cantidadGuardado++;
            }else{
                $cantidadNoGuardado++;
            }
        }else{
            $cantidadNoGuardado++;
        }

        for($i = $diaInicio ; $i <= $diaFin-1; $i++)
        {
            $fecha = date('Y-m-d', strtotime($fecha . " + 1 days"));
            $diaSemanal = (int)date('w', strtotime($fecha));
            $diaValido = in_array($diaSemanal, $diasHabiles);
            
            list($y, $m, $d) = explode('-', $fecha);


            $stringArchivo = str_replace(["[AAAA]", "[MM]", "[DD]"], [$y, $m, $d], $archivo);


            if($diaValido)
            {
                $resp = $this->agendarProceso($userId, $stringArchivo, $nominaId, $fecha, $hora, $procesoSlug, $subnominaId, $empresaId, $Parametro1, $Parametro2, $Parametro3);
                if($resp)
                {
                    $cantidadGuardado++;
                }else{
                    $cantidadNoGuardado++;
                }
            }else{
                $cantidadNoGuardado++;
            }
        }

        $this->reset(['mallaDetalle', 'procesoSlug', 'base', 'archivo', 'hora', 'fechaInicio', 'fechaFin', 'nominaId', 'recaudadorId', 'subnominaId']);
        $this->dispatch('actualizarMallaTable');
        $this->dispatch('modal', id: 'formCrearAgendaModal', estado: 'hide');
        $this->dispatch('alerta', titulo: 'Se procesó correctamente la creación de agendamiento:<br><br>- Guardados: ' . $cantidadGuardado . '<br><br>- No Guardados: ' . $cantidadNoGuardado, icono:'success');
    
    }
    
    public function agendarProceso(int $UserId, ?string $Archivo, int $CobroId, string $Periodo, string $Hora, string $Proceso, ?int $SubnominaId, int $EmpresaId, ?string $Parametro1, ?string $Parametro2, ?string $Parametro3)
    {

        $agendaEstado = 1;
        $Accion = "ejecutar";
        $FechaEntrega = $Periodo;
        $Fecha = $Periodo;
        $UserAsignaId = NULL;
        $Observacion = NULL;
        $Matriz = NULL;
      
        if($Proceso == 'importar-rendicion-dinamica')
        {

            $existe = AgendaProceso::where("proceso", "=", $Proceso)->where("archivo", "=", $Archivo)->where("periodo", "=", $Periodo)->where("estado_id", "=", $agendaEstado)->where("parametro1", "=", $Parametro1)->count();
        
        }else
        {

            $existe = AgendaProceso::where("proceso", "=", $Proceso)->where("archivo", "=", $Archivo)->where("periodo", "=", $Periodo)->where("estado_id", "=", $agendaEstado)->count();
        
        }

        if( $existe == 0)
        {

            AgendaProceso::createAgenda($Proceso, $UserId, $EmpresaId, $CobroId, $SubnominaId, $Fecha, $Archivo, $Periodo, $FechaEntrega, $UserAsignaId, $Parametro1, $Parametro2, $Parametro3, $Observacion, $Matriz, $Accion, $Hora, $agendaEstado);
            return true;
        }

        return false;

    }

    public function render()
    {
        return view('livewire.monitor.malla-table');
    }

  
}
