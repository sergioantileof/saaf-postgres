<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">Actualización de preferencias: <strong class="text-success" >{{ ucwords($cobro->titulo) }}<strong></h1>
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
                <div class="card-body">
                    <div class="tab-content">
                        <div class="tab-pane show active" id="personal-info" role="tabpanel">

                            <div class="row">
                                <table class="table text-nowrap table-bordered" style="width:100%">
                                    <tr class="bg-light">
                                        <th>Cliente</th>
                                        <th>Rut</th>
                                        <th>Empresa</th>
                                        <th>Nómina</th>
                                    </tr>
                                    <tr>
                                        <th>{{$cliente->nombres}} {{$cliente->apellidos}}</th>
                                        <th>{{$cliente->rut}}</th>
                                        <td>{{ucwords($cliente->empresa->titulo)}}</td>
                                        <td>{{ucwords($cliente->nomina->titulo)}}</td>
                                    </tr>
                                </table>
                            </div>
                            
                            <p>&nbsp;</p>

                            <div class="row">
                                <table class="table text-nowrap table-bordered" style="width:100%">
                                    <tr class="bg-light">
                                        <th>Desde</th>
                                        <th>Hasta</th>
                                        <th>Importar</th>
                                        <th>Categoría</th>
                                        <th>Respuesta</th>
                                    </tr>
                                    <tr>
                                        <th>{{ $cobro->desde }}</th>
                                        <th>{{ $cobro->hasta }}</th>
                                        <td>{{ ucwords($cobro->importar) }}</td>
                                        <td>{{ ucwords($cobro->categoria) }}</td>
                                        <td>{{ ucwords($cobro->respuesta) }}</td>
                                    </tr>
                                    <tr class="bg-light">
                                        <th>Respuesta Formato</th>
                                        <th>Delimitador</th>
                                        <th>Reintento</th>
                                        <th>Agrupa</th>
                                        <th>Agrupa Por</th>
                                    </tr>
                                    <tr>
                                        <th>{{ ucwords($cobro->respuesta_formato) }}</td>   
                                        <td>{{ ucwords($cobro->respuesta_delimitador) }}</td>
                                        <td>{{ ucwords($cobro->reintento) }}</td>   
                                        <td>{{ ucwords($cobro->agrupa) }}</td>   
                                        <td>{{ ucwords($cobro->agrupa_por) }}</td>                                         
                                    </tr>                                
                                </table>
                            </div>
                            <div class="row">
                                <form action="{{ route('configuracion.columna.nomina.store') }}" method="POST">
                                    @csrf

                                    <input type="hidden" name="empresa_id" value="{{$cobro->empresa_id}}" />
                                    <input type="hidden" name="cobro_id" value="{{$cobro->id}}" />
                                    <input type="hidden" name="tipo" value="{{$tipo}}" />
                                    <input type="hidden" name="url" value="{{URL::previous()}}" />
                                    <input type="hidden" name="clienteId" value="{{$cliente->id}}" />
                                    <input type="hidden" name="columnable_type" value="App\Models\Cliente" />
                                
                                    <div class="col-12 text-center m-4">
                                        <button class="btn btn-primary-light my-3 mx-3" type="submit">Crear Preferencias</button>
                                        <a class="btn btn-success-light my-3 mx-3" href="{{route('clientes', $cobro->empresa_id)}}">Listado Clientes</a>
                                    </div>
                                    
                                    <x-jet.msj-sesion />

                                    <div class="col-12">
                                        <table class="table text-nowrap table-bordered" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>Campo</th>
                                                    <th>Índice</th>
                                                    <th>Título</th>
                                                    @if( ($tipo == 'entrada') or ($tipo == 'salida') or ($tipo == 'respuesta') )
                                                        <th>Formato</th>
                                                        <th>Origen</th>
                                                        <th>Valor Fijo</th>
                                                        <th>Ancho</th>
                                                        <th>Estado</th>
                                                        <th>Grilla</th>
                                                        <th>Key</th>
                                                        <th>Acción</th>
                                                    @endif
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($columnaNominas as $columnaNomina)
                                                    <tr>
                                                        <th>
                                                            <input type="hidden" name="id[]" value="{{ $columnaNomina->id }}" />
                                                            <select name="columna_id[]" class="select-basico columna_id" id="{{ $columnaNomina->id }}">
                                                                <option value="">Elegir</option>
                                                                @foreach ($columnas as $columna)
                                                                    <option value="{{$columna->columna_id}}" @selected($columna->columna_id == $columnaNomina->columna_id)>{{$columna->titulo}} => {{$columna->titulo_nomina}} &nbsp;&nbsp;&nbsp; ( Nulo: {{$columna->nulo}}, Tipo: {{$columna->tipo_dato}} ) </option>
                                                                @endforeach
                                                            </select>
                                                        </th>
                                                        <td>
                                                            <input class="form-control" size="2" name="indice[]" value="{{ $columnaNomina->indice }}" />
                                                        </td>
                                                        <td>
                                                            <input class="form-control" size="10" name="titulo[]" value="{{ $columnaNomina->titulo_nomina }}" id="titulo_{{ $columnaNomina->id }}"/>
                                                        </td>
                                                        @if( ($tipo == 'entrada') or ($tipo == 'salida') or ($tipo == 'respuesta') )
                                                            <td>
                                                                <select name="formato[]" class="form-select">
                                                                    <option value="" @if($columnaNomina->formato == "") selected @endif>Elegir...</option>
                                                                    <option value="LPAD([valor],[largo],'0')" @if($columnaNomina->formato == "LPAD([valor],[largo],'0')") selected @endif>0 Izq</option>
                                                                    <option value="RPAD([valor],[largo],'0')" @if($columnaNomina->formato == "RPAD([valor],[largo],'0')") selected @endif>0 Der</option>
                                                                    <option value="DATE_FORMAT([valor], '%Y-%m')" @if($columnaNomina->formato == "DATE_FORMAT([valor], '%Y-%m')") selected @endif>AAAAMM</option>
                                                                    <option value="DATE_FORMAT([valor], '%d-%m-%Y')" @if($columnaNomina->formato == "DATE_FORMAT([valor], '%d-%m-%Y')") selected @endif>DD-MM-AAAA</option>
                                                                    <option value="DATE_FORMAT([valor], '%m-%Y')" @if($columnaNomina->formato == "DATE_FORMAT([valor], '%m-%Y')") selected @endif>MM-AAAA</option>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <select name="origen[]" class="form-select">
                                                                    <option value="">Elegir</option>
                                                                    <option value="base" @if($columnaNomina->origen == "base") selected @endif>Base</option>
                                                                    <option value="fijo" @if($columnaNomina->origen == "fijo") selected @endif>Fijo</option>
                                                                    <option value="actualizar" @if($columnaNomina->origen == "actualizar") selected @endif>Actualizar</option>
                                                                    <option value="actualizar-indice" @selected($columnaNomina->origen == "actualizar-indice")>Actualizar Índice</option>
                                                                    <option value="autollenado" @if($columnaNomina->origen == "autollenado") selected @endif>Autollenado</option>
                                                                    <option value="digitacion" @if($columnaNomina->origen == "digitacion") selected @endif>Digitación</option>
                                                                    <option value="visualizacion" @if($columnaNomina->origen == "visualizacion") selected @endif>Visualización</option>
                                                                </select>
                                                            </td>   
                                                            <td>
                                                                <input class="form-control" size="6" name="valor_fijo[]" value="{{ $columnaNomina->valor_fijo }}" />
                                                            </td>
                                                            <td>
                                                                <input class="form-control" type="number" size="4" name="ancho[]" value="{{ $columnaNomina->ancho }}" />
                                                            </td>
                                                        @endif
                                                        <td>
                                                            <select name="estado_id[]" class="form-select">
                                                                <option value="1"@if($columnaNomina->estado_id == 1) selected @endif>Activo</option>
                                                                <option value="3"@if($columnaNomina->estado_id == 3) selected @endif>Inactivo</option>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <select name="grilla[]" class="form-select">
                                                                <option value="si"@if($columnaNomina->grilla == 'si') selected @endif>Si</option>
                                                                <option value="no"@if($columnaNomina->grilla == 'no') selected @endif>No</option>
                                                            </select>
                                                        </td> 
                                                        <td>
                                                            <select name="key[]" class="form-select">
                                                                <option value="si"@if($columnaNomina->key == 'si') selected @endif>Si</option>
                                                                <option value="no"@if($columnaNomina->key == 'no') selected @endif>No</option>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <a class="btn btn-success-light m-1" href="{{route('configuracion.columna.nomina.edit', [$columnaNomina->id, $tipo, $cobro->id])}}" title="Editar Configuración de Columna"><i class="ri-edit-line"></i></a>
                                                        </td>
                                                    </tr>
                                                @endforeach 
                                                @php
                                                $idNew = (isset($columnaNomina->id)) ? $columnaNomina->id : 0;
                                                $cantidadNuevos = 15;
                                                @endphp
                                                @for($c = $idNew, $i = ($idNew + 1) ; $c < ($idNew + $cantidadNuevos) ; $c++, $i++)
            
                                                    <tr>
                                                        <th>
                                                            <input type="hidden" name="id[]" value="0" />
                                                            <select name="columna_id[]" class="select-basico columna_id" id="{{ $i }}">
                                                                <option value="">Elegir</option>
                                                                @foreach ($columnas as $columna)
                                                                    <option value="{{$columna->columna_id}}" title="{{$columna->titulo}}">{{$columna->titulo}} => {{$columna->titulo_nomina}} &nbsp;&nbsp;&nbsp; ( Nulo: {{$columna->nulo}}, Tipo: {{$columna->tipo_dato}} )</option>
                                                                @endforeach
                                                            </select>
                                                        </th>
                                                        <td>
                                                            <input class="form-control" size="2" right-icon="pencil" name="indice[]" value="{{ $i }}" />
                                                        </td>
                                                        <td>
                                                            <input class="form-control" size="10" right-icon="pencil" name="titulo[]" value="" id="titulo_{{ $i }}"/>
                                                        </td>
                                                        @if( ($tipo == 'entrada') or ($tipo == 'salida') or ($tipo == 'respuesta') )
                                                            <td>
                                                                <select class="form-select" name="formato[]">
                                                                    <option value=""selected>Elegir...</option>
                                                                    <option value="LPAD([valor],[largo],'0')">0 Izq</option>
                                                                    <option value="RPAD([valor],[largo],'0')">0 Der</option>
                                                                    <option value="DATE_FORMAT([valor], '%Y-%m')">AAAAMM</option>
                                                                    <option value="DATE_FORMAT([valor], '%d-%m-%Y')">DD-MM-AAAA</option>
                                                                    <option value="DATE_FORMAT([valor], '%m-%Y')">MM-AAAA</option>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <select class="form-select" name="origen[]">
                                                                    <option value="base" selected>Base</option>
                                                                    <option value="fijo">Fijo</option>
                                                                    <option value="actualizar">Actualizar</option>
                                                                    <option value="autollenado">Autollenado</option>
                                                                    <option value="digitacion">Digitación</option>
                                                                    <option value="visualizacion">Visualización</option>
                                                                </select>
                                                            </td>   
                                                            <td>
                                                                <input class="form-control" size="10" right-icon="pencil" name="valor_fijo[]" value="" />
                                                            </td>
                                                            <td>
                                                                <input class="form-control" type="number" size="4" right-icon="pencil" name="ancho[]" value="" />
                                                            </td>
                                                        @endif
                                                        <td>
                                                            <select class="form-select" name="estado[]">
                                                                <option value="1" selected>Activo</option>
                                                                <!--<option value="3">Inactivo</option>-->
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <select class="form-select" name="grilla[]">
                                                                <option value="si">Si</option>
                                                                <option value="no" selected>No</option>
                                                            </select>
                                                        </td> 
                                                        <td>
                                                            <select class="form-select" name="key[]">
                                                                <option value="si" selected>Si</option>
                                                                <option value="no">No</option>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            &nbsp;
                                                        </td>
                                                    </tr>
            
                                                @endfor
                                            </tbody>
                                        </table>
                                    </div>
            
                                </form>
            
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="float-end">
                        <button class="btn btn-primary-light my-3 mx-3" type="submit">Crear Preferencias</button>
                        <a class="btn btn-success-light my-3 mx-3" href="{{ route('empresas') }}">Listado Empresas</a>
                        <a class="btn btn-secondary-light my-3 mx-3" href="{{ route('cobros', $cobro->empresa_id) }}">Listado Cobros</a>
                        <a class="btn btn-warning-light my-3 mx-3" href="{{ route('configuracion.columna.nomina.create', [$tipo, $cobro->id]) }}">Crear Columna Individual</a>
                    </div>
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
    </div>
    <!--End::row-1 -->    
</x-app-layout>