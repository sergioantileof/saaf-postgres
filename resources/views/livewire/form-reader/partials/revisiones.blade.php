{{--
    Flujo de revisiones del documento (1..n).
    Variables: $revision [requeridas, cerradas, en_curso, maximo, historial, motivo], $bloqueado.
    Opcional: $soloLectura = true para mostrarlo sin controles (vista de consulta).
--}}
@php
    $porUsuario = $revision['historial']->keyBy('numero');
@endphp
<div class="fr-review {{ $bloqueado ? 'is-locked' : '' }}">
    <div class="fr-review-head">
        <div>
            <strong>Flujo de revisiones</strong>
            <span class="fr-sub">
                @if ($bloqueado)
                    Finalizado · {{ $revision['cerradas'] }} de {{ $revision['requeridas'] }} revisiones cerradas
                @else
                    Revisión en curso: {{ $revision['en_curso'] }} de {{ $revision['requeridas'] }}
                @endif
            </span>
        </div>

        @unless ($bloqueado || ($soloLectura ?? false))
            {{-- Cantidad de revisiones requeridas (dinámica, mínimo: las ya cerradas + 1) --}}
            <div class="fr-review-count" title="Cantidad de revisiones para finalizar el documento">
                <span class="fr-sub">Revisiones</span>
                <button type="button" class="fr-icon-btn" wire:click="cambiarRevisionesRequeridas({{ $revision['requeridas'] - 1 }})"
                        @disabled($revision['requeridas'] - 1 <= $revision['cerradas']) aria-label="Menos revisiones">−</button>
                <span class="fr-review-num">{{ $revision['requeridas'] }}</span>
                <button type="button" class="fr-icon-btn" wire:click="cambiarRevisionesRequeridas({{ $revision['requeridas'] + 1 }})"
                        @disabled($revision['requeridas'] >= $revision['maximo']) aria-label="Más revisiones">+</button>
            </div>
        @endunless
    </div>

    <ol class="fr-steps">
        @for ($n = 1; $n <= $revision['requeridas']; $n++)
            @php
                $r = $porUsuario->get($n);
                $estado = $r ? 'is-done' : ($n === $revision['en_curso'] && ! $bloqueado ? 'is-current' : 'is-pending');
            @endphp
            <li class="fr-step {{ $estado }}">
                <span class="fr-step-dot">{{ $r ? '✓' : $n }}</span>
                <span class="fr-step-text">
                    <strong>Revisión {{ $n }}{{ $n === $revision['requeridas'] ? ' (final)' : '' }}</strong>
                    @if ($r)
                        <span class="fr-sub">{{ $r->user?->name ?? 'Usuario eliminado' }} · {{ $r->cerrada_at?->format('d-m-Y H:i') }}
                            · {{ $r->campos_modificados }} campo(s) modificado(s)</span>
                        @if ($r->comentario)
                            <span class="fr-step-comment">“{{ $r->comentario }}”</span>
                        @endif
                    @elseif ($estado === 'is-current')
                        <span class="fr-sub">En curso</span>
                    @else
                        <span class="fr-sub">Pendiente</span>
                    @endif
                </span>
            </li>
        @endfor
    </ol>

    @if (! $bloqueado && ! ($soloLectura ?? false) && $revision['motivo'])
        <div class="fr-alert fr-alert-info mb-0 mt-2">ℹ {{ $revision['motivo'] }}</div>
    @endif
</div>
