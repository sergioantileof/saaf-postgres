<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">Detalle Comparación Subnómina</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Subnóminas</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Detalle Comparación</li>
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
                <div class="card-body">
                    <div>
                        <a href="{{ route('subnominas', [$cobro_id]) }}" class="btn btn-primary">Subnóminas</a>
                    </div>
                    <x-jet.msj-sesion />
                </div>
                <div class="pt-4 pb-8 px-4">
                    @livewire('deuda.deuda-auditoria-table', ['subnomina_id' => $subnomina_id])
                </div>
            </div>
        </div>
    </div>
</x-app-layout>