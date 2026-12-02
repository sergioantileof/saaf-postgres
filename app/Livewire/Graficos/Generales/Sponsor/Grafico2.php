<?php

namespace App\Livewire\Graficos\Generales\Sponsor;

use App\Models\Subnomina;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\Attributes\Locked;

class Grafico2 extends Component
{

    public $periodoInicio;
    public $periodoFinal;
    public int $nominasCantidad;

    public $indice;
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $idContenedor;
    public $titulo;
    public $tituloHtml;
    public $espacio;
    public $espacioMD;
    public $alto;
    public $apilar;
    public $msjY;
    public $msjX;

    public $cobroId;
    public $fecha;
    public $colores = [];

    public $tituloX;
    public $tituloY;
    public $tipografico;

    public $arrayGrafico;

    public $totalRegistros;

    public $periodoActual;

    public function mount()
    {
        $arrayColores = ["#845adf", "#f5b849", "#9ee69dff", "#e6533c", "#a5e63cff", "#23b7e5", "#b5e48fff", "#df75d1ff", "#508513ff"];
        shuffle($arrayColores);
        
        $this->msjY = "Clientes";
        $this->msjX = "Periodo";        
        $this->idContenedor = "grafico".$this->indice;
        $this->colores = $arrayColores;
        $this->titulo = NULL;
        $this->tituloHtml = 'Períodos Procesadas';
        $this->espacio = 6;
        $this->espacioMD = $this->espacio * 2;
        $this->alto = 500;
        $this->apilar = false;
        $this->tituloX = "Períodos";
        $this->tituloY = "Cantidad";
        $this->tipografico = "bar";

        $Querys = Subnomina::select(
                            "subnominas.periodo as valor",
                            DB::Raw("COUNT(subnominas.id) as cantidad"),
                    )
                    ->whereBetween("subnominas.created_at", [$this->periodoInicio . " 00:00:00", $this->periodoFinal . " 23:59:59"])->groupBy("subnominas.periodo")
                    ->get();

        $this->totalRegistros = $Querys->count();

        $sumaEstados = 0;

        if($this->totalRegistros > 0)
        {
            foreach($Querys as $Query)
            {
                    $this->arrayGrafico['campo'][] = ucwords($Query->valor);
                    $this->arrayGrafico['cantidad'][] = $Query->cantidad;
            }
       
        }else{

            $this->arrayGrafico = [];

        }

    }

    public function render()
    {
        return view('livewire.graficos.generales.sponsor.grafico2');
    }
}
