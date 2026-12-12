<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">
                    Actualización de preferencias: 
                        <strong class="text-success" >
                            @if(!empty($cobro))
                                {{ucwords($cobro->titulo)}}
                            @elseif(!empty($rendicionRecaudador))
                                {{ucwords($rendicionRecaudador->titulo)}}
                            @endif
                        <strong>
                </h1>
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
                <div class="row m-2">
                    <form method="GET" action="{{URL::current()}}">
                        <input type="hidden" name="informeId" value="{{$informeId}}">
                        <div class="row my-3">
                            <div class="col-2">
                                <label for="origen" class="form-label">Tipo</label>
                                <select name="tipo" class="form-select">
                                    <option value="">Elegir</option>
                                    <option value="entrada" @selected($tipo == 'entrada')>Entrada</option>
                                    <option value="salida" @selected($tipo == 'salida')>Salida</option>
                                    <option value="respuesta" @selected($tipo == 'respuesta')>Respuesta</option>
                                    <option value="reporte" @selected($tipo == 'reporte')>Reporte</option>
                                    <option value="grafico" @selected($tipo == 'grafico')>Gráfico</option>
                                    <option value="rendicion" @selected($tipo == 'rendicion')>Rendiciones</option>
                                </select>
                            </div>
                            <div class="col-2">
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
                                <div class="col-2">
                                    <label for="hoja" class="form-label">Hoja Reporte</label>
                                    <select name="hoja" class="form-select">
                                        <option value="">Elegir</option>
                                        @foreach($hojas as $hoja)
                                            <option value="{{$hoja->hoja_excel}}" @selected($hojaF == $hoja->hoja_excel)>{{ucwords($hoja->hoja_excel)}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif
                            <div class="col-2">
                                <label for="titulo" class="form-label">Título</label>
                                <input type="text" class="form-control" name="titulo" value="{{$titulo}}">
                            </div>
                            <div class="col-2">
                                <label for="titulo" class="form-label">Ocultar Creados</label>
                                <div>
                                    <input class="form-check-input" type="checkbox" value="1" @checked($nuevos == '1') name="nuevos" id="nuevos" title="Ocultar campos ya creador">
                                </div>
                            </div>
                            <div class="col-2 my-2">
                                <button type="submit" class="btn btn-primary-light m-1">Filtrar</button>
                                @php
                                    if(!empty($cobro))
                                    {
                                        $idB = $cobro->id;
                                    }elseif(!empty($rendicionRecaudador))
                                    {
                                        $idB = $rendicionRecaudador->id;
                                    }
                                @endphp
                                <a class="btn btn-secondary-light m-1" href="{{route('configuracion.columna.nomina.listado', $idB)}}" title="Borrar Filtros">Borrar</a>
                            </div>
                        </div>
                    </form>
                </div>
                <form action="{{ route('configuracion.columna.nomina.store') }}" method="POST">
                    <div class="card-body">
                        <div class="tab-content">
                            <div class="tab-pane show active" id="personal-info" role="tabpanel">
                                <div class="row">
                                    @csrf
                                    <input type="hidden" name="informeId" value="{{$informeId}}">
                                    <input type="hidden" name="empresa_id" value="{{$empresa_id}}">
                                    <input type="hidden" name="url" value="{{URL::previous()}}">

                                    @if(!empty($cobro))
                                        <input type="hidden" name="cobro_id" value="{{$cobro->id}}">
                                        <input type="hidden" name="rendicion_recaudador_id" value="">
                                    @elseif(!empty($rendicionRecaudador))
                                        <input type="hidden" name="cobro_id" value="1">
                                        <input type="hidden" name="rendicion_recaudador_id" value="{{$rendicionRecaudador->id}}">
                                    @endif
                                   
                                    <input type="hidden" name="tipo" value="{{$tipo}}">
                                    <input type="hidden" name="columnable_type" value="App\Models\Deuda">
                                    
                                    @if($tipo == 'rendicion')
                                        <input type="hidden" name="categoria" value="rendicion">
                                    @else
                                        <input type="hidden" name="categoria" value="empresa">
                                    @endif

                                    <div class="col-12 text-center m-3">
                                        <button class="btn btn-primary-light my-3 mx-3" type="submit">Crear Preferencias</button>
                                        
                                        @if($tipo == 'rendicion')
                                            <a class="btn btn-danger-light my-3 mx-3" href="{{ route('recaudadores.rendiciones.index') }}">Rendición Recaudadores</a>
                                        @else
                                            <a class="btn btn-danger-light my-3 mx-3" href="{{ route('cobros.configuracion', $cobro->id) }}">Configuraciones</a>
                                        @endif

                                        <a class="btn btn-warning-light my-3 mx-3" href="{{ route('configuracion.columna.nomina.create', [$tipo, $idB]) }}">Crear Columna Individual</a>
                                        <a class="btn btn-info-light my-3 mx-3" href="{{ route('configuracion.columna.nomina.listado', $idB) }}">Listado de Campos</a>
                                    </div>
                                    <x-jet.msj-sesion />
                                    <div class="col-12">
                                        <table class="table text-nowrap table-bordered" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>Campo</th>
                                                    <th>Índice</th>
                                                    <th>Título</th>
                                                    @if( ($tipo == 'entrada') or ($tipo == 'salida') or ($tipo == 'respuesta') || ($tipo == 'reporte') || ($tipo == 'rendicion') )
                                                        @if( ($tipo == 'entrada') || ($tipo == 'rendicion') || ($tipo == 'respuesta'))
                                                            <th>Formato Entrada</th>
                                                        @endif
                                                        @if( ($tipo == 'salida') || ($tipo == 'reporte'))
                                                        <th>Formato Salida</th>
                                                        @endif
                                                        @if( ($tipo == 'entrada') || ($tipo == 'reporte') || ($tipo == 'rendicion') || ($tipo == 'respuesta'))
                                                            <th>Origen</th>
                                                        @endif
                                                        @if( ($tipo == 'entrada') || ($tipo == 'rendicion'))
                                                            <th>Editable</th>
                                                        @endif
                                                        <th>Valor Fijo</th>
                                                        @if( ($tipo == 'entrada') || ($tipo == 'rendicion') || ($tipo == 'respuesta'))
                                                            <th>Inicio</th>
                                                        @endif
                                                        @if( ($tipo == 'entrada') || ($tipo == 'rendicion') || ($tipo == 'respuesta'))
                                                            <th>Ancho</th>
                                                        @endif
                                                        @if( ($tipo == 'entrada') )
                                                            <th>Grilla</th>
                                                        @endif
                                                        @if( ($tipo == 'entrada') || ($tipo == 'rendicion') || ($tipo == 'respuesta'))
                                                            <th>Nulo</th>
                                                        @endif
                                                        @if( ($tipo == 'entrada') || ($tipo == 'rendicion'))
                                                            <th>Key</th>
                                                        @endif
                                                        @if( ($tipo == 'rendicion') || ($tipo == 'respuesta'))
                                                            <th>Key Cuadratura</th>
                                                        @endif
                                                        @if( ($tipo == 'salida') || ($tipo == 'reporte') )
                                                            <th>Título Hoja Excel</th>
                                                        @endif
                                                        <th>Acción</th>
                                                    @endif
                                                </tr>
                                            </thead>
                                            <tbody>
                                            @php
                                                $pos = 0;                                                
                                            @endphp
                                            @if(empty($nuevos))
                                                @foreach($columnaNominas as $columnaNomina)
                                                    <tr>
                                                        <th>
                                                            <input type="hidden" name="id[]" value="{{$columnaNomina->id}}">
                                                            <select name="columna_id[]" class="form-select select-basico columna_id" id="{{$columnaNomina->id}}">
                                                                <option value="">Elegir</option>
                                                                @foreach($columnas as $columna)
                                                                    <option value="{{ $columna->id_columna }}" @selected($columna->id_columna == $columnaNomina->columna_id)>
                                                                        @if(!empty($columna->titulo_nomina))
                                                                            {{$columna->titulo_nomina}} 
                                                                        @else
                                                                            {{$columna->titulo}}
                                                                        @endif
                                                                        &nbsp;&nbsp;&nbsp; ( Nulo: {{ $columna->nulo }}, Tipo: {{ $columna->tipo_dato }} )
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </th>
                                                        <td>
                                                            <input class="form-control" size="2" name="indice[]" value="{{old('indice.'.$pos, $columnaNomina->indice)}}">
                                                            @error('indice.'.$pos)
                                                                <span class="text-danger">{{$message}}</span>
                                                            @enderror 
                                                        </td>
                                                        <td>
                                                            <input class="form-control" size="10" name="titulo[]" value="{{old('titulo.'.$pos, $columnaNomina->titulo_nomina)}}" id="titulo_{{ $columnaNomina->id }}">
                                                            @error('titulo.'.$pos)
                                                                <span class="text-danger">{{$message}}</span>
                                                            @enderror
                                                        </td>
                                                        @if( ($tipo == 'entrada') or ($tipo == 'salida') or ($tipo == 'respuesta') || ($tipo == 'reporte') || ($tipo == 'rendicion'))
                                                            @if( ($tipo == 'entrada') || ($tipo == 'rendicion') || ($tipo == 'respuesta'))
                                                                <td>
                                                                    <select class="form-control" name="formateo_entrada[]">
                                                                        <option value="" @selected($columnaNomina->formateo_entrada == "")>Elegir...</option>
                                                                        <optgroup label="Fecha">
                                                                            <option value="Excel" @selected($columnaNomina->formateo_entrada == "Excel")>Excel</option>
                                                                            <option value="FechaHora" @selected($columnaNomina->formateo_entrada == "FechaHora")>Fecha y Hora</option>
                                                                            <option value="FechaHora2" @selected($columnaNomina->formateo_entrada == "FechaHora2")>DD-MM-AAA y Hora</option>
                                                                            <option value="DDMMAAAA" @selected($columnaNomina->formateo_entrada == "DDMMAAAA")>DDMMAAAA</option>
                                                                            <option value="AAAAMMDD" @selected($columnaNomina->formateo_entrada == "AAAAMMDD")>AAAAMMDD</option>
                                                                            <option value="AAAA-MM-DD" @selected($columnaNomina->formateo_entrada == "AAAA-MM-DD")>AAAA-MM-DD</option>
                                                                            <option value="AAAA/MM/DD" @selected($columnaNomina->formateo_entrada == "AAAA/MM/DD")>AAAA/MM/DD</option>
                                                                            <option value="DD-MM-AAAA" @selected($columnaNomina->formateo_entrada == "DD-MM-AAAA")>DD-MM-AAAA</option>
                                                                            <option value="DD/MM/AAAA" @selected($columnaNomina->formateo_entrada == "DD/MM/AAAA")>DD/MM/AAAA</option>
                                                                            <option value="DiasEntreFechas" @selected($columnaNomina->formateo_entrada == 'DiasEntreFechas')>Días Entre Fechas</option>
                                                                            <option value="CalcularFecha" @selected($columnaNomina->formateo_entrada == 'CalcularFecha')>Calcular Fecha</option>
                                                                        </optgroup>
                                                                        <optgroup label="Rut">
                                                                            <option value="9999999" @selected($columnaNomina->formateo_entrada == "9999999")>9999999</option>
                                                                            <option value="9999999-0" @selected($columnaNomina->formateo_entrada == "9999999-0")>9999999-0</option>
                                                                            <option value="99999990" @selected($columnaNomina->formateo_entrada == "99999990")>99999990</option>
                                                                        </optgroup>
                                                                        <optgroup label="Texto">
                                                                            <option value="Separar-Nombre" @selected($columnaNomina->formateo_entrada == 'Separar-Nombre')>Separar Nombre</option>
                                                                            <option value="Separar-Nombre-Inverso" @selected($columnaNomina->formateo_entrada == 'Separar-Nombre-Inverso')>Separar Nombre Inverso</option>
                                                                            <option value="General" @selected($columnaNomina->formateo_entrada == 'General')>General</option>
                                                                            <option value="MatrizReemplazo" @selected($columnaNomina->formateo_entrada == 'MatrizReemplazo')>Matriz de Reemplazo</option>
                                                                            <option value="Concatenar" @selected($columnaNomina->formateo_entrada == 'Concatenar')>Concatenar</option>
                                                                            <option value="SepararDatos" @selected($columnaNomina->formateo_entrada == 'SepararDatos')>Separar Datos</option>
                                                                        </optgroup>
                                                                        <optgroup label="Números">
                                                                            <option value="AutoIncremento" @selected($columnaNomina->formateo_entrada == 'AutoIncremento')>Auto Incremento</option>
                                                                            <option value="Decinal-4" @selected($columnaNomina->formateo_entrada == 'Decinal-4')>Decimal 4</option>
                                                                            <option value="Entero" @selected($columnaNomina->formateo_entrada == 'Entero')>Entero</option>
                                                                            <option value="Division100" @selected($columnaNomina->formateo_entrada == 'Division100')>Eliminar Decimal</option>
                                                                            <option value="ConvertirUF" @selected($columnaNomina->formateo_entrada == 'ConvertirUF')>Convertir UF</option>
                                                                            <option value="ConvertirUFFecha" @selected($columnaNomina->formateo_entrada == 'ConvertirUFFecha')>Convertir UF Fecha</option>
                                                                            <option value="ConvertirCLP" @selected($columnaNomina->formateo_entrada == 'ConvertirCLP')>Convertir CLP</option>
                                                                        </optgroup>
                                                                        <optgroup label="Fórmulas">
                                                                            <option value="CondicionalIf" @selected($columnaNomina->formateo_entrada == 'CondicionalIf')>Condicional SI</option>
                                                                        </optgroup>
                                                                    </select>
                                                                    @error('formateo_entrada.'.$pos)
                                                                        <span class="text-danger">{{$message}}</span>
                                                                    @enderror                                                                    
                                                                </td>
                                                            @endif
                                                            @if( ($tipo == 'salida') || ($tipo == 'reporte'))
                                                            <td>
                                                                <select class="form-control" name="formateo_salida[]">
                                                                    <option value="" @selected($columnaNomina->formateo_salida == "")>Elegir...</option>
                                                                    <optgroup label="Fecha">
                                                                        <option value="DDMMAAAA" @selected($columnaNomina->formateo_salida == "DDMMAAAA")>DDMMAAAA</option>
                                                                        <option value="AAAAMMDD" @selected($columnaNomina->formateo_salida == "AAAAMMDD")>AAAAMMDD</option>
                                                                        <option value="AAAA-MM-DD" @selected($columnaNomina->formateo_salida == "AAAA-MM-DD")>AAAA-MM-DD</option>
                                                                        <option value="AAAA/MM/DD" @selected($columnaNomina->formateo_salida == "AAAA/MM/DD")>AAAA/MM/DD</option>
                                                                        <option value="DD-MM-AAAA" @selected($columnaNomina->formateo_salida == "DD-MM-AAAA")>DD-MM-AAAA</option>
                                                                        <option value="DD/MM/AAAA" @selected($columnaNomina->formateo_salida == "DD/MM/AAAA")>DD/MM/AAAA</option>
                                                                    </optgroup>
                                                                    <optgroup label="Rut">
                                                                        <option value="9999999" @selected($columnaNomina->formateo_salida == "9999999")>9999999</option>
                                                                        <option value="9999999-0" @selected($columnaNomina->formateo_salida == "9999999-0")>9999999-0</option>
                                                                        <option value="99999990" @selected($columnaNomina->formateo_salida == "99999990")>99999990</option>
                                                                    </optgroup>
                                                                    <optgroup label="Texto">
                                                                        <option value="Mayúscula" @selected($columnaNomina->formateo_salida == "Mayúscula")>Mayúscula</option>
                                                                        <option value="Minúscula" @selected($columnaNomina->formateo_salida == "Minúscula")>Minúscula</option>
                                                                        <option value="Primera-Mayúscula" @selected($columnaNomina->formateo_salida == "Primera-Mayúscula")>Primera Mayúscula</option>
                                                                        <option value="Primeras-Mayúsculas" @selected($columnaNomina->formateo_salida == "Primeras-Mayúsculas")>Primeras Mayúsculas</option>
                                                                        <option value="Concatenar" @selected($columnaNomina->formateo_salida == 'Concatenar')>Concatenar</option>
                                                                    </optgroup>
                                                                    <optgroup label="Rellenos">
                                                                        <option value="0-Izquierda" @selected($columnaNomina->formateo_salida == "0-Izquierda")>0 Izquierda</option>
                                                                        <option value="0-Derecha" @selected($columnaNomina->formateo_salida == "0-Derecha")>0 Derecha</option>
                                                                    </optgroup>
                                                                    <optgroup label="Números">
                                                                        <option value="AutoIncremento" @selected($columnaNomina->formateo_salida == "AutoIncremento")>Auto Incremento</option>
                                                                        <option value="9999999999" @selected($columnaNomina->formateo_salida == '9999999999')>9999999999</option>
                                                                        <option value="99.999.999" @selected($columnaNomina->formateo_salida == "99.999.999")>99.999.999</option>
                                                                        <option value="99,999,999" @selected($columnaNomina->formateo_salida == "99,999,999")>99,999,999</option>
                                                                        <option value="Decimal" @selected($columnaNomina->formateo_salida == 'Decimal')>Decimal</option>
                                                                        <option value="Decimal-4" @selected($columnaNomina->formateo_salida == 'Decimal-4')>Decimal 4</option>
                                                                        <option value="Entero" @selected($columnaNomina->formateo_salida == 'Entero')>Entero</option>
                                                                        <option value="Division100" @selected($columnaNomina->formateo_salida == 'Division100')>Eliminar Decimal</option>
                                                                        <option value="ConvertirUF" @selected($columnaNomina->formateo_salida == 'ConvertirUF')>Convertir UF</option>
                                                                    </optgroup>
                                                                    <optgroup label="Auxiliares">
                                                                        <option value="Tabla-Auxiliar" @selected($columnaNomina->formateo_salida == "Tabla-Auxiliar")>Tabla-Auxiliar</option>
                                                                        <option value="MatrizRangoValores" @selected($columnaNomina->formateo_salida == "MatrizRangoValores")>Matriz Rango Valores</option>
                                                                        <option value="EvaluaCampoNulo" @selected($columnaNomina->formateo_salida == "EvaluaCampoNulo")>Evalúa Campo Nulo</option>
                                                                    </optgroup>                                                                    
                                                                </select>
                                                                @error('formateo_salida.'.$pos)
                                                                    <span class="text-danger">{{$message}}</span>
                                                                @enderror                                                                 
                                                            </td>
                                                            @endif
                                                            @if( ($tipo == 'entrada') || ($tipo == 'reporte') || ($tipo == 'rendicion') || ($tipo == 'respuesta'))
                                                                <td>
                                                                    <select name="origen[]" class="form-select">
                                                                        <option value="">Elegir</option>
                                                                        <option value="base" @selected($columnaNomina->origen == "base")>Base</option>
                                                                        <option value="fijo" @selected($columnaNomina->origen == "fijo")>Fijo</option>
                                                                        <option value="actualizar" @selected($columnaNomina->origen == "actualizar")>Actualizar</option>
                                                                        <option value="actualizar-indice" @selected($columnaNomina->origen == "actualizar-indice")>Actualizar Índice</option>
                                                                        <option value="autollenado" @selected($columnaNomina->origen == "autollenado")>Autollenado</option>
                                                                        <option value="digitacion" @selected($columnaNomina->origen == "digitacion")>Digitación</option>
                                                                        <option value="visualizacion" @selected($columnaNomina->origen == "visualizacion")>Visualización</option>
                                                                        <option value="base-poliza" @selected($columnaNomina->origen == 'base-poliza')>Base Póliza</option>
                                                                        <option value="base-cliente" @selected($columnaNomina->origen == 'base-cliente')>Base Cliente</option>
                                                                        <option value="base-recaudador" @selected($columnaNomina->origen == 'base-recaudador')>Base Recaudador</option>
                                                                        <option value="tabla-auxiliar" @selected($columnaNomina->origen == 'tabla-auxiliar')>Tabla Auxiliar</option>
                                                                        @if($tipo == 'entrada')
                                                                            <option value="tabla-auxiliar-actualiza" @selected($columnaNomina->origen == 'tabla-auxiliar-actualiza')>Tabla Auxiliar Actualiza</option>
                                                                            <option value="base-historica" @selected($columnaNomina->origen == 'base-historica')>Base Histórica</option>
                                                                        @endif                                                                        
                                                                    </select>
                                                                    @error('origen.'.$pos)
                                                                        <span class="text-danger">{{$message}}</span>
                                                                    @enderror                                                                    
                                                                </td>
                                                            @endif
                                                            @if( ($tipo == 'entrada') || ($tipo == 'rendicion'))
                                                                <td>
                                                                    <select name="editable[]" class="form-select">
                                                                        <option value="0" @selected($columnaNomina->editable)>No</option>
                                                                        <option value="1" @selected($columnaNomina->editable)>Si</option>
                                                                    </select>
                                                                </td>  
                                                            @endif 
                                                            <td>
                                                                <input class="form-control" type="text" size="2" name="valor_fijo[]" value="{{ $columnaNomina->valor_fijo }}" />
                                                                @error('valor_fijo.'.$pos)
                                                                    <span class="text-danger">{{$message}}</span>
                                                                @enderror
                                                            </td>
                                                            @if( ($tipo == 'entrada') || ($tipo == 'rendicion') || ($tipo == 'respuesta'))
                                                                <td>
                                                                    <input class="form-control" type="number" size="2" name="inicio[]" value="{{$columnaNomina->inicio}}">
                                                                </td>
                                                            @endif                                                            
                                                            @if( ($tipo == 'entrada') || ($tipo == 'rendicion') || ($tipo == 'respuesta'))
                                                                <td>
                                                                    <input class="form-control" type="number" size="2" name="ancho[]" value="{{$columnaNomina->ancho}}">
                                                                </td>
                                                            @endif
                                                        @endif
                                                        @if( ($tipo == 'entrada') )
                                                            <td>
                                                                <select name="grilla[]" class="form-select">
                                                                    <option value="si"@if($columnaNomina->grilla == 'si') selected @endif>Si</option>
                                                                    <option value="no"@if($columnaNomina->grilla == 'no') selected @endif>No</option>
                                                                </select>
                                                            </td>
                                                        @endif 
                                                        @if( ($tipo == 'entrada') || ($tipo == 'rendicion') || ($tipo == 'respuesta'))
                                                            <td>
                                                                <select name="nulo[]" class="form-select">
                                                                    <option value="si" @selected($columnaNomina->esnulo == 'si')>Si</option>
                                                                    <option value="no" @selected($columnaNomina->esnulo == 'no')>No</option>
                                                                </select>
                                                            </td>
                                                        @endif                                                        
                                                        @if( ($tipo == 'entrada') || ($tipo == 'rendicion'))
                                                            <td>
                                                                <select name="key[]" class="form-select">
                                                                    <option value="si" @selected($columnaNomina->key == 'si')>Si</option>
                                                                    <option value="no" @selected($columnaNomina->key == 'no')>No</option>
                                                                </select>
                                                            </td>
                                                        @endif
                                                        @if( ($tipo == 'rendicion') || ($tipo == 'respuesta'))
                                                            <td>
                                                                <select class="form-select" name="key_cuadratura[]">
                                                                    <option value="si" @selected($columnaNomina->key_cuadratura == 'si')>Si</option>
                                                                    <option value="no" @selected($columnaNomina->key_cuadratura == 'no')>No</option>
                                                                </select>
                                                            </td>
                                                        @endif
                                                        @if( ($tipo == 'salida') || ($tipo == 'reporte'))
                                                            <td>
                                                                <select class="form-select" name="hoja_excel[]">
                                                                    <option value="{{$columnaNomina->hoja_excel}}">{{$columnaNomina->hoja_excel}}</option>
                                                                </select>
                                                            </td>
                                                        @endif
                                                        <td>
                                                            <a class="btn btn-success-light m-1" href="{{route('configuracion.columna.nomina.edit', [$columnaNomina->id, $tipo, $idB])}}" title="Editar Configuración de Columna"><i class="ri-edit-line"></i></a>
                                                        </td>
                                                    </tr>
                                                    @php
                                                        $ind = $columnaNomina->indice;
                                                        $pos++;
                                                    @endphp
                                                @endforeach
                                            @endif
                                                @php
                                                    $idNew = (isset($columnaNomina->id)) ? $columnaNomina->id : 0;
                                                    //$idNew = !isset($ind) ? 0 : $ind;
                                                    $idNew = $maxIndice;
                                                    $cantidadNuevos = 15;
                                                    $id = $idNew+10000;
                                                @endphp
                                                @for($c = $idNew, $i = ($idNew + 1) ; $c < ($idNew + $cantidadNuevos) ; $c++, $i++)
                                                @php
                                                    $id = $i+10000;
                                                @endphp
                                                    <tr>
                                                        <th>
                                                            <input type="hidden" name="id[]" value="0" />
                                                            <select name="columna_id[]" class="form-select select-basico columna_id" id="{{$id}}">
                                                                <option value="">Elegir</option>
                                                                @foreach ($columnasNews as $columna)
                                                                    <option value="{{$columna->id_columna}}" title="{{ $columna->titulo }}" @selected(old('columna_id.'.$pos) == $columna->id_columna)>
                                                                        {{$columna->titulo}} => {{$columna->titulo_nomina}} &nbsp;&nbsp;&nbsp; ( Nulo: {{ $columna->nulo }}, Tipo: {{ $columna->tipo_dato }} )
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </th>
                                                        <td>
                                                            <input class="form-control" size="2" name="indice[]" value="{{old('indice.'.$pos, $i)}}">
                                                            @error('indice.'.$pos)
                                                                <span class="text-danger">{{$message}}</span>
                                                            @enderror                                                            
                                                        </td>
                                                        <td>
                                                            <input class="form-control" size="10" name="titulo[]" id="titulo_{{ $i }}" value="{{old('titulo.'.$pos)}}">
                                                            @error('titulo.'.$pos)
                                                                <span class="text-danger">{{$message}}</span>
                                                            @enderror
                                                        </td>
                                                        @if( ($tipo == 'entrada') or ($tipo == 'salida') or ($tipo == 'respuesta') || ($tipo == 'reporte') || ($tipo == 'rendicion'))
                                                            @if( ($tipo == 'entrada') || ($tipo == 'rendicion') || ($tipo == 'respuesta'))
                                                                <td>
                                                                    <select class="form-control" name="formateo_entrada[]" id="choices-multiple-groups">
                                                                        <option value="">Elegir...</option>
                                                                        <optgroup label="Fecha">
                                                                            <option value="Excel">Excel</option>
                                                                            <option value="FechaHora">Fecha y Hora</option>
                                                                            <option value="FechaHora2">DD-MM-AAA y Hora</option>
                                                                            <option value="DDMMAAAA">DDMMAAAA</option>
                                                                            <option value="AAAAMMDD">AAAAMMDD</option>
                                                                            <option value="AAAA-MM-DD">AAAA-MM-DD</option>
                                                                            <option value="AAAA/MM/DD">AAAA/MM/DD</option>
                                                                            <option value="DD-MM-AAAA">DD-MM-AAAA</option>
                                                                            <option value="DD/MM/AAAA">DD/MM/AAAA</option>
                                                                            <option value="DiasEntreFechas">Días Entre Fechas</option>
                                                                            <option value="CalcularFecha">Calcular Fecha</option>
                                                                        </optgroup>
                                                                        <optgroup label="Rut">
                                                                            <option value="9999999">9999999</option>
                                                                            <option value="9999999-0">9999999-0</option>
                                                                            <option value="99999990">99999990</option>
                                                                        </optgroup>
                                                                        <optgroup label="Texto">
                                                                            <option value="Separar-Nombre">Separar Nombre</option>
                                                                            <option value="Separar-Nombre-Inverso">Separar Nombre Inverso</option>
                                                                            <option value="General">General</option>
                                                                            <option value="MatrizReemplazo">Matriz de Reemplazo</option>
                                                                        </optgroup>
                                                                        <optgroup label="Números">
                                                                            <option value="AutoIncremento">Auto Incremento</option>
                                                                            <option value="Decinal-4">Decimal 4</option>
                                                                            <option value="Entero">Entero</option>
                                                                            <option value="Division100">Eliminar Decimal</option>
                                                                            <option value="ConvertirUF">Convertir UF</option>
                                                                            <option value="ConvertirUFFecha">Convertir UF Fecha</option>
                                                                            <option value="ConvertirCLP">Convertir CLP</option>
                                                                        </optgroup>                                                                        
                                                                        <optgroup label="Fórmulas">
                                                                            <option value="CondicionalIf">Condicional SI</option>
                                                                        </optgroup>                                                                    
                                                                    </select>
                                                                    @error('formateo_entrada.'.$pos)
                                                                        <span class="text-danger">{{$message}}</span>
                                                                    @enderror                                                                    
                                                                </td>
                                                            @endif
                                                            @if( ($tipo == 'salida') || ($tipo == 'reporte'))
                                                            <td>
                                                                <select class="form-control" name="formateo_salida[]" id="choices-multiple-groups">
                                                                    <option value="">Elegir...</option>
                                                                    <optgroup label="Fecha">
                                                                        <option value="DDMMAAAA">DDMMAAAA</option>
                                                                        <option value="AAAAMMDD">AAAAMMDD</option>
                                                                        <option value="AAAA-MM-DD">AAAA-MM-DD</option>
                                                                        <option value="AAAA/MM/DD">AAAA/MM/DD</option>
                                                                        <option value="DD-MM-AAAA">DD-MM-AAAA</option>
                                                                        <option value="DD/MM/AAAA">DD/MM/AAAA</option>
                                                                    </optgroup>
                                                                    <optgroup label="Rut">
                                                                            <option value="9999999">9999999</option>
                                                                            <option value="9999999-0">9999999-0</option>
                                                                            <option value="99999990">99999990</option>
                                                                    </optgroup>
                                                                    <optgroup label="Texto">
                                                                        <option value="Mayúscula">Mayúscula</option>
                                                                        <option value="Minúscula">Minúscula</option>
                                                                        <option value="Primera-Mayúscula">Primera Mayúscula</option>
                                                                        <option value="Primeras-Mayúsculas">Primeras Mayúsculas</option>
                                                                        <option value="Concatenar">Concatenar</option>
                                                                    </optgroup>
                                                                    <optgroup label="Rellenos">
                                                                        <option value="0-Izquierda">0 Izquierda</option>
                                                                        <option value="0-Derecha">0 Derecha</option>
                                                                    </optgroup>
                                                                    <optgroup label="Números">
                                                                        <option value="AutoIncremento">Auto Incremento</option>
                                                                        <option value="9999999999">9999999999</option>
                                                                        <option value="99.999.999">99.999.999</option>
                                                                        <option value="99,999,999">99,999,999</option>
                                                                        <option value="Decinal">Decimal</option>
                                                                        <option value="Decinal-4">Decimal 4</option>
                                                                        <option value="Entero">Entero</option>
                                                                        <option value="ConvertirUF">Convertir UF</option>                                                                  
                                                                    </optgroup>
                                                                    <optgroup label="Auxiliares">
                                                                        <option value="Tabla-Auxiliar">Tabla-Auxiliar</option>
                                                                        <option value="MatrizRangoValores">Matriz Rango Valores</option>
                                                                        <option value="EvaluaCampoNulo">Evalúa Campo Nulo</option>
                                                                    </optgroup>                                                                    
                                                                </select>
                                                                @error('formateo_salida.'.$pos)
                                                                    <span class="text-danger">{{$message}}</span>
                                                                @enderror                                                                
                                                            </td>
                                                            @endif
                                                            @if( ($tipo == 'entrada') || ($tipo == 'reporte') || ($tipo == 'rendicion') || ($tipo == 'respuesta'))
                                                                <td>
                                                                    <select class="form-select" name="origen[]">
                                                                        <option value="base" selected>Base</option>
                                                                        <option value="fijo">Fijo</option>
                                                                        <option value="actualizar">Actualizar</option>
                                                                        <option value="autollenado">Autollenado</option>
                                                                        <option value="digitacion">Digitación</option>
                                                                        <option value="visualizacion">Visualización</option>
                                                                        <option value="tabla-auxiliar">Tabla Auxiliar</option>
                                                                        @if($tipo == 'entrada')
                                                                            <option value="tabla-auxiliar-actualiza">Tabla Auxiliar Actualiza</option>
                                                                        @endif                                                                        
                                                                    </select>
                                                                    @error('origen.'.$pos)
                                                                        <span class="text-danger">{{$message}}</span>
                                                                    @enderror                                                                    
                                                                </td> 
                                                            @endif
                                                            @if( ($tipo == 'entrada') || ($tipo == 'rendicion'))
                                                                <td> 
                                                                    <select name="editable[]" class="form-select">
                                                                        <option value="0">No</option>
                                                                        <option value="1" selected>Si</option>
                                                                    </select>
                                                                </td>
                                                            @endif
                                                            <td>
                                                                <input class="form-control" size="2" name="valor_fijo[]">
                                                                @error('valor_fijo.'.$pos)
                                                                    <span class="text-danger">{{$message}}</span>
                                                                @enderror                                                                
                                                            </td>
                                                            @if( ($tipo == 'entrada') || ($tipo == 'rendicion') || ($tipo == 'respuesta'))
                                                                <td>
                                                                    <input class="form-control" type="number" size="2" name="inicio[]">
                                                                </td>
                                                            @endif
                                                            @if( ($tipo == 'entrada') || ($tipo == 'rendicion') || ($tipo == 'respuesta'))
                                                                <td>
                                                                    <input class="form-control" type="number" size="2" name="ancho[]" value="" />
                                                                </td>
                                                            @endif
                                                        @endif
                                                        @if( ($tipo == 'entrada') )
                                                            <td>
                                                                <select class="form-select" name="grilla[]">
                                                                    <option value="si">Si</option>
                                                                    <option value="no" selected>No</option>
                                                                </select>
                                                            </td> 
                                                        @endif
                                                        @if( ($tipo == 'entrada') || ($tipo == 'rendicion') || ($tipo == 'respuesta'))
                                                            <td>
                                                                <select name="nulo[]" class="form-select">
                                                                    <option value="si">Si</option>
                                                                    <option value="no">No</option>
                                                                </select>
                                                            </td>
                                                        @endif                                                        
                                                        @if( ($tipo == 'entrada') || ($tipo == 'rendicion'))
                                                            <td>
                                                                <select class="form-select" name="key[]">
                                                                    <option value="si" selected>Si</option>
                                                                    <option value="no">No</option>
                                                                </select>
                                                            </td>
                                                        @endif
                                                        @if( ($tipo == 'rendicion') || ($tipo == 'respuesta'))
                                                            <td>
                                                                <select class="form-select" name="key_cuadratura[]">
                                                                    <option value="si">Si</option>
                                                                    <option value="no" selected>No</option>
                                                                </select>
                                                            </td>
                                                        @endif
                                                        @if( ($tipo == 'salida') || ($tipo == 'reporte') )
                                                            <td>
                                                                <select class="form-select" name="hoja_excel[]">
                                                                    <option value="{{$hojaF}}">{{$hojaF}}</option>
                                                                </select>
                                                            </td>
                                                        @endif
                                                        <td>
                                                            &nbsp;
                                                        </td>
                                                    </tr>
                                                    @php
                                                        $pos++;
                                                    @endphp
                                                @endfor
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="float-end">
                            <button class="btn btn-primary-light my-3 mx-3" type="submit">Crear Preferencias</button>
                            <a class="btn btn-danger-light my-3 mx-3" href="{{ route('cobros.configuracion', $idB) }}">Configuraciones</a>
                            <a class="btn btn-success-light my-3 mx-3" href="{{ route('empresas') }}">Listado Empresas</a>
                            <a class="btn btn-secondary-light my-3 mx-3" href="{{ route('cobros', $empresa_id) }}">Listado Cobros</a>
                            <a class="btn btn-warning-light my-3 mx-3" href="{{ route('configuracion.columna.nomina.create', [$tipo, $idB]) }}">Crear Columna Individual</a>
                        </div>
                    </div>
                </form>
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