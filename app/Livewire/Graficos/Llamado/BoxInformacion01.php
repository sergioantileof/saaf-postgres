<?php

namespace App\Livewire\Graficos\Llamado;

use App\Helpers\NumerosHelpers;
use App\Models\Deuda;
use App\Models\Subnomina;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class BoxInformacion01 extends Component
{

    public array $estados; 
    public string $cobro_id;
    public string $periodoActual;
    public string $periodoAnterior;
    public object $nomina;
    public string $campo1;
    public string $funcion2;
    public string $funcion3;

    public string $corredorF = '0';

    public int $porcentajeAvanceObjetivo;

    public ?int $tiempoPromedioAceptado;

    // Caja 1
    public int $polizasActual;
    public int $polizasAnterior;
    public int $polizasPorcentaje;
    public string $classP = "text-success";
    public string $signoP = "+";

    // Caja 2
    public int $totalActual;
    public int $totalAnterior;
    public int $totalPorcentaje;
    public string $classT = "text-success";
    public string $signoT = "+";

    // Caja 3
    public int $totalActual_T;
    public int $totalAnterior_T;
    public int $totalPorcentaje_T;
    public string $classTT = "text-success";
    public string $signoTT = "+";

    public function mount(array $estados, string $cobro_id, string $periodoActual, string $periodoAnterior, object $nomina, string $campo1, string $funcion2, string $funcion3)
    {
        $this->estados = $estados;
        $this->cobro_id = $cobro_id;
        $this->periodoActual = $periodoActual;
        $this->periodoAnterior = $periodoAnterior;
        $this->nomina = $nomina;

        $this->campo1 = $campo1;
        $this->funcion2 = $funcion2;
        $this->funcion3 = $funcion3;
    }

    public function boot()
    {

        $tiempoRespuestaAceptado = Deuda::select(
                                                DB::Raw("AVG(
                                                            CASE
                                                                    WHEN {$this->funcion2}(deudas.sla, -99) < 0 THEN ({$this->funcion3} - {$this->campo1})
                                                            ELSE deudas.sla
                                                            END
                                                        ) AS promedio")
                                                )
                                ->where("deudas.cobro_id", "=", $this->cobro_id)
                                ->first();

        $this->tiempoPromedioAceptado = (isset($tiempoRespuestaAceptado)) ? $tiempoRespuestaAceptado->promedio : 0;

        $subnominaUltima = Subnomina::select(
                                                DB::Raw("subnominas.periodo"),
                                                DB::Raw("SUM(subnominas.cantidad) as cantidad"),
                                                DB::Raw("SUM(subnominas.total) as total"),
                                                DB::Raw("SUM(subnominas.asegurados) as asegurados"),
                                                DB::Raw("SUM(subnominas.polizas) as polizas")
                                        )
                                        ->where("subnominas.cobro_id", "=", $this->cobro_id)
                                        ->where("subnominas.periodo", "=", $this->periodoActual)
                                        ->groupBy(DB::Raw("subnominas.periodo"))
                                        ->first();

        $subnominaAnterior = Subnomina::select(
                                                DB::Raw("subnominas.periodo"),
                                                DB::Raw("SUM(subnominas.cantidad) as cantidad"),
                                                DB::Raw("SUM(subnominas.total) as total"),
                                                DB::Raw("SUM(subnominas.asegurados) as asegurados"),
                                                DB::Raw("SUM(subnominas.polizas) as polizas")
                                        )
                                        ->where("subnominas.cobro_id", "=", $this->cobro_id)
                                        ->where("subnominas.periodo", "=", $this->periodoAnterior)
                                        ->groupBy(DB::Raw("subnominas.periodo"))
                                        ->first();

        $casosFinalizadosMesActual = Deuda::select(
                                                DB::Raw("COUNT(deudas.id) as cantidad"),
                                                DB::Raw("SUM(deudas.total) as total"),
                                        )
                                        ->where("deudas.cobro_id", "=", $this->cobro_id)
                                        ->where("deudas.periodo", "=", $this->periodoActual)
                                        ->whereIn("deudas.estado", $this->estados)
                                        ->first();

        $casosFinalizadosMesAnterior = Deuda::select(
                                                DB::Raw("COUNT(deudas.id) as cantidad"),
                                                DB::Raw("SUM(deudas.total) as total"),
                                        )
                                        ->where("deudas.cobro_id", "=", $this->cobro_id)
                                        ->where("deudas.periodo", "=", $this->periodoAnterior)
                                        ->whereIn("deudas.estado", $this->estados)
                                        ->first();

        $corredorF = (isset($corredor)) ? str_replace(" ", "-", $corredor) : 0;

        //Cantidad de Casos
        $this->classP = "text-success";
        $this->signoP = "+";
        $this->polizasActual = (isset($subnominaUltima->cantidad)) ? $subnominaUltima->cantidad : 0;
        $this->polizasAnterior = (isset($subnominaAnterior->cantidad)) ? $subnominaAnterior->cantidad : 0;
        $this->polizasPorcentaje = NumerosHelpers::porcentaje($this->polizasActual, $this->polizasAnterior);
        if($this->polizasPorcentaje < 0)
        {
            $this->classP = "text-danger";
            $this->signoP = "";
        }

        //Casos Finalizados CANTIDADES
        $this->classT = "text-success";
        $this->signoT = "+";
        $this->totalActual = (isset($casosFinalizadosMesActual->cantidad)) ? $casosFinalizadosMesActual->cantidad : 0;
        $this->totalAnterior = (isset($casosFinalizadosMesAnterior->cantidad)) ? $casosFinalizadosMesAnterior->cantidad : 0;
        $this->totalPorcentaje = NumerosHelpers::porcentaje($this->totalActual, $this->totalAnterior);
        if($this->totalPorcentaje < 0)
        {
            $this->classT = "text-danger";
            $this->signoT = "";
        }
        
        //Objetivo
        $this->porcentajeAvanceObjetivo = round(($this->totalActual/$this->polizasActual)*100, 1);
        
        //Casos Finalizados MONTOS
        $this->classTT = "text-success";
        $this->signoTT = "+";
        $this->totalActual_T = (isset($casosFinalizadosMesActual->total)) ? $casosFinalizadosMesActual->total : 0;
        $this->totalAnterior_T = (isset($casosFinalizadosMesAnterior->cantidad)) ? $casosFinalizadosMesAnterior->cantidad : 0;
        $this->totalPorcentaje_T = NumerosHelpers::porcentaje($this->totalActual_T, $this->totalAnterior_T);
        if($this->totalPorcentaje_T < 0)
        {
            $this->classTT = "text-danger";
            $this->signoTT = "";
        }

    }
    
    public function render()
    {
        return view('livewire.graficos.llamado.box-informacion01');
    }
}
