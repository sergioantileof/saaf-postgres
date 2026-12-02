<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">Actualización de preferencias</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Parámetros</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Importar</li>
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
                            <a class="nav-link active" data-bs-toggle="tab" role="tab" aria-current="page" href="#personal-info" aria-selected="true">Editar Configuración de Columna</a>
                        </li>
                    </ul>
                </div>
                <form method="POST" action="{{ route('configuracion.columna.nomina.edit.store') }}">
                @csrf
                <input type="hidden" name="id" value="{{$columna->id}}" />
                <input type="hidden" name="cobro_id" value="{{$cobroId}}" />
                <input type="hidden" name="url" value="{{$url}}" />
                <input type="hidden" name="tipo" value="{{$tipo}}" />

                    <div class="card-body">
                        <div class="tab-content">
                            <div class="tab-pane show active" id="personal-info"
                                role="tabpanel">
                                <div class="p-sm-3 p-0">
                                    <div class="row my-3">
                                        <div class="col-xl-4">
                                            <label for="columna_id" class="form-label">Columna</label>
                                            <select name="columna_id" class="select-basico columna_id" id="{{$columna->id}}">
                                                <option value="">Elegir</option>
                                                @foreach ($columnas as $columnaBase)
                                                    <option value="{{$columnaBase->id}}" @selected($columnaBase->id == $columna->columna_id)>{{$columnaBase->titulo}} &nbsp;&nbsp;&nbsp; ( Nulo: {{$columnaBase->nulo}}, Tipo: {{$columnaBase->tipo_dato}} )</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-xl-4">
                                            <label for="last-name" class="form-label">Indice</label>
                                            <input class="form-control" size="2" name="indice" value="{{$columna->indice}}" />
                                        </div>
                                        <div class="col-xl-4">
                                            <label for="titulo" class="form-label">Título</label>
                                            <input type="text" class="form-control" id="titulo" name="titulo" value="{{$columna->titulo}}" >
                                        </div>

                                        <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                            <label for="formato" class="form-label">Formato</label>
                                            <select name="formato" class="form-select select-basico">
                                                <option value="" @selected($columna->formato == "")>Elegir...</option>
                                                <option value="LPAD([valor],[largo],'0')" @selected($columna->formato == "LPAD([valor],[largo],'0')")>0 Izq</option>
                                                <option value="RPAD([valor],[largo],'0')" @selected($columna->formato == "RPAD([valor],[largo],'0')")>0 Der</option>
                                                @php
                                                    if(\App\Support\SqlCompat::driver() === 'mysql')
                                                    {
                                                        $funcion1 = "DATE_FORMAT";
                                                        $formato1 = "%Y-%m";
                                                        $formato2 = "%d-%m-%Y";
                                                        $formato3 = "%m-%Y";
                                                    }elseif(\App\Support\SqlCompat::driver() === 'pgsql')
                                                    {
                                                        $funcion1 = "TO_CHAR";
                                                        $formato1 = "YYYY-MM";
                                                        $formato2 = "DD-MM-YYYY";
                                                        $formato3 = "HH24:MI";
                                                    }else{
                                                        $funcion1 = "TO_CHAR";
                                                        $formato1 = "YYYY-MM";
                                                        $formato2 = "DD-MM-YYYY";
                                                        $formato3 = "MM-YYYY";            
                                                    }
                                                @endphp
                                                <option value="{{$funcion1}}([valor], '{{$formato1}}')" @selected($columna->formato == "{{$funcion1}}([valor], '{{$formato1}}')")>AAAAMM</option>
                                                <option value="{{$funcion1}}([valor],'{{$formato2}}')" @selected($columna->formato == "{{$funcion1}}([valor],'{{$formato2}}')")>DD-MM-AAAA</option>
                                                <option value="{{$funcion1}}([valor], '{{$formato3}}')" @selected($columna->formato == "{{$funcion1}}([valor], '{{$formato3}}')")>MM-AAAA</option>
                                            </select>
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                            <label for="origen" class="form-label">Origen</label>
                                            <select name="origen" class="form-select select-basico">
                                                <option value="">Elegir</option>
                                                <option value="base" @selected($columna->origen == "base")>Base</option>
                                                <option value="fijo" @selected($columna->origen == "fijo")>Fijo</option>
                                                <option value="actualizar" @selected($columna->origen == "actualizar")>Actualizar</option>
                                                <option value="actualizar-indice" @selected($columna->origen == "actualizar-indice")>Actualizar Índice</option>
                                                <option value="autollenado" @selected($columna->origen == "autollenado")>Autollenado</option>
                                                <option value="digitacion" @selected($columna->origen == "digitacion")>Digitación</option>
                                                <option value="visualizacion" @selected($columna->origen == "visualizacion")>Visualización</option>
                                            </select>
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                            <label for="valor_fijo" class="form-label">Valor Fijo</label>
                                            <input class="form-control" size="6" name="valor_fijo" value="{{$columna->valor_fijo}}" />
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                            <label for="ancho" class="form-label">Ancho</label>
                                            <input class="form-control" type="number" size="4" name="ancho" value="{{$columna->ancho}}" />
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                            <label for="estado_id" class="form-label">Estado</label>
                                            <select name="estado_id" class="form-select select-basico">
                                                <option value="1" @selected($columna->estado_id == 1)>Activo</option>
                                                <option value="3" @selected($columna->estado_id == 3)>Inactivo</option>
                                            </select>
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                            <label for="grilla" class="form-label">Grilla</label>
                                            <select name="grilla" class="form-select select-basico">
                                                <option value="si" @selected($columna->grilla == 'si')>Si</option>
                                                <option value="no" @selected($columna->grilla == 'no')>No</option>
                                            </select>
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                            <label for="key" class="form-label">Key</label>
                                            <select name="key" class="form-select select-basico">
                                                <option value="si" @selected($columna->key == 'si')>Si</option>
                                                <option value="no" @selected($columna->key == 'no')>No</option>
                                            </select>
                                            @error('key')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                            <label for="nulo" class="form-label">Nulo</label>
                                            <select name="nulo" class="form-select select-basico">
                                                <option value="0" @selected($columna->nulo == '0')>Si</option>
                                                <option value="1" @selected($columna->nulo == '1')>No</option>
                                            </select>
                                            @error('key')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                            <label for="tipo_input" class="form-label">Tipo Input</label>
                                            <select name="tipo_input"  class="form-select select-basico">
                                                <option value="text" @selected($columna->tipo_input == 'text')>Text</option>
                                                <option value="number" @selected($columna->tipo_input == 'number')>Número</option>
                                                <option value="date" @selected($columna->tipo_input == 'date')>Fecha</option>
                                                <option value="time" @selected($columna->tipo_input == 'time')>Hora</option>
                                                <option value="email" @selected($columna->tipo_input == 'email')>Email</option>
                                                <option value="select" @selected($columna->tipo_input == 'select')>Select</option>
                                                <option value="select_multiple" @selected($columna->tipo_input == 'select_multiple')>Select Múltiple</option>
                                                <option value="radio" @selected($columna->tipo_input == 'radio')>Radio</option>
                                            </select>
                                            @error('tipo_input')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-12 col-lg-12 my-2">
                                            <label for="valor_matriz" class="form-label">Valor Matriz</label>
                                            <input class="form-control" size="6" name="valor_matriz" value="{{$columna->valor_matriz}}" />
                                        </div>
                                        <div class="col-sm-12 col-md-12 col-lg-12 my-2">
                                            <label for="enlace_sql" class="form-label">Enlase SQL</label>
                                            <textarea name="enlace_sql" rows="5" class="form-control">{{$columna->enlace_sql}}</textarea>
                                            @error('enlace_sql')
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
                            <a href="{{ route('configuracion.columna.nomina', [$tipo, $cobroId]) }}"  class="btn btn-secondary-light m-3">Volver a Preferencias</a>
                            <button type="submit" class="btn btn-primary-light m-3">Actualizar</button>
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

            $('.select-basico').select2({});
        });
        
    </script>
@endpush
    <!--End::row-1 -->    
</x-app-layout>