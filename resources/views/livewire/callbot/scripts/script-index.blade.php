<div class="cb-page">
    @include('callbot.partials.styles')

    <div class="cb-breadcrumb"><a href="{{ route('callbot.cases.index') }}">Llamados de cobranza</a> / Guiones</div>
    <div class="cb-header">
        <div>
            <h1 class="cb-title">Guiones de llamado</h1>
            <p class="cb-subtitle">Mensajes que el bot lee al cliente durante el llamado</p>
        </div>
        <a href="{{ route('callbot.scripts.create') }}" class="cb-btn cb-btn--primary">+ Nuevo guion</a>
    </div>

    @if (session('cb-success'))
        <div class="cb-alert cb-alert--success">{{ session('cb-success') }}</div>
    @endif

    <div class="cb-card">
        <div class="cb-card__header">
            <input type="search" class="cb-input" style="max-width:320px" placeholder="Buscar por nombre o código" wire:model.live.debounce.400ms="search">
        </div>
        <div class="cb-table-wrap">
            <table class="cb-table">
                <thead>
                    <tr>
                        <th>Nombre</th><th>Código</th><th>Modo</th><th>Preguntas</th><th>Versión</th><th>Casos</th><th>Estado</th>
                        <th style="text-align:right">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($scripts as $script)
                        <tr wire:key="script-{{ $script->id }}">
                            <td>
                                <div class="cb-strong">{{ $script->name }}</div>
                                <div class="cb-muted">{{ \Illuminate\Support\Str::limit($script->description, 70) }}</div>
                            </td>
                            <td><code>{{ $script->code }}</code></td>
                            <td>{{ $script->mode->label() }}</td>
                            <td>{{ count($script->questionList()) }}</td>
                            <td>v{{ $script->version }}</td>
                            <td>{{ $script->cases_count }}</td>
                            <td>
                                <span class="cb-badge {{ $script->is_active ? 'cb-badge--success' : 'cb-badge--muted' }}">
                                    {{ $script->is_active ? 'Activo' : 'Inactivo' }}
                                </span>
                            </td>
                            <td style="text-align:right">
                                <div style="display:inline-flex; gap:6px;">
                                    <a href="{{ route('callbot.scripts.edit', $script) }}" class="cb-btn cb-btn--primary cb-btn--sm">Editar</a>
                                    <button class="cb-btn cb-btn--ghost cb-btn--sm" wire:click="toggleActive({{ $script->id }})">
                                        {{ $script->is_active ? 'Desactivar' : 'Activar' }}
                                    </button>
                                    <button class="cb-btn cb-btn--danger cb-btn--sm" wire:click="delete({{ $script->id }})"
                                            wire:confirm="¿Eliminar el guion {{ $script->name }}?">Eliminar</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="cb-empty">No hay guiones registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="cb-pagination">{{ $scripts->links() }}</div>
    </div>
</div>
