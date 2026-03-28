<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">Comunicaciones</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Ciclos</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Detalle</li>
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
                        Ciclos de Comunicaciones
                    </div>
                </div>
                <div class="card-body">

                    <div class="row d-flex">
                        <div class="col-sm-12 col-md-3 m-2">
                            <a href="{{route('cobros.comunicaciones', $cobroId)}}" class="btn btn-primary-light">Listado de Comunicaciones</a>
                        </div>
                        <div class="col-sm-12 col-md-3 m-2">
                            @can('nominas.comunicaciones.ciclos.agregar')
                                @livewire('cobro.comunicacion-ciclo-create', ['comunicacionId' => $comunicacionId])
                            @endcan
                        </div>
                    </div>

                    <x-jet.msj-sesion />
               
                    <div class="pt-4 pb-8 px-4">
                        @livewire('cobro.comunicacion-ciclo-table', ['comunicacionId' => $comunicacionId])
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>