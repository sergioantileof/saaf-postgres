<?php

namespace App\Livewire\Graficos\CobranzaRecaudacion;

use App\Models\Subnomina;
use Livewire\Component;
use Livewire\Attributes\Locked;

class EvolucionAsegurados extends Component
{
    
    public int $cobroId;
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public string $graficoId;

    public string $titulo;
    public int $espacio;
    public int $alto;
    public string $ancho;
    public string $fecha;
    public array $colores = [];

    public string $tituloX;
    public string $tituloY;
    public string $tipografico;

    public array $arrayGrafico;

    public function mount()
    {
        $this->colores = ["#845adf", "#23b7e5", "#f5b849", "#49b6f5", "#e6533c"];
        $this->titulo = "Evolución de Asegurados Mensual";
        $this->espacio = 6;
        $this->ancho = "w-50";
        $this->alto = 500;
        $this->tituloX = "Período";
        $this->tituloY = "Cantidad";
        $this->tipografico = "line";
        $this->graficoId = "grafico-evolucion-asegurados";

        $Querys = Subnomina::select("subnominas.periodo", "subnominas.cantidad", "subnominas.total", "subnominas.asegurados", "subnominas.polizas")
                                    ->where("subnominas.cobro_id", "=", $this->cobroId)
                                    ->orderBy("subnominas.periodo", "ASC")
                                    ->limit(12)                                    
                                    ->get();

        if($Querys->count() > 0)
        {
            foreach($Querys as $Query)
            {
                    $this->arrayGrafico['campo'][] = $Query->periodo;
                    $this->arrayGrafico['cantidad'][] = $Query->cantidad;
            }
        
        }else{

            $this->arrayGrafico = [];

        }
    }

    public function render()
    {
        return view('livewire.graficos.cobranza-recaudacion.evolucion-asegurados');
    }
}
