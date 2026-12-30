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
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * Comprobante de la inscripción de tarjeta (Transbank Oneclick) en el flujo de contratación.
 *
 * SEGURIDAD (H-05 del informe de ethical hacking):
 *  - la página sólo se abre con el enlace firmado y con vencimiento que genera
 *    TransbankController::respuesta() (middleware "signed" en la ruta); cambiar los ids de la URL
 *    invalida la firma;
 *  - se verifica que el token de Transbank sea del usuario y de la suscripción indicados;
 *  - el codigo_acceso del usuario ya no es una propiedad pública (antes viajaba al navegador
 *    en el estado de Livewire): el enlace "Continúa la configuración" se arma en render();
 *  - los jobs de onboarding se despachan una sola vez por token (antes, en cada visita).
 */
class Comprobante extends Component
{
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public int $userId;
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public int $suscripcionId;
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public int $suscripcionTokenId;

    public User $user;
    public object $suscripcionMedioPago;
    public object $suscripcionToken;

    public function mount()
    {
        $this->user = User::findOrFail($this->userId);
        $this->suscripcionMedioPago = SuscripcionesMediosPago::with(['productoPlan', 'medioPago'])->findOrFail($this->suscripcionId);
        $this->suscripcionToken = SuscripcionesToken::findOrFail($this->suscripcionTokenId);

        // El token debe corresponder al usuario y a la suscripción de la URL.
        if ((int) $this->suscripcionToken->user_id !== (int) $this->userId
            || (int) $this->suscripcionToken->suscripcion_medio_pago_id !== (int) $this->suscripcionId) {
            Log::warning('Transbank: comprobante con ids que no corresponden al token', [
                'user_id' => $this->userId,
                'suscripcion_id' => $this->suscripcionId,
                'token_id' => $this->suscripcionTokenId,
                'ip' => request()->ip(),
            ]);
            abort(404);
        }

        // Una sola vez por token: Cache::add sólo guarda si la clave no existe.
        if ((int) $this->suscripcionToken->codigo_respuesta === 0
            && Cache::add('transbank:onboarding:token:'.$this->suscripcionTokenId, now()->toDateTimeString(), now()->addDays(30)))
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
        // Enlace de ingreso automático (de un solo uso: el login borra el código al usarlo).
        $codigo = User::where('id', '=', $this->userId)->value('codigo_acceso');
        $enlaceContinuar = ! empty($codigo)
            ? route('login').'?'.http_build_query(['ide' => $this->userId, 'cod' => $codigo])
            : route('login');

        return view('livewire.transbank.comprobante', compact('enlaceContinuar'));
    }
}
