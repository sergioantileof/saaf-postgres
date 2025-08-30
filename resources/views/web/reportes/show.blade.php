<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">Detalle de usuario</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Usuario</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Detalle</li>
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
                <div class="card-body">
                    <div class="tab-content">
                        <div class="tab-pane show active" id="personal-info"
                            role="tabpanel">
                            <div class="p-sm-3 p-0">
                                <h6 class="fw-semibold mb-3 text-success">
                                    Perfil:
                                </h6>
                                <div class="row gy-4 mb-4">
                                    <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                        <label for="name" class="form-label">Nombres</label>
                                        <input type="text" class="form-control" id="name" name="name" placeholder="Nombres" value="{{ $user->name }}" disabled>
                                    </div>
                                    <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                        <label for="lastname" class="form-label">Apellidos</label>
                                        <input type="text" class="form-control" id="lastname" name="lastname" placeholder="Apellidos" value="{{ $user->lastname }}" disabled>
                                    </div>
                                </div>
                                <h6 class="fw-semibold my-3 text-success">
                                    Información Personal:
                                </h6>
                                <div class="row gy-4 mb-4">
                                    <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                        <label for="email" class="form-label">Email:</label>
                                        <input type="text" class="form-control" id="email" placeholder="nombre@mail.cl" value="{{ $user->lastname }}" disabled>
                                    </div>
                                    <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                        <label for="celular" class="form-label">Celular:</label>
                                        <input type="text" class="form-control" id="celular" placeholder="Celular" value="{{ $user->celular }}" disabled>
                                    </div>
                                    <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                        <label for="tipo_persona_id" class="form-label">Tipo Persona</label>
                                        <select class="form-select" name="tipo_persona_id" disabled>
                                            <option value="">Elegir...</option>
                                            @foreach ($tipoPersonas as $tipoPersona)
                                            <option value="{{ $tipoPersona->id }}" @if($tipoPersona->id == $user->tipo_persona_id) selected @endif>{{ ucwords($tipoPersona->titulo) }}</option>                                    
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                        <label for="cargo_id" class="form-label">Cargo</label>
                                        <select class="form-select" name="cargo_id" disabled>
                                            <option value="">Elegir...</option>
                                            @foreach ($cargos as $cargo)
                                            <option value="{{ $cargo->id }}" @if($cargo->id == $user->cargo_id) selected @endif>{{ ucwords($cargo->titulo) }}</option>                                    
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                        <label for="estado_id" class="form-label">Estado:</label>
                                        <select class="form-select" name="estado_id" id="estado_id" disabled>
                                            @foreach ($estados as $estado)
                                                <option value="{{ $estado->id }}" @php if($estado->id == $user->estado_id){ @endphp selected @php } @endphp>{{ ucwords($estado->titulo) }}</option>    
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer">
                    <div class="float-end">
                        <a href="{{ route('users') }}"  class="btn btn-light m-1">Listado</a>
                        <a href="{{ route('users.edit', $user->id) }}" class="btn btn-primary m-1">Editar</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--End::row-1 -->    
</x-app-layout>