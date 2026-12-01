{{--
    Layout mínimo para la ventana del visor (modo dos pantallas): sin menú ni cabecera,
    para usar todo el espacio de la pantalla. Compatible con CSP (nonce opcional).
--}}
@php
    $nonce = \Illuminate\Support\Facades\Vite::cspNonce();
    // ?v=fecha de modificación: el navegador descarga el archivo de nuevo cada vez que cambia.
    $frVersion = fn (string $archivo) => @filemtime(public_path($archivo)) ?: '1';
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Visor de formularios' }}</title>

    <link rel="stylesheet" href="{{ asset('vendor/form-reader/form-reader.css') }}?v={{ $frVersion('vendor/form-reader/form-reader.css') }}">
    {{-- Debe cargarse antes que Livewire/Alpine --}}
    <script src="{{ asset('vendor/form-reader/form-reader.js') }}?v={{ $frVersion('vendor/form-reader/form-reader.js') }}" @if ($nonce) nonce="{{ $nonce }}" @endif></script>
    @livewireStyles($nonce ? ['nonce' => $nonce] : [])
</head>
<body class="fr-visor-body">
    {{ $slot }}

    @livewireScripts($nonce ? ['nonce' => $nonce] : [])
</body>
</html>
