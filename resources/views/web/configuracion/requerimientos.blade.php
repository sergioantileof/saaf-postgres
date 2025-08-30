<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">Requerimientos</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Requerimientos</a></li>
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
                        Requerimientos
                    </div>
                </div>
                <div class="card-body">
                    @can('usuarios.crear')
                    <div class="row">
                        <div class="col-xl-6">
                            @livewire('requerimientos.requerimiento-admin-create')
                        </div>
                        <div class="col-xl-6">
                            @livewire('requerimientos.requerimiento-admin-create-sub')
                        </div>
                    </div>
                    @endcan

                    <x-jet.msj-sesion />
               
                    <div class="pt-4 pb-8 px-4">
                        @livewire('requerimientos.requerimiento-admin-listado')
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>