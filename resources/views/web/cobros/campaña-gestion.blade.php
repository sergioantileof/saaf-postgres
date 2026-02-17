<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">Nóminas</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Campaña</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Gestión</li>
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
                        Gestión de Campañas
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{route('cobros.gestion.campaña')}}" method="GET">
                        <div class="row d-flex">

                            <div class="col-sm-12 col-md-3 col-xl-2">
                                <input class="form-control m-2" type="number" name="rut" placeholder="Ingresa un Rut" value="{{$rut}}">
                            </div>
                            <div class="col-sm-12 col-md-3 col-xl-2">
                                <input class="form-control m-2" type="number" name="poliza" placeholder="Ingresa una Póliza" value="{{$poliza}}">
                            </div>
                            <div class="col-sm-12 col-md-3 col-xl-2">
                                <select class="form-select m-2" name="estado">
                                    <option value="">Elegir Estado...</option>
                                    @foreach($columnaEstados as $columnaEstado)
                                        <option value="{{$columnaEstado['indice']}}" @if($estado == $columnaEstado['indice']) selected @endif>{{ucwords($columnaEstado['titulo'])}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-sm-12 col-md-3 col-xl-3">
                                <button type="submit" class="btn btn-primary m-2">Filtrar</button>

                                <a href="{{route('cobros.gestion.campaña')}}" class="btn btn-secondary m-2">Borrar Filtros</a>
                            </div>
                        </div>
                    </form>

                    <x-jet.msj-sesion />
               
                    <div class="pt-4 pb-8 px-4">
                        <div class="table-responsive">
                            <table class="table text-nowrap table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Póliza</th>
                                        <th>Rut</th>
                                        <th>Estado</th>
                                        <th>Medio Pago</th>
                                        <th>Email</th>
                                        <th>Teléfono</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($datos as $dato)
                                        <tr scope="row">
                                            <td>{{$dato->poliza}}</td>
                                            <td>{{$dato->rut}}</td>
                                            <td>{{\App\Helpers\EstadosHelpers::getColorEstado($dato->estado)}}</td>
                                            <td>{{ucwords($dato->agrupador_1)}}</td>
                                            <td>{{strtolower($dato->email)}}</td>
                                            <td>{{ucwords($dato->telefono)}}</td>
                                            <td>
                                                @can('nominas.deuda.ver.detalle.bitacora')
                                                    <a href="{{route('bitacoras.show', $dato->id)}}" class="btn btn-success m-1">Bitácora</a>
                                                @endcan
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            @if( $datos->hasPages())
                                <div class="row pt-3">
                                    {{$datos->links()}}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>