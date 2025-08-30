<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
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
                    <input type="hidden" name="estado_id" value="{{ $contacto->estado_id }}" />
                    <input type="hidden" name="empresa_id" value="{{ $contacto->empresa_id }}" />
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
                                            <label for="first-name" class="form-label">Nombres</label>
                                            <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Nombres" value="{{ $contacto->nombre }}">
                                        </div>
                                        <div class="col-xl-6">
                                            <label for="last-name" class="form-label">Email/Teléfono</label>
                                            <input type="text" class="form-control" id="valor" name="valor" placeholder="Email/Teléfono" value="{{ $contacto->valor }}">
                                        </div>
                                    </div>
                                    <div class="row gy-4 mb-4">
                                        <div class="col-xl-4">
                                            <label for="email-address" class="form-label">Código:</label>
                                            <input type="text" class="form-control" id="codigo" name="codigo" placeholder="Código" value="{{ $contacto->codigo }}">
                                        </div>
                                        <div class="col-xl-4">
                                            <label for="Contact-Details" class="form-label">Destino:</label>
                                            <input type="text" class="form-control" id="destino" name="destino" placeholder="destino" value="{{ $contacto->destino }}">
                                        </div>
                                        <div class="col-xl-4">
                                            <label for="Contact-Details" class="form-label">Tipo Contacto:</label>
                                            <input type="text" class="form-control" id="tipo" name="tipo" placeholder="Tipo Contacto" value="{{ $contacto->tipo }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    
                    </div>
                    <div class="card-footer">
                        <div class="float-end">
                            <a href="{{ route('contactos', [$contacto->cliente_id, $contacto->empresa_id]) }}"  class="btn btn-light m-1">Listado</a>
                            <button type="submit" class="btn btn-primary m-1">Actualizar</button>                            
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!--End::row-1 -->    
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Actualización de preferencias: <strong class="text-green-700" >{{ ucwords($cobro->titulo) }}<strong>
        </h2>
    </x-slot>

    <div class="py-4">
        <div class="max-w-8xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">

                <div class="pt-4 pb-8 px-4">
                    <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                                <tr class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                    <th scope="col" class="px-6 py-3">
                                        Desde
                                    </th>
                                    <th scope="col" class="px-6 py-3">
                                        Hasta
                                    </th>
                                    <th scope="col" class="px-6 py-3">
                                        Importar
                                    </th>
                                    <th scope="col" class="px-6 py-3">
                                        Categoría
                                    </th>
                                    <th scope="col" class="px-6 py-3">
                                        Respuesta
                                    </th>
                                </tr>
                                <tr class="bg-white border-b dark:bg-gray-900 dark:border-gray-700">
                                    <th class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                        {{ $cobro->desde }}
                                    </th>
                                    <th class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                        {{ $cobro->hasta }}
                                    </th>
                                    <td class="px-6 py-4">
                                        {{ ucwords($cobro->importar) }}
                                    </td>
                                    <td class="px-6 py-4">
                                        {{ ucwords($cobro->categoria) }}
                                    </td>
                                    <td class="px-6 py-4">
                                        {{ ucwords($cobro->respuesta) }}
                                    </td>
                                </tr>
                                <tr class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                    <th scope="col" class="px-6 py-3">
                                        Respuesta Formato
                                    </th>
                                    <th scope="col" class="px-6 py-3">
                                        Delimitador
                                    </th>
                                    <th scope="col" class="px-6 py-3">
                                        Reintento
                                    </th>
                                    <th scope="col" class="px-6 py-3">
                                        Agrupa
                                    </th>
                                    <th scope="col" class="px-6 py-3">
                                        Agrupa Por
                                    </th>
                                </tr>
                                <tr class="bg-white border-b dark:bg-gray-900 dark:border-gray-700">
                                    <th class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                        {{ ucwords($cobro->respuesta_formato) }}
                                    </td>   
                                    <td class="px-6 py-4">
                                        {{ ucwords($cobro->respuesta_delimitador) }}
                                    </td>
                                    <td class="px-6 py-4">
                                        {{ ucwords($cobro->reintento) }}
                                    </td>   
                                    <td class="px-6 py-4">
                                        {{ ucwords($cobro->agrupa) }}
                                    </td>   
                                    <td class="px-6 py-4">
                                        {{ ucwords($cobro->agrupa_por) }}
                                    </td>                                         
                                </tr>                                
                        </table>
                    </div>
                </div>


                <div class="pt-4 pb-8 px-4">

                    <form action="{{ route('columnanominas.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="empresa_id" value="{{ $empresa_id }}" />
                        <input type="hidden" name="url" value="{{ $url }}" />

                        <input type="hidden" name="cobro_id" value="{{ $cobro->id }}" />
                        <input type="hidden" name="tipo" value="{{ $tipo }}" />
                    
                        <div class="flex items-center justify-between mt-5 mb-5">
                            
                            <button icon="save" emerald label="Crear Preferencias" type="submit" />

                            <button icon="view-list" secondary label="Listado Empresas" href="{{ route('empresas') }}" />

                            <button icon="view-list" secondary label="Listado Cobros" href="{{ route('cobros', $empresa_id) }}" />

                        </div>

                        <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
                            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                    <tr>
                                        <th scope="col" class="px-6 py-3">
                                            Campo
                                        </th>
                                        <th scope="col" class="px-6 py-3">
                                            Índice
                                        </th>
                                        <th scope="col" class="px-6 py-3">
                                            Título
                                        </th>
                                        @if( ($tipo == 'entrada') or ($tipo == 'salida') or ($tipo == 'respuesta') )
                                            <th scope="col" class="px-6 py-3">
                                                Formato
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Origen
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Valor Fijo
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Ancho
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Estado
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Grilla
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Key
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Acción
                                            </th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach($columnaNominas as $columnaNomina)

                                        <tr class="bg-white border-b dark:bg-gray-900 dark:border-gray-700">
                                            <th scope="row" class="px-2 py-1 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                                <x-input type="hidden" name="id[]" value="{{ $columnaNomina->id }}" />
                                                <select name="columna_id[]" class="columna_id" id="{{ $columnaNomina->id }}">
                                                    <option value="">Elegir</option>
                                                    @foreach ($columnas as $columna)
                                                        <option value="{{ $columna->id }}"@if($columna->id == $columnaNomina->columna_id) selected @endif>{{ $columna->titulo }} &nbsp;&nbsp;&nbsp; ( Nulo: {{ $columna->nulo }}, Tipo: {{ $columna->tipo_dato }} ) </option>
                                                    @endforeach
                                                </select>
                                            </th>
                                            <td class="px-2 py-1">
                                                <x-input size="2" right-icon="pencil" name="indice[]" value="{{ $columnaNomina->indice }}" />
                                            </td>
                                            <td class="px-2 py-1">
                                                <x-input size="10" right-icon="pencil" name="titulo[]" value="{{ $columnaNomina->titulo }}" id="titulo_{{ $columnaNomina->id }}"/>
                                            </td>
                                            @if( ($tipo == 'entrada') or ($tipo == 'salida') or ($tipo == 'respuesta') )
                                                <td class="px-2 py-1">
                                                    <select name="formato[]">
                                                        <option value=""@if($columna->formato == "") selected @endif>Elegir...</option>
                                                        <option value="relleno1"@if($columna->formato == "relleno1") selected @endif>Relleno 1</option>
                                                        <option value="relleno2"@if($columna->formato == "relleno2") selected @endif>Relleno 2</option>
                                                        <option value="relleno3"@if($columna->formato == "relleno3") selected @endif>Relleno 3</option>
                                                        <option value="relleno4"@if($columna->formato == "relleno4") selected @endif>Relleno 4</option>
                                                        <option value="relleno5"@if($columna->formato == "relleno5") selected @endif>Relleno 5</option>
                                                        <option value="relleno6"@if($columna->formato == "relleno6") selected @endif>Relleno 6</option>
                                                    </select>
                                                </td>
                                                <td class="px-2 py-1">
                                                    <select name="origen[]">
                                                        <option value="base"@if($columna->origen == "base") selected @endif>Base</option>
                                                        <option value="fijo"@if($columna->origen == "fijo") selected @endif>Fijo</option>
                                                    </select>
                                                </td>   
                                                <td class="px-2 py-1">
                                                    <x-input size="10" right-icon="pencil" name="valor_fijo[]" value="{{ $columnaNomina->valor_fijo }}" />
                                                </td>
                                                <td class="px-2 py-1">
                                                    <x-input type="number" size="4" right-icon="pencil" name="ancho[]" value="{{ $columnaNomina->ancho }}" />
                                                </td>
                                            @endif
                                            <td class="px-2 py-1">
                                                <select name="estado_id[]">
                                                    <option value="1"@if($columnaNomina->estado_id == 1) selected @endif>Activo</option>
                                                    <option value="3"@if($columnaNomina->estado_id == 3) selected @endif>Inactivo</option>
                                                </select>
                                            </td>
                                            <td class="px-2 py-1">
                                                <select name="grilla[]">
                                                    <option value="si"@if($columnaNomina->grilla == 'si') selected @endif>Si</option>
                                                    <option value="no"@if($columnaNomina->grilla == 'no') selected @endif>No</option>
                                                </select>
                                            </td> 
                                            <td class="px-2 py-1">
                                                <select name="key[]">
                                                    <option value="si"@if($columnaNomina->key == 'si') selected @endif>Si</option>
                                                    <option value="no"@if($columnaNomina->key == 'no') selected @endif>No</option>
                                                </select>
                                            </td> 
                                            <td class="px-2 py-1">
                                                <a class="btn btn-success-light m-1" href="#" title="Editar Configuración de Columna"><i class="ri-edit-line"></i></a>
                                            </td>
                                        </tr>

                                    @endforeach 

                                    @php
                                    $idNew = (isset($columnaNomina->id)) ? $columnaNomina->id : 0;
                                    $cantidadNuevos = 15;
                                    @endphp

                                    @for($c = $idNew, $i = ($idNew + 1) ; $c < ($idNew + $cantidadNuevos) ; $c++, $i++)

                                        <tr class="bg-white border-b dark:bg-gray-900 dark:border-gray-700">
                                            <th scope="row" class="px-2 py-1 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                                <x-input type="hidden" name="id[]" value="0" />
                                                <select name="columna_id[]" class="columna_id select-basico" id="{{ $i }}">
                                                    <option value="">Elegir</option>
                                                    @foreach ($columnas as $columna)
                                                        <option value="{{ $columna->id }}" title="{{ $columna->titulo }}">{{ $columna->titulo }} &nbsp;&nbsp;&nbsp; ( Nulo: {{ $columna->nulo }}, Tipo: {{ $columna->tipo_dato }} ) </option>
                                                    @endforeach
                                                </select>
                                            </th>
                                            <td class="px-2 py-1">
                                                <x-input size="2" right-icon="pencil" name="indice[]" value="{{ $i }}" />
                                            </td>
                                            <td class="px-2 py-1">
                                                <x-input size="10" right-icon="pencil" name="titulo[]" value="" id="titulo_{{ $i }}"/>
                                            </td>
                                            @if( ($tipo == 'entrada') or ($tipo == 'salida') or ($tipo == 'respuesta') )
                                                <td class="px-2 py-1">
                                                    <select name="formato[]">
                                                        <option value="">Elegir...</option>
                                                        <option value="relleno1">Relleno 1</option>
                                                        <option value="relleno2">Relleno 2</option>
                                                        <option value="relleno3">Relleno 3</option>
                                                        <option value="relleno4">Relleno 4</option>
                                                        <option value="relleno5">Relleno 5</option>
                                                        <option value="relleno6">Relleno 6</option>
                                                    </select>
                                                </td>
                                                <td class="px-2 py-1">
                                                    <select name="origen[]">
                                                        <option value="base" selected>Base</option>
                                                        <option value="fijo">Fijo</option>
                                                    </select>
                                                </td>   
                                                <td class="px-2 py-1">
                                                    <x-input size="10" right-icon="pencil" name="valor_fijo[]" value="" />
                                                </td>
                                                <td class="px-2 py-1">
                                                    <x-input type="number" size="4" right-icon="pencil" name="ancho[]" value="" />
                                                </td>
                                            @endif
                                            <td class="px-2 py-1">
                                                <select name="estado[]">
                                                    <option value="1" selected>Activo</option>
                                                    <!--<option value="3">Inactivo</option>-->
                                                </select>
                                            </td>
                                            <td class="px-2 py-1">
                                                <select name="grilla[]">
                                                    <option value="si">Si</option>
                                                    <option value="no" selected>No</option>
                                                </select>
                                            </td> 
                                            <td class="px-2 py-1">
                                                <select name="key[]">
                                                    <option value="si" selected>Si</option>
                                                    <option value="no">No</option>
                                                </select>
                                            </td> 
                                            <td class="px-2 py-1">
                                                <a class="btn btn-success-light m-1" href="#" title="Editar Configuración de Columna"><i class="ri-edit-line"></i></a>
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
    @push('js')
        <script>
            $(document).ready(function(){
                $('.select-basico').select2({
                    placeholder: "Elegir...",
                });

            });
        </script>
    @endpush     
</x-app-layout>