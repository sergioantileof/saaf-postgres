<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">Digitación</h1>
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

                    <form action="{{route('digitacion')}}" method="GET">
                        <div class="row d-flex">

                            <div class="col-sm-12 col-md-3 col-xl-2">
                                <input class="form-control m-2 @empty(!$rut) border-danger  @endempty" type="number" name="rut" placeholder="Ingresa un rut" value="{{$rut}}">
                            </div>
                            <div class="col-sm-12 col-md-3 col-xl-2">
                                <input class="form-control m-2 @empty(!$poliza) border-danger  @endempty" type="number" name="poliza" placeholder="Ingresa una póliza" value="{{$poliza}}">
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
                            <div class="col-sm-12 col-md-3 col-xl-3">
                                <button type="submit" class="btn btn-primary-light m-2">Filtrar</button>

                                <a href="{{route('digitacion')}}" class="btn btn-secondary-light m-2">Borrar Filtros</a>

                                <button type="button" class="btn btn-success-light m-2 clickDigitar">Nueva Digitación</button>
                            </div>
                        </div>
                    </form>

                    <x-jet.msj-sesion />
               
                    <div class="pt-4 pb-8 px-4">
                        <div class="table-responsive">
                            <table class="table text-nowrap table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        @foreach($matrizCamposListados as $matrizCampoListado)
                                        @php
                                            $campo = $matrizCampoListado['campo'];
                                            $titulo = $matrizCampoListado['titulo'];
                                            $tipoDato = $matrizCampoListado['dato'];
                                        @endphp
                                        <td>{{ucwords($titulo)}}</td>
                                        @endforeach
                                        <th>Estado</th>
                                        <th>Usuario</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($datos as $dato)
                                        <tr scope="row">
                                            @foreach($matrizCamposListados as $matrizCampoListado)
                                            @php
                                             $campo = $matrizCampoListado['campo'];
                                             $titulo = $matrizCampoListado['titulo'];
                                             $tipoDato = $matrizCampoListado['dato'];
                                            @endphp
                                            <td>{{ucwords($dato->$campo)}}</td>
                                            @endforeach

                                            <td>{{ucwords($dato->estado)}}</td>
                                            <td>{{ucwords($dato->user->name)}} {{ucwords($dato->user->lastname)}}</td>
                                            <td>
                                                @can('nominas.digitacion.digitar')
                                                    <div class="btn-group" role="group">
                                                        <button id="btnGroupDrop{{$dato->id}}" type="button" class="btn btn-primary-light">
                                                            Elegir Acción
                                                        </button>
                                                        <button type="button" class="btn btn-primary-light dropdown-toggle dropdown-toggle-split me-2" data-bs-toggle="dropdown" aria-expanded="false">
                                                            <span class="visually-hidden">Toggle Dropdown</span>
                                                        </button>
                                                        <ul class="dropdown-menu" aria-labelledby="btnGroupDrop1">
                                                            <li><a href="{{route('digitacion.digitar', [$dato->id, 'titular'])}}" class="dropdown-item btn btn-warning-light m-1" title="Inicia Digitación de Titular">Alta Titular</a></li>
                                                            <li><a href="{{route('digitacion.digitar', [$dato->id, 'dependiente'])}}" class="dropdown-item btn btn-success-light m-1" title="Inicia Digitación de Dependientes">Alta Dependientes</a></li>
                                                            <li><a href="{{route('digitacion.digitar', [$dato->id, 'beneficiario'])}}" class="dropdown-item btn btn-primary-light m-1" title="Inicia Digitación de Beneficiarios">Designación Beneficiarios</a></li>
                                                            <li><a href="{{route('digitacion.digitar', [$dato->id, 'baja-titular'])}}" class="dropdown-item btn btn-danger-light m-1" title="Inicia Baja de Titular">Baja Titular</a></li>
                                                            <li><a href="{{route('digitacion.digitar', [$dato->id, 'baja-dependiente'])}}" class="dropdown-item btn btn-secondary-light m-1" title="Inicia Baja de Dependientes">Baja Dependientes</a></li>
                                                        </ul>
                                                    </div>

                                                    <a href="{{route('digitacion.digitar', [$dato->id, 'baja-dependiente'])}}" class="btn btn-success-light m-1" title="Inicia Baja de Dependientes">Iniciar</a>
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
@push('js')
    <script>

        $(document).ready(function(){

            $('.clickDigitar').on('click', function(e){

                Swal.fire({
                    title: "Ingresa el rut a digitar",
                    input: "text",
                    inputAttributes: {
                        autocapitalize: "off"
                    },
                    customClass: {
                        validationMessage: 'my-validation-message',
                    },
                    showCancelButton: true,
                    confirmButtonText: "Iniciar Digitación",
                    cancelButtonText: "Cancelar",
                    showLoaderOnConfirm: true,
                preConfirm: async(rut) =>{
                    if(!rut)
                    {
                        Swal.showValidationMessage('<i class="fa fa-info-circle"></i> Ingresa el Rut sin Dv')
                    }
                },
                }).then((result) => {
                    if(result.isConfirmed){
                        var url = route('digitacion.digitar', [0,'titular', result.value]);
                        document.location.href = url;
                    }
                });
            })
        });
    </script>
@endpush
</x-app-layout>