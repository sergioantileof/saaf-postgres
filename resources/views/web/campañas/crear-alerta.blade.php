<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">Campañas</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Alerta</a></li>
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
                            <a class="nav-link active" data-bs-toggle="tab" role="tab" aria-current="page" href="#personal-info" aria-selected="true">Información de Alerta</a>
                        </li>
                    </ul>
                </div>
                <form method="POST" action="{{ route('campaña.proceso.crear.alerta') }}">
                @csrf
                <input type="hidden" name="deuda_id" value="{{$deuda->id}}" />
                <input type="hidden" name="estado_id" value="4" />
                    <div class="card-body">
                        <div class="tab-content">
                            <div class="row">
                                <div class="col-xl-12">
                                    <div class="table-responsive">
                                        <table class="table text-nowrap table-bordered" style="width:100%">
                                            <thead>
                                                <tr class="bg-light">
                                                    <th>Cliente</th>
                                                    <th>Póliza</th>
                                                    <th>Rut</th>
                                                    <th>Medio Pago</th>
                                                    <th>Estado</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr scope="row">
                                                    <td>{{ucwords($deuda->razon_social)}}</td>
                                                    <td>{{$deuda->poliza}}</td>
                                                    <td>{{$deuda->rut}}</td>
                                                    <td>{{ucwords($deuda->agrupador_1)}}</td>
                                                    <td>{{\App\Helpers\EstadosHelpers::getColorEstado($deuda->estado)}}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane show active" id="personal-info" role="tabpanel">
                                <div class="p-sm-3 p-0">
                                    <h6 class="my-3">Información para crear una alerta</h6>
                                    <div class="row gy-4 mb-4">
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="accion" class="form-label">Acción</label>
                                            <select class="form-select" name="accion" required>
                                                <option value="">Elegir...</option>
                                                @foreach($acciones as $accion)
                                                    <option value="{{$accion->key}}" @selected(old('accion') == $accion->key)>{{ucwords($accion->titulo)}}</option>
                                                @endforeach
                                            </select>
                                            @error('accion')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="fecha" class="form-label">Fecha</label>
                                            <input class="form-control" type="date" id="fecha" name="fecha" value="{{old('fecha')}}" required>
                                            @error('fecha')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="horas" class="form-label">Hora</label>
                                            <input class="form-control" type="time" id="hora" name="hora" value="{{old('hora')}}" required>
                                            @error('hora')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="rut" class="form-label">Rut</label>
                                            <input type="text" class="form-control" id="rut" name="rut" value="{{$deuda->rut}}" value="{{old('rut')}}" required>
                                            @error('rut')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="celular" class="form-label">Celular</label>
                                            <input type="number" class="form-control" id="celular" name="celular" value="{{old('celular')}}">
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="email" class="form-label">Email</label>
                                            <input type="email" class="form-control" id="email" name="email" value="{{old('email')}}">
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="parametro1" class="form-label">Parámetro 1</label>
                                            <input type="text" class="form-control" id="parametro1" name="parametro1" value="{{old('parametro1')}}">
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="parametro2" class="form-label">Parámetro 2</label>
                                            <input type="text" class="form-control" id="parametro2" name="parametro2" value="{{old('parametro2')}}">
                                        </div>
                                        @if(Auth::user()->tipo_persona_id === 1)
                                            <div class="col-sm-12 col-md-6 col-lg-3">
                                                <label for="usuario" class="form-label">Usuario</label>
                                                <select class="form-select" name="usuario">
                                                    <option value="">Elegir...</option>
                                                    @foreach($users as $user)
                                                        <option value="{{$user->id}}" @selected(old('usuario') == $user->id)>{{ucwords($user->name)}} {{ucwords($user->lastname)}}</option>
                                                    @endforeach
                                                </select>
                                                @error('usuario')
                                                    <span class="text-danger">{{$message}}</span>
                                                @enderror
                                            </div>
                                        @else
                                            <input type="hidden" name="usuario" value="{{Auth::user()->id}}">
                                        @endif
                                    </div>
                                    <div class="row gy-4 mb-4">
                                        <div class="col-sm-12 col-md-12 col-lg-12">
                                            <label for="texto" class="form-label">Texto</label>
                                            <textarea class="form-control" id="texto" name="texto" rows="7" required>{{old('texto')}}</textarea>
                                            @error('texto')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="float-end">
                            <a href="{{ route('cobros.gestion.campaña') }}" class="btn btn-light m-1">Clientes Campaña</a>
                            <a href="{{ route('cobros.gestion.campaña.alertas') }}" class="btn btn-success m-1">Alertas</a>
                            <button type="submit" class="btn btn-primary m-1">Guardar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!--End::row-1 -->    
</x-app-layout>