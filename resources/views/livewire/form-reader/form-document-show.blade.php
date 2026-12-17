{{-- Detalle de lectura: imagen (izquierda) vs. datos transcritos editables (derecha) --}}
{{-- Compatible con la CSP: la lógica de Alpine está en public/vendor/form-reader/form-reader.js --}}
<div @if ($document->status->isInProgress()) wire:poll.5s="refrescar" @endif>

    @assets
        <link rel="stylesheet" href="{{ asset('vendor/form-reader/form-reader.css') }}?v={{ @filemtime(public_path('vendor/form-reader/form-reader.css')) }}">
    @endassets

    @include('livewire.form-reader.partials.page-title', ['titulo' => 'Digitación', 'migas' => ['Lectura de formularios', 'Detalle']])

    {{-- Cabecera del documento --}}
    @include('livewire.form-reader.partials.cabecera-documento', ['modo' => 'combinado'])

    {{-- Reserva de edición: un solo usuario edita el formulario a la vez --}}
    @include('livewire.form-reader.partials.reserva')

    {{-- Formulario reabierto para corregir errores del envío a la API Emisión Póliza --}}
    @if (session('fr-reabierto'))
        <div class="fr-alert fr-alert-info">✎ {{ session('fr-reabierto') }} Corrija los errores (ver el panel de validación del JSON) y cierre la revisión: la cotización se enviará nuevamente.</div>
    @endif
    @if ($document->status === \App\Enums\FormDocumentStatus::Error)
        <div class="fr-alert fr-alert-danger"><strong>Error en la lectura:</strong>&nbsp;{{ $document->error_message }}</div>
    @endif
    @if ($document->extraction_notes)
        <div class="fr-alert fr-alert-info"><strong>Observaciones de la lectura:</strong>&nbsp;{{ $document->extraction_notes }}</div>
    @endif

    <div class="fr-split">
        {{-- ================= VISOR ================= --}}
        @include('livewire.form-reader.partials.visor', [
            'paginas'   => $paginas,
            'pagina'    => $paginaActual,
            'sync'      => true,
            'enProceso' => $document->status->isInProgress(),
        ])

        {{-- ================= CAMPOS TRANSCRITOS ================= --}}
        @include('livewire.form-reader.partials.campos-editables')
    </div>

    {{-- Notificación (evento Livewire "fr-toast") --}}
    <div x-data="frToast" x-on:fr-toast.window="mostrar" x-show="visible" x-cloak
         class="fr-toast fr-alert" x-bind:class="clase" x-text="texto" role="status"></div>
</div>
