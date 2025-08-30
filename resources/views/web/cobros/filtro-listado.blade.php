<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">Reportes</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Filtros</a></li>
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
                        Filtros del Reporte
                    </div>
                </div>
                <div class="card-body">
                    <div>
                        @if($tipo == 'rendicion')
                            @can('nominas.configuracion.informe.listado.filtros.crear')
                                <a href="{{ route('cobros.configuracion.filtro', [$id, 'tipo=rendicion']) }}" class="btn btn-success-light m-2" >Nuevo Filtro</a>
                            @endcan

                            <a href="{{route('recaudadores.rendiciones.index')}}" class="btn btn-danger-light m-2">Rendición Recaudadores</a>
                        @else
                            @can('nominas.configuracion.informe.listado.filtros.crear')
                                <a href="{{ route('cobros.configuracion.filtro', $id) }}" class="btn btn-success-light m-2" >Nuevo Filtro</a>
                            @endcan
                            <a href="{{route('cobros.configuracion', $cobro_id)}}" class="btn btn-danger-light m-2">Configuraciones</a>
                        @endif

                    </div>
                    <x-jet.msj-sesion />
                    <div class="pt-4 pb-8 px-4">
                        <div class="row d-flex align-items-center">
                            <div class="col-12 border">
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
                                                Campo
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Operador
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Valor
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Tipo
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Requerido
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Acción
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
                                        @foreach($filtros as $filtro)
                                        <tr>
                                            <td>{{$filtro->id}}</td>
                                            <td>{{$filtro->titulo}}</td>
                                            <td>{{$filtro->columna->nombre}}</td>
                                            <td>{{$filtro->operador}}</td>
                                            <td>{{$filtro->valor}}</td>
                                            <td>{{$filtro->tipo}}</td>
                                            <td>{{$filtro->getRequerido}}</td>
                                            <td>{{$filtro->accion}}</td>
                                            <td>{{ucwords($filtro->estado->titulo)}}</td>
                                            <td>
                                                @can('nominas.configuracion.informe.listado.filtros.editar')
                                                    <a class="btn btn-primary-light m-2" href="{{ route('cobros.configuracion.filtro.editar', [$id, $filtro->id, 'tipo='.$filtro->tipo_filtro]) }}">Editar</a>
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