{{--
    Contenedor de un gráfico ApexCharts (componente Alpine "frChart" en form-reader.js).
    Parámetros: $clave (nombre del gráfico en el evento "fr-dashboard") y $spec (especificación inicial).
    wire:ignore: Livewire no vuelve a dibujar el SVG; los datos nuevos llegan por el evento.
--}}
<div class="fr-chart" wire:ignore wire:key="grafico-{{ $clave }}"
     x-data="frChart"
     data-clave="{{ $clave }}"
     data-spec="{{ json_encode($spec, JSON_UNESCAPED_UNICODE) }}"
     x-on:fr-dashboard.window="actualizar">
    <div x-ref="lienzo" class="fr-chart-canvas" role="img" aria-label="Gráfico {{ $clave }}"></div>
    <div class="fr-alert fr-alert-warning" x-show="sinLibreria" x-cloak>
        No se pudo cargar ApexCharts. Revise que el &lt;script&gt; de ApexCharts esté en el layout
        (o configure FORM_READER_APEXCHARTS_URL) y que la política CSP lo permita.
    </div>
</div>
