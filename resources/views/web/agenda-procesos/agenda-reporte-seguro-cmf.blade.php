<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">
                    Agendar Proceso
                </h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Reporte Seguros CMF</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Agendar</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <!-- Page Header Close -->
    </x-slot>


    <div class="row">
        <div class="col-xl-12">
            @livewire('agenda-procesos.agenda-reporte-seguro-cmf')
        </div>
    </div>
</x-app-layout>