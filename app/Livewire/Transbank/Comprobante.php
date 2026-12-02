<?php

namespace App\Livewire\Transbank;

use App\Jobs\OnboardingConfigCartola;
use App\Jobs\OnboardingConfigComunicacion;
use App\Jobs\OnboardingConfigEmailBandeja;
use App\Jobs\OnboardingConfigLlamadoAuditoria;
use App\Jobs\OnboardingConfigLlamadoNomina;
use App\Jobs\OnboardingConfigNomina;
use App\Jobs\OnboardingConfigRendicion;
use App\Jobs\OnboardingConfigWhatsappBandeja;
use App\Models\SuscripcionesMediosPago;
use App\Models\SuscripcionesToken;
use App\Models\User;
use Livewire\Component;
use Livewire\Attributes\Locked;

class Comprobante extends Component
{
    public int $userId;
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public int $suscripcionId;
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public int $suscripcionTokenId;
    public ?string $codigoAcceso;
    
    public User $user;
    public object $suscripcionMedioPago;
    public object $suscripcionToken;

    public function mount()
    {
        $this->user = User::find($this->userId);
        $this->codigoAcceso = $this->user->codigo_acceso;
        $this->suscripcionMedioPago = SuscripcionesMediosPago::with(['productoPlan', 'medioPago'])->find($this->suscripcionId);
        $this->suscripcionToken = SuscripcionesToken::find($this->suscripcionTokenId);
       
        if((int)$this->suscripcionToken->codigo_respuesta === 0)
        {
            OnboardingConfigNomina::dispatch($this->userId);
            OnboardingConfigCartola::dispatch($this->userId);
            OnboardingConfigComunicacion::dispatch($this->userId);
            OnboardingConfigRendicion::dispatch($this->userId);
            OnboardingConfigEmailBandeja::dispatch($this->userId);
            OnboardingConfigWhatsappBandeja::dispatch($this->userId);

            OnboardingConfigLlamadoNomina::dispatch($this->userId);
            OnboardingConfigLlamadoAuditoria::dispatch($this->userId);
        }

    }    

    public function render()
    {
        return view('livewire.transbank.comprobante');
    }
}
