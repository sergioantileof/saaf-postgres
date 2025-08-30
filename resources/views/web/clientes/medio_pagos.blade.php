<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">Clientes</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Medios de Pago</a></li>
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
                        Medios de Pago
                    </div>
                </div>
                <div class="card-body">
                    <div class="row d-flex">
                        <div class="col-sm-12 col-md-3 m-2">
                            <a href="{{route('clientes', $empresaId)}}" class="btn btn-primary">Listado de Clientes</a>
                        </div>
                        <div class="col-sm-12 col-md-3 m-2">
                            @can('clientes.agregar.mediospagos')
                                @livewire('cliente.medio-pago-create', ['cliente_id' => $clienteId])
                            @endcan
                        </div>
                    </div>

                    <x-jet.msj-sesion />
               
                    <div class="pt-4 pb-8 px-4">
                        @livewire('cliente.medio-pago-table', ['cliente_id' => $clienteId])
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>