<?php

namespace App\Livewire\Graficos;

use App\Models\Deuda;
use App\Models\GraficoColumna;
use Livewire\Component;
use Livewire\Attributes\Locked;
use App\Support\SqlSeguro;

class GraficoTemplate extends Component
{

    public $totalColumnas;
    public $arrayGrafico = [];

    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $graficoId;
    public $tipografico;
    public $periodo;
    public $cobroId;
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $labelId;
    public $alto;
    public $espacio;
    public $titulo;
    public $tituloX;
    public $tituloY;
    public $tipoGrafico;
    public $colorString;
    public $colores = [];

    public function mount()
    {
        $graficoColumnas = GraficoColumna::getColunaGrafico($this->graficoId, 'deudas');
        $this->totalColumnas = $graficoColumnas->count();
        $Select = NULL;
        $Group =[];

        if($this->totalColumnas > 0)
        {

            foreach($graficoColumnas as $q => $graficoColumna)
            {
                    if($graficoColumna->categoria == 'atributo')
                    {
                            $NombreCampo = $graficoColumna->nombre .' as campo';
                            array_push($Group, $graficoColumna->nombre);
                    }else{
                            $NombreCampo = str_replace("[atributo]", $graficoColumna->nombre, $graficoColumna->categoria) .' as cantidad';
                    }
                    $Select .= ($q == 0) ? $NombreCampo : ", " . $NombreCampo;
            }

            $Querys = Deuda::selectRaw($Select)
                                ->where("deudas.cobro_id", "=", $this->cobroId)
                                ->where("deudas.periodo", "=", $this->periodo)
                                ->limit(45)
                                ->groupBy($Group)
                                ->get();

            foreach($Querys as $Query)
            {
                    $this->arrayGrafico['campo'][] = (empty($Query->campo)) ? 'Nd' : ucwords($Query->campo);
                    $this->arrayGrafico['cantidad'][] = $Query->cantidad;
            }

            if(!empty($this->colorString))
            {
                $coloresString = explode(",", $this->colorString);

                foreach($coloresString as $color)
                {
                    array_push($this->colores, '#'.$color);
                }

            }
      
        }else{

            $this->arrayGrafico = [];

        }
    }

    public function render()
    {
        return view('livewire.graficos.grafico-template');
    }
}