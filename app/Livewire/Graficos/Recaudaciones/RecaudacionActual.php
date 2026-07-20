<?php

namespace App\Livewire\Graficos\Recaudaciones;

use App\Models\Cobro;
use App\Models\Deuda;
use App\Models\Subnomina;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class RecaudacionActual extends Component
{

    protected User $user;
    public Cobro|Collection $nominas;
    public Subnomina|Collection $periodos;
    
    public array $colores = [];
    public ?int $rutIntermediario;
    public ?int $nomina;
    public ?string $periodoInicio;
    public ?string $periodoFin;
    public ?string $periodoInicioAnterior;
    public ?string $periodoFinAnterior;
    public array $nominasIds = [];
    public string $visualizar = 'cantidad';

    public array $nominasEfectividadActual = [];
    public array $nominasEfectividadAnterior = [];    

    public function mount()
    {
        $this->periodoInicio = date("Y-m-01");
        $this->periodoFin = date("Y-m-t");
    }

    public function boot()
    {
        $userId = Auth::user()->id;
        $this->user = User::select("id", "name", "lastname", "rut", "dv", "requiere_filtro")->find($userId);

        $this->colores = ["#845adf", "#23b7e5", "#f5b849", "#1bddbd", "#e6533c"];

        $this->nominas = Cobro::where("panel", "=", "cobranza-recaudacion")->orderBy("id", "ASC")->get();
        $this->periodos = Subnomina::select("periodo")->orderBy("periodo", "DESC")->groupBy("periodo")->get();
        foreach($this->nominas as $nomina)
        {
            $this->nominasIds[] = $nomina->id;   
        }       
    }    

    public function updatedPeriodoInicio(?string $fecha)
    {
        $this->periodoInicio = date('Y-m-01', strtotime($fecha));
        $this->periodoFin = date('Y-m-t', strtotime($fecha));
        $this->periodoInicioAnterior = date('Y-m-01', strtotime("-1 month", strtotime($fecha)));
        $this->periodoFinAnterior = date('Y-m-t', strtotime("-1 month", strtotime($fecha)));        
    }    

    public function getQueryEfectividadAgrupada(): array
    {

        $this->nominasEfectividadActual = [];
        $arrayGrafico1 = [];
        $where = [];
        $whereIn = false;

        $select[] = "deudas.cobro_id";
        $select[] = "deudas.periodo";
        $select[] = DB::raw("COUNT(deudas.id) as cantidad");

        $groupBy[] = "deudas.periodo";
        $groupBy[] = "deudas.cobro_id";

        if(!empty($this->nomina))
        {

            if($this->user->requiere_filtro === '1')
            {
    
                $select[] = DB::raw("(SELECT COUNT(d.id) FROM deudas d WHERE d.periodo = deudas.periodo AND d.estado_id = 32 AND d.cobro_id = {$this->nomina} AND d.intermediario_rut = {$this->user->rut}) AS cantidad_recauda");

            }else{

                $select[] = DB::raw("(SELECT COUNT(d.id) FROM deudas d WHERE d.periodo = deudas.periodo AND d.estado_id = 32 AND d.cobro_id = {$this->nomina}) AS cantidad_recauda");

            }

            $where[] = ["deudas.cobro_id", "=", $this->nomina];
        
        }else{

            if($this->user->requiere_filtro === '1')
            {
    
                $select[] = DB::raw("(SELECT COUNT(d.id) FROM deudas d WHERE d.periodo = deudas.periodo AND d.estado_id = 32 AND d.cobro_id = deudas.cobro_id AND d.intermediario_rut = {$this->user->rut}) AS cantidad_recauda");

            }else{

                $select[] = DB::raw("(SELECT COUNT(d.id) FROM deudas d WHERE d.periodo = deudas.periodo AND d.estado_id = 32 AND d.cobro_id = deudas.cobro_id) AS cantidad_recauda");

            }


            $whereIn = true;

        }

        $where[] = ["deudas.periodo", ">=", $this->periodoInicio];
        $where[] = ["deudas.periodo", "<=", $this->periodoFin];
        $where[] = ["deudas.estado_id", ">=", 1];
        
        if($this->user->requiere_filtro === '1')
        {
            $where[] = ["deudas.intermediario_rut", "=", $this->user->rut];
        }

        $Querys = Deuda::with(['nomina'])->select($select)
                        ->when(!empty($where), fn ($query) => 
                            $query->where($where)
                        )
                        ->when($whereIn === true, fn ($query) => 
                            $query->whereIn("deudas.cobro_id", $this->nominasIds)
                        )
                        ->orderBy("deudas.cobro_id", "ASC")
                        ->groupBy($groupBy)
                        ->get();

        if($Querys->count() > 0)
        {
            foreach($Querys as $Query)
            {
                $this->nominasEfectividadActual[$Query->cobro_id]["titulo"] = ucwords($Query->nomina->titulo);
                $this->nominasEfectividadActual[$Query->cobro_id]["efectividad"] = round((($Query->cantidad_recauda / $Query->cantidad) * 100), 2);
                $arrayGrafico1['campo'][] = ucwords($Query->nomina->titulo);
                $arrayGrafico1['efectividad'][] = round((($Query->cantidad_recauda / $Query->cantidad) * 100), 2);
            }
        }

        $arrayGrafico = [
            "series" => (isset($arrayGrafico1['efectividad'])) ? $arrayGrafico1['efectividad'] : NULL,
            "categorias" => (isset($arrayGrafico1['campo'])) ? $arrayGrafico1['campo'] : NULL
        ];        

        return $arrayGrafico;
    }

    public function getQueryEfectividadAgrupadaAnterior(): array
    {
        $this->nominasEfectividadAnterior = [];
        $arrayGrafico1 = [];
        $where = [];
        $whereIn = false;

        $select[] = "deudas.cobro_id";
        $select[] = "deudas.periodo";
        $select[] = DB::raw("COUNT(deudas.id) as cantidad");

        $groupBy[] = "deudas.periodo";
        $groupBy[] = "deudas.cobro_id";

        if(!empty($this->nomina))
        {

            if($this->user->requiere_filtro === '1')
            {
    
                $select[] = DB::raw("(SELECT COUNT(d.id) FROM deudas d WHERE d.periodo = deudas.periodo AND d.estado_id = 32 AND d.cobro_id = {$this->nomina} AND d.intermediario_rut = {$this->user->rut}) AS cantidad_recauda");

            }else{

                $select[] = DB::raw("(SELECT COUNT(d.id) FROM deudas d WHERE d.periodo = deudas.periodo AND d.estado_id = 32 AND d.cobro_id = {$this->nomina}) AS cantidad_recauda");

            }


            $where[] = ["deudas.cobro_id", "=", $this->nomina];
        
        }else{

            if($this->user->requiere_filtro === '1')
            {
    
                $select[] = DB::raw("(SELECT COUNT(d.id) FROM deudas d WHERE d.periodo = deudas.periodo AND d.estado_id = 32 AND d.cobro_id = deudas.cobro_id AND d.intermediario_rut = {$this->user->rut}) AS cantidad_recauda");

            }else{

                $select[] = DB::raw("(SELECT COUNT(d.id) FROM deudas d WHERE d.periodo = deudas.periodo AND d.estado_id = 32 AND d.cobro_id = deudas.cobro_id) AS cantidad_recauda");

            }


            $whereIn = true;

        }

        $this->periodoInicioAnterior = date('Y-m-01', strtotime("-1 month", strtotime($this->periodoInicio)));
        $this->periodoFinAnterior = date('Y-m-t', strtotime("-1 month", strtotime($this->periodoInicio)));

        $where[] = ["deudas.periodo", ">=", $this->periodoInicioAnterior];
        $where[] = ["deudas.periodo", "<=", $this->periodoFinAnterior];
        $where[] = ["deudas.estado_id", ">=", 1];
        
        if($this->user->requiere_filtro === '1')
        {
            $where[] = ["deudas.intermediario_rut", "=", $this->user->rut];
        }

        $Querys = Deuda::with(['nomina'])->select($select)
                        ->when(!empty($where), fn ($query) => 
                            $query->where($where)
                        )
                        ->when($whereIn === true, fn ($query) => 
                            $query->whereIn("deudas.cobro_id", $this->nominasIds)
                        )
                        ->orderBy("deudas.cobro_id", "ASC")
                        ->groupBy($groupBy)
                        ->get();

        if($Querys->count() > 0)
        {
            foreach($Querys as $Query)
            {
                $this->nominasEfectividadAnterior[$Query->cobro_id]["titulo"] = ucwords($Query->nomina->titulo);
                $this->nominasEfectividadAnterior[$Query->cobro_id]["efectividad"] = round((($Query->cantidad_recauda / $Query->cantidad) * 100), 2);
                $arrayGrafico1['campo'][] = ucwords($Query->nomina->titulo);
                $arrayGrafico1['efectividad'][] = round((($Query->cantidad_recauda / $Query->cantidad) * 100), 2);
            }
        }

        $arrayGrafico = [
            "series" => (isset($arrayGrafico1['efectividad'])) ? $arrayGrafico1['efectividad'] : NULL,
            "categorias" => (isset($arrayGrafico1['campo'])) ? $arrayGrafico1['campo'] : NULL
        ];        

        return $arrayGrafico;
    }    

    public function actualizar()
    {
        $this->render();
        $this->mount();
    }

    public function render()
    {

        $graficoEfectividadAgrupada = $this->getQueryEfectividadAgrupada();
        $graficoEfectividadAgrupadaAnterior = $this->getQueryEfectividadAgrupadaAnterior();  

        $this->dispatch('grafico-efectividad-agrupada', datos:$graficoEfectividadAgrupada);
        $this->dispatch('grafico-efectividad-agrupada-anterior', datos:$graficoEfectividadAgrupadaAnterior); 

        return view('livewire.graficos.recaudaciones.recaudacion-actual', compact('graficoEfectividadAgrupada', 'graficoEfectividadAgrupadaAnterior'));
    }
}
