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
                        <form action="{{route('cobros.gestion.campaña.alertas')}}" method="GET">
                            <div class="row d-flex">
    
                                <div class="col-sm-12 col-md-3 col-xl-2">
                                    <input class="form-control m-2 @empty(!$rutF) border-danger  @endempty" type="number" name="rut" placeholder="Ingresa un rut" value="{{$rutF}}">
                                </div>
                                <div class="col-sm-12 col-md-3 col-xl-2">
                                    <select class="form-select m-2 @empty(!$accionF) border-danger  @endempty" name="accion">
                                        <option value="">Elegir Acción...</option>
                                        @foreach($acciones as $accion)
                                            <option value="{{$accion->key}}" @if($accionF == $accion->key) selected @endif>{{ucwords($accion->titulo)}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-sm-12 col-md-3 col-xl-2">
                                    <select class="form-select m-2 @empty(!$estadoF) border-danger  @endempty" name="estado">
                                        <option value="">Elegir Estado...</option>
                                        @foreach($estados as $estado)
                                            <option value="{{$estado->id}}" @if($estadoF == $estado->id) selected @endif>{{ucwords($estado->titulo)}}</option>
                                        @endforeach
                                    </select>
    
                                    </select>
                                </div>
                                <div class="col-sm-12 col-md-3 col-xl-2">
                                    <select class="form-select m-2 @empty(!$usuario) border-danger  @endempty" name="usuario">
                                        <option value="">Elegir Usuario...</option>
                                        @foreach($users as $user)
                                            <option value="{{$user->user_id}}" @selected($usuario == $user->user_id)>{{ucwords($user->name)}} {{ucwords($user->lastname)}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-sm-12 col-md-3 col-xl-2">
                                    <select class="form-select m-2 @empty(!$tiempo) border-danger  @endempty" name="tiempo">
                                        <option value="vencido" @selected($tiempo == "vencido")>Vencido</option>
                                        <option value="plazo" @selected($tiempo == "plazo")>En Plazo</option>
                                        <option value="todos" @selected($tiempo == "todos")>Todos</option>
                                    </select>
                                </div>
                                <div class="col-sm-12 col-md-3 col-xl-2">
                                    <button type="submit" class="btn btn-primary-light m-1">Filtrar</button>
                                    <a href="{{route('cobros.gestion.campaña.alertas')}}" class="btn btn-secondary-light m-1">Borrar Filtros</a>
                                </div>
                            </div>
                        </form>
                    </div>

                    <x-jet.msj-sesion />
               
                    <div class="pt-4 pb-8 px-4">
                        <div class="table-responsive">
                            <table class="table text-nowrap table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Acción</th>
                                        <th>Fecha  Hora</th>
                                        <th>Cliente / Rut</th>
                                        <th>Email / Celular</th>
                                        <th>Parámetros</th>
                                        <th>Estado / Usuario</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($datos as $dato)
                                        <tr scope="row">
                                            <td>{{ucwords($dato->accion)}}</td>
                                            <td>
                                                {{\Carbon\Carbon::parse($dato->fecha)->format('d-m-Y')}}
                                                <br><br>
                                                {{\Carbon\Carbon::parse($dato->fecha)->format('H:i')}}
                                            </td>
                                            <td>
                                                <span class="text-danger">{{$dato->deuda->razon_social}}</span>
                                                @empty(!$dato->rut)
                                                <br><br>
                                                Rut: {{$dato->rut}}</td>                                                    
                                                @endempty
                                            <td>
                                                @empty(!$dato->email)
                                                    {{$dato->email}}
                                                    <br>
                                                @endempty
                                                @empty(!$dato->celular)
                                                    <br>
                                                    {{$dato->celular}}
                                                @endempty
                                            </td>
                                            <td>{{$dato->parametro_1}}<br><br>{{$dato->parametro_2}}</td>
                                            <td>
                                                {{ucwords($dato->estado->titulo)}}
                                                <br><br>
                                                {{ucwords($dato->user->name)}} {{ucwords($dato->user->lastname)}}
                                            </td>
                                            <td>
                                                @if($dato->estado->id == 4)
                                                    <a href="{{route('campaña.gestionar.alerta', $dato->id)}}" class="btn btn-warning-light m-1">Gestionar</a>
                                                @endif

                                                @can('nominas.deuda.ver.detalle.bitacora')
                                                    <a href="{{route('bitacoras.show', $dato->deuda_id)}}" class="btn btn-success-light m-1" target="_blank">Bitácora</a>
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