<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">Configuraciones</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Configuraciones</a></li>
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
                    <h6 class="m-4">
                        Crea la configuración de los los procesos de entrada, salida y respuesta del procesamiento de nómina
                    </h6>
                    <x-jet.msj-sesion />
                    <div class="row border">
                        <div class="text-center my-3">
                            <p>
                                <h6>
                                    Configura los datos para la nómina
                                </h6>
                            </p>
                        </div>
                        <div class="p-3 flex items-center justify-center text-center">
                            @can('nominas.configuracion.input.entrada')
                                <span class="col">
                                    <a class="btn btn-primary-light my-2 mx-2" href="{{ route('configuracion.columna.nomina', ['entrada', $cobro_id]) }}">Entrada</a>
                                </span>
                            @endcan

                            @can('nominas.configuracion.input.salida')
                                <span class="col">
                                    <a class="btn btn-warning-light my-2 mx-2" href="{{ route('configuracion.columna.nomina', ['salida', $cobro_id]) }}">Salida</a>
                                </span>
                            @endcan

                            @can('nominas.configuracion.input.respuesta')
                                <span class="col">
                                    <a class="btn btn-success-light my-2 mx-2" href="{{ route('configuracion.columna.nomina', ['respuesta', $cobro_id]) }}">Respuesta</a>
                                </span>
                            @endcan

                            @can('nominas.configuracion.input.vista.busqueda')
                                <span class="col">
                                    <a class="btn btn-secondary-light my-2 mx-2" href="{{ route('configuracion.columna.nomina', ['busqueda', $cobro_id]) }}">Vista Búsqueda</a>
                                </span>
                            @endcan

                            <span class="col">
                                <a class="btn btn-teal-light my-2 mx-2" href="{{route('configuracion.columna.nomina.listado', $cobro_id)}}">Listado Configuraciones</a>
                            </span>

                            @can('nominas.exportar.reporte.default')
                                <span class="col">
                                    <a class="btn btn-success-light my-2 mx-2" href="{{route('agenda.reportes.default.form', $cobro_id)}}">Exportar Reporte Default</a>
                                </span>
                            @endcan
                        </div>
                    </div>
                    <div class="row border mt-3">
                        <div class="text-center my-3">
                            <p>
                                <h6>
                                    Configura los datos para informes y gráficos
                                </h6>
                            </p>
                        </div>
                        <div class="p-3 flex items-center justify-center text-center">
                            @can('nominas.configuracion.graficos.crear')
                                <span>
                                    <a class="btn btn-success-light my-2 mx-2" href="{{ route('configuracion.grafico.create', $cobro_id) }}">Crear Gráfico</a>
                                </span>
                            @endcan

                            @can('nominas.configuracion.informe.crear')
                                <span>
                                    <a class="btn btn-primary-light my-2 mx-2" href="{{ route('configuracion.columna.informe', ['resumen', $cobro_id, 0]) }}">Crear Reporte</a>
                                </span>
                            @endcan
                            <!--
                            <span>
                                <a class="btn btn-secondary-light my-2 mx-2" href="route('configuracion.columna.informe', ['detalle', $cobro_id, 0]) }}">Detalles</a>
                            </span>
                            -->
                        </div>
                    </div>
                    
                    <h5 class="my-3">Informes</h5>
                    <div class="row border mt-3">
                        <div class="pt-4 pb-8 px-4">
                            <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
                                <table class="table table-striped">
                                    <thead>
                                        <tr class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                            <th scope="col" class="px-6 py-3">
                                                ID
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Tipo
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Título
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Título Reporte
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Ruta
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Método
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Editar
                                            </th>
                                        </tr>
                                    </thead>
                                    @if(!empty($columnaInformes))
                                        <tbody>
                                            @foreach($columnaInformes as $columnaInforme)
                                                <tr class="bg-white border-b dark:bg-gray-900 dark:border-gray-700">
                                                    <td class="px-2 py-3">
                                                        {{$columnaInforme->id}}
                                                    </td>
                                                    <td class="px-2 py-3">
                                                        {{ucwords($columnaInforme->tipo) }}
                                                    </td>
                                                    <td class="px-2 py-3">
                                                        {{$columnaInforme->titulo_reporte}}
                                                    </td>
                                                    <td class="px-2 py-3">
                                                        {{ucwords($columnaInforme->titulo)}}
                                                    </td>
                                                    <td class="px-2 py-3">
                                                        {{$columnaInforme->ruta_disco}}
                                                    </td>
                                                    <td class="px-2 py-3">
                                                        {{ucwords($columnaInforme->metodo_entrega)}}
                                                    </td>
                                                    <td class="px-2 py-3">
                                                        @can('nominas.configuracion.informe.editar')
                                                            <a class="btn btn-primary-light m-2" href="{{ route('configuracion.columna.informe', [$columnaInforme->tipo, $columnaInforme->cobro_id, $columnaInforme->id]) }}">Editar</a>
                                                        @endcan
                                                        
                                                        @can('nominas.configuracion.informe.agendar.exportacion')
                                                            <a class="btn btn-secondary-light m-2" href="{{ route('agenda.reportes.form', $columnaInforme->id) }}">Agendar Exportación</a>
                                                        @endcan

                                                        @can('nominas.configuracion.informe.listado.hojas')
                                                            <a class="btn btn-success-light m-2" href="{{ route('cobros.configuracion.hoja.listado', $columnaInforme->id) }}">Listado Hojas</a>
                                                        @endcan

                                                        @can('nominas.configuracion.informe.listado.filtros')
                                                            <a class="btn btn-warning-light m-2" href="{{ route('cobros.configuracion.filtro.listado', $columnaInforme->id) }}">Listado Filtros</a>
                                                        @endcan
                                                    </td>
                                                </tr>
                                            @endforeach 
                                        </tbody>
                                    @endif
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <h5 class="my-3">Gráficos</h5>
                    <div class="row border mt-3">
                        <div class="pt-4 pb-8 px-4">
                            <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
                                <table class="table table-striped">
                                    <thead>
                                        <tr class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                            <th scope="col" class="px-6 py-3">
                                                ID
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Tipo
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Título
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Colores
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Alto
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Espacios / Límite Registros
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Títulos Ejes
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Estado
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Editar
                                            </th>
                                        </tr>
                                    </thead>
                                    @if(!empty($graficos))
                                        <tbody>
                                            @foreach($graficos as $grafico)
                                                <tr class="bg-white border-b dark:bg-gray-900 dark:border-gray-700">
                                                    <td class="px-2 py-3">
                                                        {{$grafico->id}}
                                                    </td>
                                                    <td class="px-2 py-3">
                                                        {{ucwords($grafico->tipo) }}
                                                    </td>
                                                    <td class="px-2 py-3">
                                                        {{$grafico->titulo}}
                                                    </td>
                                                    <td class="px-2 py-3">
                                                        {{ucwords($grafico->colores)}}
                                                    </td>
                                                    <td class="px-2 py-3">
                                                        {{$grafico->alto}}
                                                    </td>
                                                    <td class="px-2 py-3">
                                                        {{$grafico->espacio}}
                                                        <br>
                                                        {{$grafico->limite_registros}}
                                                    </td>
                                                    <td class="px-2 py-3">
                                                        X: {{$grafico->tituloX}}
                                                        <br>
                                                        Y: {{$grafico->tituloY}}
                                                    </td>
                                                    <td class="px-2 py-3">
                                                        {{ucwords($grafico->estado->titulo)}}
                                                    </td>
                                                    <td class="px-2 py-3">
                                                        @can('nominas.configuracion.graficos.editar')
                                                            <a class="btn btn-primary-light m-2" href="{{ route('configuracion.grafico.editar', [$grafico->id, 'cobroId='.$cobro_id]) }}">Editar</a>
                                                        @endcan

                                                        @can('nominas.configuracion.graficos.editar.atributos')
                                                            <a class="btn btn-secondary-light m-2" href="{{ route('configuracion.grafico.columna.editar', [$grafico->id, 'cobroId='.$cobro_id]) }}">Editar Atributos</a>
                                                        @endcan

                                                        @can('nominas.configuracion.graficos.crear.atributos')
                                                            <a class="btn btn-success-light m-2" href="{{ route('configuracion.grafico.columna.create', [$grafico->id, 'cobroId='.$cobro_id]) }}">Crear Atributos</a>
                                                        @endcan
                                                    </td>
                                                </tr>
                                            @endforeach 
                                        </tbody>
                                    @endif
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="float-end">
                        <a href="{{ route('cobros', $empresa_id) }}" class="btn btn-light m-1">Listado</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--End::row-1 -->    
</x-app-layout>