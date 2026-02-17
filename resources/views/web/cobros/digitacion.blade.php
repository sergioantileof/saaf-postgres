<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">Nóminas</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Digitación</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Detalle</li>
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
                        Digitación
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
                                        <th>Póliza</th>
                                        <th>Grupo</th>
                                        <th>Rut</th>
                                        <th>Estado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($datos as $dato)
                                        <tr scope="row">
                                            <td>{{$dato->poliza}}</td>
                                            <td>{{$dato->grupo}}</td>
                                            <td>{{$dato->rut_2}}-{{strtolower($dato->dv_2)}}</td>
                                            <td>{{ucwords($dato->estado)}}</td>
                                            <td>
                                                @can('nominas.digitacion.digitar')
                                                    <a href="{{route('deudas.digitar', $dato->id)}}" class="btn btn-warning m-1" title="Digitar"><i class="ri-edit-line"></i></a>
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