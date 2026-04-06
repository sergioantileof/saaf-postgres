<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">Procesos</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Procesos</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Listado</li>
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
                <div class="card-header d-sm-flex d-block">
                    <ul class="nav nav-tabs nav-tabs-header mb-0 d-sm-flex d-block" role="tablist">
                        <li class="nav-item m-1">
                            Procesos asociados a la nómina: 
                            <span class="nav-link active">
                                {{ucwords($tituloNomina)}}
                            </span>
                        </li>
                    </ul>
                </div>

                    <div class="card-body">
                        <form action="{{route('procesos.edit', [$cobro_id])}}" method="GET">
                        <div class="row d-flex my-3">
                            <div class="col-sm-12 col-md-3 col-xl-2">
                                <input class="form-control m-2 @empty(!$titulo) border-success  @endempty" type="text" name="titulo" placeholder="Ingresa el título" value="{{$titulo}}">
                            </div>    
                            <div class="col-sm-12 col-md-3 col-xl-2">
                                <select class="form-select m-2 @empty(!$categoria) border-success  @endempty" name="categoria">
                                    <option value="">Elegir Módulo...</option>
                                    @foreach($modulos as $modulo)
                                    <option value="{{$modulo->modulo}}" @selected($modulo->modulo == $categoria)>{{ucwords($modulo->modulo)}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-sm-12 col-md-3 col-xl-2">
                                <button type="submit" class="btn btn-primary-light m-2">Filtrar</button>
                                <a href="{{route('procesos.edit', [$cobro_id])}}" class="btn btn-secondary-light m-2">Borrar Filtros</a>
                            </div>
                        </div>
                    </form>

                        <form action="{{ route('procesos.update') }}" method="POST">
                            @csrf
                            <div class="row my-2">
                                <div class="col-2">
                                    <a href="{{ route('cobros', $empresa_id) }}" class="btn btn-secondary-light">Listado Nóminas</a>
                                </div>
                            </div>

                            <input type="hidden" name="cobro_id" value="{{ $cobro_id }}" />
                            <div class="tab-content">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th scope="col" class="px-6 py-3">
                                                Id
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Proceso Id
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Categoría
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Título
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Encendido
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Configuraciones
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($procesos as $proceso)
                                            <tr class="bg-white border-b dark:bg-gray-900 dark:border-gray-700">
                                                <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                                    <x-input type="hidden" name="id[]" id="id{{$proceso->id}}" value="{{ $proceso->id }}" />
                                                    <x-input type="hidden" name="estado_id_actual[]" value="{{ $proceso->estado_id }}" />
                                                    {{ $proceso->id }}
                                                </th>
                                                <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                                    {{ $proceso->proceso_id }}
                                                </th>                                                
                                                <td class="px-6 py-4">
                                                    {{ucfirst($proceso->proceso->modulo)}}
                                                </td>
                                                <td class="px-6 py-4">
                                                    {{ucfirst($proceso->proceso->titulo)}}
                                                </td>
                                                <td>
                                                    <div class="form-check form-check-lg form-switch">
                                                        <input class="form-check-input estadoId" type="checkbox" role="switch" name="estado_id[]" id="{{$proceso->id}}" value="{{$proceso->estado_id}}" @checked($proceso->estado_id == 1)>
                                                    </div>
                                                </td>
                                                <td>
                                                    @if($proceso->configuraciones->count() > 0)
                                                        <a href={{route('procesos.editar.configuraciones', [$proceso->proceso_id, $proceso->cobro_id])}} class="btn btn-success-light">Configurar</a>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer">
                        <div class="float-end">
                            <a href="{{ route('cobros', $empresa_id) }}" class="btn btn-secondary-light">Listado Nóminas</a>
                        </div>
                    </div>
            </div>
        </div>
    </div>
@push('js')
    <script>
        $(document).ready(function(){
            $('.estadoId').on('click', function(e){
                var id = $(this).attr("id");
                var estado = $(this).val();
                var estadoNuevo = (estado == 1) ? 2 : 1;

                Swal.fire({
                    title: "Deseas cambiar el estado?",
                    showCancelButton: true,
                    confirmButtonText: "Confirmar",
                    cancelButtonText: "Cancelar",
                }).then((result) => {
                    if(result.isConfirmed){

                        $.ajax({  
                            type: "GET",  
                            url: route('api.proceso.update.estado', [id, estado]),
                            dataType: "json", 
                            beforeSend: function() {
                                Swal.fire({
                                    title: "Espere mientras se realiza la modificación.",
                                    timer: 10000,
                                    timerProgressBar: true,
                                didOpen: ()=>{
                                    Swal.showLoading();
                                },
                                }).then((result) => {

                                });

                            },
                            success: function(data){
                                
                                if(data.status == 1){

                                    Swal.fire({
                                        position: "top-end",
                                        icon: "success",
                                        title: data.mensaje,
                                        showConfirmButton: false,
                                        timer: 2000
                                    });

                                    $("#"+id).val(estadoNuevo);
                                    if(estadoNuevo == 1)
                                    {
                                        $("#"+id).prop("checked", true);
                                    }else if(estadoNuevo == 2)
                                    {
                                        $("#"+id).prop("checked", false);
                                    }

                                }else if(data.status == 0){

                                    Swal.fire({
                                        position: "top-end",
                                        icon: "danger",
                                        title: data.mensaje,
                                        showConfirmButton: false,
                                        timer: 2000
                                    });

                                }
                            }
                        }); 
                    }
                });
            })
        });
    </script>
@endpush
</x-app-layout>