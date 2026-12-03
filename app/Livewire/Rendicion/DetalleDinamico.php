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
use Livewire\Attributes\Locked;
use App\Livewire\Concerns\VerificaPermisos;

class DetalleDinamico extends Component
{
    use WithPagination, VerificaPermisos;

    //Variables para las búsquedas de la tabla
    #[Url(as: 'fe', except: '')]
    public $fechaFiltro = '';
    
    #[Url(as: 'mo', except: '')]
    public $montoFiltro = '';
    
    #[Url(as: 'es', except: '')]
    public $estadoFiltro = '4';

    public int $cobroId;
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public int $idEncabezado;
    public object $rendicionConciliacion;
    public object $user;
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public int $idRendicion;
    public object $columnasDetalles;
    public object $detalleTransacciones;

    public function mount()
    {
        $this->user = Auth::user();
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
        $this->exigirPermiso('rendicion.detalle.exportar.excel.final'); // SEGURIDAD: permiso verificado en el servidor
        if(empty($this->idEncabezado))
        {

            $this->dispatch('alerta', titulo:'Debes seleccionar el Código de Entrega');

        }else
        {

            return redirect()->route('rendiciones.descargar', $this->idEncabezado);
        
        }

    }

    public function verDetalleRendicion($id)
    {

        $this->idRendicion = $id;
        $rut = NULL;
        $cuenta = NULL;

        $encabezado = RendicionEncabezado::leftJoin("rendicion_recaudadores", "rendicion_recaudadores.id", "=", "rendicion_encabezados.rendicion_recaudador_id")
                                                    ->where("rendicion_encabezados.id", "=", $this->idEncabezado)
                                                    ->first();
        $columnasDetalles = ColumnaNomina::getColumnasNominasRendicionRecaudadorAll($encabezado->rendicion_recaudador_id, $encabezado->cobro_id, 'rendicion', ['base', 'actualizar'], 'rendiciones');
        $rendicionConciliacion = Rendicion::find($id);
        
        $rut = (!empty($rendicionConciliacion->rut)) ? $rendicionConciliacion->rut : NULL;
        $cuenta = (!empty($rendicionConciliacion->cuenta)) ? $rendicionConciliacion->cuenta : NULL;

        $this->detalleTransacciones = Deuda::leftJoin("polizas", "polizas.codigo", "=", "deudas.poliza")
                                        //->leftJoin("saldo_documentos", "saldo_documentos.rut", "=", "deudas.poliza")
                                        ->leftJoin("estados", "estados.id", "=", "deudas.estado_id")
                                        ->select(
                                            "polizas.contratante_rut", 
                                            "deudas.id",
                                            "deudas.identificador",
                                            "deudas.observacion",
                                            "deudas.razon_social",
                                            "deudas.poliza",
                                            "deudas.fecha_cargo",
                                            "deudas.disponible_8",
                                            "deudas.disponible_1",
                                            "deudas.periodo",
                                            "deudas.total", 
                                            "estados.titulo as estado_titulo"
                                        )
                                        ->when(!empty($rut), function($query) use($rut){
                                            $query->where("polizas.contratante_rut", "=", $rut);
                                        })
                                        // ->when(!empty($cuenta), function($query) use($cuenta){
                                        //     $query->where("saldo_documentos.nro_documento", "=", $cuenta);
                                        // })
                                        ->orderBy("deudas.estado_id", "desc")
                                        ->limit(20)
                                        ->get();

        $this->columnasDetalles = $columnasDetalles;
        $this->rendicionConciliacion = $rendicionConciliacion;

        $this->dispatch('abrirModal', id:'detalleModal', estado:'show');

    }

    public function abrirFormFiltros()
    {
        $this->exigirPermiso('rendicion.lateral.detalle'); // SEGURIDAD: permiso verificado en el servidor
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

        $montoTotal = 0;
        $cantidadTotal = 0;
        $montoTotalPendiente = 0;
        $cantidadTotalPendiente = 0;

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
            $montoTotal = $rendicionCodigoEntrega->total;
            $cantidadTotal = $rendicionCodigoEntrega->cantidad;
        }

        if(!empty($rendicionCodigoEntregaPendiente))
        {
            $montoTotalPendiente = $rendicionCodigoEntregaPendiente->total;
            $cantidadTotalPendiente = $rendicionCodigoEntregaPendiente->cantidad;
        }    
        
        $encabezado = RendicionEncabezado::leftJoin("rendicion_recaudadores", "rendicion_recaudadores.id", "=", "rendicion_encabezados.rendicion_recaudador_id")
                                                    ->where("rendicion_encabezados.id", "=", $this->idEncabezado)
                                                    ->first();

        $columnas = ColumnaNomina::getColumnasNominasRendicionRecaudador($encabezado->rendicion_recaudador_id, $encabezado->cobro_id, 'rendicion', ['base', 'actualizar'], 'rendiciones');

        $columnasWhere[] = "rendiciones.id";
        
        foreach($columnas as $columna)
        {
            $columnasWhere[] = "rendiciones.".$columna->nombre;
        }

        $infoEstados = Estado::leftJoin("estado_modulos", "estado_modulos.estado_id", "estados.id")
                                        ->select("estados.id", "estados.titulo")
                                        ->where("estado_modulos.modulo", "rendicion")
                                        ->orderBy("estados.titulo", "asc")
                                        ->get();

        $rendiciones = Rendicion::select($columnasWhere)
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

        return view('livewire.rendicion.detalle-dinamico', compact('infoEstados', 'rendiciones', 'columnas', 'encabezado', 'columnasWhere', 'montoTotal', 'cantidadTotal', 'montoTotalPendiente', 'cantidadTotalPendiente'));
    }
}