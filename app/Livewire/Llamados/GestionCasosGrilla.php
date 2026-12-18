<?php

namespace App\Livewire\Llamados;

use App\Exports\LlamadosCasosGestionExport;
use App\Models\Agrupador;
use App\Models\Bitacora;
use App\Models\Cobro;
use App\Models\Deuda;
use App\Models\Subnomina;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Url;
use Livewire\WithPagination;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class GestionCasosGrilla extends Component
{

    use WithPagination;

    private int $registrosPagina = 15;

    // Las propiedades tipadas deben tener valor inicial: si no, PHP lanza
    // "must not be accessed before initialization" al leerlas antes de que se asignen.
    public ?int $rut = null;
    public ?string $poliza = null;
    public ?string $razonSocial = null;

    #[Url(as: 'e', except: NULL)]
    public ?string $estado = null;

    #[Url(as: 'm', except: NULL)]
    public ?string $motivo = null;

    #[Url(as: 'ni', except: NULL)]
    public ?int $nominaId = NULL;

    #[Url(as: 'sni', except: NULL)]
    public ?int $subnominaId = NULL;

    public object $estados;
    public object $motivos;
    public object $nominas;
    public ?object $subnominas = null;
    public ?object $bitacoras = null;

    public array $deudasIds = [];

    public function mount()
    {

    }

    /**
     * Listas de los filtros. booted() (y no boot()) para que en la primera carga ya estén
     * aplicados los filtros que vienen en la URL (?ni=, ?sni=, ?e=).
     */
    public function booted()
    {
        $this->nominas = Cobro::where("categoria", "=", "campaña")->get();
        $this->estados = Deuda::select("deudas.estado")->distinct("deudas.estado")->orderBy("deudas.estado", "asc")->get();
        $this->motivos = $this->generarQueryMotivos($this->nominaId, $this->subnominaId, $this->estado);

        if(!empty($this->nominaId))
        {
            $this->subnominas = Subnomina::where("cobro_id", "=", $this->nominaId)->where("estado_id", "=", 1)->get();
            $this->estados = Deuda::select("deudas.estado")->where("deudas.cobro_id", "=", $this->nominaId)->distinct("deudas.estado")->orderBy("deudas.estado", "asc")->get();
        }

    }

    public function updatedNominaId(?int $value)
    {
        if(!empty($value))
        {
            $this->subnominas = Subnomina::where("cobro_id", "=", $value)->where("estado_id", "=", 1)->get();
            $this->estados = Deuda::select("deudas.estado")->where("deudas.cobro_id", "=", $value)->distinct("deudas.estado")->orderBy("deudas.estado", "asc")->get();
            $this->motivos = Deuda::select("deudas.motivo")->where("deudas.cobro_id", "=", $value)->distinct("deudas.motivo")->orderBy("deudas.motivo", "asc")->get();            
        }
    }

    public function updatedSubnominaId(?int $value)
    {
        if(!empty($value))
        {
            $this->estados = Deuda::select("deudas.estado")->where("deudas.subnomina_id", "=", $value)->distinct("deudas.estado")->orderBy("deudas.estado", "asc")->get();
            $this->motivos = $this->generarQueryMotivos($this->nominaId, $value, NULL);
        }
    }    

    public function updatedEstado(?string $value)
    {
        $this->motivos = $this->generarQueryMotivos($this->nominaId, $this->subnominaId, $value);
    }

    public function mostrarBitacora(int $idDeuda)
    {

        $this->bitacoras = Bitacora::where('modulo_id', $idDeuda)
                                ->where('modulo_type', '=', Deuda::class)
                                ->whereIn('modulo', ['seguimiento', 'requerimiento'])
                                ->orderBy('id', 'DESC')
                                ->get();

        $this->dispatch("modal", id:"visualizarBitacorasModal", estado:"show");

    }

    public function gestionarCasos()
    {

        $deudasIds = $this->deudasIds;

        if(count($deudasIds) > 0)
        {

            $this->bitacoras = Deuda::whereIn('id', $deudasIds)->get();
            $this->dispatch("modal", id:"gestionarCasosModal", estado:"show");
            
        }else{
            
            $this->dispatch("alerta", titulo:"Gestión de Casos", texto:"Debes seleccionar a lo menos 1 registro", icono:"error");

        }
    }    

    /* QUERIES */
    public function generarQueryMotivos(?int $nomina, ?int $subnomina, ?string $estado)
    {
        return Deuda::select("deudas.motivo")
                        ->when(!empty($nomina), function($query) use($nomina){
                            $query->where("deudas.cobro_id", "=", $nomina);
                        })
                        ->when(!empty($subnomina), function($query) use($subnomina){
                            $query->where("deudas.subnomina_id", "=", $subnomina);
                        })                         
                        ->when(!empty($estado), function($query) use($estado){
                            $query->where("deudas.estado", "=", $estado);
                        })
                        ->distinct("deudas.motivo")
                        ->orderBy("deudas.motivo", "asc")->get();
    }

    public function generarQueryResumen(): Collection
    {
        $resumenEstados = Deuda::select(DB::Raw("estado"), DB::Raw("COUNT(id) as cantidad"))
                        ->where("categoria", "=", "campaña")
                        ->whereRelation("subnomina", "estado_id", "=", "1")
                        ->when(!empty($this->rut), function($query){
                            $query->where("deudas.rut", "=", $this->rut);
                        })
                        ->when(!empty($this->poliza), function($query){  
                            $query->where("deudas.poliza", "=", $this->poliza);
                        })
                        ->when(!empty($this->estado), function($query){  
                            $query->where("deudas.estado", "=", $this->estado);
                        })
                        ->when(!empty($this->nominaId), function($query){  
                            $query->where("deudas.cobro_id", "=", $this->nominaId);
                        })
                        ->when(!empty($this->subnominaId), function($query){  
                            $query->where("deudas.subnomina_id", "=", $this->subnominaId);
                        })                                               
                        ->when(!empty($this->razonSocial), function($query){  
                            $query->where("deudas.razon_social", "LIKE", "%".$this->razonSocial."%");
                        })
                        ->groupBy("estado")
                        ->orderBy("estado", "asc")
                        ->get();

        $matrizResumenEstados = [];

        foreach($resumenEstados as $resumenEstado)
        {
            $matrizResumenEstados[$resumenEstado->estado] = $resumenEstado->cantidad;
        }

        return collect($matrizResumenEstados);
    }

    public function generarQueryDetalleExcel()
    {
        return Deuda::with(['subnomina', 'nomina'])
                    ->where("categoria", "=", "campaña")
                    ->where("estado", "!=", "pendiente")
                    ->whereRelation("subnomina", "estado_id", "=", "1")
                    ->when(count($this->deudasIds) > 0, function($query){
                        $query->whereIn("deudas.id", $this->deudasIds);
                    })
                    ->when(!empty($this->rut), function($query){
                        $query->where("deudas.rut", "=", $this->rut);
                    })
                    ->when(!empty($this->poliza), function($query){  
                        $query->where("deudas.poliza", "=", $this->poliza);
                    })
                    ->when(!empty($this->estado), function($query){  
                        $query->where("deudas.estado", "=", $this->estado);
                    })
                    ->when(!empty($this->motivo), function($query){  
                        $query->where("deudas.motivo", "=", $this->motivo);
                    })
                    ->when(!empty($this->nominaId), function($query){  
                        $query->where("deudas.cobro_id", "=", $this->nominaId);
                    })
                    ->when(!empty($this->subnominaId), function($query){  
                        $query->where("deudas.subnomina_id", "=", $this->subnominaId);
                    })
                    ->when(!empty($this->razonSocial), function($query){  
                        $query->where("deudas.razon_social", "LIKE", "%".$this->razonSocial."%");
                    })
                    ->orderBy("id", "asc")
                    ->get();
    }  

    public function generarQueryDetalle()
    {
        return Deuda::with(['contactoscelular', 'contactoscelularnuevos', 'subnomina', 'nomina'])
                        ->where("categoria", "=", "campaña")
                        ->where("estado", "!=", "pendiente")
                        ->whereRelation("subnomina", "estado_id", "=", "1")
                        ->when(!empty($this->rut), function($query){
                            $query->where("deudas.rut", "=", $this->rut);
                        })
                        ->when(!empty($this->poliza), function($query){  
                            $query->where("deudas.poliza", "=", $this->poliza);
                        })
                        ->when(!empty($this->estado), function($query){  
                            $query->where("deudas.estado", "=", $this->estado);
                        })
                        ->when(!empty($this->motivo), function($query){  
                            $query->where("deudas.motivo", "=", $this->motivo);
                        })                        
                        ->when(!empty($this->nominaId), function($query){  
                            $query->where("deudas.cobro_id", "=", $this->nominaId);
                        })
                        ->when(!empty($this->subnominaId), function($query){  
                            $query->where("deudas.subnomina_id", "=", $this->subnominaId);
                        })                                               
                        ->when(!empty($this->razonSocial), function($query){  
                            $query->where("deudas.razon_social", "LIKE", "%".$this->razonSocial."%");
                        })
                        ->orderBy("id", "asc")
                        ->paginate($this->registrosPagina);
    }    

    public function exportarExcel()
    {
        $datos = $this->generarQueryDetalleExcel();
        return Excel::download(new LlamadosCasosGestionExport($datos), "DetalleCasos_" . date("YdmHis") . ".xlsx");
    }

    public function resetearFiltros(): void
    {
        $this->reset(["rut", "poliza", "razonSocial", "estado", "motivo", "nominaId", "subnominaId", "subnominas"]);
    }

    public function filtrar(): void
    {
        $this->render();
    }

    public function render()
    {

        $resumenEstados = $this->generarQueryResumen();
        $totalGrupoContactados = $resumenEstados->only(["contacto-directo", "contacto-indirecto"])->sum();
        $totalGrupoRevision = $resumenEstados->only(["revisión"])->sum();
        $totalGrupoSinGestion = $resumenEstados->only(["contacto-erróneo", "corta-llamado", "no-contesta", "reprogramado", "sin-contacto"])->sum();
        $totalGrupoFinalizados = $resumenEstados->only(["pagado", "regularización interna", "anulada", "excluir"])->sum();
        $datos = $this->generarQueryDetalle();

        return view('livewire.llamados.gestion-casos-grilla', [
                                                                'datos' => $datos, 
                                                                'resumenEstados' => $resumenEstados,
                                                                'totalGrupoContactados' => $totalGrupoContactados,
                                                                'totalGrupoRevision' => $totalGrupoRevision,
                                                                'totalGrupoSinGestion' => $totalGrupoSinGestion,
                                                                'totalGrupoFinalizados' => $totalGrupoFinalizados,
                                                            ]);
    }
}
