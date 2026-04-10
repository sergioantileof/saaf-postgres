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
    public int $cobroId;

    public function render()
    {
        return view('livewire.graficos.cobranza-recaudacion.envios-emails');
    }
}
