{{--
    Panel de control del lector de formularios.
    Gráficos: componente Alpine "frChart" (public/vendor/form-reader/form-reader.js) + ApexCharts.
    Cada gráfico es wire:ignore (Livewire no toca el SVG) y se actualiza con el evento "fr-dashboard".
    Compatible con la CSP: sin estilos en línea ni expresiones JS en el HTML.
--}}
<div class="fr-dash" data-nonce="{{ $nonce }}" @if ($autoRefresco) wire:poll.60s="refrescoAutomatico" @endif>
    @assets
        <link rel="stylesheet" href="{{ asset('vendor/form-reader/form-reader.css') }}?v={{ @filemtime(public_path('vendor/form-reader/form-reader.css')) }}">
        {{--
            ApexCharts con <script> tradicional. @assets lo carga UNA vez y antes de iniciar el
            componente, también al llegar con  (donde un <script> del layout no se ejecuta de nuevo).
            Si el layout ya carga ApexCharts en todas las páginas, deje FORM_READER_APEXCHARTS_URL vacío.
        --}}
        @if ($apexUrl)
            <script src="{{ $apexUrl }}" @if ($nonce) nonce="{{ $nonce }}" @endif></script>
        @endif
    @endassets

    @include('livewire.form-reader.partials.page-title', ['titulo' => 'Panel de control', 'migas' => ['Lectura de formularios', 'Panel de control']])

    {{-- ======================= FILTROS (una fila sobre los gráficos) ======================= --}}
    <div class="fr-card fr-dash-filtros">
        <div class="fr-segmented" role="group" aria-label="Período">
            @foreach ($periodos as $valor => $label)
                <button type="button" wire:click="elegirPeriodo('{{ $valor }}')"
                        class="fr-seg-btn {{ $periodo === (string) $valor ? 'is-active' : '' }}">{{ $label }}</button>
            @endforeach
        </div>
        <div class="fr-dash-fechas">
            <input type="date" class="fr-input" wire:model.live="desde" max="{{ now()->toDateString() }}" aria-label="Desde">
            <span class="fr-sub">a</span>
            <input type="date" class="fr-input" wire:model.live="hasta" max="{{ now()->toDateString() }}" aria-label="Hasta">
        </div>
        <select class="fr-select fr-dash-origen" wire:model.live="origen" aria-label="Origen">
            @foreach ($origenes as $valor => $label)
                <option value="{{ $valor }}">{{ $label }}</option>
            @endforeach
        </select>
        <div class="fr-dash-acciones">
            <label class="fr-check-label"><input type="checkbox" wire:model.live="autoRefresco"> Actualizar cada 60 s</label>
            <button type="button" class="fr-btn fr-btn-sm fr-btn-soft-primary" wire:click="refrescar" wire:loading.attr="disabled">
                <span wire:loading class="fr-spinner"></span> ↻ Actualizar
            </button>
            @if ($m)<span class="fr-sub">Datos al {{ $m['generado'] }}</span>@endif
        </div>
    </div>

    @if ($error)
        <div class="fr-alert fr-alert-danger fr-alert-block">{{ $error }}</div>
    @endif

    @if ($m)
        @php
            $k = $m['kpis'];
            $v = $m['variacion'];
            $n = fn ($x, $d = 0) => number_format((float) $x, $d, ',', '.');
            // Variación vs período anterior: flecha + texto (no sólo color). $bueno = si subir es positivo.
            $delta = function (string $clave, bool $bueno = true) use ($v, $n) {
                $d = $v[$clave]['delta'] ?? null;
                if ($d === null) { return ['texto' => 'sin datos del período anterior', 'clase' => '']; }
                if ((float) $d === 0.0) { return ['texto' => '＝ igual que el período anterior', 'clase' => '']; }
                $sube = $d > 0;
                return [
                    'texto' => ($sube ? '▲ ' : '▼ ').$n(abs($d), 1).' '.$v[$clave]['unidad'].' vs período anterior',
                    'clase' => ($sube === $bueno) ? 'is-up' : 'is-down',
                ];
            };
            $tiempo = $k['tiempo_medio'] === null ? '—'
                : ($k['tiempo_medio'] < 90 ? $k['tiempo_medio'].' s' : ($k['tiempo_medio'] < 5400 ? round($k['tiempo_medio'] / 60).' min' : round($k['tiempo_medio'] / 3600, 1).' h'));
        @endphp

        {{-- ======================= INDICADORES ======================= --}}
        <div class="fr-kpis">
            @foreach ([
                ['Documentos leídos', $n($k['leidos']), $n($k['cargados']).' cargados en el período', $delta('leidos')],
                ['Páginas leídas', $n($k['paginas']), $n($k['paginas_promedio'], 1).' páginas por documento', $delta('paginas')],
                ['Campos transcritos', $n($k['campos']), $n($k['campos_promedio'], 1).' campos por documento', $delta('campos')],
                ['Efectividad de lectura', $n($k['efectividad'], 1).'%', 'campos con confianza alta (≥ '.(int) ($m['umbrales']['alto'] * 100).'%)', $delta('efectividad')],
                ['Campos editados', $n($k['pct_editados'], 1).'%', $n($k['campos_detalle']['editados']).' corregidos · '.$n($k['campos_detalle']['manuales']).' agregados a mano', $delta('pct_editados', false)],
                ['Documentos revisados', $n($k['pct_revisados'], 1).'%', $n($k['revisados']).' de '.$n($k['leidos']).' · '.$n($k['pct_sin_alertas'], 1).'% sin alertas', $delta('pct_revisados')],
                ['Con error', $n($k['con_error']), $n($k['pct_error'], 1).'% de los cargados', $delta('pct_error', false)],
                ['En cola ahora', $n($k['en_proceso']), 'tiempo medio de lectura: '.$tiempo, ['texto' => 'estado actual, no depende del período', 'clase' => '']],
            ] as [$titulo, $valor, $detalle, $var])
                <div class="fr-kpi">
                    <div class="fr-kpi-label">{{ $titulo }}</div>
                    <div class="fr-kpi-value">{{ $valor }}</div>
                    <div class="fr-kpi-detail">{{ $detalle }}</div>
                    <div class="fr-kpi-delta {{ $var['clase'] }}">{{ $var['texto'] }}</div>
                </div>
            @endforeach
        </div>
    @endif

    {{-- ======================= GRÁFICOS ======================= --}}
    {{-- Los contenedores se renderizan siempre (aunque no haya datos) para que los gráficos existan desde el inicio. --}}
    @php
        $grafico = fn (string $clave) => $graficos[$clave] ?? ['tipo' => 'bar', 'series' => []];
    @endphp

    <div class="fr-dash-grid">
        <div class="fr-card fr-col-8">
            <div class="fr-card-header">
                <h5 class="fr-card-title">Documentos por día</h5>
                <button type="button" class="fr-btn fr-btn-sm fr-btn-soft-secondary" wire:click="alternarTablaDias">{{ $verTablaDias ? 'Ocultar tabla' : 'Ver tabla' }}</button>
            </div>
            <div class="fr-card-body">
                @include('livewire.form-reader.partials.grafico', ['clave' => 'documentosDia', 'spec' => $grafico('documentosDia')])
            </div>
        </div>
        <div class="fr-card fr-col-4">
            <div class="fr-card-header"><h5 class="fr-card-title">Documentos por estado</h5></div>
            <div class="fr-card-body">
                @include('livewire.form-reader.partials.grafico', ['clave' => 'estados', 'spec' => $grafico('estados')])
            </div>
        </div>

        @if ($verTablaDias && $m)
            <div class="fr-card fr-col-12">
                <div class="fr-card-header"><h5 class="fr-card-title">Detalle por día</h5></div>
                <div class="fr-card-body fr-table-wrap fr-scroll-400">
                    <table class="fr-table">
                        <thead><tr>
                            <th>Día</th><th class="text-end">Cargados</th><th class="text-end">Leídos</th><th class="text-end">Con error</th>
                            <th class="text-end">Páginas</th><th class="text-end">Campos</th><th class="text-end">Conf. alta</th><th class="text-end">Conf. media</th>
                            <th class="text-end">Conf. baja</th><th class="text-end">No legibles</th><th class="text-end">Editados</th><th class="text-end">Efectividad</th>
                        </tr></thead>
                        <tbody>
                            @foreach (array_reverse($m['porDia']) as $d)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($d['dia'])->format('d-m-Y') }}</td>
                                    <td class="text-end">{{ $d['cargados'] }}</td><td class="text-end">{{ $d['leidos'] }}</td><td class="text-end">{{ $d['con_error'] }}</td>
                                    <td class="text-end">{{ $d['paginas'] }}</td><td class="text-end">{{ $d['campos'] }}</td><td class="text-end">{{ $d['alta'] }}</td>
                                    <td class="text-end">{{ $d['media'] }}</td><td class="text-end">{{ $d['baja'] }}</td><td class="text-end">{{ $d['no_legibles'] }}</td>
                                    <td class="text-end">{{ $d['editados'] }}</td>
                                    <td class="text-end">{{ $d['efectividad'] === null ? '—' : number_format($d['efectividad'], 1, ',', '.').'%' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        <div class="fr-card fr-col-8">
            <div class="fr-card-header">
                <h5 class="fr-card-title">Campos por nivel de confianza, por día</h5>
                @if ($m)<span class="fr-sub">Alta ≥ {{ (int) ($m['umbrales']['alto'] * 100) }}% · Baja &lt; {{ (int) ($m['umbrales']['bajo'] * 100) }}%</span>@endif
            </div>
            <div class="fr-card-body">
                @include('livewire.form-reader.partials.grafico', ['clave' => 'confianzaDia', 'spec' => $grafico('confianzaDia')])
            </div>
        </div>
        <div class="fr-card fr-col-4">
            <div class="fr-card-header"><h5 class="fr-card-title">Confianza de los campos</h5></div>
            <div class="fr-card-body">
                @include('livewire.form-reader.partials.grafico', ['clave' => 'confianza', 'spec' => $grafico('confianza')])
            </div>
        </div>

        <div class="fr-card fr-col-8">
            <div class="fr-card-header">
                <h5 class="fr-card-title">Evolución de la efectividad y de las correcciones (%)</h5>
                <span class="fr-sub">Días sin lecturas quedan en blanco</span>
            </div>
            <div class="fr-card-body">
                @include('livewire.form-reader.partials.grafico', ['clave' => 'efectividadDia', 'spec' => $grafico('efectividadDia')])
            </div>
        </div>
        <div class="fr-card fr-col-4">
            <div class="fr-card-header"><h5 class="fr-card-title">Legibilidad de los campos</h5></div>
            <div class="fr-card-body">
                @include('livewire.form-reader.partials.grafico', ['clave' => 'legibilidad', 'spec' => $grafico('legibilidad')])
            </div>
        </div>

        <div class="fr-card fr-col-4">
            <div class="fr-card-header"><h5 class="fr-card-title">Páginas por documento</h5></div>
            <div class="fr-card-body">
                @include('livewire.form-reader.partials.grafico', ['clave' => 'paginas', 'spec' => $grafico('paginas')])
            </div>
        </div>
        <div class="fr-card fr-col-8">
            <div class="fr-card-header"><h5 class="fr-card-title">Campos promedio por tipo de formulario</h5></div>
            <div class="fr-card-body">
                @include('livewire.form-reader.partials.grafico', ['clave' => 'camposFormulario', 'spec' => $grafico('camposFormulario')])
            </div>
        </div>

        {{-- Tabla por formulario: campos y páginas totales y promedio --}}
        @if ($m)
            <div class="fr-card fr-col-12">
                <div class="fr-card-header"><h5 class="fr-card-title">Campos y páginas por formulario</h5></div>
                <div class="fr-card-body fr-table-wrap">
                    <table class="fr-table">
                        <thead><tr>
                            <th>Formulario</th><th class="text-end">Documentos</th><th class="text-end">Campos totales</th><th class="text-end">Campos / doc.</th>
                            <th class="text-end">Páginas totales</th><th class="text-end">Páginas / doc.</th><th class="text-end">Con alertas</th>
                        </tr></thead>
                        <tbody>
                            @forelse ($m['porFormulario'] as $f)
                                <tr>
                                    <td>{{ $f['formulario'] }}</td>
                                    <td class="text-end">{{ number_format($f['documentos'], 0, ',', '.') }}</td>
                                    <td class="text-end">{{ number_format($f['campos'], 0, ',', '.') }}</td>
                                    <td class="text-end">{{ number_format($f['campos_prom'], 1, ',', '.') }}</td>
                                    <td class="text-end">{{ number_format($f['paginas'], 0, ',', '.') }}</td>
                                    <td class="text-end">{{ number_format($f['paginas_prom'], 1, ',', '.') }}</td>
                                    <td class="text-end">{{ number_format($f['pct_alertas'], 1, ',', '.') }}%</td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="fr-empty">Sin documentos leídos en el período.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        <div class="fr-card fr-col-8">
            <div class="fr-card-header">
                <h5 class="fr-card-title">Importaciones SFTP / S3 por día</h5>
                <a href="{{ route('form-reader.imports') }}" class="fr-btn fr-btn-sm fr-btn-soft-info">Ver importaciones →</a>
            </div>
            <div class="fr-card-body">
                @include('livewire.form-reader.partials.grafico', ['clave' => 'importacionesDia', 'spec' => $grafico('importacionesDia')])
            </div>
        </div>
        <div class="fr-card fr-col-4">
            <div class="fr-card-header"><h5 class="fr-card-title">Archivos importados por estado</h5></div>
            <div class="fr-card-body">
                @include('livewire.form-reader.partials.grafico', ['clave' => 'importaciones', 'spec' => $grafico('importaciones')])
            </div>
        </div>

        {{-- Claves con más problemas de lectura --}}
        @if ($m)
            <div class="fr-card fr-col-12">
                <div class="fr-card-header">
                    <h5 class="fr-card-title">Campos con más dudas de lectura</h5>
                    <span class="fr-sub">Claves con al menos 5 lecturas, ordenadas por % de confianza media o baja</span>
                </div>
                <div class="fr-card-body fr-table-wrap">
                    <table class="fr-table">
                        <thead><tr>
                            <th>Clave del formulario</th><th class="text-end">Lecturas</th><th class="text-end">Confianza promedio</th>
                            <th class="text-end">Con dudas</th><th class="text-end">Corregidos por usuarios</th>
                        </tr></thead>
                        <tbody>
                            @forelse ($m['clavesCriticas'] as $c)
                                <tr>
                                    <td><strong>{{ $c['clave'] }}</strong></td>
                                    <td class="text-end">{{ number_format($c['total'], 0, ',', '.') }}</td>
                                    <td class="text-end">{{ number_format($c['confianza_prom'], 1, ',', '.') }}%</td>
                                    <td class="text-end">
                                        <span class="fr-bar-cell"><span class="fr-bar-track"><progress class="fr-progress-mini" max="100" value="{{ $c['pct_dudosos'] }}"></progress></span>
                                        {{ number_format($c['pct_dudosos'], 1, ',', '.') }}%</span>
                                    </td>
                                    <td class="text-end">{{ number_format($c['pct_editados'], 1, ',', '.') }}%</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="fr-empty">Aún no hay suficientes lecturas en el período.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
</div>
