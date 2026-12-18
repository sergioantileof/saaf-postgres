{{--
    Reserva de edición del formulario (un usuario a la vez). Requiere $reserva y $document.
    - propia: cuenta regresiva; cada cambio renueva el plazo (componente Alpine frReserva en
      form-reader.js). Al salir de la página se libera con navigator.sendBeacon.
    - otro:   sólo lectura; se revisa cada 15 s si quedó libre.
    - libre:  botón para tomarlo.
    - sin_permiso: el usuario no está habilitado en proceso_users para editar: sólo visualiza.
    $reserva es null cuando el documento está finalizado (no hay nada que reservar).
--}}
@if ($reserva)
    @if ($reserva['estado'] === \App\Services\FormReader\Revisiones\ReservaFormulario::SIN_PERMISO)
        <div class="fr-alert fr-alert-info fr-reserva" wire:key="reserva-sin-permiso">
            <span>👁 Sólo visualización: su usuario no está habilitado para tomar y editar formularios
                (proceso {{ $reserva['proceso'] }} en el menú Usuarios Procesos).
                @if ($reserva['editando'])
                    Actualmente lo está editando <strong>{{ $reserva['editando'] }}</strong>.
                @endif
            </span>
        </div>
    @elseif ($reserva['estado'] === \App\Services\FormReader\Revisiones\ReservaFormulario::PROPIA)
        <div class="fr-alert fr-alert-success fr-reserva" wire:key="reserva-{{ $reserva['clave'] }}"
             x-data="frReserva"
             data-segundos="{{ $reserva['segundos'] }}"
             data-clave="{{ $reserva['clave'] }}"
             data-url="{{ route('form-reader.liberar-reserva', $document) }}"
             data-token="{{ $reservaToken }}"
             data-csrf="{{ csrf_token() }}"
             x-on:input.window="actividad"
             x-on:change.window="actividad"
             x-on:pagehide.window="salir"
             x-on:pageshow.window="volver">
            <span>✎ Usted tiene este formulario tomado para editar. Si no registra cambios se liberará en
                <strong x-text="tiempo">{{ gmdate('i:s', $reserva['segundos']) }}</strong>.</span>
            <button type="button" class="fr-btn fr-btn-sm fr-btn-soft-secondary" wire:click="liberarReserva"
                    wire:confirm="Otro usuario podrá tomar el formulario y se descartarán los cambios que no haya guardado. ¿Liberar?">Liberar</button>
        </div>
    @elseif ($reserva['estado'] === \App\Services\FormReader\Revisiones\ReservaFormulario::OTRO)
        <div class="fr-alert fr-alert-warning fr-reserva" wire:key="reserva-{{ $reserva['clave'] }}"
             wire:poll.15s="verificarReserva('{{ $reserva['clave'] }}')">
            <span>🔒 <strong>{{ $reserva['usuario'] }}</strong> está editando este formulario: sólo puede visualizarlo.
                Si no registra cambios, se liberará a las {{ $reserva['expira'] }} (esta página se actualiza sola).</span>
        </div>
    @elseif ($reserva['estado'] === \App\Services\FormReader\Revisiones\ReservaFormulario::ERROR)
        <div class="fr-alert fr-alert-danger fr-reserva" wire:key="reserva-error">
            <span>⛔ No se pudo verificar la reserva de edición del formulario, por eso queda sólo para visualizar.
                Revise <code>storage/logs/laravel.log</code> (líneas “[FormReader] Reserva”).</span>
            <button type="button" class="fr-btn fr-btn-sm fr-btn-primary" wire:click="tomarReserva">Reintentar</button>
        </div>
    @else
        <div class="fr-alert fr-alert-info fr-reserva" wire:key="reserva-libre"
             wire:poll.15s="verificarReserva('{{ $reserva['clave'] }}')">
            <span>El formulario está libre: nadie lo está editando.</span>
            <button type="button" class="fr-btn fr-btn-sm fr-btn-primary" wire:click="tomarReserva">✎ Tomar para editar</button>
        </div>
    @endif
@endif
