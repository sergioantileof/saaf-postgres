<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">Malla de Procesos</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Malla</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Listado</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <!-- Page Header Close -->
    </x-slot>

    <div class="row">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">
                        Detalles
                    </div>
                </div>
                <div class="card-body">
                    <x-jet.msj-sesion />
                   <div class="row py-3">
                        @can('usuarios.crear')
                            @livewire('monitor.malla-create')
                        @endcan
                    </div>
                    <div class="row">
                        @livewire('monitor.malla-table')
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>