<!DOCTYPE html>
<html lang="en" dir="ltr" data-nav-layout="horizontal" data-nav-style="menu-click" data-menu-position="fixed" data-theme-mode="light">

<head>
    <!-- Meta Data -->
    <title>{{ config('app.name', 'Laravel') }}</title>
    <x-publico.script.meta />
    <x-publico.script.css />
    @livewireStyles
</head>

<body class="landing-body jobs-landing">

    <div class="landing-page-wrapper">

        <!-- Start::app-sidebar -->
        <aside class="app-sidebar sticky" id="sidebar">

            <div class="container p-0">
                <!-- Start::main-sidebar -->
                <div class="main-sidebar">

                    <!-- Start::nav -->
                    <x-publico.zonas.menu />
                    <!-- End::nav -->

                </div>
                <!-- End::main-sidebar -->
            </div>

        </aside>
        <!-- End::app-sidebar -->

        <!-- Start::app-content -->
        <div class="main-content landing-main">

            {{$slot}}

            <!-- Start:: Footer -->
            <x-publico.zonas.footer />
            <!-- End:: Footer -->

        </div>
        <!-- End::app-content -->

    </div>

    <div class="scrollToTop">
        <span class="arrow"><i class="ri-arrow-up-s-fill fs-20"></i></span>
    </div>
    <div id="responsive-overlay"></div>
    
    @livewireScripts
    @routes
    <x-publico.script.js />
    @stack('js')

</body>
</html>