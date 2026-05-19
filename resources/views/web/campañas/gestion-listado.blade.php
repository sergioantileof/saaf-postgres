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
                        Gestión de Campañas {{$usuario}}
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{route('cobros.gestion.campaña')}}" method="GET">
                        <div class="row d-flex">
                            <div class="col-sm-12 col-md-3 col-xl-1">
                                <input class="form-control m-2 @empty(!$rut) border-danger  @endempty" type="number" name="rut" placeholder="Ingresa un rut" value="{{$rut}}">
                            </div>
                            <div class="col-sm-12 col-md-3 col-xl-1">
                                <input class="form-control m-2 @empty(!$poliza) border-danger  @endempty" type="number" name="poliza" placeholder="Ingresa una póliza" value="{{$poliza}}">
                            </div>
                            <div class="col-sm-12 col-md-3 col-xl-2">
                                <input class="form-control m-2 @empty(!$razonSocial) border-danger  @endempty" type="text" name="razon_social" placeholder="Ingresa el nombre del cliente" value="{{$razonSocial}}">
                            </div>
                            <div class="col-sm-12 col-md-3 col-xl-2">
                                <select class="form-select m-2 @empty(!$estado) border-danger  @endempty" name="estado">
                                    <option value="">Elegir Estado...</option>
                                    @foreach($columnaEstados as $columnaEstado)
                                        <option value="{{$columnaEstado->key}}" @if($estado == $columnaEstado->key) selected @endif>{{ucwords($columnaEstado->titulo)}}</option>
                                    @endforeach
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
                            <div class="col-sm-12 col-md-3 col-xl-1">
                                <select class="form-select m-2 @empty(!$nuevos) border-danger  @endempty" name="nuevos">
                                    <option value="">Todos...</option>
                                    <option value="1" @selected($nuevos == '1')>Contactos Nuevos</option>
                                </select>
                            </div> 
                            <div class="col-sm-12 col-md-3 col-xl-2">
                                <div class="btn-group">
                                    <button type="submit" class="btn btn-primary-light">Filtrar</button>
                                    <a href="{{route('cobros.gestion.campaña')}}" class="btn btn-secondary-light">Borrar Filtros</a>
                                </div>
                            </div>
                        <div class="row d-flex">
                            <div class="col-sm-12 col-md-4 col-xl-2">
                                <select class="form-select m-2 @empty(!$nomina) border-danger  @endempty" name="nomina">
                                    <option value="">Elegir Nómina...</option>
                                    @foreach($nominas as $nom)
                                        <option value="{{$nom->id}}" @selected($nom->id == $nomina)>{{ucwords($nom->titulo)}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-sm-12 col-md-4 col-xl-2">
                                <select class="form-select m-2 @empty(!$subnomina) border-danger  @endempty" name="subnomina">
                                    <option value="">Elegir Subnómina...</option>
                                    @empty(!$subnominas)
                                    @foreach($subnominas as $subnom)
                                        <option value="{{$subnom->id}}" @selected($subnom->id == $subnomina)>{{ucwords($subnom->periodo)}} - {{$subnom->archivo}}</option>
                                    @endforeach
                                    @endempty
                                </select>
                            </div>
                        </div>                        
                    </form>

                    <x-jet.msj-sesion />
               
                    <div class="pt-4 pb-8 px-4">
                        <div class="table-responsive">
                            <table class="table text-nowrap table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Cliente</th>
                                        <th>Póliza</th>
                                        <th>Rut</th>
                                        <th>Monto</th>
                                        <th>F. Vencimiento</th>
                                        <th>Medio Pago</th>
                                        <th>Estado</th>
                                        <th>Usuario</th>
                                        <th>Avisos</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($datos as $dato)
                                        <tr scope="row">
                                            <td>
                                                {{ucwords($dato->razon_social)}} 
                                            </td>
                                            <td>{{$dato->poliza}}</td>
                                            <td>
                                                {{$dato->rut}}
                                                @empty(!$dato->dv)
                                                    -{{ucwords($dato->dv)}}
                                                @endempty
                                            </td>
                                            <td>{{number_format($dato->total, 0, ",", ".")}}</td>
                                            <td>{{$dato->fecha_cargo}}</td>
                                            <td>{{ucwords($dato->agrupador_1)}}</td>
                                            <td>{{\App\Helpers\EstadosHelpers::getColorEstado($dato->estado)}}</td>
                                            <td>{{ucwords($dato->user->name)}} {{ucwords($dato->user->lastname)}}</td>
                                            <td>
                                                @if($dato->contactoscelular->count() >= 1)
                                                <span class="text-warning fs-4"><i class="ri-customer-service-2-line" title="Cliente tiene {{$dato->contactoscelular->count()}} celulares"></i></span>
                                                @endif                                         
                                                @if($dato->contactoscelularnuevos->count() >= 1)
                                                    <span class="text-success fs-4"><i class="ri-check-double-line" title="Cliente tiene nuevos contactos"></i></span>
                                                @endif
                                            </td>
                                            <td>
                                                @can('nominas.deuda.ver.detalle.bitacora')
                                                    <a href="{{route('bitacoras.show', $dato->id)}}" class="btn btn-success-light m-1">Bitácora</a>
                                                @endcan

                                                <a href="{{route('campaña.crear.alerta', $dato->id)}}" class="btn btn-warning-light m-1">Crear Alerta</a>

                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            @if( $datos->hasPages())
                                <div class="row pt-3">
                                    {{$datos->withQueryString()->links()}}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>