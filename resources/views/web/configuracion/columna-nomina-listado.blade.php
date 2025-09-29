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
                                <div class="col-12 text-center m-3">
                                    <a class="btn btn-danger-light my-3 mx-3" href="{{ route('cobros.configuracion', $cobro->id) }}">Configuraciones</a>
                                    <a class="btn btn-secondary-light my-3 mx-3" href="{{ route('cobros', $cobro->empresa_id) }}">Listado Cobros</a>
                                    <a class="btn btn-warning-light my-3 mx-3" href="{{ route('configuracion.columna.nomina.create', [$tipo, $cobro->id]) }}">Crear Columna Individual</a>
                                </div>
                            </div>
                            <div class="row">
                                <form method="GET" action="{{route('configuracion.columna.nomina.listado', $cobro->id)}}">
                                    <div class="row">
                                        <div class="col-2 m-1">
                                            <label for="origen" class="form-label">Tipo</label>
                                            <select name="tipo" class="form-select">
                                                <option value="">Elegir</option>
                                                <option value="entrada" @selected($tipo == 'entrada')>Entrada</option>
                                                <option value="salida" @selected($tipo == 'salida')>Salida</option>
                                                <option value="respuesta" @selected($tipo == 'respuesta')>Respuesta</option>
                                                <option value="reporte" @selected($tipo == 'reporte')>Reporte</option>
                                                <option value="grafico" @selected($tipo == 'grafico')>Gráfico</option>
                                            </select>
                                        </div>
                                        <div class="col-2 m-1">
                                            <label for="origen" class="form-label">Origen</label>
                                            <select name="origen" class="form-select">
                                                <option value="">Elegir</option>
                                                <option value="base" @selected($origen == 'base')>Base</option>
                                                <option value="fijo" @selected($origen == 'fijo')>Fijo</option>
                                                <option value="actualizar" @selected($origen == 'actualizar')>Actualizar</option>
                                                <option value="actualizar-indice" @selected($origen == 'actualizar-indice')>Actualizar Índice</option>                                                
                                                <option value="autollenado" @selected($origen == 'autollenado')>Autollenado</option>
                                                <option value="digitacion" @selected($origen == 'digitacion')>Digitación</option>
                                                <option value="visualizacion" @selected($origen == 'visualizacion')>Visualización</option>
                                                <option value="base-poliza" @selected($origen == 'base-poliza')>Base Póliza</option>
                                                <option value="base-cliente" @selected($origen == 'base-cliente')>Base Cliente</option>
                                                <option value="base-recaudador" @selected($origen == 'base-recaudador')>Base Recaudador</option>
                                                <option value="tabla-auxiliar" @selected($origen == 'tabla-auxiliar')>Tabla Auxiliar</option>
                                                @if($tipo == 'entrada')
                                                    <option value="tabla-auxiliar-actualiza" @selected($origen == 'tabla-auxiliar-actualiza')>Tabla Auxiliar Actualiza</option>
                                                @endif
                                            </select>
                                        </div>
                                        @if($tipo == 'reporte')
                                            <div class="col-2 m-1">
                                                <label for="hoja" class="form-label">Hoja Reporte</label>
                                                <select name="hoja" class="form-select">
                                                    <option value="">Elegir</option>
                                                    @foreach($hojas as $hoja)
                                                        <option value="{{$hoja->hoja_excel}}" @selected($hoja == $hoja->hoja_excel)>{{ucwords($hoja->hoja_excel)}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        @endif
                                        <div class="col-2 m-1">
                                            <label for="titulo" class="form-label">Título</label>
                                            <input type="text" class="form-control" name="titulo" value="{{$titulo}}">
                                        </div>
                                        <div class="col-1 m-1">
                                            <button type="submit" class="btn btn-primary-light my-3 mx-3">Filtrar</button>
                                        </div>
                                        <div class="col-2 m-1">
                                            <a class="btn btn-secondary-light my-3 mx-3" href="{{route('configuracion.columna.nomina.listado', $cobro->id)}}">Borrar Filtros</a>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <x-jet.msj-sesion />
                            <div class="row">
                                <div class="col-12">
                                    <table class="table text-nowrap table-bordered" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>Índice</th>
                                                <th>Título</th>
                                                <th>Tipo / Origen / Hoja Reporte</th>
                                                <th>Valor Fijo</th>
                                                <th>Editable / Ancho / Key / Grilla</th>
                                                <th>Acción</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($columnaNominas as $columnaNomina)
                                                <tr>
                                                    <td>{{$columnaNomina->indice}}</td>
                                                    <td>
                                                        {{$columnaNomina->titulo_nomina}}
                                                        <br>
                                                        {{$columnaNomina->nombre}}
                                                        <br>
                                                        {{$columnaNomina->titulo}} ({{$columnaNomina->id_columna}})
                                                        <br>
                                                        Entrada: {{$columnaNomina->formateo_entrada}}
                                                        <br>
                                                        Salida: {{$columnaNomina->formateo_salida}}
                                                    </td>
                                                    <td>
                                                        {{ucwords($columnaNomina->tipo)}}
                                                        <br>
                                                        {{ucwords($columnaNomina->origen)}}
                                                        <br>
                                                        {{ucwords($columnaNomina->hoja_excel)}}
                                                    </td>
                                                    <td>{{$columnaNomina->valor_fijo}}</td>
                                                    <td>
                                                        Editable: {{($columnaNomina->editable == 0) ? 'No' : 'Si'}}
                                                        <br>
                                                        Ancho: {{$columnaNomina->ancho}}
                                                        <br>
                                                        Key: {{ucwords($columnaNomina->key)}}
                                                        <br>
                                                        Grilla: {{ucwords($columnaNomina->grilla)}}
                                                        <br>
                                                        Nulo: {{ucwords($columnaNomina->esnulo)}}                                                        
                                                    </td>
                                                    <td><a class="btn btn-success-light m-1" href="{{route('configuracion.columna.nomina.edit', [$columnaNomina->id, $tipo, $cobro->id])}}" title="Editar Configuración de Columna"><i class="ri-edit-line"></i></a></td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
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