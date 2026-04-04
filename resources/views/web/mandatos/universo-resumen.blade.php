<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">Universo</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Mandatos</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Resumen</li>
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
                        Detalle Mandatos Bancarios
                    </div>
                </div>
                <div class="card-body">
                    <x-jet.msj-sesion />               
                    <div>
                        @livewire('mandatos.universo-resumen')
                    </div>
                </div>

            </div>
        </div>
    </div>      
</x-app-layout>