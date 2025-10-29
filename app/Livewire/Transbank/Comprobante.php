<?php

namespace App\Livewire\Transbank;

use App\Models\SuscripcionesMediosPago;
use App\Models\SuscripcionesToken;
use App\Models\User;
use Livewire\Component;

class Comprobante extends Component
{
    public $userId;
    public $suscripcionId;
    public $suscripcionTokenId;
    public $codigoAcceso;
    
    public $user;
    public $suscripcionMedioPago;
    public $suscripcionToken;

    public function mount()
    {
        $this->user = User::find($this->userId);
        $this->codigoAcceso = $this->user->codigo_acceso;
        $this->suscripcionMedioPago = SuscripcionesMediosPago::with(['productoPlan', 'medioPago'])->find($this->suscripcionId);
        $this->suscripcionToken = SuscripcionesToken::find($this->suscripcionTokenId);
    }    

    public function render()
    {
        return view('livewire.transbank.comprobante');
    }
}
