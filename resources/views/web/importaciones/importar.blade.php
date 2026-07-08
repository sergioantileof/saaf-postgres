<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">
                    Importar en: <strong class="text-success">{{ ucwords($importador->titulo) }}</strong>
                </h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Importador</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Importar</li>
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
                        Completa los Datos
                    </div>
                </div>
                <div class="card-body">

                    <x-jet.msj-sesion />
               
                    <div class="pt-3 pb-3 px-4">
                        <form method="POST" action="{{ route('importador.importar.proceso') }}" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="empresa_id" value="{{ $importador->empresa_id }}" />
                            <input type="hidden" name="url" value="{{ URL::current() }}" />
                            <div class="col-6 my-3">
                                <label for="first-name" class="form-label">Fecha Cartolas Importar</label>
                                <input type="date" class="form-control" name="fecha_cartola" value="{{$fechaImportar}}" required>
                            </div>
                            <div class="col-6 my-3">
                                <label for="first-name" class="form-label">Fecha Cartolas Exportar</label>
                                <input type="date" class="form-control" name="fecha_cartola_exportar" value="{{$fechaExportar}}" required>
                            </div>
                            <div class="flex items-center justify-center mt-3 mb-5">
                                <a href="{{ route('importador') }}" class="btn btn-secondary-light m-2">Listado</a>
                                <button type="submit" class="btn btn-success-light m-2">Agendar Proceso</button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
    @push('js')
        <script>
            $(document).ready(function(){
                $('.select2').select2({});

            });
        </script>
    @endpush    
</x-app-layout>