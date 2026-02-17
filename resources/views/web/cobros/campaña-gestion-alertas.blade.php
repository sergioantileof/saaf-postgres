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
                            <li class="breadcrumb-item active" aria-current="page">Alertas</li>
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
                        Gestión de Alertas de Campañas
                    </div>
                </div>
                <div class="card-body">

                    <div class="row d-flex">
                        <div class="col-sm-12 col-md-3 m-2">
                            &nbsp;
                        </div>
                        <div class="col-sm-12 col-md-3 m-2">
                            &nbsp;
                        </div>
                    </div>

                    <x-jet.msj-sesion />
               
                    <div class="pt-4 pb-8 px-4">
                        <div class="table-responsive">
                            <table class="table text-nowrap table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Acción</th>
                                        <th>Fecha</th>
                                        <th>Rut</th>
                                        <th>Celular</th>
                                        <th>Email</th>
                                        <th>Parámetros</th>
                                        <th>Estado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($datos as $dato)
                                        <tr scope="row">
                                            <td>{{ucwords($dato->accion)}}</td>
                                            <td>
                                                {{\Carbon\Carbon::parse($dato->fecha)->format('d-m-Y')}}
                                                <br />
                                                {{\Carbon\Carbon::parse($dato->fecha)->format('H:i')}}
                                            </td>
                                            <td>{{$dato->rut}}</td>
                                            <td>{{$dato->celular}}</td>
                                            <td>{{$dato->email}}</td>
                                            <td>{{$dato->parametro_1}}<br />{{$dato->parametro_2}}</td>
                                            <td>{{ucwords($dato->estado->titulo)}}</td>
                                            <td>
                                                @can('nominas.deuda.ver.detalle.bitacora')
                                                    <a href="{{route('bitacoras.show', $dato->deuda->id)}}" class="btn btn-success m-1">Bitácora</a>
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