<?php

namespace App\Livewire\Graficos\Llamado;

use App\Models\Deuda;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class ZonaTabla02 extends Component
{
    
    public string $motorDB;
    public int $cobro_id;
    public int $subnominaId;

    public object $queryTramos;
    public array $tramos;

    public function mount(int $cobro_id, int $subnominaId)
    {
        $this->cobro_id = $cobro_id;
        $this->subnominaId = $subnominaId;
    }

    public function boot()
    {

        $this->motorDB = config("database.default");

        $tramoString = "tramo_1 => Año 1,tramo_2 = Año 2,tramo_3 => Año 3,tramo_4 = Año 4,tramo_5 = Año 5,tramo_6 => Año 6+";

        $this->tramos = collect(explode(',', $tramoString))
            ->mapWithKeys(function (string $item) {
                [$key, $value] = array_map('trim', preg_split('/=>?/', $item, 2));
                return [$key => $value];
            })->all();


        $funcion1 = "TIMESTAMPDIFF(YEAR, deudas.fecha_2, deudas.periodo)";
        if($this->motorDB === 'pgsql')
        {
            $funcion1 = "TIMESTAMPDIFF(YEAR, deudas.fecha_2, deudas.periodo)";
        }
        
        $queryCalculoTramos = Deuda::query()
                            ->select(
                                "deudas.id", 
                                DB::raw("$funcion1 AS tiempo"),
                                DB::raw("CASE
                                    WHEN $funcion1 <= 1 THEN 'tramo_1'	
                                    WHEN $funcion1 <= 2 THEN 'tramo_2'
                                    WHEN $funcion1 <= 3 THEN 'tramo_3'
                                    WHEN $funcion1 <= 4 THEN 'tramo_4'
                                    WHEN $funcion1 <= 5 THEN 'tramo_5'
                                    WHEN $funcion1 > 5 THEN 'tramo_6'
                                END AS tramo_tiempo"
                            ))
                            ->where("deudas.subnomina_id", "=", $this->subnominaId)
                            ->where("deudas.cobro_id", "=", $this->cobro_id);

        $queryTramos = DB::query()
                            ->select('subconsulta.tramo_tiempo', DB::raw('COUNT(*) AS cantidad'))
                            ->fromSub($queryCalculoTramos, 'subconsulta')
                            ->groupBy('tramo_tiempo')
                            ->orderBy('tramo_tiempo', 'asc')
                            ->get();

        $total = $queryTramos->sum('cantidad');
    
        $this->queryTramos = $queryTramos->map(function ($item) use ($total){
            $item->porcentaje = ($total > 0) ? round($item->cantidad * 100 / $total, 2) : 0;
            $item->tramo_tiempo = (array_key_exists($item->tramo_tiempo, $this->tramos)) ? $this->tramos[$item->tramo_tiempo] : "No Definido";
            return $item;
        });
                
    }
    public function render()
    {
        return view('livewire.graficos.llamado.zona-tabla02');
    }
}
