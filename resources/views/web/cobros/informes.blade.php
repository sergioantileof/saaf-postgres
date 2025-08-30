<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">Configuración de Informes</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Informes</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Detalle</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <!-- Page Header Close -->
    </x-slot>

    <!-- Start::row-1 -->
    <div class="row mb-5">
        <div class="col-xl-12">
            <div class="card custom-card">

                    <div class="card-body">
                        <p>
                            Crea la configuración de los los informes de la nómina
                        </p>
                        <x-jet.msj-sesion />
    
                        <div class="row border mt-3">
                            <div class="text-center my-3">
                                <p>
                                    <strong>
                                        Configura los datos para los informes
                                    </strong>
                                </p>
                            </div>
                            <div class="p-3 flex items-center justify-center text-center">
                                <span><a class="btn btn-primary" href="{{ route('configuracion.columna.informe', ['resumen', $cobro->id, 0]) }}">Resúmenes</a></span>
                                <span><a class="btn btn-primary" href="{{ route('configuracion.columna.informe', ['detalle', $cobro->id, 0]) }}">Detalles</a></span>
                            </div>
                        </div>
                        
                        <div class="row border mt-3">
                            <div class="pt-4 pb-8 px-4">
                                <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                                <th>ID</th>
                                                <th>Tipo</th>
                                                <th>Título</th>
                                                <th>Editar/th>
                                                <th>Ver</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($columnaInformes as $columnaInforme)
                                                <tr class="bg-white border-b dark:bg-gray-900 dark:border-gray-700">
                                                    <td>{{ $columnaInforme->id }}</td>
                                                    <td>{{ ucwords($columnaInforme->tipo) }}</td>
                                                    <td>{{ ucwords($columnaInforme->titulo) }}</td>
                                                    <td><button icon="cog" secondary href="{{ route('configuracion.columna.informe', [$columnaInforme->tipo, $columnaInforme->cobro_id, $columnaInforme->id]) }}" /></td>
                                                    <td><button icon="eye" secondary href="{{ route('cobros.informe.show', [$columnaInforme->tipo, $columnaInforme->cobro_id, $columnaInforme->id]) }}" /></td>
                                                </tr>
                                            @endforeach 
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
    
                    </div>

                    <div class="card-footer">
                        <div class="float-end">
                            <a href="{{ route('cobros', $cobro->empresa_id) }}" class="btn btn-light m-1">Listado</a>
                            <!--<button type="submit" class="btn btn-primary m-1">Actualizar</button>-->
                        </div>
                    </div>
            </div>
        </div>
    </div>
    <!--End::row-1 -->    
</x-app-layout>