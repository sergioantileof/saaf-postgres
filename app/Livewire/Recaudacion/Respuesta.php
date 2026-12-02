<?php

namespace App\Livewire\Recaudacion;

use App\Models\AgendaProceso;
use App\Models\Cobro;
use App\Models\ColumnaNomina;
use App\Models\Importador;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Locked;

class Respuesta extends Component
{

    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $id = 11;
    public $modulos = [];
    public $tipoNomina;
    public $importador = Importador::class;
    public $cobros = Cobro::class;

    public $columnas;
    public $columnasKeys;
    public $columnasCantidad = 0;
    public $columnasKeysCantidad = 0;

    public $cobroId;
    public $archivo;

    public $disabledButton = "disabled";

    protected $rules = 
    [
        'cobroId' => 'required',
        'archivo' => 'required'
    ];

    public function mount()
    {
        $this->modulos = ['deudas', 'poliza_grupos'];
        $this->tipoNomina = 'respuesta';
        $this->importador = Importador::where('id', $this->id)->first();
        $this->cobros = Cobro::all();
    }

    public function updatedCobroId($value)
    {
        if(!empty($value))
        {
            $this->columnas = $this->getQueryColumnas($this->cobroId, $this->tipoNomina, $this->modulos, ['no']);
            $this->columnasKeys = $this->getQueryColumnas($this->cobroId, $this->tipoNomina, $this->modulos, ['si']);
            $this->columnasCantidad = $this->columnas->count();
            $this->columnasKeysCantidad = $this->columnasKeys->count(); 
            $this->disabledButton = "";
        }else
        {
            $this->columnasCantidad = 0;
            $this->columnasKeysCantidad = 0;             
            $this->columnas = [];
            $this->columnasKeys = [];
            $this->disabledButton = "disabled";
        }

        return $this->mount();
    }

    public function agendarProceso()
    {
        $this->validate($this->rules);

        $Fecha = date("Y-m-d");
        $user = Auth::user();
        $Proceso = "importar-respuesta-recaudacion";
        $UserId = $user->id;
        $CobroId = $this->cobroId;
        $UserAsignaId = NULL;
        $nomina = Cobro::find($CobroId);
        $EmpresaId = $nomina->empresa_id;
        $SubnominaId = NULL;
        $Archivo = $this->archivo;
        $Periodo = $Fecha;
        $FechaEntrega = $Fecha;
        $Parametro1 = NULL;
        $Parametro2 = NULL;
        $Parametro3 = NULL;
        $observacion = NULL;
        $Matriz = NULL;
        $Accion = 'ejecutar';
        $Hora = NULL;

        $idAgenda = AgendaProceso::createAgenda($Proceso, $UserId, $EmpresaId, $CobroId, $SubnominaId, $Fecha, $Archivo, $Periodo, $FechaEntrega, $UserAsignaId, $Parametro1, $Parametro2, $Parametro3, $observacion, $Matriz, $Accion, $Hora);

        if(!empty($idAgenda))
        {
            $this->dispatch('alerta', titulo: 'Se agendó correctamente el proceso, ID: ' . $idAgenda->id);                
        }else
        {
           $this->dispatch('alerta', titulo: 'No se agendó el proceso, favor intentelo más tarde.');                
        }

        $this->reset(['cobroId', 'archivo', 'columnas', 'columnasKeys', 'columnasCantidad', 'columnasKeysCantidad', 'disabledButton']);

    }

    public function render()
    {
        return view('livewire.recaudacion.respuesta');
    }

    public function getQueryColumnas($cobroId, $tipoNomina, $modulos, $keyCuadraturas)
    {
        $sql = ColumnaNomina::leftJoin('columnas', 'columnas.id', 'columna_nominas.columna_id')
                    ->select(
                        'columna_nominas.id',
                        'columna_nominas.columna_id',
                        'columna_nominas.indice',
                        'columna_nominas.titulo',
                        'columna_nominas.origen',
                        'columna_nominas.ancho',
                        'columna_nominas.inicio',
                        'columna_nominas.nulo as esnulo',
                        'columna_nominas.key_cuadratura',
                        'columna_nominas.formateo_entrada',
                        'columnas.nombre as nombre',
                        'columnas.matriz'
                    )
                    ->where('columna_nominas.cobro_id', $cobroId)
                    ->where('columna_nominas.tipo', $tipoNomina)
                    ->whereIn('columna_nominas.modulo',  $modulos)
                    ->whereIn('columna_nominas.key_cuadratura', $keyCuadraturas)
                    ->where('columna_nominas.estado_id', 1)//1=activo
                    ->orderBy('columna_nominas.indice', 'asc')
                    ->get();
        return $sql;
    }
}
