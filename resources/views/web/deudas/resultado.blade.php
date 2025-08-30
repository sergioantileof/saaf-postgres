<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">
                        Resultado de carga: <strong class="text-success"">{{ ucwords($titulo) }}</strong>
                </h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Importar</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Resultado</li>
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
                                <div class="col-12 text-center mb-3">
                                    <a class="btn btn-success" href="{{ route('empresas') }}">Listado Empresas</a>
                                    <a class="btn btn-success" href="{{ route('cobros', $empresa_id) }}">Listado Cobros</a>
                                    <a class="btn btn-success" href="{{ route('deudas.importar', $cobro_id) }}">Importar Cobro</a>
                                </div>
                            </div>
                            <div class="pt-4 pb-8 px-4">
                                @if(Session::has('mensaje'))
                                    <div class="row text-center text-success border py-3">
                                        <strong>{{ session()->get('mensaje') }}</strong>
                                    </div>
                                    @php
                                        $errores = Session::get('errores');
                                    @endphp
                                    <div class="row">
                                        <table class="table text-nowrap table-bordered" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>Fila</th>
                                                    <th>Rut</th>
                                                    <th>Índice</th>
                                                    <th>Título</th>
                                                    <th>Valor</th>
                                                    <th>Nulo</th>
                                                    <th>Tipo Dato</th>
                                                    <th>Matriz</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @for($e = 0 ; $e < count($errores) ; $e++)
                                                    <tr>
                                                        <td>{{ $errores[$e]['fila'] }}</td>
                                                        <td>{{ $errores[$e]['rut'] }}</td>
                                                        <td>{{ $errores[$e]['indice'] }}</td>
                                                        <td>{{ $errores[$e]['titulo'] }}</td>
                                                        <td>{{ $errores[$e]['valor'] }}</td>
                                                        <td>{{ $errores[$e]['nulo'] }}</td>
                                                        <td>{{ $errores[$e]['tipo_dato'] }}</td>
                                                        <td>{{ $errores[$e]['matriz'] }}</td>
                                                    </tr>
                                                    @endfor
                                            </tbody>
                                        </table>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="float-end">
                        <a href="{{ route('cobros.configuracion', $cobro_id) }}"  class="btn btn-light m-1">Listado</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--End::row-1 -->    
</x-app-layout>