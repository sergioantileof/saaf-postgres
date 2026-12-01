<div class="cb-page">
    @include('callbot.partials.styles')

    <div class="cb-breadcrumb">
        <a href="{{ route('callbot.cases.index') }}">Llamados de cobranza</a> /
        <a href="{{ route('callbot.scripts.index') }}">Script Llamados</a> /
        {{ $script ? 'Editar' : 'Nuevo' }}
    </div>
    <div class="cb-header">
        <div>
            <h1 class="cb-title">{{ $script ? 'Editar guion' : 'Nuevo guion' }}</h1>
            @if ($script) <p class="cb-subtitle">Versión actual: v{{ $script->version }}</p> @endif
        </div>
    </div>

    <form wire:submit="save" class="cb-grid-2" style="grid-template-columns: 1fr 380px;">
        <div class="cb-card">
            <div class="cb-card__body">
                <div class="cb-form-grid">
                    <div>
                        <label class="cb-label" for="f-name">Nombre *</label>
                        <input id="f-name" class="cb-input" wire:model="name" placeholder="Mora 30 días">
                        @error('name') <div class="cb-error">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label class="cb-label" for="f-code">Código *</label>
                        <input id="f-code" class="cb-input" wire:model.blur="code" placeholder="MORA_30">
                        @error('code') <div class="cb-error">{{ $message }}</div> @enderror
                    </div>
                    <div class="cb-col-span">
                        <label class="cb-label" for="f-desc">Descripción</label>
                        <input id="f-desc" class="cb-input" wire:model="description">
                    </div>

                    <div class="cb-col-span">
                        <span class="cb-label">Modo de conversación *</span>
                        <div style="display:flex; gap:16px; flex-wrap:wrap;">
                            @foreach ($modes as $m)
                                <label style="display:flex; gap:6px; align-items:center; cursor:pointer;">
                                    <input type="radio" value="{{ $m->value }}" wire:model.live="mode"> {{ $m->label() }}
                                </label>
                            @endforeach
                        </div>
                        <div class="cb-help">
                            @if ($mode === 'script')
                                El bot lee el guion y hace las preguntas fijas. Claude solo analiza la llamada al terminar.
                            @else
                                Claude genera las respuestas del bot en tiempo real según lo que diga el cliente (mayor costo y algo de demora entre turnos).
                            @endif
                        </div>
                    </div>

                    <div class="cb-col-span">
                        <label class="cb-label" for="f-body">Mensaje principal *</label>
                        <textarea id="f-body" class="cb-textarea" wire:model.live.debounce.600ms="body"></textarea>
                        <div class="cb-help">Se lee después de confirmar la identidad del cliente. Variables disponibles (clic para insertar):</div>
                        <div class="cb-chips" style="margin-top:6px;">
                            @foreach ($placeholders as $ph => $desc)
                                <button type="button" class="cb-chip" title="{{ $desc }}" wire:click="insertPlaceholder('{{ $ph }}')">{{ $ph }}</button>
                            @endforeach
                        </div>
                        @error('body') <div class="cb-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="cb-col-span">
                        <span class="cb-label">{{ $mode === 'script' ? 'Preguntas al cliente *' : 'Pregunta de apertura' }}</span>
                        @foreach ($questions as $i => $q)
                            <div style="display:flex; gap:6px; margin-bottom:6px;" wire:key="q-{{ $i }}">
                                <input class="cb-input" wire:model.live.debounce.600ms="questions.{{ $i }}" placeholder="Pregunta {{ $i + 1 }}">
                                <button type="button" class="cb-btn cb-btn--ghost cb-btn--sm" wire:click="removeQuestion({{ $i }})" title="Quitar">✕</button>
                            </div>
                            @error("questions.$i") <div class="cb-error">{{ $message }}</div> @enderror
                        @endforeach
                        @error('questions') <div class="cb-error">{{ $message }}</div> @enderror
                        @if ($mode === 'script' && count($questions) < 5)
                            <button type="button" class="cb-btn cb-btn--ghost cb-btn--sm" wire:click="addQuestion">+ Agregar pregunta</button>
                        @endif
                    </div>

                    <div class="cb-col-span">
                        <label class="cb-label" for="f-close">Mensaje de cierre *</label>
                        <textarea id="f-close" class="cb-textarea" style="min-height:70px" wire:model.live.debounce.600ms="closing_message"></textarea>
                        @error('closing_message') <div class="cb-error">{{ $message }}</div> @enderror
                    </div>

                    @if ($mode === 'conversational')
                        <div class="cb-col-span">
                            <label class="cb-label" for="f-instr">Instrucciones adicionales para Claude</label>
                            <textarea id="f-instr" class="cb-textarea" wire:model="conversation_instructions"
                                      placeholder="Ej: Si el cliente pide convenio, indícale que puede repactar hasta en 3 cuotas en la sucursal."></textarea>
                            <div class="cb-help">Claude nunca podrá ofrecer condiciones que no estén escritas aquí o en el guion.</div>
                        </div>
                    @endif

                    <div>
                        <label class="cb-label" for="f-voice">Voz (opcional)</label>
                        <input id="f-voice" class="cb-input" wire:model="voice" placeholder="{{ config('callbot.twilio.voice') }}">
                    </div>
                    <div>
                        <label class="cb-label" for="f-lang">Idioma de lectura (opcional)</label>
                        <input id="f-lang" class="cb-input" wire:model="language" placeholder="{{ config('callbot.twilio.say_language') }}">
                    </div>
                    <div class="cb-col-span">
                        <label style="display:flex; gap:8px; align-items:center; cursor:pointer;">
                            <input type="checkbox" wire:model="is_active"> Guion activo
                        </label>
                    </div>
                </div>

                <div style="display:flex; gap:8px; justify-content:flex-end; margin-top:18px;">
                    <a href="{{ route('callbot.scripts.index') }}" class="cb-btn cb-btn--ghost">Cancelar</a>
                    <button type="submit" class="cb-btn cb-btn--primary" wire:loading.attr="disabled" wire:target="save">
                        <span wire:loading.remove wire:target="save">Guardar guion</span>
                        <span wire:loading wire:target="save">Guardando…</span>
                    </button>
                </div>
            </div>
        </div>

        {{-- Vista previa --}}
        <div class="cb-card" style="align-self:start; position:sticky; top:16px;">
            <div class="cb-card__header"><h2 class="cb-card__title">Vista previa de la llamada</h2></div>
            <div class="cb-card__body">
                <div class="cb-help" style="margin-bottom:10px;">Con datos de ejemplo</div>
                <div class="cb-chat" style="max-height:none;">
                    <div class="cb-msg cb-msg--bot">{{ str_replace(':empresa', config('callbot.bot.company_name'), config('callbot.bot.disclosure')) }}</div>
                    <div class="cb-msg cb-msg--bot">¿Me comunico con María José González?</div>
                    <div class="cb-msg cb-msg--customer">Sí, con ella.</div>
                    <div class="cb-msg cb-msg--bot">{{ $this->preview['body'] }}</div>
                    @foreach ($this->preview['questions'] as $pq)
                        <div class="cb-msg cb-msg--bot">{{ $pq }}</div>
                        <div class="cb-msg cb-msg--system">respuesta del cliente</div>
                        @if ($mode === 'conversational') @break @endif
                    @endforeach
                    @if ($mode === 'conversational')
                        <div class="cb-msg cb-msg--system">Claude continúa la conversación</div>
                    @endif
                    <div class="cb-msg cb-msg--bot">{{ $this->preview['closing'] }}</div>
                </div>
            </div>
        </div>
    </form>
</div>
