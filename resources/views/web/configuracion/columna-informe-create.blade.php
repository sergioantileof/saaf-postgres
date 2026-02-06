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
                                    <tr>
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
                                    <tr>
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
                               <form action="{{ route('configuracion.columna.informe.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="informe_id" value="{{$informe_id}}" />
                                    <input type="hidden" name="empresa_id" value="{{$empresa_id}}" />
                                    <input type="hidden" name="url" value="{{$url}}" />
                                    <input type="hidden" name="cobro_id" value="{{$cobro->id}}" />
                                    <input type="hidden" name="tipo" value="{{$tipo}}" />
                                    <input type="hidden" name="estado_id" value="1" />

                                    <div class="col-12 text-center m-2">
                                        <a class="btn btn-danger-light my-3 mx-3" href="{{ route('cobros.configuracion', $cobro->id) }}">Configuraciones</a>
                                        <a class="btn btn-secondary-light my-3 mx-3" href="{{ route('empresas') }}">Listado Empresas</a>
                                        <a class="btn btn-primary-light my-3 mx-3" href="{{ route('cobros', $empresa_id) }}">Listado Cobros</a>
                                    </div>
                                    
                                    <div class="col-12 text-center m-2">
                                        <button class="btn btn-success-light m2"  type="submit">
                                            @if($informe_id == 0)
                                                Crear 
                                            @else
                                                Modificar 
                                            @endif
                                            @if($tipo == 'reporte')
                                                 Informe
                                            @elseif($tipo == 'resumen')
                                                 Informe
                                            @elseif($tipo == 'grafico')
                                                 Gráfico                                                    
                                            @endif
                                        </button>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 col-sm-12 mt-1 mb-1">
                                            <label for="titulo" class="form-label">
                                                @if($tipo == 'reporte')
                                                    Título Informe
                                                @elseif($tipo == 'resumen')
                                                    Título Informe
                                                @elseif($tipo == 'grafico')
                                                    Título Gráfico                                                    
                                                @endif
                                            </label>
                                            <input class="form-control" name="titulo" placeholder="Ingresa un título" value="{{$titulo}}" />
                                        </div>
                                        <div class="col-md-6 col-sm-12 mt-1 mb-1">
                                            <label for="titulo_reporte" class="form-label">
                                                @if($tipo == 'reporte')
                                                    Título Archivo
                                                @elseif($tipo == 'resumen')
                                                    Título Archivo
                                                @elseif($tipo == 'grafico')
                                                    Título Gráfico 
                                                @endif
                                            </label>
                                            <input class="form-control" name="titulo_reporte" value="{{$titulo_reporte}}" />
                                        </div>
                                        <div class="col-md-6 col-sm-12 mt-1 mb-1">
                                            <label for="ruta_disco" class="form-label">Ruta Almacenamiento</label>
                                            <input class="form-control" name="ruta_disco" value="{{$ruta_disco}}" />
                                        </div>
                                        <div class="col-md-6 col-sm-12 mt-1 mb-1">
                                            <label for="metodo_entrega" class="form-label">Método Entrega</label>
                                            <select class="form-select" name="metodo_entrega">
                                                <option value="">Elegir...</option>
                                                <option value="guardar" @selected($metodo_entrega == 'guardar')>Guardar en Disco</option>
                                                <option value="descarga" @selected($metodo_entrega == 'descarga')>Descargar</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6 col-sm-12 mt-1 mb-1">
                                            <label for="formato" class="form-label">Formato</label>
                                            <select class="form-select" name="formato">
                                                <option value="">Elegir...</option>
                                                <option value="excel" @selected($formato == 'excel')>Excel</option>
                                                <option value="csv" @selected($formato == 'csv')>CSV</option>
                                                <option value="txt" @selected($formato == 'txt')>TXT</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6 col-sm-12 mt-1 mb-1">
                                            <label for="separador" class="form-label">Separador</label>
                                            <select class="form-select" name="separador">
                                                <option value="">Elegir...</option>
                                                <option value=" " @selected($separador == ' ')>Sin Separador</option>
                                                <option value=" " @selected($separador == ' ')>Ancho Fijo</option>
                                                <option value=";" @selected($separador == ';')>Punto y Coma</option>
                                                <option value="," @selected($separador == ',')>Coma</option>
                                            </select>
                                        </div>

                                            <!--
                                            <div class="col-md-6 col-sm-12 my-4">
                                                <div class="row">
                                                    <label for="hojas_excel" class="form-label">
                                                        if($tipo == 'reporte')
                                                            Hojas de Excel
                                                        elseif($tipo == 'grafico')
                                                            Paneles
                                                        endif
                                                    </label>
                                                    empty(!$hojas_excel)
                                                        foreach($hojas_excel as $key => $hoja_excel)
                                                            <div class="col-12 my-1">
                                                                <input class="form-control" name="hojas_excel[]" value="{$hoja_excel}}" placeholder="Nombre hoja excel">
                                                            </div>
                                                        endforeach
                                                    endempty
                                                    php
                                                    key = (isset(key)) ? key : -1;
                                                    placeholder = (tipo == 'reporte') ? 'Nombre hoja excel' : 'Nombre panel';
                                                    endphp
                                                    for($i = ($key+1) ; $i < 5 ; $i++)
                                                        <div class="col-12 my-1">
                                                            <input class="form-control" name="hojas_excel[]" placeholder="{$placeholder}}">
                                                        </div>
                                                    endfor
                                                </div>
                                            </div>
                                            -->
                                        
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="float-end">
                        <a href="{{ route('cobros.configuracion', $cobro->id) }}"  class="btn btn-light m-1">Listado</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--End::row-1 -->    
</x-app-layout>