<?php

namespace App\Livewire\Concerns;

use Illuminate\Support\Facades\Log;

/**
 * Verificación de permisos dentro de las acciones de un componente Livewire.
 *
 * Una acción (wire:click) se puede invocar desde la consola del navegador aunque el
 * botón esté oculto con @can. Por eso cada acción protegida llama, al comenzar, a:
 *
 *     $this->exigirPermiso('permiso.a', 'permiso.b');   // basta con uno
 *
 * Respeta el mismo modo que el middleware de rutas (SEGURIDAD_PERMISOS_MODO):
 * en "registrar" solo deja constancia en el log; en "bloquear" responde 403.
 */
trait VerificaPermisos
{
    protected function exigirPermiso(string ...$permisos): void
    {
        $modo = (string) config('seguridad.permisos.modo', 'registrar');
        if ($modo === 'desactivado' || $permisos === []) {
            return;
        }

        $usuario = auth()->user();

        try {
            foreach ($permisos as $permiso) {
                if ($usuario?->can($permiso)) {
                    return;
                }
            }
        } catch (\Throwable $e) {
            Log::error('VerificaPermisos: '.$e->getMessage(), ['componente' => static::class]);

            return;
        }

        $accion = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 2)[1]['function'] ?? '?';
        Log::warning('Permisos: acción Livewire '.($modo === 'bloquear' ? 'denegada' : 'que se denegaría (modo registrar)'), [
            'componente' => static::class,
            'accion' => $accion,
            'permisos' => $permisos,
            'usuario_id' => $usuario?->id,
        ]);

        if ($modo === 'bloquear') {
            abort(403, 'No tiene permiso para realizar esta acción.');
        }
    }
}
