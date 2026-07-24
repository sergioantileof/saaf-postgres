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

class RecaudacionGlobal extends Component
{

    protected User $user;
    public Cobro|Collection $nominas;
    public Subnomina|Collection $periodos;
    
    public array $colores = [];
    public ?int $tiempo = 0;
    public ?int $nomina;
    public ?string $periodoInicio;
    public ?string $periodoFin;
    public array $nominasIds = [];
    public string $visualizar = 'cantidad';

    public function mount()
    {

    }

    public function boot()
    {

        $userId = Auth::user()->id;
        $this->user = User::select("id", "name", "lastname", "rut", "dv", "requiere_filtro")->find($userId);

        $this->colores = ["#845adf", "#23b7e5", "#f5b849", "#1bddbd", "#e6533c"];

        $this->nominas = Cobro::where("panel", "=", "cobranza-recaudacion")->orderBy("id", "ASC")->get();
        $this->periodos = Subnomina::select("periodo")->orderBy("periodo", "ASC")->groupBy("periodo")->get();
        foreach($this->nominas as $nomina)
        {
            $this->nominasIds[] = $nomina->id;   
        }

    }    

    public function updatedTiempo(?int $tiempo)
    {
        $tiempo = (empty($tiempo)) ? 0 : $tiempo-1;
        if($tiempo > 0)
        {
            $periodoFin = date('Y-m-01');
            $periodoInicio = date('Y-m-01', strtotime("-$tiempo month", strtotime($periodoFin)));
            $this->periodoInicio = $periodoInicio;
            $this->periodoFin = date('Y-m-t');            
        }else{
            $this->reset(['tiempo']);
            $this->periodoInicio = NULL;
            $this->periodoFin = NULL;
        }
    }    

    public function getQuery(): array
    {

        $arrayGrafico = [];
        $arrayGrafico1 = [];
        $where = [];
        $whereIn = false;

        $select[] = "deudas.periodo as label";
        $select[] = DB::raw("SUM(deudas.total) as total");
        $select[] = DB::raw("COUNT(deudas.id) as cantidad");

        $groupBy[] = "deudas.periodo";
        
        $orderBy[] = ["deudas.periodo", "ASC"];

        if(!empty($this->nomina))
        {
            $where[] = ["deudas.cobro_id", "=", $this->nomina];
        }else{
            $whereIn = true;
        }

        if(!empty($this->periodoInicio) && empty($this->periodoFin))
        {
            $where[] = ["deudas.periodo", "=", $this->periodoInicio];
        }elseif(!empty($this->periodoInicio) && !empty($this->periodoFin)){
            $where[] = ["deudas.periodo", ">=", $this->periodoInicio];
            $where[] = ["deudas.periodo", "<=", $this->periodoFin];
        }

        $where[] = ["deudas.estado_id", ">=", 1];
        
        if($this->user->requiere_filtro === '1')
        {
            $where[] = ["deudas.intermediario_rut", "=", $this->user->rut];
        }        

        $Querys = Deuda::select($select)
                        ->when(!empty($where), fn ($query) => 
                            $query->where($where)
                        )
                        ->when($whereIn === true, fn ($query) => 
                            $query->whereIn("deudas.cobro_id", $this->nominasIds)
                        )
                        ->orderBy("deudas.periodo", "ASC")
                        ->groupBy($groupBy)
                        ->get();
        
        if($Querys->count() > 0)
        {
            foreach($Querys as $Query)
            {
                $arrayGrafico1['campo'][] = $Query->label;
                $arrayGrafico1['cantidad'][] = $Query->cantidad;
                $arrayGrafico1['total'][] = $Query->total;
            }

            $arrayGrafico = [
                "series" => [
                    [
                        "name" => "Cantidad",
                        "data" => $arrayGrafico1['cantidad'],
                        "type" => "line",
                    ],
                    [
                        "name" => "Monto (MM)",
                        "data" => $arrayGrafico1['total'],
                        "type" => "bar",
                    ]
                ],
                "categorias" => $arrayGrafico1['campo']
            ];

        }

        return $arrayGrafico;
    }

    public function getQueryDevengoPeriodo(): array
    {

        $arrayGrafico = [];
        $arrayGrafico1 = [];
        $where = [];
        $whereIn = false;

        $select[] = "deudas.periodo";
        $select[] = "deudas.cobro_id";
        $select[] = DB::raw("SUM(deudas.total) as total");
        $select[] = DB::raw("COUNT(deudas.id) as cantidad");

        $groupBy[] = "deudas.periodo";
        $groupBy[] = "deudas.cobro_id";

        if(!empty($this->nomina))
        {
            $where[] = ["deudas.cobro_id", "=", $this->nomina];
        }else{
            $whereIn = true;
        }

        if(!empty($this->periodoInicio) && empty($this->periodoFin))
        {
            $where[] = ["deudas.periodo", "=", $this->periodoInicio];
        }elseif(!empty($this->periodoInicio) && !empty($this->periodoFin)){
            $where[] = ["deudas.periodo", ">=", $this->periodoInicio];
            $where[] = ["deudas.periodo", "<=", $this->periodoFin];
        }

        $where[] = ["deudas.estado_id", ">=", 1];
        
        if($this->user->requiere_filtro === '1')
        {
            $where[] = ["deudas.intermediario_rut", "=", $this->user->rut];
        }

        $periodos = [];

        $Querys = Deuda::select($select)
                        ->when(!empty($where), fn ($query) => 
                            $query->where($where)
                        )
                        ->when($whereIn === true, fn ($query) => 
                            $query->whereIn("deudas.cobro_id", $this->nominasIds)
                        )
                        ->orderBy("deudas.periodo", "ASC")
                        ->orderBy("deudas.cobro_id", "ASC")
                        ->groupBy($groupBy)
                        ->get();
        
        if($Querys->count() > 0)
        {
            foreach($Querys as $Query)
            {
                if(!in_array($Query->periodo, $periodos))
                {
                    $periodos[] = $Query->periodo;
                }
                if($this->visualizar === 'cantidad')
                {
                    $valor = $Query->cantidad;
                }elseif($this->visualizar === 'total')
                {
                    $valor = $Query->total;
                }elseif($this->visualizar === 'porcentaje')
                {
                    $valor = round(($Query->cantidad / 100), 2);          
                }
                $arrayGrafico1[$Query->nomina->titulo][] = $valor;
            }

            $series = [];

            foreach($arrayGrafico1 as $nomina => $datos)
            {
                $series[] = ["name" => ucwords($nomina), "data" => $datos];    
            }

            $arrayGrafico = [
                "series" => $series,
                "categorias" => $periodos
            ];

        }

        return $arrayGrafico;
    }

    public function getQueryEfectividad(): array
    {

        $arrayGrafico = [];
        $arrayGrafico1 = [];
        $where = [];
        $whereIn = false;

        $select[] = "deudas.periodo";
        $select[] = DB::raw("SUM(deudas.total) as total");
        $select[] = DB::raw("COUNT(deudas.id) as cantidad");

        $groupBy[] = "deudas.periodo";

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
    
                $select[] = DB::raw("(SELECT COUNT(d.id) FROM deudas d WHERE d.periodo = deudas.periodo AND d.estado_id = 32 AND d.intermediario_rut = {$this->user->rut}) AS cantidad_recauda");

            }else{

                $select[] = DB::raw("(SELECT COUNT(d.id) FROM deudas d WHERE d.periodo = deudas.periodo AND d.estado_id = 32) AS cantidad_recauda");

            }
                        
            $whereIn = true;

        }

        if(!empty($this->periodoInicio) && empty($this->periodoFin))
        {
            $where[] = ["deudas.periodo", "=", $this->periodoInicio];
        }elseif(!empty($this->periodoInicio) && !empty($this->periodoFin)){
            $where[] = ["deudas.periodo", ">=", $this->periodoInicio];
            $where[] = ["deudas.periodo", "<=", $this->periodoFin];
        }

        $where[] = ["deudas.estado_id", ">=", 1];

        if($this->user->requiere_filtro === '1')
        {
            $where[] = ["deudas.intermediario_rut", "=", $this->user->rut];
        }

        $Querys = Deuda::select($select)
                        ->when(!empty($where), fn ($query) => 
                            $query->where($where)
                        )
                        ->when($whereIn === true, fn ($query) => 
                            $query->whereIn("deudas.cobro_id", $this->nominasIds)
                        )
                        ->orderBy("deudas.periodo", "ASC")
                        //->orderBy("deudas.cobro_id", "ASC")
                        ->groupBy($groupBy)
                        ->get();
        
        if($Querys->count() > 0)
        {
            foreach($Querys as $Query)
            {
                $arrayGrafico1['campo'][] = $Query->periodo;
                $arrayGrafico1['cantidad'][] = $Query->cantidad;
                $arrayGrafico1['cantidad_recauda'][] = $Query->cantidad_recauda;
                $arrayGrafico1['efectividad'][] = round((($Query->cantidad_recauda / $Query->cantidad) * 100), 2);
                $arrayGrafico1['total'][] = $Query->total;
            }

            $arrayGrafico = [
                "series" => [
                    [
                        "name" => "Porcentaje",
                        "data" => $arrayGrafico1['efectividad'],
                        "type" => "bar",
                    ]
                ],
                "categorias" => $arrayGrafico1['campo']
            ];
        
        }

        return $arrayGrafico;
    }

    public function getQueryPie(): array
    {

        $arrayGrafico = [];
        $where = [];
        $whereIn = false;

        $select[] = "deudas.cobro_id";
        $select[] = DB::raw("SUM(deudas.total) as total");
        $select[] = DB::raw("COUNT(deudas.id) as cantidad");

        $groupBy[] = "deudas.cobro_id";
        
        $orderBy[] = ["deudas.periodo", "ASC"];

        if(!empty($this->nomina))
        {
            $where[] = ["deudas.cobro_id", "=", $this->nomina];
        }else{
            $whereIn = true;
        }

        if(!empty($this->periodoInicio))
        {
            $where[] = ["deudas.periodo", "=", $this->periodoInicio];
        }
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
                        // ->orderBy("deudas.periodo", "ASC")
                        ->groupBy($groupBy)
                        ->get();
        
        if($Querys->count() > 0)
        {
            foreach($Querys as $Query)
            {
                $arrayGrafico['campo'][] = ucwords($Query->nomina->titulo);
                $arrayGrafico['cantidad'][] = $Query->cantidad;
           }
        }

        return $arrayGrafico;
    }

    public function actualizar()
    {
        $this->render();
        $this->mount();
    }

    public function render()
    {
        $getQueryEfectividad = $this->getQueryEfectividad();
        $arrayGraficoDevengoPeriodo = $this->getQueryDevengoPeriodo();
        $arrayGrafico = $this->getQuery();
        $arrayGraficoPie = $this->getQueryPie();

        $this->dispatch('actualizarGrafico', datos:$arrayGrafico);
        $this->dispatch('actualizarGraficoPIE', datos:$arrayGraficoPie);
        $this->dispatch('actualizarGraficoDevengo', datos:$arrayGraficoDevengoPeriodo);
        $this->dispatch('actualizarGraficoEfectividad', datos:$getQueryEfectividad);

        return view('livewire.graficos.recaudaciones.recaudacion-global', compact('arrayGrafico', 'arrayGraficoPie', 'arrayGraficoDevengoPeriodo', 'getQueryEfectividad'));
    }
}
