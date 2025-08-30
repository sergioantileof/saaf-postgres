<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">Detalle de contacto</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Contacto</a></li>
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
                            <a class="nav-link active" data-bs-toggle="tab" role="tab" aria-current="page" href="#personal-info" aria-selected="true">Información Personal</a>
                        </li>
                    </ul>
                </div>
                <form method="POST" action="{{ route('contactos.update') }}">
                    @csrf
                    <input type="hidden" name="id" value="{{ $contacto->id }}" />
                    <input type="hidden" name="cliente_id" value="{{ $contacto->cliente_id }}" />
                    <input type="hidden" name="empresa_id" value="{{ $contacto->empresa_id }}" />
                    <input type="hidden" name="url_redireccion" value="{{URL::previous()}}">
                    <div class="card-body">
                        <div class="tab-content">
                            <div class="tab-pane show active" id="personal-info"
                                role="tabpanel">
                                <div class="p-sm-3 p-0">
                                    <h6 class="fw-semibold mb-3">
                                        Perfil:
                                    </h6>
                                    <div class="row gy-4 mb-4">
                                        <div class="col-xl-6">
                                            <label for="nombre" class="form-label">Nombres</label>
                                            <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Nombres" value="{{ $contacto->nombre }}">
                                        </div>
                                        <div class="col-xl-6">
                                            <label for="valor" class="form-label">Email/Teléfono</label>
                                            <input type="text" class="form-control" id="valor" name="valor" placeholder="Email/Teléfono" value="{{ $contacto->valor }}">
                                        </div>
                                    </div>
                                    <div class="row gy-4 mb-4">
                                        <div class="col-xl-3">
                                            <label for="codigo" class="form-label">Código:</label>
                                            <input type="text" class="form-control" id="codigo" name="codigo" placeholder="Código" value="{{ $contacto->codigo }}">
                                        </div>
                                        <div class="col-xl-3">
                                            <label for="destino" class="form-label">Destino:</label>
                                            <input type="text" class="form-control" id="destino" name="destino" placeholder="destino" value="{{ $contacto->destino }}">
                                        </div>
                                        <div class="col-xl-3">
                                            <label for="tipo" class="form-label">Tipo Contacto:</label>
                                            <select class="form-select" name="tipo" id="tipo" required>
                                                <option value="email" @if($contacto->tipo == 'email') selected @endif>Email</option>
                                                <option value="celular" @if($contacto->tipo == 'celular') selected @endif>Celular</option>
                                                <option value="teléfono" @if($contacto->tipo == 'teléfono') selected @endif>Teléfono</option>    
                                            </select>
                                        </div>
                                        <div class="col-xl-3">
                                            <label for="estado_id" class="form-label">Estado:</label>
                                            <select class="form-select" name="estado_id" id="estado_id" required>
                                                @foreach ($estados as $estado)
                                                    <option value="{{ $estado->id }}" @selected($estado->id == $contacto->estado_id)>{{ ucwords($estado->titulo) }}</option>    
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-xl-6">
                                            <label for="observacion" class="form-label">Observación:</label>
                                            <textarea class="form-control" id="observacion" name="observacion" rows="5">{!! $contacto->observacion !!}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    
                    </div>
                    <div class="card-footer">
                        <div class="float-end">
                            <a href="{{ URL::previous() }}" class="btn btn-secondary-light m-2">Volver</a>
                            
                            <a href="{{ route('contactos', [$contacto->cliente_id, $contacto->empresa_id]) }}"  class="btn btn-light m-2">Listado</a>

                            @if(!empty($idDeuda))
                                <a href="{{route('bitacoras.show', $idDeuda)}}" class="btn btn-success-light m-2">Ver Bitácoras</a>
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