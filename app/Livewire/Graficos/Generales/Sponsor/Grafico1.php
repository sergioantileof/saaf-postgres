<?php

namespace App\Livewire\Graficos\Generales\Sponsor;

use App\Models\AuditoriasDetalle;
use App\Models\Deuda;
use App\Models\Subnomina;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\Attributes\Locked;

class Grafico1 extends Component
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
        $this->tituloHtml = 'Nóminas Procesadas';
        $this->espacio = 3;
        $this->espacioMD = 3*2;
        $this->alto = 500;
        $this->apilar = false;
        $this->tituloX = "Período";
        $this->tituloY = "Cantidad";
        $this->tipografico = "donut";

        $Querys = Subnomina::leftJoin("estados", "estados.id", "=", "subnominas.estado_id")
                        ->select(
                                "estados.titulo as valor",
                                "subnominas.estado_id",
                                DB::Raw("COUNT(subnominas.id) as cantidad"),
                        )
                        ->whereBetween("subnominas.created_at", [$this->periodoInicio . " 00:00:00", $this->periodoFinal . " 23:59:59"])->groupBy("estados.titulo", "subnominas.estado_id")
                        ->get();


        $this->totalRegistros = $Querys->count();

        $sumaEstados = 0;

        if($this->totalRegistros > 0)
        {
            foreach($Querys as $Query)
            {
                    $this->arrayGrafico['campo'][] = ucwords($Query->valor);
                    $this->arrayGrafico['cantidad'][] = $Query->cantidad;
                    $sumaEstados += $Query->cantidad;
            }

                $this->arrayGrafico['campo'][] = "No Procesados";
                $this->arrayGrafico['cantidad'][] = $this->nominasCantidad - $sumaEstados;
       
        }else{

            $this->arrayGrafico = [];

        }

    }

    public function render()
    {
        return view('livewire.graficos.generales.sponsor.grafico1');
    }
}
