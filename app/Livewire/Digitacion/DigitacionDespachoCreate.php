<?php

namespace App\Livewire\Digitacion;

use App\Models\Cobro;
use Livewire\Attributes\Url;
use Livewire\Component;

class DigitacionDespachoCreate extends Component
{

    #[Url(as: 're', except: NULL)]
    public string|null $rutEmpresa = NULL;

    public object $nominas;

    public function mount()
    {
        $this->nominas = Cobro::all();
    }

    public function crearDespacho()
    {
        // Funcionalidad pendiente de implementar (antes: dd()).
        $this->dispatch('alerta', titulo: 'La creación de despachos aún no está disponible.', icono: 'info');
    }

    public function render()
    {
        return view('livewire.digitacion.digitacion-despacho-create');
    }
}
