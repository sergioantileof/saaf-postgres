<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">Cartolas</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Cartolas</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Resumen Fechas</li>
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
                        Resumen de Cartolas
                    </div>
                </div>
                <div class="card-body">
                    <div>
                        <a href="{{ route('cartolas.resumen.tipo') }}" class="btn btn-primary m-1">Resumen Clasificación</a>
                        <a href="{{ route('cartolas.resumen.estados') }}" class="btn btn-primary m-1">Resumen Estados</a>
                        <a href="{{ route('cartolas.resumen.ctacte') }}" class="btn btn-primary m-1">Resumen Ctas. Ctes.</a>
                    </div>

                    <x-jet.msj-sesion />
               
                    <div class="pt-4 pb-8 px-4">
                        @livewire('cartola.cartola-resumen-table', ['empresa_id' => $empresa_id])
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>