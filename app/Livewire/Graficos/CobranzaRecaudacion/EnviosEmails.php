<?php

namespace App\Livewire\Graficos\CobranzaRecaudacion;

use Livewire\Component;

class EnviosEmails extends Component
{
    
    public object|null $totalEnvioCorreo;
    public object|null $totalEnvioCorreoAnterior;
    public object|null $totalEnvioCorreoLeido;
    public object|null $totalEnvioCorreoAnteriorLeido;
    public object|null $envioEmailSeguimientos;
    public object|null $seguimientosEntregas;
    public object|null $seguimientosLecturas;
    public int $cobroId;
    public array $colores1 = ["#23b7e5", "#f5b849", "#49b6f5", "#e6533c", "#845adf"];
    public array $colores2 = ["#49b6f5", "#e6533c", "#845adf", "#23b7e5", "#f5b849"];

    public array $arrayGrafico1 = [];
    public array $arrayGrafico2 = [];

    public function mount()
    {

        if($this->seguimientosEntregas->count() > 0)
        {
            foreach($this->seguimientosEntregas as $Query)
            {
                    $this->arrayGrafico1['campo'][] = $Query->campo;
                    $this->arrayGrafico1['cantidad'][] = $Query->cantidad;
            }
        
        }else{

            $this->arrayGrafico1 = [];

        }

        if($this->seguimientosLecturas->count() > 0)
        {
            foreach($this->seguimientosLecturas as $Query2)
            {
                    $this->arrayGrafico2['campo'][] = $Query2->campo;
                    $this->arrayGrafico2['cantidad'][] = $Query2->cantidad;
            }
        
        }else{

            $this->arrayGrafico2 = [];

        }        

    }

    public function render()
    {
        return view('livewire.graficos.cobranza-recaudacion.envios-emails');
    }
}
