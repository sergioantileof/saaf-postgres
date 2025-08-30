<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">Graficos</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Graficos</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Editar</li>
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
                <form method="POST" action="{{ route('configuracion.grafico.create.proceso') }}">
                @csrf
                <input type="hidden" name="cobroId" value="{{$cobroId}}">
                    <div class="card-body">
                        <div class="tab-content">
                            <div class="tab-pane show active" role="tabpanel">
                                <div class="p-sm-3 p-0">
                                    <div class="row my-3">
                                        <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                            <label for="titulo" class="form-label">Título</label>
                                            <input type="text" class="form-control" name="titulo" value="{{old('titulo')}}">
                                            @error('titulo')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                            <label for="tipo" class="form-label">Tipo:</label>
                                            <select class="form-select" name="tipo">
                                                <option value="">Elegir...</option>
                                                <option value="pie" @selected(old('tipo') == 'pie')>Torta</option>
                                                <option value="line" @selected(old('tipo') == 'line')>Líneas</option>
                                                <option value="bar" @selected(old('tipo') == 'bar')>Barra</option>
                                            </select>
                                            @error('tipo')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror                                            
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                            <label for="colores" class="form-label">Colores (separar por coma)</label>
                                            <input type="text" class="form-control" name="colores" value="{{old('colores')}}">
                                            @error('colores')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror                                            
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                            <label for="alto" class="form-label">Alto:</label>
                                            <input type="text" class="form-control" name="alto" value="{{old('alto')}}">
                                            @error('alto')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror                                            
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                            <label for="espacio" class="form-label">Espacio</label>
                                            <input type="number" class="form-control" name="espacio" value="{{old('espacio')}}">
                                            @error('espacio')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror                                            
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                            <label for="tituloX" class="form-label">Título Eje X</label>
                                            <input type="text" class="form-control" name="tituloX" value="{{old('tituloX')}}">
                                            @error('tituloX')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                            <label for="tituloY" class="form-label">Título Eje Y</label>
                                            <input type="text" class="form-control" name="tituloY" value="{{old('tituloY')}}">
                                            @error('tituloY')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                            <label for="limite_registros" class="form-label">Límite Registros</label>
                                            <input type="number" class="form-control" name="limite_registros" value="{{old('limite_registros')}}">
                                            @error('limite_registros')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror                                            
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                            <label for="estado_id" class="form-label">Estado</label>
                                            <select class="form-select" name="estado_id" required>
                                                <option value="1" selected>Activo</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="float-end m-4">
                            <a href="{{route('cobros.configuracion', $cobroId)}}" class="btn btn-danger-light m-1">Configuraciones</a>
                            <button type="submit" class="btn btn-primary m-1">Guardar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@push('js')
    <script>
        $(document).ready(function(){
            $('.select-basico-multiple').select2({
                placeholder: "Elegir...",
            });

        });
        
    </script>
@endpush
    <!--End::row-1 -->    
</x-app-layout>