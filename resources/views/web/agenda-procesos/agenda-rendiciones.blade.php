<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">
                    Agendar Proceso
                </h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Formulario</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Agendar</li>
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
                        Agendar Importación de Rendiciones: <strong>{{ucwords($rendicionRecaudador->titulo)}}</strong>
                    </div>
                </div>
                <div class="card-body">

                    <x-jet.msj-sesion />
               
                    @if($generaImportarRendicionEstado == 2)
                        <div class="alert alert-danger alert-dismissible fade show my-2">
                            <p>La nómina no tiene habilitado el proceso <strong>{{ucwords($generaImportarRendicionTitulo)}}</strong>, debes habilitarlo.</p>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"><i class="bi bi-x"></i></button>
                        </div>
                    @endif
                    <div class="pt-3 pb-3 px-4">
                        <form method="POST" action="{{ route('agenda.rendiciones.form.proceso') }}" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="url" value="{{ URL::current() }}">
                            <input type="hidden" name="rendicionRecaudadorId" value="{{$rendicionRecaudador->id}}">
                            <input type="hidden" name="proceso" value="{{$rendicionRecaudador->key_agenda_proceso}}">
                            <input type="hidden" name="archivo_default" value="{{$rendicionRecaudador->archivo}}">
                            <input type="hidden" name="validacion" value="{{$rendicionRecaudador->validacion}}">

                            <div class="row border">
                                <div class="col-6 my-3">
                                    <label for="fecha_entrega" class="form-label">Fecha Rendición</label>
                                    <input type="date" class="form-control" name="fecha_entrega" value="{{old('fecha_entrega')}}">
                                    @error('fecha_entrega')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-6 my-3">
                                    <label for="archivo" class="form-label">Archivo</label>
                                    <input type="text" class="form-control" name="archivo" value="{{old('archivo')}}">
                                    <p class="my-1">Si no ingresa el nombre del archivo, la plataforma buscará el nombre configurado por defecto.</p>
                                    @error('archivo')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                    @error('validacion')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-12 my-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" role="switch" id="forzar_importacion" @checked(old('forzar_importacion') == 1) name="forzar_importacion" value="1">
                                        <label class="form-check-label" for="forzar_importacion">Forzar Importación</label>
                                    </div>
                                    @error('forzar_importacion')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                            </div>

                            <br>
                            <br>

                            <h6>Ejecutar en fecha y hora específica</h6>

                            <br>

                            <div class="row border">
                                <div class="col-2 my-3">
                                    <label for="fecha_ejecucion" class="form-label">Fecha Ejecución</label>
                                    <input type="date" class="form-control" name="fecha_ejecucion" value="{{old('fecha_ejecucion')}}">
                                    @error('fecha_ejecucion')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-2 my-3">
                                    <label for="hora_ejecucion" class="form-label">Hora Ejecucion</label>
                                    <input type="time" class="form-control" name="hora_ejecucion" value="{{old('hora_ejecucion')}}">
                                    @error('hora_ejecucion')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="flex items-center justify-center my-4">
                                <div class="row my-2">
                                    <div class="col-4">
                                        <button type="submit" class="btn btn-success-light m-1" @disabled($generaImportarRendicionEstado == 2)>Agendar Proceso</button>
                                    </div>
                                    <div class="col-8 d-flex justify-content-end">
                                        <a href="{{ route('importador') }}" class="btn btn-secondary-light m-1">Importadores</a>
                                        <a href="{{ route('recaudadores.rendiciones.index') }}" class="btn btn-warning-light m-1">Rendiciones Recaudadores</a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>

                    @empty(!$agendasProcesos)
                    <br>
                    <br>
                    <br>                    
                    <h6>Procesos agendados</h6>
                    <div class="row border">
                        <div class="col-12 my-3">
                            <table id="tableConciliaciones1" class="table text-nowrap table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Id</th>
                                        <th>Archivo</th>
                                        <th>Fecha</th>
                                        <th>Período</th>
                                        <th>Fecha Entrega</th>
                                        <th>Estado</th>
                                        <th>Usuario</th>
                                        <th>Creación</th>
                                        <th>Finalización</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($agendasProcesos as $agendaProceso)
                                        <tr scope="row">
                                            <td>{{$agendaProceso->id}}</td>
                                            <td>{{$agendaProceso->archivo}}</td>
                                            <td>{{$agendaProceso->fecha}}</td>
                                            <td>{{$agendaProceso->periodo}}</td>
                                            <td>{{$agendaProceso->fecha_entrega}}</td>
                                            <td>{{ucwords($agendaProceso->estado->titulo)}}</td>
                                            <td>{{ucwords($agendaProceso->user->name)}} {{ucwords($agendaProceso->user->lastname)}}</td>
                                            <td>{{$agendaProceso->created_at}}</td>
                                            <td>{{$agendaProceso->updated_at}}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @endempty
                </div>

            </div>
        </div>
    </div>
    @push('js')
        <script>
            $(document).ready(function(){
                $('.select2').select2({});

            });
        </script>
    @endpush    
</x-app-layout>