<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">Importar</h1>
            </div>
        </div>
    </x-slot>    

    <div class="row">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">
                        Importar
                    </div>
                </div>
                <div class="card-body">
                    <div>
                        &nbsp;
                    </div>

                    <x-jet.msj-sesion />
               
                    <div class="pt-4 pb-8 px-4">
                        @livewire('importacion.importacion-table', ['empresa_id' => $empresa_id])
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>