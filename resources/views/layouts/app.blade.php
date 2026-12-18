<!DOCTYPE html>
<html lang="es" dir="ltr" data-nav-layout="vertical" data-theme-mode="light" data-header-styles="light" data-menu-styles="dark" data-toggled="close">
<head>
    <title>{{ config('app.name', 'Laravel') }}</title>
    <x-web.script.meta />
    <x-web.script.css />
    @livewireStyles
    {{-- WebSocket (Laravel Echo + Reverb): sólo se carga si el broadcasting está activo.
         Con BROADCAST_CONNECTION=null en el .env el navegador no intenta conectarse. --}}
    @if (config('broadcasting.default') === 'reverb')
        @vite(['resources/js/echo.js'])
    @endif
</head>

<body onload="UTIF.replaceIMG()">
@php
    \App\Class\VisitaClass::storeVisita();
@endphp    
<input type="hidden" id="ruta" value="{{ Route::currentRouteName() }}">
    <!-- Start Switcher -->
    <x-web.zonas.switcher />
    <!-- End Switcher -->

    <!-- Loader -->
        <x-web.zonas.loader />
    <!-- Loader -->
    <div class="page custom-scrollbar-all">
         <!-- app-header -->
        <x-web.zonas.header />
        <!-- /app-header -->
        
        <!-- Start::app-sidebar -->
        <aside class="app-sidebar sticky" id="sidebar">

            <!-- Start::main-sidebar-header -->
            <x-web.zonas.logo />
            <!-- End::main-sidebar-header -->

            <!-- Start::main-sidebar -->
            <x-web.zonas.menulateral />
            <!-- End::main-sidebar -->

        </aside>
        <!-- End::app-sidebar -->

        <!-- Start::app-content -->

        <div class="main-content app-content">
            <div class="container-fluid">

                <!-- Start::page-header -->

                <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
                    @if (isset($header))
                        {{ $header }}
                    @endif
                </div>

                 <!-- End::page-header -->

                <!-- Start::row-1 -->
                <div class="row">
                    {{ $slot }}
                </div>
                <!-- End::row-1 -->

            </div>
        </div>
        <!-- End::app-content -->
        <x-web.zonas.modal />

        <!-- Footer Start -->
        <x-web.zonas.footer />
        <!-- Footer End -->

    </div>
    
    <!-- Scroll To Top -->
    <x-web.zonas.scroll-to-top />
    <!-- Scroll To Top -->

    <!-- componente que contiene todos los JS -->
    <script src="{{ asset('vendor/form-reader/form-reader.js') }}?v={{ @filemtime(public_path('vendor/form-reader/form-reader.js')) }}" nonce="{{ Vite::cspNonce() }}"></script>
    @livewireScripts
    @routes
    <x-web.script.js />
    <script>
    /*
    window.onload = function(){

        Echo.private('chat.' + {{ auth()->id() }})
        .listen('AgendaEvent', (e) => {
            console.log('Evento Ejecutando Para User: ' + {{ auth()->id() }});
        });
        Echo.channel('chat')
        .listen('AgendaEvent', (e) => {
            console.log('Evento Público Ejecutando');
        });
        Echo.channel('ChatNuevoSoporte')
        .listen('ChatNuevo', (e) => {
            console.log('Evento Público Ejecutando');
        });
    } 
    */
    </script>
    @stack('js')
    <!--<x-web.graficos.grafico-envio-correo />-->

</body>
</html>