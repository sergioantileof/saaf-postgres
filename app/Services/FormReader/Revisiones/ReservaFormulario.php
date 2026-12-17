<?php

namespace App\Services\FormReader\Revisiones;

use App\Models\Configuracion;
use App\Models\FormDocumentReserva;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Reserva de edición de un formulario: lo edita un solo usuario a la vez.
 *
 * - El primer usuario que abre el formulario lo toma por N minutos.
 * - Cada cambio (escribir en un campo, agregar/eliminar campos, guardar) renueva el plazo.
 * - Si no hay cambios en ese plazo la reserva vence y otro usuario puede tomarlo.
 * - Se libera al salir de la página, con el botón "Liberar" o al cerrar una revisión.
 *
 * Tomar es atómico (UPDATE condicionado + índice único), así dos usuarios que entran al mismo
 * tiempo no pueden quedar ambos como dueños.
 *
 * Plazo: tabla configuraciones, grupo form_reader_reserva, atributo minutos_inactividad
 * (de la empresa del usuario). Por defecto 5 minutos.
 */
class ReservaFormulario
{
    public const GRUPO = 'form_reader_reserva';

    public const MINUTOS_DEFECTO = 5;

    public const PROPIA = 'propia';
    public const OTRO = 'otro';
    public const LIBRE = 'libre';

    private static ?int $minutos = null;

    /**
     * Toma o renueva la reserva del documento para el usuario y devuelve el estado resultante.
     * Si la tiene otro usuario (vigente), no cambia nada y el estado es OTRO.
     *
     * @return array<string, mixed> ver estado()
     */
    public function tomar(int $documentoId, int $userId, ?string $token = null): array
    {
        try {
            $ahora = now();
            $expira = $ahora->copy()->addMinutes($this->minutos());
            $renovar = ['token' => $token, 'actividad_at' => $ahora, 'expira_at' => $expira, 'updated_at' => $ahora];

            // 1) Ya es mía (vigente o vencida sin que otro la tomara): sólo se renueva el plazo.
            $filas = FormDocumentReserva::where('form_document_id', $documentoId)
                ->where('user_id', $userId)
                ->update($renovar);

            // 2) Es de otro usuario pero venció: se toma. El WHERE se vuelve a evaluar al bloquear
            //    la fila, así que si dos usuarios lo intentan a la vez sólo uno lo consigue.
            if ($filas === 0) {
                $filas = FormDocumentReserva::where('form_document_id', $documentoId)
                    ->where(fn ($q) => $q->whereNull('expira_at')->orWhere('expira_at', '<=', $ahora))
                    ->update(['user_id' => $userId, 'tomado_at' => $ahora] + $renovar);
            }

            // 3) Nadie lo ha tomado: se crea la reserva (el índice único evita dos dueños).
            if ($filas === 0 && ! FormDocumentReserva::where('form_document_id', $documentoId)->exists()) {
                try {
                    FormDocumentReserva::create([
                        'form_document_id' => $documentoId,
                        'user_id' => $userId,
                        'token' => $token,
                        'tomado_at' => $ahora,
                        'actividad_at' => $ahora,
                        'expira_at' => $expira,
                    ]);
                } catch (UniqueConstraintViolationException $e) {
                    // Otro usuario la creó en el mismo instante: queda como suya.
                }
            }
        } catch (Throwable $e) {
            Log::error('[FormReader] Reserva: error al tomar el formulario. '.$e->getMessage(), ['document' => $documentoId, 'user_id' => $userId]);
        }

        return $this->estado($documentoId, $userId);
    }

    /**
     * Estado de la reserva para el usuario.
     *
     * @return array{estado: string, usuario: ?string, segundos: int, minutos: int, expira: ?string, era_mia: bool, clave: string}
     */
    public function estado(int $documentoId, int $userId): array
    {
        $minutos = $this->minutos();
        $base = ['estado' => self::LIBRE, 'usuario' => null, 'segundos' => 0, 'minutos' => $minutos, 'expira' => null, 'era_mia' => false, 'clave' => 'libre'];

        try {
            $reserva = FormDocumentReserva::with('user:id,name,lastname')
                ->where('form_document_id', $documentoId)
                ->first();

            if (! $reserva) {
                return $base;
            }

            $esMia = (int) $reserva->user_id === $userId;

            if (! $reserva->vigente()) {
                return ['era_mia' => $esMia] + $base;
            }

            return [
                'estado' => $esMia ? self::PROPIA : self::OTRO,
                'usuario' => $reserva->user ? trim(ucwords(mb_strtolower($reserva->user->name.' '.$reserva->user->lastname))) : 'otro usuario',
                'segundos' => max(0, (int) now()->diffInSeconds($reserva->expira_at, false)),
                'minutos' => $minutos,
                'expira' => $reserva->expira_at->timezone(config('app.timezone'))->format('H:i'),
                'era_mia' => $esMia,
                // Cambia con cada renovación: el componente Alpine se reinicia con el nuevo plazo.
                'clave' => $reserva->user_id.'-'.$reserva->expira_at->getTimestamp(),
            ];
        } catch (Throwable $e) {
            Log::error('[FormReader] Reserva: error al leer el estado. '.$e->getMessage(), ['document' => $documentoId]);

            return $base;
        }
    }

    /**
     * Libera la reserva si es del usuario. Con $token, sólo si la última renovación fue de esa
     * pestaña (al salir de una página no se libera lo que otra pestaña renovó después).
     */
    public function liberar(int $documentoId, int $userId, ?string $token = null): bool
    {
        try {
            return FormDocumentReserva::where('form_document_id', $documentoId)
                ->where('user_id', $userId)
                ->when($token !== null, fn ($q) => $q->where('token', $token))
                ->delete() > 0;
        } catch (Throwable $e) {
            Log::error('[FormReader] Reserva: error al liberar el formulario. '.$e->getMessage(), ['document' => $documentoId, 'user_id' => $userId]);

            return false;
        }
    }

    /** Minutos sin cambios antes de liberar el formulario (1 a 120). */
    public function minutos(): int
    {
        if (self::$minutos !== null) {
            return self::$minutos;
        }

        $minutos = self::MINUTOS_DEFECTO;

        try {
            // Configuracion filtra por la empresa del usuario conectado.
            $valor = Configuracion::query()
                ->where('grupo', self::GRUPO)
                ->where('atributo', 'minutos_inactividad')
                ->value('valor');

            if (is_numeric($valor) && (int) $valor >= 1 && (int) $valor <= 120) {
                $minutos = (int) $valor;
            }
        } catch (Throwable $e) {
            Log::warning('[FormReader] Reserva: no se pudo leer minutos_inactividad; se usan '.self::MINUTOS_DEFECTO.'. '.$e->getMessage());
        }

        return self::$minutos = $minutos;
    }
}
