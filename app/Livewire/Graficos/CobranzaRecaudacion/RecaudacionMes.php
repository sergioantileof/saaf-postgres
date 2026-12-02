<?php

namespace App\Livewire\Graficos\CobranzaRecaudacion;

use App\Models\Banco;
use App\Models\Deuda;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\Attributes\Locked;

class RecaudacionMes extends Component
{
    public string $periodoActual;
    public int $cobroId;
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public string $graficoId;

    public string $titulo;
    public int $espacio;
    public int $alto;
    public string $fecha;
    public array $colores = [];

    public string $tituloX;
    public string $tituloY;
    public string $tipografico;

    public array $arrayGrafico;

    public function mount()
    {

        $bancos = Banco::orderBy("abreviado", "ASC")->get();
        foreach($bancos as $banco)
        {
            $matrizBancos[$banco->codigo] = ucwords($banco->abreviado);
        }
        
        $this->colores = ["#845adf", "#23b7e5", "#f5b849", "#49b6f5", "#e6533c"];
        $this->titulo = "Recaudación Por Banco Período {$this->periodoActual}";
        $this->espacio = 6;
        $this->alto = 500;
        $this->tituloX = "Período";
        $this->tituloY = "Cantidad";
        $this->tipografico = "bar";
        $this->graficoId = "grafico-recaudacion-mes";


        $select[] = "deudas.banco_debitador as label";
        $select[] = DB::raw("SUM(deudas.abono) as total");
        $select[] = DB::raw("COUNT(deudas.id) as cantidad");

        $groupBy[] = "deudas.banco_debitador";
        
        $orderBy[] = ["deudas.banco_debitador", "ASC"];

        $where[] = ["deudas.cobro_id", "=", $this->cobroId];
        $where[] = ["deudas.periodo", "=", $this->periodoActual];
        $where[] = ["deudas.estado_id", "=", 32];

        $Querys = Deuda::select($select)->where($where)->orderBy("deudas.banco_debitador", "ASC")->groupBy($groupBy)->get();


        if($Querys->count() > 0)
        {
            foreach($Querys as $Query)
            {
                    $this->arrayGrafico['campo'][] = (!array_key_exists(str_pad($Query->label, 3, "0", STR_PAD_LEFT), $matrizBancos)) ? "No Existe" : $matrizBancos[str_pad($Query->label, 3, "0", STR_PAD_LEFT)];
                    $this->arrayGrafico['cantidad'][] = $Query->cantidad;
                    $this->arrayGrafico['total'][] = $Query->total;
            }
        
        }else{

            $this->arrayGrafico = [];

        }
    }

    public function render()
    {
        return view('livewire.graficos.cobranza-recaudacion.recaudacion-mes');
    }
}
