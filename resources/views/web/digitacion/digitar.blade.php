<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">Nómina: {{ucwords($cobro->titulo)}}</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Digitación</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Nóminas</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <!-- Page Header Close -->
    </x-slot>

    @livewire('digitacion.digitacion-create', ['id' => $id, 'proceso' => $proceso, 'rut' => $rut])

</x-app-layout>