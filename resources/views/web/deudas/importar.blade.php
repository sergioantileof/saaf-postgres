<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">
                        Importar nómina: <strong class="text-success">{{ ucwords($cobro->titulo) }}</strong>
                </h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Importar</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Nómina</li>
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
                <!--
                <div class="card-header d-sm-flex d-block">
                    <ul class="nav nav-tabs nav-tabs-header mb-0 d-sm-flex d-block" role="tablist">
                        <li class="nav-item m-1">
                            <a class="nav-link active" data-bs-toggle="tab" role="tab" aria-current="page" href="#personal-info" aria-selected="true">Información Personal</a>
                        </li>
                    </ul>
                </div>
                -->
                <div class="card-body">
                    <div class="tab-content">
                        <div class="tab-pane show active" id="personal-info" role="tabpanel">

                            <div class="row">

                                <form method="POST" action="{{ route('deudas.generar.importar') }}" enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="cobro_id" value="{{ $cobro->id }}" />
                                    <input type="hidden" name="importar_formato" value="{{ $cobro->importar_formato }}" />
                                    <input type="hidden" name="importar_delimitador" value="{{ $cobro->importar_delimitador }}" />
                                    <input type="hidden" name="url" value="{{ URL::current() }}" size="70" />
                                    @if($cobro->categoria == 'colectivo')
                                    <div class="mb-3">
                                        <label for="first-name" class="form-label">Fecha Recepción</label>
                                        <input class="form-control" type="date" placeholder="Fecha Entrega" name="fecha_entrega" required />
                                    </div>
                                    @endif
                                    <div class="mb-3">
                                        <label for="first-name" class="form-label">Período Proceso</label>
                                        <input class="form-control" type="date" placeholder="Período" name="periodo" required />
                                    </div>
                                    <div class=" col-12 mb-3">
                                        <label for="first-name" class="form-label">Nómina a Importar</label>
                                        <input class="form-control" type="file" placeholder="Seleccione archivo a importar" name="archivo" autofocus required accept="csv, xlsx" />
                                    </div>
                                    <div class="col-12 text-center mb-3">
                                        <a href="{{ route('cobros', $cobro->empresa_id) }}" class="btn btn-success">Listado</a>
                                        <button type="submit" class="btn btn-success">Importar Archivo</button>
                                    </div>
                                </form>
                            </div>
            
                            <div class="pt-4 pb-8 px-4">
                                <form action="{{ route('columnanominas.editar', ['entrada', 1]) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="cobro_id" value="{{ $cobro->id }}" />
                                    <input type="hidden" name="tipo" value="{{ $cobro->tipo }}" />
                                    <input type="hidden" name="url" value="{{ URL::current() }}" size="70" />
                                
                                    <div class="row">
                                        <table class="table text-nowrap table-bordered" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>Col ID</th>
                                                    <th>Índice</th>
                                                    <th>Título</th>
                                                    <th>Nombre</th>
                                                    <th>Ancho</th>
                                                    <th>Nulo</th>
                                                    <th>Tipo</th>
                                                    <th>Largo</th>
                                                    <th>Valor</th>
                                                    <th>Estado</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($columnas as $columna)
                                                    <tr>
                                                        <th>{{ $columna->id }}</th>
                                                        <td>{{ $columna->indice }}</td>
                                                        <td>{{ $columna->titulo }}</td>
                                                        <td>{{ $columna->nombre }}</td>
                                                        <td>{{ $columna->ancho }}</td>
                                                        <td>{{ $columna->nulo }}</td>
                                                        <td>{{ $columna->tipo_dato }}</td>
                                                        <td>{{ $columna->largo }}</td>
                                                        <td>{!! str_replace(';', '<br>', e(strtoupper($columna->matriz))) !!}</td>
                                                        <td>{{ ($columna->estado_id == 1) ? 'Activo' : 'Anulado' }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="float-end">
                        <a href="{{ route('cobros.configuracion', $cobro->id) }}"  class="btn btn-light m-1">Listado</a>
                        <button type="submit" class="btn btn-primary m-1">Actualizar</button>                            
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--End::row-1 -->    
</x-app-layout>