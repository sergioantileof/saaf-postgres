{{--
    Editor de reglas de una relación (se muestra debajo de la fila que se está editando).
    Variables: $reglas, $editClave, $editCampoId, $editExtraer, $editObligatorio, $valorPrueba,
               $camposMapeables, $tiposRegla, $opcionesExtraer, $campoEditado, $resultadoValorPrueba
--}}
<form class="fr-rules-editor" wire:submit="guardarReglas">
    <div class="fr-rules-title">
        ⚙ Reglas de validación
        @if ($campoEditado)
            <span class="fr-sub">Campo {{ $campoEditado->nombre_campo }} · {{ $campoEditado->tipoLabel() }}{{ $campoEditado->largo > 0 ? ' · largo '.$campoEditado->largo : '' }}</span>
        @endif
    </div>

    {{-- Relación --}}
    <div class="fr-form-grid fr-grid-4">
        <div>
            <label class="fr-label">Clave del formulario</label>
            <input type="text" class="fr-input" wire:model="editClave" list="fr-claves-frecuentes" maxlength="500">
            @error('editClave') <div class="fr-invalid">{{ $message }}</div> @enderror
        </div>
        <div>
            <label class="fr-label">Campo de Deuda</label>
            <select class="fr-select" wire:model="editCampoId">
                @foreach ($camposMapeables as $tipo => $grupo)
                    <optgroup label="{{ \App\Models\DeudaCampo::TIPOS[$tipo] ?? $tipo }}">
                        @foreach ($grupo as $c)
                            <option value="{{ $c->id }}">{{ $c->titulo }} ({{ $c->nombre_campo }})</option>
                        @endforeach
                    </optgroup>
                @endforeach
            </select>
        </div>
        <div>
            <label class="fr-label">Valor a usar</label>
            <select class="fr-select" wire:model.live="editExtraer">
                @foreach ($opcionesExtraer as $valor => $label)
                    <option value="{{ $valor }}">{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="fr-check-cell">
            <label class="fr-check-label"><input type="checkbox" wire:model.live="editObligatorio"> Obligatorio (error si viene vacío o no está)</label>
        </div>
    </div>

    {{-- Validaciones --}}
    <div class="fr-form-grid fr-grid-4 mt-3">
        <div>
            <label class="fr-label">Tipo de dato esperado</label>
            <select class="fr-select" wire:model.live="reglas.tipo">
                @foreach ($tiposRegla as $valor => $label)
                    <option value="{{ $valor }}">{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="fr-label">{{ ($reglas['tipo'] ?? '') === 'numero' ? 'Mínimo de dígitos' : 'Largo mínimo' }}</label>
            <input type="number" min="0" class="fr-input" wire:model="reglas.min_largo" placeholder="Sin mínimo">
        </div>
        <div>
            <label class="fr-label">{{ ($reglas['tipo'] ?? '') === 'numero' ? 'Máximo de dígitos' : 'Largo máximo' }}</label>
            <input type="number" min="0" class="fr-input" wire:model="reglas.max_largo" placeholder="Sin máximo">
            @error('reglas.max_largo') <div class="fr-invalid">{{ $message }}</div> @enderror
        </div>
        <div class="fr-check-cell">
            <label class="fr-check-label"><input type="checkbox" wire:model="reglas.mayusculas"> Guardar en MAYÚSCULAS</label>
        </div>

        @if (in_array($reglas['tipo'] ?? '', ['numero', 'decimal'], true))
            <div>
                <label class="fr-label">Valor mínimo</label>
                <input type="text" class="fr-input" wire:model="reglas.min" placeholder="Ej: 0">
            </div>
            <div>
                <label class="fr-label">Valor máximo</label>
                <input type="text" class="fr-input" wire:model="reglas.max" placeholder="Ej: 999999">
                @error('reglas.max') <div class="fr-invalid">{{ $message }}</div> @enderror
            </div>
        @endif

        @if (($reglas['tipo'] ?? '') === 'rut' || $editExtraer !== 'completo')
            <div class="fr-check-cell fr-span-2">
                <label class="fr-check-label"><input type="checkbox" wire:model="reglas.rut_valido"> Validar dígito verificador del RUT (módulo 11)</label>
            </div>
        @endif

        @if (($reglas['tipo'] ?? '') === 'fecha')
            <div class="fr-span-2">
                <label class="fr-label">Formatos de fecha aceptados (uno por línea)</label>
                <textarea class="fr-input" rows="3" wire:model="reglas.formatos_fecha" placeholder="d/m/Y&#10;Y-m-d"></textarea>
                <div class="fr-sub">d = día, m = mes, Y = año de 4 dígitos, y = año de 2. Se guarda como AAAA-MM-DD.</div>
            </div>
        @endif

        @if (($reglas['tipo'] ?? '') === 'matriz')
            <div class="fr-span-2">
                <label class="fr-label">Valores permitidos (uno por línea)</label>
                <textarea class="fr-input" rows="4" wire:model="reglas.valores" placeholder="SI&#10;NO"></textarea>
                <div class="fr-sub">Se compara sin mayúsculas ni tildes, y se guarda el valor tal como está en la lista.</div>
            </div>
        @endif

        <div class="fr-span-2">
            <label class="fr-label">Expresión regular adicional (opcional)</label>
            <input type="text" class="fr-input" wire:model="reglas.regex" placeholder="Ej: ^POL-\d{4}-\d{5}$">
            @error('reglas.regex') <div class="fr-invalid">{{ $message }}</div> @enderror
        </div>
        <div class="fr-span-2">
            <label class="fr-label">Mensaje de error personalizado (opcional)</label>
            <input type="text" class="fr-input" wire:model="reglas.mensaje" maxlength="250" placeholder="Ej: La póliza debe tener sólo números">
        </div>
    </div>

    {{-- Prueba rápida de las reglas (sin guardar) --}}
    <div class="fr-rules-test mt-3">
        <label class="fr-label">Probar un valor con estas reglas (no se guarda)</label>
        <div class="d-flex gap-2 align-items-start flex-wrap">
            <input type="text" class="fr-input fr-test-input" wire:model.live.debounce.400ms="valorPrueba" placeholder="Escriba un valor de ejemplo…">
            @if ($resultadoValorPrueba)
                <div class="fr-test-out">
                    @if ($resultadoValorPrueba['ok'])
                        <span class="fr-text-success">✓ Válido</span>
                        <span class="fr-sub">→ se guardaría como <code>{{ $resultadoValorPrueba['valor_normalizado'] === '' ? '(vacío)' : $resultadoValorPrueba['valor_normalizado'] }}</code></span>
                    @endif
                    @foreach ($resultadoValorPrueba['errores'] as $e) <div class="fr-text-danger">✕ {{ $e }}</div> @endforeach
                    @foreach ($resultadoValorPrueba['avisos'] as $a) <div class="fr-text-warning">⚠ {{ $a }}</div> @endforeach
                </div>
            @endif
        </div>
    </div>

    <div class="d-flex justify-content-end gap-2 mt-3 flex-wrap">
        <button type="button" class="fr-btn fr-btn-soft-secondary" wire:click="cancelarEdicion">Cancelar</button>
        <button type="button" class="fr-btn fr-btn-soft-info" wire:click="restablecerReglas"
                title="Vuelve a las reglas sugeridas según el tipo y largo del campo de Deuda">↺ Restablecer sugeridas</button>
        <button type="submit" class="fr-btn fr-btn-success" wire:loading.attr="disabled" wire:target="guardarReglas">✓ Guardar reglas</button>
    </div>
</form>
