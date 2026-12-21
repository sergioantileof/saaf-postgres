<?php

namespace App\Livewire\AgendaProcesos;

use App\Models\AgendaProceso;
use App\Models\Cobro;
use App\Models\Deuda;
use App\Models\Poliza;
use App\Models\Subnomina;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class AgendaReporteSeguro extends Component
{
    public array $nominaIds = [];
    public array $corredoresRuts = [];
    public array $periodos = [];
    public int|null $anios = null;

    public string $fechaUF;
    public $fecha_entrega;
    public string $proceso = "exportar-reporte-seguros";
    public $fecha_ejecucion;
    public $hora_ejecucion;

    public function mount()
    {
    }

    public function agendarProceso()
    {
        $today = Carbon::today();
        $anioFin = (int)$today->format('Y');
        $anioIni = (int)Carbon::now()->addYear(-1)->format('Y');

        $reglas = [
            'nominaIds' => ['required', 'array', 'min:1'],
            'periodos' => ['required_if:anios,null'],
            'anios' => ['nullable', 'numeric', 'digits:4', 'between:'.$anioIni.','.$anioFin],
        ];
        $mensajes = [
            'nominaIds.required' => 'Debes seleccionar a lo menos una nómina.',
            'periodos.required_if' => 'Si no ingresas el año, debes seleccionar períodos.',
            //'anios.required' => 'Debes ingresar el año.',
            'anios.digits' => 'El año debe contener 4 números.',
            'anios.between' => 'El año debe estar entre '. $anioIni .' y ' . $anioFin . ' números.',
            'anios.numeric' => 'El año debe contener 4 números.'
        ];

        $this->validate($reglas, $mensajes);

        $uf = DB::table('indicadores')->where('codigo', '=', 'uf')->where('fecha', '=', $this->fechaUF)->first();

        if(empty($uf))
        {
            $this->dispatch('alerta', titulo: 'El valor de la la UF para la fecha seleccionada no está configurada.', icono:'error');
            return;
        }

        $fechaUf = $uf->fecha;
        $valorUf = $uf->valor;

        $nominaIds = $this->nominaIds;
        $corredoresRuts = $this->corredoresRuts;
        $periodos = $this->periodos;
        $anio = $this->anios;
        $matrizProceso = [];

        $polizas = Poliza::select("codigo")->where("estado_id", "=", 1)->whereIn("intermediario_rut", $corredoresRuts)->get();
        $pol = [];

        foreach($polizas as $poliza)
        {
            $pol[] = $poliza->codigo;     
        }

        $detalles = Deuda::withoutGlobalScope('filtroNominas')
                            ->whereIn("deudas.cobro_id", $nominaIds)
                            ->when(count($pol) > 0, fn($query) =>
                                $query->whereIn("deudas.poliza", $pol)
                            )
                            ->when(count($periodos) > 0, fn($query) =>
                                $query->whereIn("deudas.periodo", $periodos)
                            )
                            ->when(!empty($anio), fn($query) =>
                                $query->where(DB::Raw("YEAR(deudas.periodo)"), "=", $anio)
                            )
                            ->count();

        if($detalles > 0)
        {


            if(count($nominaIds) > 0)
            {
                $matrizProceso['nominas'] = $nominaIds;
            }

            if(count($pol) > 0)
            {
                $matrizProceso['polizas'] = $pol;                
            }    

            if(count($periodos) > 0)
            {
                $matrizProceso['periodos'] = $periodos;
            }

            if(!empty($anio))
            {
                $matrizProceso['anio'] = $anio;
            }

            if(!empty($fechaUf))
            {
                $matrizProceso['fecha_uf'] = $fechaUf;
            }

            if(!empty($valorUf))
            {
                $matrizProceso['valor_uf'] = $valorUf;
            }

            $fecha_entrega = date("Y-m-d");
            $archivo = NULL;
            $proceso = $this->proceso;
            $fechaEjecucion = $this->fecha_ejecucion;
            $horaEjecucion = $this->hora_ejecucion;
            //$forzarImportacion = $this->forzar_importacion;

            $user = Auth::user();
            $Proceso = $proceso;
            $UserId = $user->id;
            $EmpresaId = $user->empresa_id;
            $CobroId = $this->nominaIds[0];
            $SubnominaId = NULL;
            $Fecha = (empty($fechaEjecucion)) ? date("Y-m-d") : $fechaEjecucion;
            $Archivo = $archivo;
            $Periodo = $fecha_entrega;
            $FechaEntrega = $fecha_entrega;
            $Matriz = $matrizProceso;
            $Accion = 'ejecutar';
            $UserAsignaId = $UserId;
            $Parametro1 = NULL;
            $Parametro2 = NULL;
            $Parametro3 = NULL;
            $Observacion = NULL;
            $Hora = $horaEjecucion;
            $ArchivoFinal = NULL;

            $agenda = AgendaProceso::createAgenda($Proceso, $UserId, $EmpresaId, $CobroId, $SubnominaId, $Fecha, $ArchivoFinal, $Periodo, $FechaEntrega, $UserAsignaId, $Parametro1, $Parametro2, $Parametro3, $Observacion, $Matriz, $Accion, $Hora);

            if(!empty($agenda))
            {
                return redirect()->route('monitor.index')->with('mensaje', 'Se agendó el proceso para importar el reporte TXT.');
            }else
            {
                $this->dispatch('alerta', titulo: 'No se agendó el proceso para importar el archivo, inténtelo más tarde.', icono:'error');
            }

        }else
        {
            $this->dispatch('alerta', titulo: 'La combinación de filtros no genera resultados, verifica la información.', icono:'error');
        }

    }

    public function render()
    {
        $nominas = Cobro::get();
        $corredores = Poliza::select("intermediario_rut", "intermediario_nombre")->where("estado_id", "=", 1)->whereNotNull("intermediario_rut")->groupBy("intermediario_rut", "intermediario_nombre")->orderBy("intermediario_nombre", "asc")->get();
        $subnominas = Subnomina::select("periodo")->groupBy("periodo")->orderBy("periodo", "desc")->get();

        return view('livewire.agenda-procesos.agenda-reporte-seguro', compact('nominas', 'corredores', 'subnominas'));
    }
}