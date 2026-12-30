<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;

/**
 * Inicio de sesión en dos pasos (SEGURIDAD, H-04 del informe de ethical hacking).
 *
 * Antes, el login llamaba a Auth::attempt(): la sesión quedaba iniciada ANTES de pedir el código
 * y bastaba con ir a /dashboard para saltarse el segundo factor. Ahora:
 *
 *  1. login() valida usuario y contraseña SIN iniciar sesión (Auth::validate) y, si el usuario
 *     tiene doble factor, guarda en la sesión sólo "usuario pendiente" (iniciar()).
 *  2. El código (correo, SMS o Google Authenticator) se verifica en el servidor contra ese
 *     usuario pendiente, con límite de intentos (intentoFallido / bloqueado).
 *  3. completar() recién entonces llama a Auth::login(), regenera la sesión y decide a dónde ir.
 *
 * El usuario pendiente vence a los MINUTOS minutos.
 */
final class LoginDobleFactor
{
    private const CLAVE = 'login_doble_factor';

    /** Minutos que dura el paso del código. */
    public const MINUTOS = 10;

    /** Intentos de código permitidos antes de volver a pedir la contraseña. */
    public const MAX_INTENTOS = 5;

    /** Deja al usuario como "pendiente del segundo factor" (no inicia sesión). */
    public static function iniciar(User $user, string $metodo): void
    {
        session()->put(self::CLAVE, [
            'user_id' => (int) $user->id,
            'metodo' => $metodo,
            'expira' => now()->addMinutes(self::MINUTOS)->getTimestamp(),
        ]);
        RateLimiter::clear(self::claveIntentos((int) $user->id));
    }

    /** Usuario pendiente del segundo factor, o null si no hay o venció. */
    public static function pendiente(?string $metodo = null): ?User
    {
        $datos = session(self::CLAVE);
        if (! is_array($datos) || empty($datos['user_id']) || (int) ($datos['expira'] ?? 0) < now()->getTimestamp()) {
            return null;
        }
        if ($metodo !== null && ($datos['metodo'] ?? null) !== $metodo) {
            return null;
        }

        return User::find((int) $datos['user_id']);
    }

    public static function metodo(): ?string
    {
        $datos = session(self::CLAVE);

        return is_array($datos) ? ($datos['metodo'] ?? null) : null;
    }

    /** Registra un código erróneo. Devuelve true si se agotaron los intentos (y limpia el paso). */
    public static function intentoFallido(User $user): bool
    {
        $clave = self::claveIntentos((int) $user->id);
        RateLimiter::hit($clave, self::MINUTOS * 60);

        if (RateLimiter::attempts($clave) >= self::MAX_INTENTOS) {
            Log::warning('Login: se agotaron los intentos del segundo factor', ['user_id' => $user->id, 'ip' => request()->ip()]);
            self::limpiar();

            return true;
        }

        return false;
    }

    /** true si el usuario ya agotó los intentos de código. */
    public static function bloqueado(User $user): bool
    {
        return RateLimiter::tooManyAttempts(self::claveIntentos((int) $user->id), self::MAX_INTENTOS);
    }

    /**
     * Inicia la sesión del usuario pendiente (ya verificado el código) y devuelve la URL de destino.
     */
    public static function completar(User $user, string $rutaDashboard = 'dashboard', string $rutaCambioPassword = 'users.cambio.password'): string
    {
        self::limpiar();
        RateLimiter::clear(self::claveIntentos((int) $user->id));

        return self::iniciarSesion($user, $rutaDashboard, $rutaCambioPassword);
    }

    /** Inicia la sesión (sin doble factor o después de él) y devuelve la URL de destino. */
    public static function iniciarSesion(User $user, string $rutaDashboard = 'dashboard', string $rutaCambioPassword = 'users.cambio.password'): string
    {
        $intended = session('url.intended');

        Auth::login($user);
        session()->regenerate();

        if ((string) $user->forzar_password === '1') {
            return route($rutaCambioPassword);
        }

        session()->forget('url.intended');

        return ! empty($intended) ? (string) $intended : route($rutaDashboard);
    }

    public static function limpiar(): void
    {
        session()->forget(self::CLAVE);
    }

    private static function claveIntentos(int $userId): string
    {
        return 'login-2fa:'.$userId;
    }
}
