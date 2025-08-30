<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">Actualización de usuario</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Usuario</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Actualizar</li>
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
                <form method="POST" action="{{ route('users.update') }}">
                @csrf
                <input type="hidden" name="id" value="{{ $user->id }}" />
                    <div class="card-body">
                        <div class="tab-content">
                            <div class="tab-pane show active" id="personal-info"
                                role="tabpanel">
                                <div class="p-sm-3 p-0">
                                    <h6 class="fw-semibold mb-1 text-success">
                                        Perfil:
                                    </h6>
                                    <div class="row my-3">
                                        <div class="col-xl-6">
                                            <label for="first-name" class="form-label">Nombres</label>
                                            <input type="text" class="form-control" id="name" name="name" placeholder="Nombres" value="{{ $user->name }}" >
                                        </div>
                                        <div class="col-xl-6">
                                            <label for="last-name" class="form-label">Apellidos</label>
                                            <input type="text" class="form-control" id="lastname" name="lastname" placeholder="Apellidos" value="{{ $user->lastname }}">
                                        </div>
                                    </div>
                                    <h6 class="fw-semibold mt-2 text-success">
                                        Información Personal:
                                    </h6>
                                    <div class="row my-3">
                                        <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                            <label for="email-address" class="form-label">Email:</label>
                                            <input type="text" class="form-control" id="email" name="email" placeholder="xyz@gmail.com" value="{{ $user->email }}">
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                            <label for="Contact-Details" class="form-label">Celular:</label>
                                            <input type="text" class="form-control" id="celular" name="celular" placeholder="contact details" value="{{ $user->celular }}">
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                            <label for="language" class="form-label">Empresa:</label>
                                            <select class="form-select" name="empresa_id" id="empresa_id">
                                                <option value="">Elige una empresa</option>
                                                @foreach ($empresas as $empresa)
                                                    <option value="{{ $empresa->id }}" @php if($empresa->id == $user->empresa_id){ @endphp selected @php } @endphp>{{ ucwords($empresa->razon_social) }}</option>    
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                            <label for="tipo_persona_id" class="form-label">Tipo Persona</label>
                                            <select class="form-select" name="tipo_persona_id" required>
                                                <option value="">Elegir...</option>
                                                @foreach ($tipoPersonas as $tipoPersona)
                                                <option value="{{ $tipoPersona->id }}" @if($tipoPersona->id == $user->tipo_persona_id) selected @endif>{{ ucwords($tipoPersona->titulo) }}</option>                                    
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                            <label for="cargo_id" class="form-label">Cargo</label>
                                            <select class="form-select" name="cargo_id" required>
                                                <option value="">Elegir...</option>
                                                @foreach ($cargos as $cargo)
                                                <option value="{{ $cargo->id }}" @if($cargo->id == $user->cargo_id) selected @endif>{{ ucwords($cargo->titulo) }}</option>                                    
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                            <label for="language" class="form-label">Estado:</label>
                                            <select class="form-select" name="estado_id" id="estado_id" required>
                                                @foreach ($estados as $estado)
                                                    <option value="{{ $estado->id }}" @php if($estado->id == $user->estado_id){ @endphp selected @php } @endphp>{{ ucwords($estado->titulo) }}</option>    
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                            <label for="input-placeholder" class="form-label">Roles</label>
                                            <select name="roles_id[]"  class="select-basico-multiple form-select" multiple>
                                                @foreach ($roles as $rol)
                                                    <option value="{{ $rol->id }}" @if(in_array($rol->id, $rolesUsers)) selected @endif>{{ ucwords($rol->name) }}</option>
                                                @endforeach
                                            </select>
                                            @error('roles_id')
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
                            <a href="{{ route('users') }}"  class="btn btn-light m-1">Listado</a>
                            <button type="submit" class="btn btn-primary m-1">Actualizar</button>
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