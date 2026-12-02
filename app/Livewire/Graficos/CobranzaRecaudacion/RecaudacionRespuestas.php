<?php

namespace App\Livewire\Graficos\CobranzaRecaudacion;

use App\Models\Codigo;
use App\Models\Deuda;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\Attributes\Locked;

class RecaudacionRespuestas extends Component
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
        $matrizCodigos = [];
        $codigos = Codigo::orderBy("codigo", "ASC")->get();
        foreach($codigos as $codigo)
        {
            $matrizCodigos[$codigo->codigo] = ucwords($codigo->titulo);
        }

        $this->colores = ["#845adf", "#23b7e5", "#f5b849", "#49b6f5", "#e6533c"];
        $this->titulo = "Códigos de Respuestas de Recaudación";
        $this->espacio = 8;
        $this->alto = 500;
        $this->tituloX = "Período";
        $this->tituloY = "Cantidad";
        $this->tipografico = "line";
        $this->graficoId = "grafico-recaudacion-respuestas";


        $select[] = "deudas.codigo_respuesta_1 as label";
        $select[] = DB::raw("SUM(deudas.abono) as total");
        $select[] = DB::raw("COUNT(deudas.id) as cantidad");

        $groupBy[] = "deudas.codigo_respuesta_1";
        
        $orderBy[] = ["deudas.codigo_respuesta_1", "ASC"];

        $where[] = ["deudas.cobro_id", "=", $this->cobroId];
        $where[] = ["deudas.periodo", "=", $this->periodoActual];
        //$where[] = ["deudas.estado_id", "=", 7];

        $Querys = Deuda::select($select)->where($where)->orderBy("deudas.codigo_respuesta_1", "ASC")->groupBy($groupBy)->get();


        if($Querys->count() > 0)
        {
            foreach($Querys as $Query)
            {
                    $this->arrayGrafico['campo'][] = (array_key_exists($Query->label, $matrizCodigos)) ?  $matrizCodigos[$Query->label] : "No Existe";
                    $this->arrayGrafico['cantidad'][] = $Query->cantidad;
                    $this->arrayGrafico['total'][] = $Query->total;
            }
        
        }else{

            $this->arrayGrafico = [];

        }
    }

    public function render()
    {
        return view('livewire.graficos.cobranza-recaudacion.recaudacion-respuestas');
    }
}
