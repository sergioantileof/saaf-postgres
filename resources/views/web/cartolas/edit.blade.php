<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">Cartolas</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Cartola</a></li>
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
                <form method="POST" action="{{ route('cartolas.update') }}">
                @csrf
                <input type="hidden" name="id" value="{{ $cartola->id }}" />
                <input type="hidden" name="estado_id" value="{{ $cartola->estado_id }}" />
                <input type="hidden" name="empresa_id" value="{{ $cartola->empresa_id }}" />

                    <div class="card-body">
                        <div class="tab-content">
                            <div class="tab-pane show active" id="cartola-info" role="tabpanel">
                                <div class="p-sm-3 p-0">
                                    <h6 class="fw-semibold mb-3 text-success">
                                        Información de Cartola:
                                    </h6>
                                    <div class="row gy-4 mb-4">

                                        <div class="container">
                                            <div class="row my-2">
                                                <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                                    <label for="banco_id" class="form-label">Banco</label>
                                                    <select class="form-select" name="banco_id" wire:model="banco_id">
                                                        <option>Elegir...</option>
                                                        @foreach ($bancos as $banco)
                                                            <option value="{{ $banco->id }}" @php if($banco->id == $cartola->banco_id){ @endphp selected @php } @endphp>{{ ucwords($banco->abreviado) }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('banco_id')
                                                        <span class="text-danger">{{$message}}</span>
                                                    @enderror
                                                </div>
                                                <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                                    <label for="cta_cte" class="form-label">Cuenta Corriente</label>
                                                    <input type="text" class="form-control" id="cta_cte" name="cta_cte" placeholder="Cuenta Corriente"  value="{{$cartola->cta_cte}}">
                                                    @error('cta_cte')
                                                        <span class="text-danger">{{$message}}</span>
                                                    @enderror
                                                </div>
                                                <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                                    <label for="cargo_abono" class="form-label">Cargo/Abono</label>
                                                    <select class="form-select" name="cargo_abono" required>
                                                        <option>Elegir...</option>
                                                        <option value="A,C" @php if($cartola->cargo_abono == 'A,C'){ @endphp selected @php } @endphp>Cargos y Abonos</option>
                                                        <option value="A" @php if($cartola->cargo_abono == 'A'){ @endphp selected @php } @endphp>Abonos</option>
                                                        <option value="C" @php if($cartola->cargo_abono == 'C'){ @endphp selected @php } @endphp>Cargos</option>
                                                    </select>
                                                    @error('cargo_abono')
                                                        <span class="text-danger">{{$message}}</span>
                                                    @enderror
                                                </div>
                                                <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                                    <label for="moneda" class="form-label">Moneda</label>
                                                    <select class="form-select" name="moneda" required>
                                                        <option>Elegir...</option>
                                                        <option value="clp" @php if($cartola->moneda == 'clp'){ @endphp selected @php } @endphp>Pesos Chileno</option>
                                                        <option value="usd" @php if($cartola->moneda == 'usd'){ @endphp selected @php } @endphp>Dolar Americado</option>
                                                        <option value="eur" @php if($cartola->moneda == 'eur'){ @endphp selected @php } @endphp>Euro</option>
                                                    </select>
                                                    @error('moneda')
                                                        <span class="text-danger">{{$message}}</span>
                                                    @enderror
                                                </div>
                                                <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                                    <label for="ejecucion" class="form-label">Ejecución</label>
                                                    <select class="form-select" name="ejecucion" required>
                                                        <option>Elegir...</option>
                                                        <option value="upload" @php if($cartola->ejecucion == 'upload'){ @endphp selected @php } @endphp>Upload</option>
                                                        <option value="sftp" @php if($cartola->ejecucion == 'sftp'){ @endphp selected @php } @endphp>STFP</option>
                                                        <option value="api" @php if($cartola->ejecucion == 'api'){ @endphp selected @php } @endphp>API Rest</option>
                                                        <option value="s3" @php if($cartola->ejecucion == 's3'){ @endphp selected @php } @endphp>AWS</option>
                                                    </select>
                                                    @error('ejecucion')
                                                        <span class="text-danger">{{$message}}</span>
                                                    @enderror
                                                </div>
                                                <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                                    <label for="formato" class="form-label">Formato</label>
                                                    <select class="form-select" name="formato" required>
                                                        <option>Elegir...</option>
                                                        <option value="excel" @php if($cartola->formato == 'excel'){ @endphp selected @php } @endphp>Excel</option>
                                                        <option value="csv" @php if($cartola->formato == 'csv'){ @endphp selected @php } @endphp>CSV</option>
                                                        <option value="txt" @php if($cartola->formato == 'txt'){ @endphp selected @php } @endphp>TXT</option>
                                                    </select>
                                                    @error('formato')
                                                        <span class="text-danger">{{$message}}</span>
                                                    @enderror
                                                </div>
                                                <div class="col-sm-12 col-md-6 col-lg-4 col-sm-12 my-2">
                                                    <label for="descripcion" class="form-label">Descripción</label>
                                                    <input type="text" class="form-control" id="descripcion" name="descripcion" placeholder="Descripción" value="{{$cartola->descripcion}}" >
                                                    @error('descripcion')
                                                        <span class="text-danger">{{$message}}</span>
                                                    @enderror
                                                </div>
                                                <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                                    <label for="tolerancia_pesos" class="form-label">Tolerancia $</label>
                                                    <input type="text" class="form-control" id="tolerancia_pesos" name="tolerancia_pesos" placeholder="Tolerancia $" value="{{$cartola->tolerancia_pesos}}" required>
                                                    @error('tolerancia_pesos')
                                                        <span class="text-danger">{{$message}}</span>
                                                    @enderror
                                                </div>
                                                <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                                    <label for="tolerancia_porcentaje" class="form-label">Tolerancia %</label>
                                                    <input type="text" class="form-control" id="tolerancia_porcentaje" name="tolerancia_porcentaje" placeholder="Tolerancia %" value="{{$cartola->tolerancia_porcentaje}}" required>
                                                    @error('tolerancia_porcentaje')
                                                        <span class="text-danger">{{$message}}</span>
                                                    @enderror
                                                </div>
                                                <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                                    <label for="retroactivo" class="form-label">Retroactivo</label>
                                                    <input type="text" class="form-control" id="retroactivo" name="retroactivo" placeholder="Retroactivo" value="{{$cartola->retroactivo}}" required>
                                                    @error('retroactivo')
                                                        <span class="text-danger">{{$message}}</span>
                                                    @enderror
                                                </div>
                                                <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                                    <label for="cobro_id" class="form-label">Nómina</label>
                                                    <select name="cobro_id" wire:model="cobro_id" class="select-basico-multiple form-select" required>
                                                        <option value="">Elegir nómina</option>
                                                        @foreach ($cobros as $cobro)
                                                            <option value="{{ $cobro->id }}" @php if($cobro->id == $cartola->cobro_id){ @endphp selected @php } @endphp>{{ ucwords($cobro->titulo) }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('usersCartola')
                                                        <span class="text-danger">{{$message}}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="row my-2">
                                                <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                                    <label for="user_cajero_id" class="form-label">Cajero Principal</label>
                                                    <select name="user_cajero_id" class="select-basico-multiple form-select" required>
                                                        @foreach ($users as $user)
                                                            <option value="{{ $user->id }}" @php if($user->id == $cartola->user_cajero_id){ @endphp selected @php } @endphp>
                                                                  {{ ucwords($user->name) }} {{ ucwords($user->lastname) }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('user_cajero_id')
                                                        <span class="text-danger">{{$message}}</span>
                                                    @enderror
                                                </div>                                                
                                                <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                                    <label for="usersCartola[]" class="form-label">Usuarios</label>
                                                    <br />
                                                    <select name="usersCartola[]" class="select-basico-multiple form-select" multiple required>
                                                        @foreach ($users as $user)
                                                            <option value="{{ $user->id }}" @php if(in_array($user->id, $matrizUsuarios)){ @endphp selected @php } @endphp>
                                                                  {{ ucwords($user->name) }} {{ ucwords($user->lastname) }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('usersCartola')
                                                        <span class="text-danger">{{$message}}</span>
                                                    @enderror
                                                </div>
                                                @php

                                                if( is_array(json_decode($cartola->frecuencia)) )
                                                {
                                                    $matrizFreciencia = json_decode($cartola->frecuencia);
                                                }else{
                                                    $matrizFreciencia = explode(",", $cartola->frecuencia);
                                                }

                                                //dd($matrizFreciencia );
                                                @endphp
                                                <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                                    <label for="frecuencia[]" class="form-label">Frecuencia</label>
                                                    <br />
                                                    <select name="frecuencia[]" class="select-basico-multiple form-select" multiple required>
                                                            <option value="1" @php if(in_array(1, $matrizFreciencia)){ @endphp selected @php } @endphp>Lunes</option>
                                                            <option value="2" @php if(in_array(2, $matrizFreciencia)){ @endphp selected @php } @endphp>Martes</option>
                                                            <option value="3" @php if(in_array(3, $matrizFreciencia)){ @endphp selected @php } @endphp>Miércoles</option>
                                                            <option value="4" @php if(in_array(4, $matrizFreciencia)){ @endphp selected @php } @endphp>Jueves</option>
                                                            <option value="5" @php if(in_array(5, $matrizFreciencia)){ @endphp selected @php } @endphp>Viernes</option>
                                                    </select>
                                                    @error('frecuencia')
                                                        <span class="text-danger">{{$message}}</span>
                                                    @enderror
                                                </div>
                                                <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                                    <label for="cartolasSucursales[]" class="form-label">Sucursales</label>
                                                    <br />
                                                    <select name="cartolasSucursales[]" class="select-basico-multiple form-select" multiple required>
                                                        @foreach ($sucursales as $sucursal)
                                                            <option value="{{$sucursal->id}}" @selected(in_array($sucursal->id, $matrizCartolasSucursales)) >{{ucwords($sucursal->titulo)}}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('cartolasSucursales')
                                                        <span class="text-danger">{{$message}}</span>
                                                    @enderror
                                                </div>
                                                
                                                <div class="col-sm-12 col-md-12 col-lg-12 mt-4 mb-2">
                                                    <h6>
                                                        Configuración lectura de cartola vía email
                                                    </h6>
                                                </div>

                                                <div class="col-sm-6 col-md-2 col-lg-2 my-2">
                                                    <label for="campo_documento" class="form-label">Campo Documento</label>
                                                    <input type="text" class="form-control" name="campo_documento" value="{{$cartola->campo_documento}}">
                                                    @error('campo_documento')
                                                        <span class="text-danger">{{$message}}</span>
                                                    @enderror
                                                </div>
                                                <div class="col-sm-6 col-md-2 col-lg-2 my-2">
                                                    <label for="campo_fecha" class="form-label">Campo Fecha</label>
                                                    <input type="text" class="form-control" name="campo_fecha" value="{{$cartola->campo_fecha}}">
                                                    @error('campo_fecha')
                                                        <span class="text-danger">{{$message}}</span>
                                                    @enderror
                                                </div>
                                                <div class="col-sm-6 col-md-2 col-lg-2 my-2">
                                                    <label for="campo_sucursal" class="form-label">Campo Sucursal</label>
                                                    <input type="text" class="form-control" name="campo_sucursal" value="{{$cartola->campo_sucursal}}">
                                                    @error('campo_sucursal')
                                                        <span class="text-danger">{{$message}}</span>
                                                    @enderror
                                                </div>
                                                <div class="col-sm-6 col-md-2 col-lg-2 my-2">
                                                    <label for="campo_glosa" class="form-label">Campo Glosa</label>
                                                    <input type="text" class="form-control" name="campo_glosa" value="{{$cartola->campo_glosa}}">
                                                    @error('campo_glosa')
                                                        <span class="text-danger">{{$message}}</span>
                                                    @enderror
                                                </div>
                                                <div class="col-sm-6 col-md-2 col-lg-2 my-2">
                                                    <label for="campo_cargo" class="form-label">Campo Cargo</label>
                                                    <input type="text" class="form-control" name="campo_cargo" value="{{$cartola->campo_cargo}}">
                                                    @error('campo_glosa')
                                                        <span class="text-danger">{{$message}}</span>
                                                    @enderror
                                                </div>                                                
                                                <div class="col-sm-6 col-md-2 col-lg-2 my-2">
                                                    <label for="campo_abono" class="form-label">Campo Abono</label>
                                                    <input type="text" class="form-control" name="campo_abono" value="{{$cartola->campo_abono}}">
                                                    @error('campo_abono')
                                                        <span class="text-danger">{{$message}}</span>
                                                    @enderror
                                                </div>
                                                <div class="col-sm-6 col-md-2 col-lg-2 my-2">
                                                    <label for="campo_saldo" class="form-label">Campo Saldo</label>
                                                    <input type="text" class="form-control" name="campo_saldo" value="{{$cartola->campo_saldo}}">
                                                    @error('campo_saldo')
                                                        <span class="text-danger">{{$message}}</span>
                                                    @enderror
                                                </div>

                                            </div>
                                        </div>                                       
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <div class="float-end">
                            <a href="{{ route('cartolas') }}"  class="btn btn-light m-1">Listado</a>
                            <button type="submit" class="btn btn-primary m-1">Actualizar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!--End::row-1 -->  
    @push('js')
        <script>
            $(document).ready(function(){
                $('.select-basico-multiple').select2({
                    placeholder: "Elegir...",
                });

            });
        </script>
    @endpush      
</x-app-layout>