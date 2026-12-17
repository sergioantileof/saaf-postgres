{{--
    Modo "dos pantallas" — ventana 1: sólo el formulario editable.
    Las imágenes están en otra ventana (form-reader.viewer). Ambas se comunican por
    BroadcastChannel (componente "frEmisor" en form-reader.js): al enfocar un campo,
    el visor salta a su página. Compatible con la CSP.
--}}
<div @if ($document->status->isInProgress()) wire:poll.5s="refrescar" @endif
     x-data="frEmisor"
     data-canal="fr-doc-{{ $document->uuid }}"
     data-visor-url="{{ route('form-reader.viewer', $document) }}"
     data-ventana="fr-visor-{{ $document->uuid }}"
     x-on:focusin="alEnfocar"
     x-on:click="alEnfocar"
     x-on:fr-visor-recargar.window="recargarVisor">

    @assets
        <link rel="stylesheet" href="{{ asset('vendor/form-reader/form-reader.css') }}?v={{ @filemtime(public_path('vendor/form-reader/form-reader.css')) }}">
    @endassets

    @include('livewire.form-reader.partials.page-title', ['titulo' => 'Digitación', 'migas' => ['Lectura de formularios', 'Formulario (dos pantallas)']])

    {{-- Cabecera con estado del visor, "Abrir visor" y "Vista combinada" --}}
    @include('livewire.form-reader.partials.cabecera-documento', ['modo' => 'editor'])

    {{-- Reserva de edición: un solo usuario edita el formulario a la vez --}}
    @include('livewire.form-reader.partials.reserva')

    {{-- Aviso cuando la ventana del visor no está abierta --}}
    <div class="fr-alert fr-alert-info fr-alert-block" x-show="visorCerrado" x-cloak>
        🖵 Las imágenes se muestran en otra ventana. Si no se abrió o la cerró, presione
        <strong>Abrir visor</strong> (si el navegador la bloquea, permita las ventanas emergentes para este sitio).
        Puede arrastrarla a su segundo monitor y usar <strong>Pantalla completa</strong>.
    </div>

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

    {{-- Campos a todo el ancho, en varias columnas --}}
    @include('livewire.form-reader.partials.campos-editables', ['enGrilla' => true])

    {{-- Notificación (evento Livewire "fr-toast") --}}
    <div x-data="frToast" x-on:fr-toast.window="mostrar" x-show="visible" x-cloak
         class="fr-toast fr-alert" x-bind:class="clase" x-text="texto" role="status"></div>
</div>
