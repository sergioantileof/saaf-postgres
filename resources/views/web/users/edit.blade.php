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
                            <div class="tab-pane show active" id="personal-info" role="tabpanel">
                                <div class="p-sm-3 p-0">
                                    <h6 class="fw-semibold mb-1 text-success">
                                        Perfil:
                                    </h6>
                                    <div class="row my-3">
                                        <div class="col-xl-6 my-2">
                                            <label for="first-name" class="form-label">Nombres</label>
                                            <input type="text" class="form-control" id="name" name="name" placeholder="Nombres" value="{{ $user->name }}" >
                                            @error('name')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-xl-6 my-2">
                                            <label for="last-name" class="form-label">Apellidos</label>
                                            <input type="text" class="form-control" id="lastname" name="lastname" placeholder="Apellidos" value="{{$user->lastname}}">
                                            @error('name')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-xl-6 my-2">
                                            <label for="rut" class="form-label">Rut</label>
                                            <input type="number" class="form-control" id="rut" name="rut" value="{{$user->rut}}">
                                            @error('rut')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-xl-6 my-2">
                                            <label for="dv" class="form-label">Dv</label>
                                            <input type="text" class="form-control" id="dv" name="dv" value="{{$user->dv}}">
                                            @error('dv')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <h6 class="fw-semibold my-4 text-success">
                                        Información Personal:
                                    </h6>
                                    <div class="row my-3">
                                        <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                            <label for="email-address" class="form-label">Email:</label>
                                            <input type="text" class="form-control" id="email" name="email" value="{{ $user->email }}">
                                            @error('email')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror                                            
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                            <label for="Contact-Details" class="form-label">Celular:</label>
                                            <input type="text" class="form-control" id="celular" name="celular" value="{{ $user->celular }}">
                                            @error('celular')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror                                            
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                            <label for="empresa_id" class="form-label">Empresa:</label>
                                            <select class="form-select" name="empresa_id" id="empresa_id">
                                                <option value="">Elige una empresa</option>
                                                @foreach ($empresas as $empresa)
                                                    <option value="{{ $empresa->id }}" @php if($empresa->id == $user->empresa_id){ @endphp selected @php } @endphp>{{ ucwords($empresa->razon_social) }}</option>    
                                                @endforeach
                                            </select>
                                            @error('empresa_id')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror                                            
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3 my-2">
                                            <label for="tipo_persona_id" class="form-label">Tipo Persona</label>
                                            <select class="form-select" name="tipo_persona_id" required>
                                                <option value="">Elegir...</option>
                                                @foreach ($tipoPersonas as $tipoPersona)
                                                <option value="{{ $tipoPersona->id }}" @if($tipoPersona->id == $user->tipo_persona_id) selected @endif>{{ ucwords($tipoPersona->titulo) }}</option>                                    
                                                @endforeach
                                            </select>
                                            @error('tipo_persona_id')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror                                            
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3 my-2">
                                            <label for="cargo_id" class="form-label">Cargo</label>
                                            <select class="form-select" name="cargo_id" required>
                                                <option value="">Elegir...</option>
                                                @foreach ($cargos as $cargo)
                                                <option value="{{ $cargo->id }}" @if($cargo->id == $user->cargo_id) selected @endif>{{ ucwords($cargo->titulo) }}</option>                                    
                                                @endforeach
                                            </select>
                                            @error('cargo_id')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror                                            
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3 my-2">
                                            <label for="requiere_filtro" class="form-label">Requiere Filtro Cartera</label>
                                            <select class="form-select" name="requiere_filtro" wire:model="requiere_filtro">
                                                <option value="0" @selected($user->requiere_filtro == 0)>No</option>
                                                <option value="1" @selected($user->requiere_filtro == 1)>Si</option>
                                            </select>
                                            @error('requiere_filtro')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3 my-2">
                                            <label for="requiere_filtro" class="form-label">Forzar Contraseña</label>
                                            <select class="form-select" name="forzar_password" wire:model="forzar_password">
                                                <option value="0" @selected($user->forzar_password == 0)>No</option>
                                                <option value="1" @selected($user->forzar_password == 1)>Si</option>
                                            </select>
                                            @error('forzar_password')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                            <span class="tyext-danger" style="font-size: 10px;">Al definir Si se actualizará la contraseña con la fecha del día en formato AAAADDMM</span>
                                        </div>

                                        <h6 class="fw-semibold my-4 text-success">
                                            Información de Accesos:
                                        </h6>
                                        <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                            <label for="estado_id" class="form-label">Estado:</label>
                                            <select class="form-select" name="estado_id" id="estado_id" required>
                                                @foreach ($estados as $estado)
                                                    <option value="{{ $estado->id }}" @php if($estado->id == $user->estado_id){ @endphp selected @php } @endphp>{{ ucwords($estado->titulo) }}</option>    
                                                @endforeach
                                            </select>
                                            @error('estado_id')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror                                             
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
                                        <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                            <label for="requerimientos" class="form-label">Requerimientos</label>
                                            <select name="requerimientos"  class="form-select">
                                                    <option value="0" @selected($user->requerimientos == 0)>No</option>
                                                    <option value="1" @selected($user->requerimientos == 1)>Si</option>
                                            </select>
                                        </div>
                                        <div class="col-sm-12 col-md-12 col-lg-12 my-2">
                                            <label for="cobrosIds" class="form-label">Nóminas Asignadas</label>
                                            <select name="cobrosIds[]"  class="select-basico-multiple form-select" multiple>
                                                @foreach ($cobros as $cobro)
                                                    <option value="{{$cobro->id}}" @if(in_array($cobro->id, $nominasUsers)) selected @endif>{{ ucwords($cobro->titulo) }}</option>
                                                @endforeach
                                            </select>
                                            @error('cobrosIds')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-6 my-2">
                                            <label for="cartolasIds" class="form-label">Cartolas Asignadas</label>
                                            <select name="cartolasIds[]"  class="select-basico-multiple form-select" multiple>
                                                @foreach ($cartolas as $cartola)
                                                    <option value="{{$cartola->id}}" @if(in_array($cartola->id, $cartolasUsers)) selected @endif>{{ ucwords($cartola->cta_cte) }}</option>
                                                @endforeach
                                            </select>
                                            @error('cartolasIds')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-6 my-2">
                                            <label for="emailsBandejasIds" class="form-label">Bandejas Email Asignadas</label>
                                            <select name="emailsBandejasIds[]"  class="select-basico-multiple form-select" multiple>
                                                @foreach ($emailsBandejas as $emailBandeja)
                                                    <option value="{{$emailBandeja->id}}" @if(in_array($emailBandeja->id, $emailBandejaUsers)) selected @endif>{{ ucwords($emailBandeja->titulo) }}</option>
                                                @endforeach
                                            </select>
                                            @error('emailsBandejasIds')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-6 my-2">
                                            <label for="importadoresIds" class="form-label">Importadores / Exportadores</label>
                                            <select name="importadoresIds[]"  class="select-basico-multiple form-select" multiple>
                                                @foreach ($importadores as $importador)
                                                    <option value="{{$importador->id}}" @selected(in_array($importador->id, $importadoresUsers))>{{$importador->id}} - {{ucwords($importador->titulo)}}</option>
                                                @endforeach
                                            </select>
                                            @error('importadoresIds')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <div class="float-end m-4">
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