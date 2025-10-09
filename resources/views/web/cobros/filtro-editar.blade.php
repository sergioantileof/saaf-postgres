<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">Editar Filtro Reporte</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Filtro</a></li>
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
                <div class="card-header d-sm-flex d-block">
                    <ul class="nav nav-tabs nav-tabs-header mb-0 d-sm-flex d-block" role="tablist">
                        <li class="nav-item m-1">
                            @if($tipo_filtro == 'rendicion')
                                Filtros Cuadratura
                            @else
                                <a class="nav-link active">{{$informe->titulo}}</a>
                            @endif
                        </li>
                    </ul>
                </div>
                <form method="POST" action="{{route('cobros.configuracion.filtro.editar.update')}}">
                    @csrf
                    <input type="hidden" name="filtroId" value="{{$filtro->id}}" />
                    <input type="hidden" name="informeId" value="{{$id}}" />
                    <input type="hidden" name="tipo_filtro" value="{{$tipo_filtro}}" />
                    <input type="hidden" name="urlRedireccion" value="{{URL::previous()}}" />

                    <div class="card-body">
                        <div class="tab-content">
                            <div class="tab-pane show active">
                                <div class="p-sm-3 p-0">
                                    <div class="row gy-4 mb-4">
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="columna_id" class="form-label">Campo</label>
                                            <select class="form-select" name="columna_id">
                                                <option value="">Elegir...</option>
                                                @foreach($columnas as $columna)
                                                    <option value="{{$columna['columna_id']}}" @selected(old('columna_id') == $columna['columna_id'] || $filtro->columna_id == $columna['columna_id'])>{{ucwords($columna['titulo'])}} => {{$columna['nombre']}}</option>
                                                @endforeach
                                            </select>
                                            @error('columna_id')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="titulo" class="form-label">Título</label>
                                            <input type="text" class="form-control" name="titulo" value="{{old('titulo', $filtro->titulo)}}">
                                            @error('titulo')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="operador" class="form-label">Operador</label>
                                            <select class="form-select" name="operador">
                                                    <option value="">Elegir...</option>
                                                    <option value="=" @selected(old('operador') == '=' || $filtro->operador == '=')> = </option> 
                                                    <option value=">=" @selected(old('operador') == '>=' || $filtro->operador == '>=')> >= </option>
                                                    <option value="<=" @selected(old('operador') == '<=' || $filtro->operador == '<=')> <= </option>
                                                    <option value=">" @selected(old('operador') == '>' || $filtro->operador == '>')> > </option>
                                                    <option value="<" @selected(old('operador') == '<' || $filtro->operador == '<')> < </option>
                                                    <option value="in" @selected(old('operador') == 'in' || $filtro->operador == 'in')> In </option>
                                            </select>
                                            @error('operador')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="valor" class="form-label">Valor</label>
                                            <input type="text" class="form-control" name="valor" value="{{old('valor', $filtro->valor)}}">
                                            @error('valor')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>                                            
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="tipo" class="form-label">Tipo</label>
                                            <select class="form-select" name="tipo">
                                                <option value="email" @selected(old('tipo') == 'email' || $filtro->tipo == 'email')>Email</option>
                                                <option value="date" @selected(old('tipo') == 'date' || $filtro->tipo == 'date')>Fecha</option> 
                                                <option value="time" @selected(old('tipo') == 'time' || $filtro->tipo == 'time')>Hora</option>
                                                <option value="number" @selected(old('tipo') == 'number' || $filtro->tipo == 'number')>Número</option>
                                                <option value="select" @selected(old('tipo') == 'select' || $filtro->tipo == 'select')>Selección</option>
                                                <option value="text" @selected(old('tipo') == 'text' || $filtro->tipo == 'text')>Texto</option>
                                            </select>
                                            @error('tipo')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="requerido" class="form-label">Requerido</label>
                                            <select class="form-select" name="requerido">
                                                <option value="0" @selected(old('requerido') == '0' || $filtro->requerido == '0')>No</option> 
                                                <option value="1" @selected(old('requerido') == '1' || $filtro->requerido == '1')>Si</option>
                                            </select>
                                            @error('requerido')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="accion" class="form-label">Acción</label>
                                            <select class="form-select" name="accion">
                                                <option value="">Elegir...</option>
                                                <option value="suma" @selected(old('accion') == 'suma' || $filtro->accion == 'suma')>Suma</option> 
                                                <option value="contar" @selected(old('accion') == 'contar' || $filtro->accion == 'contar')>Contar</option>
                                                <option value="promedio" @selected(old('accion') == 'promedio' || $filtro->accion == 'promedio')>Promedio</option>
                                            </select>
                                            @error('accion')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="estado_id" class="form-label">Estado</label>
                                            <select class="form-select" name="estado_id">
                                                <option value="1" @selected(old('requerido') == '1' || $filtro->estado_id == '1')>Activo</option> 
                                                <option value="2" @selected(old('requerido') == '2' || $filtro->estado_id == '2')>Inactivo</option>
                                            </select>
                                            @error('estado_id')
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
                            @if($tipo_filtro == 'rendicion')
                                <a href="{{ route('cobros.configuracion.filtro.listado', [$id, 'tipo=rendicion']) }}" class="btn btn-success-light m-2">Listado Filtros</a>
                            @else
                                <a href="{{ route('cobros.configuracion.filtro.listado', [$id]) }}" class="btn btn-success-light m-2">Listado Filtros</a>
                            @endif
                            <button type="submit" class="btn btn-primary-light m-2">Actualizar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!--End::row-1 -->    
</x-app-layout>