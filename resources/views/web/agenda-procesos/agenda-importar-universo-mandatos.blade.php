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
                            <li class="breadcrumb-item"><a href="#">Importar</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Univerrso Mandatos</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <!-- Page Header Close -->
    </x-slot>


    <div class="row">
        <div class="col-xl-12">
            @livewire('agenda-procesos.agenda-importar-universo-mandatos')
        </div>
    </div>
</x-app-layout>