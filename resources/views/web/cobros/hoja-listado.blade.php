<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">Reportes</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Hojas</a></li>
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
                        Hojas del Reporte
                    </div>
                </div>
                <div class="card-body">
                    <div>
                    @can('nominas.configuracion.informe.listado.hojas.crear')
                        <a href="{{ route('cobros.configuracion.hoja', $informe->id) }}" class="btn btn-primary-light m-2" >Nueva Hoja</a>
                    @endcan
                        <a href="{{route('cobros.configuracion', $informe->cobro_id)}}" class="btn btn-secondary-light m-2">Configuraciones</a>
                    </div>
                    <x-jet.msj-sesion />
                    <div class="pt-4 pb-8 px-4">
                        <div class="row d-flex align-items-center">
                            <div class="col-10 border">
                                <table class="table table-striped">
                                    <thead>
                                        <tr class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                            <th scope="col" class="px-6 py-3">
                                                Id
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Título
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Posición
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Filia Inicio
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Unión Cobertura
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Estado
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Acciones
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($informe->hojas as $hoja)
                                        <tr>
                                            <td>{{$hoja->id}}</td>
                                            <td>{{$hoja->titulo}}</td>
                                            <td>{{$hoja->posicion}}</td>
                                            <td>{{$hoja->fila_inicio}}</td>
                                            <td>{{$hoja->unionGet}}</td>
                                            <td>{{ucwords($hoja->estado->titulo)}}</td>
                                            <td>
                                                @can('nominas.configuracion.informe.listado.hojas.editar')
                                                    <a class="btn btn-teal-light m-2" href="{{ route('cobros.configuracion.hoja.editar', [$informe->id, $hoja->id]) }}">Editar</a>
                                                @endcan
                                                
                                                @can('nominas.configuracion.informe.listado.hojas.configurar')
                                                    <a class="btn btn-success-light m-2" href="{{ route('configuracion.columna.nomina', ['reporte', $informe->cobro_id, 'informeId='.$informe->id, 'hoja='.$hoja->titulo]) }}">Configurar</a>
                                                @endcan
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>