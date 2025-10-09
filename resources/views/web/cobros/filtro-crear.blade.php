<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">Crear Filtro Reporte</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Filtros</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Crear</li>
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
                            <a class="nav-link active">
                                @if($tipo == 'rendicion')
                                    Filtros Cuadratura
                                @else
                                    {{$informe->titulo}}
                                @endif
                            </a>
                        </li>
                    </ul>
                </div>
                <form method="POST" action="{{route('cobros.configuracion.filtro.store')}}">
                    @csrf
                    <input type="hidden" name="informeId" value="{{$id}}" />
                    <input type="hidden" name="tipo_filtro" value="{{$tipo}}" />
                    <input type="hidden" name="urlRedireccion" value="{{URL::previous()}}" />
                    <div class="card-body">
                            <div class="tab-content">
                                <div class="tab-pane show active">
                                    <div class="p-sm-3 p-0">
                                        <div class="row gy-4 mb-4">
                                            <div class="col-sm-12 col-md-6 col-lg-3">
                                                <label for="columna_id" class="form-label">Campo</label>
                                                <select class="form-select select-basico" name="columna_id">
                                                    <option value="">Elegir...</option>
                                                    @foreach($columnas as $columna)
                                                        <option value="{{$columna['columna_id']}}" @selected(old('columna_id') == $columna['columna_id'])>{{ucwords($columna['titulo'])}} => {{$columna['nombre']}}</option>
                                                    @endforeach
                                                </select>
                                                @error('columna_id')
                                                    <span class="text-danger">{{$message}}</span>
                                                @enderror
                                            </div>
                                            <div class="col-sm-12 col-md-6 col-lg-3">
                                                <label for="titulo" class="form-label">Título</label>
                                                <input type="text" class="form-control" name="titulo" value="{{old('titulo')}}">
                                                @error('titulo')
                                                    <span class="text-danger">{{$message}}</span>
                                                @enderror
                                            </div>
                                            <div class="col-sm-12 col-md-6 col-lg-3">
                                                <label for="operador" class="form-label">Operador</label>
                                                <select class="form-select" name="operador">
                                                    <option value="">Elegir...</option>
                                                    <option value="=" @selected(old('operador') == '=')> = </option> 
                                                    <option value=">=" @selected(old('operador') == '>=')> >= </option>
                                                    <option value="<=" @selected(old('operador') == '<=')> <= </option>
                                                    <option value=">" @selected(old('operador') == '>')> > </option>
                                                    <option value="<" @selected(old('operador') == '<')> < </option>
                                                    <option value="in" @selected(old('operador') == 'in')> In </option>
                                                </select>
                                                @error('operador')
                                                    <span class="text-danger">{{$message}}</span>
                                                @enderror
                                            </div>
                                            <div class="col-sm-12 col-md-6 col-lg-3">
                                                <label for="valor" class="form-label">Valor</label>
                                                <input type="text" class="form-control" name="valor" value="{{old('valor')}}">
                                                @error('valor')
                                                    <span class="text-danger">{{$message}}</span>
                                                @enderror
                                            </div>                                        
                                            <div class="col-sm-12 col-md-6 col-lg-3">
                                                <label for="tipo" class="form-label">Tipo</label>
                                                <select class="form-select" name="tipo">
                                                    <option value="">Elegir...</option>
                                                    <option value="email" @selected(old('tipo') == 'email')>Email</option>
                                                    <option value="date" @selected(old('tipo') == 'date')>Fecha</option> 
                                                    <option value="time" @selected(old('tipo') == 'time')>Hora</option>
                                                    <option value="number" @selected(old('tipo') == 'number')>Número</option>
                                                    <option value="select" @selected(old('tipo') == 'select')>Selección</option>
                                                    <option value="text" @selected(old('tipo') == 'text')>Texto</option>
                                                </select>
                                                @error('tipo')
                                                    <span class="text-danger">{{$message}}</span>
                                                @enderror
                                            </div>
                                            <div class="col-sm-12 col-md-6 col-lg-3">
                                                <label for="requerido" class="form-label">Requerido</label>
                                                <select class="form-select" name="requerido">
                                                    <option value="0" @selected(old('requerido') == '0')>No</option> 
                                                    <option value="1" @selected(old('requerido') == '1') selected>Si</option>
                                                </select>
                                                @error('requerido')
                                                    <span class="text-danger">{{$message}}</span>
                                                @enderror
                                            </div>
                                            <div class="col-sm-12 col-md-6 col-lg-3">
                                                <label for="accion" class="form-label">Acción</label>
                                                <select class="form-select" name="accion">
                                                    <option value="">Elegir...</option>
                                                    <option value="suma" @selected(old('accion') == 'suma')>Suma</option> 
                                                    <option value="contar" @selected(old('accion') == 'contar')>Contar</option>
                                                    <option value="promedio" @selected(old('accion') == 'promedio')>Promedio</option>
                                                </select>
                                                @error('accion')
                                                    <span class="text-danger">{{$message}}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <p>
                                    Valores disponibles en el proceso:
                                    <ul>
                                        <li>Fecha Proceso: [AAAA-MM-DD]</li>
                                        <li>Rendición Recaudador Id: [REN_REC_ID]</li>
                                    </ul>
                                </p>
                            </div>
                    </div>
                    <div class="card-footer">
                        <div class="float-start my-4">
                            <a href="{{route('cobros.configuracion', $cobro_id)}}" class="btn btn-danger-light m-2">Configuraciones</a>
                            @if($tipo == 'rendicion')
                                <a href="{{ route('cobros.configuracion.filtro.listado', [$id, 'tipo=rendicion']) }}" class="btn btn-success-light m-2">Listado Filtros</a>
                            @else
                                <a href="{{ route('cobros.configuracion.filtro.listado', [$id]) }}" class="btn btn-success-light m-2">Listado Filtros</a>
                            @endif
                            <button type="submit" class="btn btn-primary-light m-2">Crear</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@push('js')
    <script>
        $(document).ready(function(){
            $('.select-basico').select2({});
        });
    </script>
@endpush    
    <!--End::row-1 -->    
</x-app-layout>