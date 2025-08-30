<?php

namespace App\Livewire\Rendicion;

use Exception;
use App\Models\ColumnaNomina;
use App\Models\Deuda;
use App\Models\Estado;
use App\Models\Rendicion;
use App\Models\RendicionEncabezado;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class DetalleDinamico extends Component
{
    use WithPagination;

    //Variables para las búsquedas de la tabla
    #[Url(as: 'fe', except: '')]
    public $fechaFiltro = '';
    
    #[Url(as: 'mo', except: '')]
    public $montoFiltro = '';
    
    #[Url(as: 'es', except: '')]
    public $estadoFiltro = '4';

    public $cobroId;
    public $idEncabezado;

    public $rendicionConciliacion;
    public $user;

    public $idRendicion;

    public $montoTotal = 0;
    public $cantidadTotal = 0;
    public $montoTotalPendiente = 0;
    public $cantidadTotalPendiente = 0;

    public $columnas = ColumnaNomina::class;
    public $columnasDetalles = ColumnaNomina::class;
    public $columnasDetallesTransacciones = ColumnaNomina::class;

    public $encabezado = RendicionEncabezado::class;
    public $detalleTransacciones = [];
    public $columnasWhere = [];

    public function mount()
    {
        $this->user = Auth::user();

        $rendicionCodigoEntrega = Rendicion::select(
                                                    "rendiciones.codigo_entrega",
                                                    DB::Raw("SUM(rendiciones.monto) as total"),
                                                    DB::Raw("COUNT(rendiciones.id) as cantidad")
                                                    )
                                                    ->where("rendiciones.rendicion_encabezado_id", "=", $this->idEncabezado)
                                                    ->groupBy("rendiciones.codigo_entrega")
                                                    ->first();
        $rendicionCodigoEntregaPendiente = Rendicion::select(
                                                    "rendiciones.codigo_entrega",
                                                    DB::Raw("SUM(rendiciones.monto) as total"),
                                                    DB::Raw("COUNT(rendiciones.id) as cantidad")
                                                    )
                                                    ->where("rendiciones.rendicion_encabezado_id", "=", $this->idEncabezado)
                                                    ->where("rendiciones.estado_id", "=", 4)
                                                    ->groupBy("rendiciones.codigo_entrega")
                                                    ->first();

        if(!empty($rendicionCodigoEntrega))
        {
            $this->montoTotal = $rendicionCodigoEntrega->total;
            $this->cantidadTotal = $rendicionCodigoEntrega->cantidad;
        }

        if(!empty($rendicionCodigoEntregaPendiente))
        {
            $this->montoTotalPendiente = $rendicionCodigoEntregaPendiente->total;
            $this->cantidadTotalPendiente = $rendicionCodigoEntregaPendiente->cantidad;
        }
    }

    public function updating($property, $value)
    {
        $propiedadesFiltros = [
            'fechaFiltro',
            'montoFiltro',
            'estadoFiltro'
        ];

        if( in_array($property, $propiedadesFiltros) ) {
            $this->resetPage();
        }

    }

    public function exportarExcelFinal()
    {
        if(empty($this->idEncabezado))
        {

            $this->dispatch('alerta', titulo:'Debes seleccionar el Código de Entrega');

        }else
        {

            return redirect()->route('rendiciones.descargar', $this->idEncabezado);
        
        }

    }

    public function verDetalle($id)
    {
        
        $this->idRendicion = $id;
        
        $columnasWhere = [];
        $rut = NULL;
        $cuenta = NULL;

        $encabezado = RendicionEncabezado::leftJoin("rendicion_recaudadores", "rendicion_recaudadores.id", "=", "rendicion_encabezados.rendicion_recaudador_id")
                                                    ->where("rendicion_encabezados.id", "=", $this->idEncabezado)
                                                    ->first();

        $this->columnasDetalles = ColumnaNomina::getColumnasNominasRendicionRecaudadorAll($encabezado->rendicion_recaudador_id, $encabezado->cobro_id, 'rendicion', ['base', 'actualizar'], 'rendiciones');

        foreach($this->columnasDetalles as $columna)
        {
            $columnasWhere[] = "rendiciones.".$columna->nombre;
        }

        $this->rendicionConciliacion = Rendicion::select($columnasWhere)->find($id);

        $rut = (!empty($this->rendicionConciliacion->rut)) ? $this->rendicionConciliacion->rut : NULL;
        $cuenta = (!empty($this->rendicionConciliacion->cuenta)) ? $this->rendicionConciliacion->cuenta : NULL;

        $this->detalleTransacciones = Deuda::leftJoin("polizas", "polizas.codigo", "=", "deudas.poliza")
                                        ->leftJoin("saldo_documentos", "saldo_documentos.rut", "=", "deudas.poliza")
                                        ->leftJoin("estados", "estados.id", "=", "deudas.estado_id", "saldo_documentos.nro_documento")
                                        ->select("polizas.contratante_rut", "deudas.*", "estados.titulo as estado_titulo", )
                                        ->when(!empty($rut), function($query) use($rut){
                                            $query->where("polizas.contratante_rut", "=", $rut);
                                        })
                                        ->when(!empty($cuenta), function($query) use($cuenta){
                                            $query->where("saldo_documentos.nro_documento", "=", $cuenta);
                                        })
                                        ->orderBy("deudas.estado_id", "desc")
                                        ->limit(20)
                                        ->get();

        $this->dispatch('abrirModal', id:'detalleModal', estado:'show');
        $this->render();
        $this->mount();

    }

    public function abrirFormFiltros()
    {
        $this->dispatch('abrirModal', id:'filtrosModal', estado:'show');
    }

    public function borrarFiltros()
    {

        $this->fechaFiltro = '';
        $this->montoFiltro = '';
        $this->estadoFiltro = '4';
        $this->resetPage();
        
        $this->dispatch('abrirModal', id:'filtrosModal', estado:'hide');

        return $this->render();

    }

    public function render()
    {
        
        $this->encabezado = RendicionEncabezado::leftJoin("rendicion_recaudadores", "rendicion_recaudadores.id", "=", "rendicion_encabezados.rendicion_recaudador_id")
                                                    ->where("rendicion_encabezados.id", "=", $this->idEncabezado)
                                                    ->first();

        $this->columnas = ColumnaNomina::getColumnasNominasRendicionRecaudador($this->encabezado->rendicion_recaudador_id, $this->encabezado->cobro_id, 'rendicion', ['base', 'actualizar'], 'rendiciones');

        $this->columnasWhere[] = "rendiciones.id";
        
        foreach($this->columnas as $columna)
        {
            $this->columnasWhere[] = "rendiciones.".$columna->nombre;
        }

        $infoEstados = Estado::leftJoin("estado_modulos", "estado_modulos.estado_id", "estados.id")
                                        ->select("estados.id", "estados.titulo")
                                        ->where("estado_modulos.modulo", "rendicion")
                                        ->orderBy("estados.titulo", "asc")
                                        ->get();

        $rendiciones = Rendicion::select($this->columnasWhere)
                        ->where("rendiciones.rendicion_encabezado_id", "=", $this->idEncabezado)
                        ->when(!empty($this->fechaFiltro), fn ($query) => 
                            $query->where("rendiciones.fecha", "=", $this->fechaFiltro)
                        )
                        ->when(!empty($this->montoFiltro), fn ($query) => 
                            $query->where("rendiciones.monto", "=", $this->montoFiltro)
                        )
                        ->when(!empty($this->estadoFiltro), fn ($query) => 
                            $query->where("rendiciones.estado_id", "=", $this->estadoFiltro)
                        )
                        ->paginate(30);

        return view('livewire.rendicion.detalle-dinamico', compact('infoEstados', 'rendiciones'));
    }
}