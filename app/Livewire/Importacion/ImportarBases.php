<?php

namespace App\Livewire\Importacion;

use App\Models\AgendaProceso;
use App\Models\Cobro;
use App\Models\Base;
use App\Models\User;
use App\Models\ProcesoSeleccionado;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class ImportarBases extends Component
{
    public $procesoDebito;
    public $nominas;
    public $cobroId;
    public $importar;
    public $importar_formato;
    public $disco_archivo;
    public $disco_ruta;
    public $categoria;

    public $titulo;
    public $proceso;
    public $fecha_entrega;
    public $periodo;
    public $archivo;
    public $fecha;
	public $hora;
	public $parametro1;
	public $parametro2;
	public $parametro3;
	public $user_asigna_id;
    public $accion = 'ejecutar';

    public $bases;
    public $baseSelect;
    public $users;

    public $activar = 0;

    public $archivo_default;
    public $var_fecha;
    public $var_hora;
    public $var_archivo;
    public $var_periodo;
    public $var_fecha_entrega;
    public $var_parametro1;
    public $var_parametro2;
    public $var_parametro3;
    public $var_user_asigna_id;

    public $forzarImportacion = false;

    public $agendasProcesos;

    protected $rules = [
        'cobroId' => ['required'],
        'proceso' => ['required'],
        'accion' => ['required'],
        'archivo' => ['required_if:var_archivo,1'],
        //'fecha' => ['required_if:var_fecha,1'],
        //'hora' => ['required_if:var_hora,1'],
        'periodo' => ['required_if:var_periodo,1'],
        'fecha_entrega' => ['required_if:var_fecha_entrega,1'],
        'parametro1' => ['required_if:var_parametro1,1'],
        'parametro2' => ['required_if:var_parametro2,1'],
        'parametro3' => ['required_if:var_parametro3,1'],
        'user_asigna_id' => ['required_if:var_user_asigna_id,1'],

    ];

    protected $mensajes = [
        'cobroId.required' => 'Debes seleccionar la nómina',
        'proceso.required' => 'Debes seleccionar el proceso a importar',
        'accion.required' => 'Debes seleccionar la acción de la importación',
        'archivo.required_if' => 'Debes ingresar el nombre del archivo',
        //'fecha.required_if' => 'Debes ingresar la fecha para ejecutar el proceso',
        //'hora.required_if' => 'Debes ingresar la hora para ejecutar el proceso',
        'periodo.required_if' => 'Debes ingresar el período',
        'fecha_entrega.required_if' => 'Debes ingresar la fecha de entrega',
        'parametro1.required_if' => 'Debes ingresar el parámetro',
        'parametro2.required_if' => 'Debes ingresar el parámetro',
        'parametro3.required_if' => 'Debes ingresar el parámetro',
        'user_asigna_id.required_if' => 'Debes seleccionar el usuario'
    ];

    public function mount()
    {
        $this->nominas = Cobro::all();
        $this->bases = Base::all();
        $this->users = User::all();
        $this->fecha = date("Y-m-d");
    }

    public function updatedCobroId($value)
    {

        $nomina = Cobro::find($value);
        $proceso = ProcesoSeleccionado::where("proceso_id", "=", 4)->where("cobro_id", "=", $value)->first();
        $this->procesoDebito = $proceso->estado_id;
        $this->importar = $nomina->importar;
        $this->importar_formato = $nomina->importar_formato;
        $this->disco_archivo = $nomina->disco_archivo;
        $this->disco_ruta = $nomina->disco_ruta;
        $this->categoria = $nomina->categoria;

    }

    public function queryAgendaProceso()
    {
        return AgendaProceso::with(['user', 'estado'])->where("proceso", "=", $this->proceso)->orderBy("id", "desc")->limit(15)->get();
    }

    public function updatedProceso($value)
    {
        if(empty($value))
        {
            $this->baseSelect = [];
            $this->activar = 0;

        }elseif(!empty($value))
        {
            
            $this->agendasProcesos = $this->queryAgendaProceso();

            $this->baseSelect = Base::where("proceso", "=", $value)->first();
            $this->titulo = $this->baseSelect->titulo;
            $this->archivo_default = $this->baseSelect->archivo_default;
            $this->var_fecha = $this->baseSelect->var_fecha;
            $this->var_hora = $this->baseSelect->var_hora;
            $this->var_archivo = ((empty($this->baseSelect->archivo_default)) && ($this->baseSelect->var_archivo == 1)) ? 1 : 0;
            $this->var_periodo = $this->baseSelect->var_periodo;
            $this->var_fecha_entrega = $this->baseSelect->var_fecha_entrega;
            $this->var_parametro1 = $this->baseSelect->var_parametro1;
            $this->var_parametro2 = $this->baseSelect->var_parametro2;
            $this->var_parametro3 = $this->baseSelect->var_parametro3;
            $this->var_user_asigna_id = $this->baseSelect->var_user_asigna_id;
            $this->activar = 1;
        }

        $this->render();        

    }

    public function agendarCargaDebito()
    {

        $this->validate($this->rules, $this->mensajes);

        $agendaEstado = 7;
        $nomina = Cobro::find($this->cobroId);
        $UserId = Auth::user()->id;

        $Archivo = (!empty($this->archivo)) ? $this->archivo : $this->archivo_default; 
        $CobroId = $this->cobroId;
        $Periodo = $this->periodo;
        $Accion = $this->accion;
        $FechaEntrega = $this->fecha_entrega;
        $Proceso = $this->proceso;
        $SubnominaId = NULL;
        $EmpresaId = $nomina->empresa_id;
        $Fecha = !empty($this->fecha) ? $this->fecha : date("Y-m-d");
        $Hora = !empty($this->hora) ? $this->hora : NULL;
        $UserAsignaId = $this->parametro3;
        $Parametro1 = $this->parametro3;
        $Parametro2 = $this->parametro3;
        $Parametro3 = $this->parametro3;
        $Observacion = NULL;
        $Matriz = NULL;
        list($aaaa, $mm, $dd) = explode("-", $Periodo);
        $aa = substr($aaaa, 2, 2);
        $ArchivoFinal = str_replace(["[AA]", "[AAAA]", "[MM]", "[DD]"], [$aa, $aaaa, $mm, $dd], $Archivo);

        
        $agenda = AgendaProceso::where("agenda_procesos.estado_id", "=", 1)->where("agenda_procesos.cobro_id", "=", $this->cobroId)->first();

        if(!empty($agenda))
        {
            $agendaEstado = $agenda->estado_id;
        }

        $existe = AgendaProceso::where("proceso", "=", $Proceso)
                                            ->where("archivo", "=", $ArchivoFinal)
                                            ->where("periodo", "=", $Periodo)
                                            ->where("estado_id", "=", $agendaEstado)
                                            ->count();

        //dd($this->forzarImportacion, $existe);

        if( (($existe == 0) && ($this->forzarImportacion == 0)) || (($existe >= 1) && ($this->forzarImportacion == 1)))
        {

            $agenda = AgendaProceso::createAgenda($Proceso, $UserId, $EmpresaId, $CobroId, $SubnominaId, $Fecha, $ArchivoFinal, $Periodo, $FechaEntrega, $UserAsignaId, $Parametro1, $Parametro2, $Parametro3, $Observacion, $Matriz, $Accion, $Hora);

            if( !empty($agenda) )
            {
                
                $this->agendasProcesos = $this->queryAgendaProceso();
                $this->reset([
                            'importar', 'cobroId', 'periodo', 'archivo', 'accion', 'importar_formato', 'disco_archivo', 'disco_ruta', 'categoria',
                            'titulo', 'proceso', 'fecha_entrega', 'periodo', 'archivo', 'hora', 'parametro1', 'parametro2', 'parametro3',  'user_asigna_id', 'forzarImportacion'
                        ]);
                $this->dispatch('alerta', titulo: 'El proceso de carga de ha agendado con éxito, ID: '.$agenda->id);
                $this->baseSelect = [];
                $this->activar = 0;
                $this->render();

            }else
            {

                $this->dispatch('alerta', titulo: 'El proceso de carga no se puedo agendar, inténtalo más tarde.');
            
            }
        }else{

            $msj  = "<div class='text-start'>Ya existe una agenda ejecutada para los parámetros:</div>";
            $msj .= "<br><br><div class='text-start text-danger'><ul><li>Proceso: $Proceso</li><li>Período: $Periodo</li><li>Archivo: $Archivo</li></ul></div>";
            $msj .= "<div class='text-start'>Fuerza la importación del archivo</div>";

            $this->dispatch('alerta', titulo: $msj);

        }


    }

    public function render()
    {
        return view('livewire.importacion.importar-bases');
    }
}