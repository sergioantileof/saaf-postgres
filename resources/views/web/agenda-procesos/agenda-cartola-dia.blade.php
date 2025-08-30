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
                            <li class="breadcrumb-item"><a href="#">Cartola del Día</a></li>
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
                        Agendar Importación Cartola Diaria
                    </div>
                </div>
                <div class="card-body">

                    <x-jet.msj-sesion />
               
                    <div class="pt-3 pb-3 px-4">
                        <form method="POST" action="{{ route('agenda.cartola.dia.form.proceso') }}" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="url" value="{{ URL::current() }}">
                            <input type="hidden" name="proceso" value="exportar-cartola-dia">

                            <div class="row border">
                                <div class="col-6 my-3">
                                    <label for="fecha_entrega" class="form-label">Fecha Cartola</label>
                                    <input type="date" class="form-control" name="fecha_entrega" value="{{old('fecha_entrega')}}">
                                    @error('fecha_entrega')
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
                                        <button type="submit" class="btn btn-success-light m-1">Agendar Proceso</button>
                                    </div>
                                    <div class="col-8 d-flex justify-content-end">
                                        <a href="{{ route('importador') }}" class="btn btn-secondary-light m-1">Importadores</a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>