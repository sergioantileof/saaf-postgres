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
                            <div class="tab-pane show active" id="personal-info" role="tabpanel">
                                <div class="p-sm-3 p-0">
                                    <div class="row my-1">
                                        <div class="row border my-3 py-2">
                                            <div class="col-sm-12 col-md-12 col-lg-12 my-4">
                                                <h6>
                                                    <span class="badge bg-outline-success fs-6 p-2">
                                                        Definiciones generales
                                                    </span>
                                                </h6>
                                            </div>
                                            <div class="col-sm-12 col-md-6 col-lg-3 my-2">
                                                <label for="columna_id" class="form-label">Columna</label>
                                                <select name="columna_id" class="select-basico columna_id" id="{{$columna->id}}">
                                                    <option value="">Elegir</option>
                                                    @foreach ($columnas as $columnaBase)
                                                        <option value="{{$columnaBase->id}}" @selected(old('columna_id') == $columnaBase->id || $columnaBase->id == $columna->columna_id)>{{$columnaBase->titulo}} &nbsp;&nbsp;&nbsp; ( Nulo: {{$columnaBase->nulo}}, Tipo: {{$columnaBase->tipo_dato}} )</option>
                                                    @endforeach
                                                    @if(in_array(1, $columnaIds))
                                                        <option value="1">Valor Fijo &nbsp;&nbsp;&nbsp; ( Nulo: si, Tipo: texto )</option>
                                                    @endif
                                                </select>
                                                @error('columna_id')
                                                    <span class="text-danger">{{$message}}</span>
                                                @enderror
                                            </div>
                                            <div class="col-sm-12 col-md-6 col-lg-3 my-2">
                                                <label for="titulo" class="form-label">Título</label>
                                                <input type="text" class="form-control" id="titulo" name="titulo" value="{{old('titulo', $columna->titulo)}}" >
                                                @error('titulo')
                                                    <span class="text-danger">{{$message}}</span>
                                                @enderror                                                
                                            </div>
                                            <div class="col-sm-12 col-md-6 col-lg-3 my-2">
                                                <label for="origen" class="form-label">Origen</label>
                                                <select name="origen" class="form-select select-basico">
                                                    <option value="">Elegir</option>
                                                    <option value="base" @selected(old('origen') == 'base' || $columna->origen == "base")>Base</option>
                                                    <option value="fijo" @selected(old('origen') == 'fijo' || $columna->origen == "fijo")>Fijo</option>
                                                    <option value="actualizar" @selected(old('origen') == 'actualizar' || $columna->origen == "actualizar")>Actualizar</option>
                                                    <option value="actualizar-indice" @selected(old('origen') == 'actualizar-indice' || $columna->origen == "actualizar-indice")>Actualizar Índice</option>
                                                    <option value="autollenado" @selected(old('origen') == 'autollenado' || $columna->origen == "autollenado")>Autollenado</option>
                                                    <option value="digitacion" @selected(old('origen') == 'digitacion' || $columna->origen == "digitacion")>Digitación</option>
                                                    <option value="visualizacion" @selected(old('origen') == 'visualizacion' || $columna->origen == "visualizacion")>Visualización</option>
                                                    <option value="base-poliza" @selected(old('origen') == 'base-poliza' || $columna->origen == 'base-poliza')>Base Póliza</option>
                                                    <option value="base-cliente" @selected(old('origen') == 'base-cliente' || $columna->origen == 'base-cliente')>Base Cliente</option>
                                                    <option value="base-recaudador" @selected(old('origen') == 'base-recaudador' || $columna->origen == 'base-recaudador')>Base Recaudador</option>
                                                    <option value="tabla-auxiliar" @selected(old('origen') == 'tabla-auxiliar' || $columna->origen == 'tabla-auxiliar')>Tabla Auxiliar</option>
                                                    @if($tipo == 'entrada')
                                                        <option value="tabla-auxiliar-actualiza" @selected(old('origen') == 'tabla-auxiliar-actualiza' || $columna->origen == 'tabla-auxiliar-actualiza')>Tabla Auxiliar Actualiza</option>
                                                        <option value="base-historica" @selected(old('origen') == 'base-historica' || $columna->origen == 'base-historica')>Base Histórica</option>
                                                    @endif
                                                </select>
                                                @error('origen')
                                                    <span class="text-danger">{{$message}}</span>
                                                @enderror                                             
                                            </div>
                                            <div class="col-sm-12 col-md-6 col-lg-3 my-2">
                                                <label for="valor_fijo" class="form-label">Valor Fijo</label>
                                                <input class="form-control" size="6" name="valor_fijo" value="{{old('valor_fijo', $columna->valor_fijo)}}" />
                                                @error('valor_fijo')
                                                    <span class="text-danger">{{$message}}</span>
                                                @enderror
                                            </div>
                                            <div class="col-sm-12 col-md-6 col-lg-3 my-2">
                                                <label for="base_campo" class="form-label">Campo a Actualizar (llenar si origen = base-poliza)</label>
                                                <select name="base_campo"  class="form-select select-basico">
                                                    <option value="">Elegir...</option>
                                                    <optgroup label="Base Póliza">
                                                        <option value='codigo' @selected(old('base_campo') == 'codigo' || $columna->base_campo == 'codigo')>Código => [Texto(25) - No Nulo]</option>
                                                        <option value='grupo_principal' @selected(old('base_campo') == 'grupo_principal' || $columna->base_campo == 'grupo_principal')>Grupo Principal => [Texto(50) - Nulo]</option>                                                        
                                                        <option value='contratante_dv' @selected(old('base_campo') == 'contratante_dv' || $columna->base_campo == 'contratante_dv')>Contratante Dv => [Texto(1) - No Nulo]</option>
                                                        <option value='contratante_holding' @selected(old('base_campo') == 'contratante_holding' || $columna->base_campo == 'contratante_holding')>Contratante Holding => [Texto(150) - Nulo]</option>
                                                        <option value='contratante_nombre' @selected(old('base_campo') == 'contratante_nombre' || $columna->base_campo == 'contratante_nombre')>Contratante Nombre => [Texto(150) - No Nulo]</option>
                                                        <option value='contratante_rut' @selected(old('base_campo') == 'contratante_rut' || $columna->base_campo == 'contratante_rut')>Contratante Rut => [Número(11) - No Nulo]</option>
                                                        <option value='dia_frontera' @selected(old('base_campo') == 'dia_frontera' || $columna->base_campo == 'dia_frontera')>Dia Frontera => [Número(11) - Nulo]</option>
                                                        <option value='estado' @selected(old('base_campo') == 'estado' || $columna->base_campo == 'estado')>Estado => [Texto(50) - Nulo]</option>
                                                        <option value='forma_pago' @selected(old('base_campo') == 'forma_pago' || $columna->base_campo == 'forma_pago')>Forma Pago => [Texto(50) - Nulo]</option>
                                                        <option value='intermediario_dv' @selected(old('base_campo') == 'intermediario_dv' || $columna->base_campo == 'intermediario_dv')>Intermediario Ddv => [Texto(1) - Nulo]</option>
                                                        <option value='intermediario_nombre' @selected(old('base_campo') == 'intermediario_nombre' || $columna->base_campo == 'intermediario_nombre')>Intermediario Nombre => [Texto(150) - Nulo]</option>
                                                        <option value='intermediario_rut' @selected(old('base_campo') == 'intermediario_rut' || $columna->base_campo == 'intermediario_rut')>Intermediario Rut => [Número(11) - Nulo]</option>
                                                        <option value='medio_pago' @selected(old('base_campo') == 'medio_pago' || $columna->base_campo == 'medio_pago')>Medio Pago => [Texto(50) - Nulo]</option>
                                                        <option value='orden_compra' @selected(old('base_campo') == 'orden_compra' || $columna->base_campo == 'orden_compra')>Orden Compra => [Texto(25) - Nulo]</option>
                                                        <option value='periodicidad' @selected(old('base_campo') == 'periodicidad' || $columna->base_campo == 'periodicidad')>Periodicidad => [Texto(25) - Nulo]</option>
                                                        <option value='poliza_origen' @selected(old('base_campo') == 'poliza_origen' || $columna->base_campo == 'poliza_origen')>Poliza Origen => [Texto(25) - No Nulo]</option>
                                                        <option value='segmento_1' @selected(old('base_campo') == 'segmento_1' || $columna->base_campo == 'segmento_1')>Segmento 1 => [Texto(25) - Nulo]</option>
                                                        <option value='segmento_2' @selected(old('base_campo') == 'segmento_2' || $columna->base_campo == 'segmento_2')>Segmento 2 => [Texto(25) - Nulo]</option>
                                                        <option value='tipo' @selected(old('base_campo') == 'tipo' || $columna->base_campo == 'tipo')>Tipo => [Texto(1) - Nulo]</option>
                                                        <option value='tipo_cobro' @selected(old('base_campo') == 'tipo_cobro' || $columna->base_campo == 'tipo_cobro')>Tipo Cobro => [Texto(25) - No Nulo]</option>
                                                        <option value='tipo_facturacion' @selected(old('base_campo') == 'tipo_facturacion' || $columna->base_campo == 'tipo_facturacion')>Tipo Facturacion => [Texto(25) - No Nulo]</option>
                                                        <option value='vigente' @selected(old('base_campo') == 'vigente' || $columna->base_campo == 'vigente')>Vigente => [Texto(10) - Nulo]</option>
                                                </optgroup>
                                                    <optgroup label="Base Recaudador">
                                                        <option value='rut' @selected(old('base_campo') == 'rut' || $columna->base_campo == 'rut')>Rut => [Número(11) - No Nulo]</option>
                                                        <option value='dv' @selected(old('base_campo') == 'dv' || $columna->base_campo == 'dv')>Dv => [Texto(1) - No Nulo]</option>
                                                        <option value='razon_social' @selected(old('base_campo') == 'razon_social' || $columna->base_campo == 'razon_social')>Razón Social => [Texto(150) - No Nulo]</option>
                                                        <option value='tamaño' @selected(old('base_campo') == 'tamaño' || $columna->base_campo == 'tamaño')>Tamaño => [Matriz(pequeña, mediana,grande) - Nulo]</option>
                                                        <option value='region' @selected(old('base_campo') == 'region' || $columna->base_campo == 'region')>Región => [Texto(80) - Nulo]</option>
                                                        <option value='ciudad' @selected(old('base_campo') == 'ciudad' || $columna->base_campo == 'ciudad')>Ciudad => [Texto(80) - Nulo]</option>
                                                        <option value='comuna' @selected(old('base_campo') == 'comuna' || $columna->base_campo == 'comuna')>Comuna => [Texto(80) - Nulo]</option>
                                                        <option value='calle' @selected(old('base_campo') == 'calle' || $columna->base_campo == 'calle')>Calle => [Texto(150) - Nulo]</option>
                                                        <option value='numero' @selected(old('base_campo') == 'numero' || $columna->base_campo == 'numero')>Número => [Texto(20) - Nulo]</option>
                                                    </optgroup>
                                                    <optgroup label="Base Cliente">
                                                        <option value='nombres' @selected(old('base_campo') == 'nombres' || $columna->base_campo == 'nombres')>Nombres => [Texto(255) - No Nulo]</option>
                                                        <option value='apellidos' @selected(old('base_campo') == 'apellidos' || $columna->base_campo == 'apellidos')>Apellidos => [Texto(255) - Nulo]</option>
                                                        <option value='rut' @selected(old('base_campo') == 'rut' || $columna->base_campo == 'rut')>Rut => [Número(11) - Nulo]</option>
                                                        <option value='dv' @selected(old('base_campo') == 'dv' || $columna->base_campo == 'dv')>Dv => [Texto(1) - Nulo]</option>
                                                        <option value='codigo' @selected(old('base_campo') == 'codigo' || $columna->base_campo == 'codigo')>Código => [Texto(50) - Nulo]</option>
                                                        <option value='tipo_persona' @selected(old('base_campo') == 'tipo_persona' || $columna->base_campo == 'tipo_persona')>Tipo Persona => [Matriz(natural,juridica) - No Nulo]</option>
                                                    </optgroup>
                                                    @if($tipo == 'entrada')
                                                        <optgroup label="Tabla Auxiliar">
                                                            <option value='valor_1' @selected(old('base_campo') == 'valor_1' || $columna->base_campo == 'valor_1')>Valor 1 => [Texto(60) - Nulo]</option>
                                                            <option value='valor_2' @selected(old('base_campo') == 'valor_2' || $columna->base_campo == 'valor_2')>Valor 2 => [Texto(60) - Nulo]</option>
                                                            <option value='valor_3' @selected(old('base_campo') == 'valor_3' || $columna->base_campo == 'valor_3')>Valor 3 => [Texto(60) - Nulo]</option>
                                                            <option value='valor_4' @selected(old('base_campo') == 'valor_4' || $columna->base_campo == 'valor_4')>Valor 4 => [Texto(60) - Nulo]</option>
                                                        </optgroup>
                                                    @endif
                                                </select>
                                                @error('base_campo')
                                                    <span class="text-danger">{{$message}}</span>
                                                @enderror
                                            </div>
                                            <div class="col-sm-12 col-md-6 col-lg-3 my-2">
                                                <label for="filtro_exportar" class="form-label">Filtro Exportar Reporte</label>
                                                <select name="filtro_exportar" class="form-select select-basico">
                                                    <option value="0" @selected(old('filtro_exportar') == '0' || $columna->filtro_exportar == '0')>No</option>
                                                    <option value="1" @selected(old('filtro_exportar') == '1' || $columna->filtro_exportar == '1')>Si</option>
                                                </select>
                                                @error('filtro_exportar')
                                                    <span class="text-danger">{{$message}}</span>
                                                @enderror                                            
                                            </div>                                                                                      
                                            <div class="col-sm-12 col-md-6 col-lg-3 my-2">
                                                <label for="estado_id" class="form-label">Estado</label>
                                                <select name="estado_id" class="form-select select-basico">
                                                    <option value="1" @selected(old('estado_id') == '1' || $columna->estado_id == '1')>Activo</option>
                                                    <option value="2" @selected(old('estado_id') == '2' || $columna->estado_id == '2')>Inactivo</option>
                                                </select>
                                                @error('estado_id')
                                                    <span class="text-danger">{{$message}}</span>
                                                @enderror                                            
                                            </div>
                                            <div class="col-sm-12 col-md-6 col-lg-3 my-2">
                                                <label for="estado_id" class="form-label">Largo del Texto (exportación)</label>
                                                <input type="number" class="form-control" size="6" name="ancho_dato" value="{{old('ancho_dato', $columna->ancho_dato)}}" />
                                                @error('ancho_dato')
                                                    <span class="text-danger">{{$message}}</span>
                                                @enderror                                           
                                            </div>                                                                                        
                                        </div>

                                        <div class="row border my-3 py-2">
                                            <div class="col-sm-12 col-md-12 col-lg-12 my-4">
                                                <h6>
                                                    <span class="badge bg-outline-success fs-6 p-2">
                                                        Definiciones de importación
                                                    </span>
                                                </h6>
                                            </div>                                        
                                            <div class="col-sm-12 col-md-6 col-lg-3 my-2">
                                                <label for="ancho" class="form-label">Ancho</label>
                                                <input class="form-control" type="number" size="4" name="ancho" value="{{old('ancho', $columna->ancho)}}" />
                                                @error('ancho')
                                                    <span class="text-danger">{{$message}}</span>
                                                @enderror                                              
                                            </div>
                                            <div class="col-sm-12 col-md-6 col-lg-3 my-2">
                                                <label for="indice" class="form-label">Indice</label>
                                                <input class="form-control" size="2" name="indice" value="{{old('indice', $columna->indice)}}" />
                                                @error('indice')
                                                    <span class="text-danger">{{$message}}</span>
                                                @enderror                                            
                                            </div>
                                            @if($tipo == 'reporte')                            
                                                <div class="col-sm-12 col-md-6 col-lg-3 my-2">
                                                    <label for="relleno" class="form-label">Relleno</label>
                                                    <input class="form-control" type="text" size="4" name="relleno" value="{{old('relleno', $columna->relleno)}}">
                                                    @error('relleno')
                                                        <span class="text-danger">{{$message}}</span>
                                                    @enderror
                                                </div>
                                                <div class="col-sm-12 col-md-6 col-lg-3 my-2">
                                                    <label for="direccion" class="form-label">Orientación</label>
                                                    <select class="form-control" name="direccion">
                                                        <option value="">Elegir...</option>
                                                        <option value="izq" @selected(old('direccion') == 'izq' || $columna->direccion == 'izq')>Izquierda</option>
                                                        <option value="der" @selected(old('direccion') == 'der' || $columna->direccion == 'der')>Derecha</option>
                                                    </select>
                                                    @error('direccion')
                                                        <span class="text-danger">{{$message}}</span>
                                                    @enderror
                                                </div>
                                            @endif
                                            @if($tipo == 'entrada')                            
                                                <div class="col-sm-12 col-md-6 col-lg-3 my-2">
                                                    <label for="formato" class="form-label">Agrega caracteres que deseas eliminar en la entrada</label>
                                                    <input class="form-control" type="text" size="4" name="formato" value="{{old('ancho', $columna->formato)}}">
                                                    @error('formato')
                                                        <span class="text-danger">{{$message}}</span>
                                                    @enderror
                                                </div>
                                            @else
                                                <input type="hidden" name="formato" value="">                                            
                                            @endif
                                            <div class="col-sm-12 col-md-6 col-lg-3 my-2">
                                                <label for="proceso" class="form-label">Filtro Procesos Digitación (separar con comas ",")</label>
                                                <input class="form-control" type="text" size="4" name="proceso" value="{{old('proceso', $columna->proceso)}}" />
                                                @error('ancho')
                                                    <span class="text-danger">{{$message}}</span>
                                                @enderror                                            
                                            </div>
                                        </div>

                                        <div class="row border my-3 py-2">
                                            <div class="col-sm-12 col-md-12 col-lg-12 my-4">
                                                <h6>
                                                    <span class="badge bg-outline-success fs-6 p-2">
                                                        Definiciones de visualización y edición
                                                    </span>
                                                </h6>
                                            </div>
                                            <div class="col-sm-12 col-md-6 col-lg-3 my-2">
                                                <label for="grilla" class="form-label">Grilla</label>
                                                <select name="grilla" class="form-select select-basico">
                                                    <option value="si" @selected($columna->grilla == 'si')>Si</option>
                                                    <option value="no" @selected($columna->grilla == 'no')>No</option>
                                                </select>
                                                @error('estado_id')
                                                    <span class="text-danger">{{$message}}</span>
                                                @enderror                                            
                                            </div>
                                            <div class="col-sm-12 col-md-6 col-lg-3 my-2">
                                                <label for="key" class="form-label">Key</label>
                                                <select name="key" class="form-select select-basico">
                                                    <option value="si" @selected(old('key') == 'si' || $columna->key == 'si')>Si</option>
                                                    <option value="no" @selected(old('key') == 'no' || $columna->key == 'no')>No</option>
                                                </select>
                                                @error('key')
                                                    <span class="text-danger">{{$message}}</span>
                                                @enderror
                                            </div>
                                            <div class="col-sm-12 col-md-6 col-lg-3 my-2">
                                                <label for="nulo" class="form-label">Nulo</label>
                                                <select name="nulo" class="form-select select-basico">
                                                    <option value="no" @selected(old('nulo') == 'no' || $columna->nulo == 'no')>No</option>
                                                    <option value="si" @selected(old('nulo') == 'si' || $columna->nulo == 'si')>Si</option>
                                                </select>
                                                @error('nulo')
                                                    <span class="text-danger">{{$message}}</span>
                                                @enderror
                                            </div>
                                            <div class="col-sm-12 col-md-6 col-lg-3 my-2">
                                                <label for="editable" class="form-label">Editable</label>
                                                <select name="editable"  class="form-select select-basico">
                                                    <option value="0" @selected(old('editable') == '0' || $columna->editable == '0')>No</option>
                                                    <option value="1" @selected(old('editable') == '1' || $columna->editable == '1')>Si</option>
                                                </select>
                                                @error('editable')
                                                    <span class="text-danger">{{$message}}</span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="row border my-3 py-2">  
                                            <div class="col-sm-12 col-md-12 col-lg-12 my-4">
                                                <h6>
                                                    <span class="badge bg-outline-success fs-6 p-2">
                                                        Tratamiento de los datos
                                                    </span>
                                                </h6>
                                            </div>                                      
                                            <div class="col-sm-12 col-md-6 col-lg-3 my-2">
                                                <label for="tipo_input" class="form-label">Tipo Input</label>
                                                <select name="tipo_input"  class="form-select select-basico">
                                                    <option value="text" @selected(old('tipo_input') == 'text' || $columna->tipo_input == 'text')>Texto</option>
                                                    <option value="textarea" @selected(old('tipo_input') == 'textarea' || $columna->tipo_input == 'textarea')>Área Texto</option>
                                                    <option value="number" @selected(old('tipo_input') == 'number' || $columna->tipo_input == 'number')>Número</option>
                                                    <option value="date" @selected(old('tipo_input') == 'date' || $columna->tipo_input == 'date')>Fecha</option>
                                                    <option value="time" @selected(old('tipo_input') == 'time' || $columna->tipo_input == 'time')>Hora</option>
                                                    <option value="email" @selected(old('tipo_input') == 'email' || $columna->tipo_input == 'email')>Email</option>
                                                    <option value="select" @selected(old('tipo_input') == 'select' || $columna->tipo_input == 'select')>Select</option>
                                                    <option value="select_multiple" @selected(old('tipo_input') == 'select_multiple' || $columna->tipo_input == 'select_multiple')>Select Múltiple</option>
                                                    <option value="radio" @selected(old('tipo_input') == 'radio' || $columna->tipo_input == 'radio')>Radio</option>
                                                </select>
                                                @error('tipo_input')
                                                    <span class="text-danger">{{$message}}</span>
                                                @enderror
                                            </div>
                                            <div class="col-sm-12 col-md-6 col-lg-3 my-2">
                                                <label for="formateo_entrada" class="form-label">Formateo Entrada</label>
                                                <select name="formateo_entrada"  class="form-select select-basico">
                                                    <option value="">Elegir...</option>
                                                    <optgroup label="Fecha">
                                                        <option value="Excel" @selected(old('formateo_entrada') == 'Excel' || $columna->formateo_entrada == 'Excel')>Excel</option>
                                                        <option value="FechaHora" @selected(old('formateo_entrada') == 'FechaHora' || $columna->formateo_entrada == "FechaHora")>Fecha y Hora</option>
                                                        <option value="FechaHora2" @selected(old('formateo_entrada') == 'FechaHora2' || $columna->formateo_entrada == "FechaHora2")>DD-MM-AAA y Hora</option>
                                                        <option value="DDMMAAAA" @selected(old('formateo_entrada') == 'DDMMAAAA' || $columna->formateo_entrada == 'DDMMAAAA')>DDMMAAAA</option>
                                                        <option value="AAAAMMDD" @selected(old('formateo_entrada') == 'AAAAMMDD' || $columna->formateo_entrada == 'AAAAMMDD')>AAAAMMDD</option>
                                                        <option value="AAAA-MM-DD" @selected(old('formateo_entrada') == 'AAAA-MM-DD' || $columna->formateo_entrada == 'AAAA-MM-DD')>AAAA-MM-DD</option>
                                                        <option value="AAAA/MM/DD" @selected(old('formateo_entrada') == 'AAAA/MM/DD' || $columna->formateo_entrada == 'AAAA/MM/DD')>AAAA/MM/DD</option>
                                                        <option value="DD-MM-AAAA" @selected(old('formateo_entrada') == 'DD-MM-AAAA' || $columna->formateo_entrada == 'DD-MM-AAAA')>DD-MM-AAAA</option>
                                                        <option value="DD/MM/AAAA" @selected(old('formateo_entrada') == 'DD/MM/AAAA' || $columna->formateo_entrada == 'DD/MM/AAAA')>DD/MM/AAAA</option>
                                                        <option value="DiasEntreFechas" @selected(old('formateo_entrada') == 'DiasEntreFechas' || $columna->formateo_entrada == 'DiasEntreFechas')>Días Entre Fechas</option>
                                                        <option value="CalcularFecha" @selected(old('formateo_entrada') == 'CalcularFecha' || $columna->formateo_entrada == 'CalcularFecha')>Calcular Fecha</option>
                                                    </optgroup>
                                                    <optgroup label="Rut">
                                                        <option value="9999999" @selected(old('formateo_entrada') == '9999999' || $columna->formateo_entrada == '9999999')>9999999</option>
                                                        <option value="9999999-0" @selected(old('formateo_entrada') == '9999999-0' || $columna->formateo_entrada == '9999999-0')>9999999-0</option>
                                                        <option value="99999990" @selected(old('formateo_entrada') == '99999990' || $columna->formateo_entrada == '99999990')>99999990</option>
                                                    </optgroup>
                                                    <optgroup label="Texto">
                                                        <option value="Separar-Nombre" @selected(old('formateo_entrada') == 'Separar-Nombre' || $columna->formateo_entrada == 'Separar-Nombre')>Separar Nombre</option>
                                                        <option value="Separar-Nombre-Inverso" @selected(old('formateo_entrada') == 'Separar-Nombre-Inverso')>Separar Nombre Inverso</option>
                                                        <option value="General" @selected(old('formateo_entrada') == 'General' || $columna->formateo_entrada == 'General')>General</option>
                                                        <option value="MatrizReemplazo" @selected(old('formateo_entrada') == 'MatrizReemplazo' || $columna->formateo_entrada == 'MatrizReemplazo')>Matriz de Reemplazo</option>
                                                        <option value="Concatenar" @selected(old('formateo_entrada') == 'Concatenar' || $columna->formateo_entrada == 'Concatenar')>Concatenar</option>
                                                        <option value="SepararDatos" @selected(old('formateo_entrada') == 'SepararDatos' || $columna->formateo_entrada == 'SepararDatos')>Separar Datos</option>
                                                    </optgroup>
                                                    <optgroup label="Números">
                                                        <option value="AutoIncremento" @selected(old('formateo_entrada') == 'AutoIncremento' || $columna->formateo_entrada == 'AutoIncremento')>Auto Incremento</option>
                                                        <option value="Decinal-4" @selected(old('formateo_entrada') == 'Decinal-4' || $columna->formateo_entrada == 'Decinal-4')>Decimal 4</option>
                                                        <option value="Entero" @selected(old('formateo_entrada') == 'Entero' || $columna->formateo_entrada == 'Entero')>Entero</option>
                                                        <option value="Division100" @selected(old('formateo_entrada') == 'Division100' || $columna->formateo_entrada == 'Division100')>Eliminar Decimal</option>
                                                        <option value="ConvertirUF" @selected(old('formateo_entrada') == 'ConvertirUF' || $columna->formateo_entrada == 'ConvertirUF')>Convertir UF</option>
                                                        <option value="ConvertirUFFecha" @selected(old('formateo_entrada') == 'ConvertirUFFecha' || $columna->formateo_entrada == 'ConvertirUFFecha')>Convertir UF Fecha</option>                                                        
                                                        <option value="ConvertirCLP" @selected(old('formateo_entrada') == 'ConvertirCLP' || $columna->formateo_entrada == 'ConvertirCLP')>Convertir CLP</option>
                                                    </optgroup>
                                                    <optgroup label="Fórmulas">
                                                        <option value="FuncionSI" @selected(old('formateo_entrada') == 'FuncionSI' || $columna->formateo_entrada == 'FuncionSI')>Funcion SI</option>
                                                        <option value="CondicionalIf" @selected(old('formateo_entrada') == 'CondicionalIf' || $columna->formateo_entrada == 'CondicionalIf')>Condicional SI</option>
                                                    </optgroup>
                                                </select>
                                                @error('formateo_entrada')
                                                    <span class="text-danger">{{$message}}</span>
                                                @enderror
                                            </div>
                                            <div class="col-sm-12 col-md-6 col-lg-3 my-2">
                                                <label for="formateo_salida" class="form-label">Formateo Salida</label>
                                                <select name="formateo_salida"  class="form-select select-basico">
                                                    <option value="">Elegir...</option>
                                                    <optgroup label="Fecha">
                                                        <option value="DDMMAAAA" @selected(old('formateo_salida') == 'DDMMAAAA' || $columna->formateo_salida == 'DDMMAAAA')>DDMMAAAA</option>
                                                        <option value="AAAAMMDD" @selected(old('formateo_salida') == 'AAAAMMDD' || $columna->formateo_salida == 'AAAAMMDD')>AAAAMMDD</option>
                                                        <option value="AAAA-MM-DD" @selected(old('formateo_salida') == 'AAAA-MM-DD' || $columna->formateo_salida == 'AAAA-MM-DD')>AAAA-MM-DD</option>
                                                        <option value="AAAA/MM/DD" @selected(old('formateo_salida') == 'AAAA/MM/DD' || $columna->formateo_salida == 'AAAA/MM/DD')>AAAA/MM/DD</option>
                                                        <option value="DD-MM-AAAA" @selected(old('formateo_salida') == 'DD-MM-AAAA' || $columna->formateo_salida == 'DD-MM-AAAA')>DD-MM-AAAA</option>
                                                        <option value="DD/MM/AAAA" @selected(old('formateo_salida') == 'DD/MM/AAAA' || $columna->formateo_salida == 'DD/MM/AAAA')>DD/MM/AAAA</option>
                                                    </optgroup>
                                                    <optgroup label="Rut">
                                                        <option value="9999999" @selected(old('formateo_salida') == '9999999' || $columna->formateo_salida == '9999999')>9999999</option>
                                                        <option value="9999999-0" @selected(old('formateo_salida') == '9999999-0' || $columna->formateo_salida == '9999999-0')>9999999-0</option>
                                                        <option value="99999990" @selected(old('formateo_salida') == '99999990' || $columna->formateo_salida == '99999990')>99999990</option>
                                                    </optgroup>
                                                    <optgroup label="Texto">
                                                        <option value="Mayúscula" @selected(old('formateo_salida') == 'Mayúscula' || $columna->formateo_salida == 'Mayúscula')>Mayúscula</option>
                                                        <option value="Minúscula" @selected(old('formateo_salida') == 'Minúscula' || $columna->formateo_salida == 'Minúscula')>Minúscula</option>
                                                        <option value="Primera-Mayúscula" @selected(old('formateo_salida') == 'Primera-Mayúscula' || $columna->formateo_salida == 'Primera-Mayúscula')>Primera Mayúscula</option>
                                                        <option value="Primeras-Mayúsculas" @selected(old('formateo_salida') == 'Primeras-Mayúsculas' || $columna->formateo_salida == 'Primeras-Mayúsculas')>Primeras Mayúsculas</option>
                                                        <option value="Concatenar" @selected(old('formateo_salida') == 'Concatenar' || $columna->formateo_salida == 'Concatenar')>Concatenar</option>
                                                    </optgroup>
                                                    <optgroup label="Rellenos">
                                                        <option value="0-Izquierda" @selected(old('formateo_salida') == '0-Izquierda' || $columna->formateo_salida == '0-Izquierda')>0 Izquierda</option>
                                                        <option value="0-Derecha" @selected(old('formateo_salida') == '0-Derecha' || $columna->formateo_salida == '0-Derecha')>0 Derecha</option>
                                                    </optgroup>
                                                    <optgroup label="Números">
                                                        <option value="AutoIncremento" @selected(old('formateo_salida') == 'AutoIncremento' || $columna->formateo_salida == 'AutoIncremento')>Auto Incremento</option>
                                                        <option value="9999999999" @selected(old('formateo_salida') == '9999999999' || $columna->formateo_salida == '9999999999')>9999999999</option>
                                                        <option value="99.999.999" @selected(old('formateo_salida') == '99.999.999' || $columna->formateo_salida == '99.999.999')>99.999.999</option>
                                                        <option value="99,999,999" @selected(old('formateo_salida') == '99,999,999' || $columna->formateo_salida == '99,999,999')>99,999,999</option>
                                                        <option value="Decimal" @selected(old('formateo_salida') == 'Decimal' || $columna->formateo_salida == 'Decimal')>Decimal</option>
                                                        <option value="Decimal-4" @selected(old('formateo_salida') == 'Decimal-4' || $columna->formateo_salida == 'Decimal-4')>Decimal 4</option>                                               
                                                        <option value="Entero" @selected(old('formateo_salida') == 'Entero' || $columna->formateo_salida == 'Entero')>Entero</option>
                                                        <option value="Division100" @selected(old('formateo_salida') == 'Division100' || $columna->formateo_salida == 'Division100')>Eliminar Decimal</option>
                                                        <option value="ConvertirUF" @selected(old('formateo_salida') == 'ConvertirUF' || $columna->formateo_salida == 'ConvertirUF')>Convertir UF</option>
                                                    </optgroup>
                                                    <optgroup label="Auxiliares">
                                                        <option value="Tabla-Auxiliar" @selected($columna->formateo_salida == "Tabla-Auxiliar")>Tabla-Auxiliar</option>
                                                        <option value="MatrizRangoValores" @selected($columna->formateo_salida == "MatrizRangoValores")>Matriz Rango Valores</option>
                                                        <option value="EvaluaCampoNulo" @selected($columna->formateo_salida == "EvaluaCampoNulo")>Evalúa Campo Nulo</option>
                                                    </optgroup>
                                                </select>
                                                @error('formateo_salida')
                                                    <span class="text-danger">{{$message}}</span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="row border my-3 py-2">
                                            <div class="col-sm-12 col-md-12 col-lg-12 my-4">
                                                <h6>
                                                    <span class="badge bg-outline-success fs-6 p-2">
                                                        Uso para procesos de actualización Batch
                                                    </span>
                                                </h6>
                                            </div>                                        
                                            <div class="col-sm-12 col-md-6 col-lg-3 my-2">
                                                <label for="actualizar" class="form-label">Actualización Batch</label>
                                                <select name="actualizar" class="select-basico">
                                                    <option value="">Elegir</option>
                                                    <option value="0" @selected(old('actualizar') == '0' || $columna->actualizar == '0')>No</option>
                                                    <option value="1" @selected(old('actualizar') == '1' || $columna->actualizar == '1')>Si</option>                                                
                                                </select>
                                                @error('actualizar')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="col-sm-12 col-md-6 col-lg-3 my-2">
                                                <label for="actualizar_campo" class="form-label">Actualización Batch Campo</label>
                                                <input class="form-control" size="6" name="actualizar_campo" value="{{old('actualizar_campo', $columna->actualizar_campo)}}" />
                                                @error('actualizar_campo')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="row border my-2 py-2">
                                            <div class="col-sm-12 col-md-12 col-lg-12 my-4">
                                                <h6>
                                                    <span class="badge bg-outline-success fs-6 p-2">
                                                        Uso para Tabla Auxiliar
                                                    </span>
                                                </h6>
                                            </div>
                                            <div class="col-sm-12 col-md-3 col-lg-3 my-2">
                                                <label for="auxiliar_nombre" class="form-label">Matriz Base Auxiliar</label>
                                                <select name="auxiliar_nombre" class="select-basico">
                                                    <option value="">Elegir</option>
                                                    @foreach ($columnaNominas as $columnaNomina)
                                                        <option value="{{$columnaNomina->nombre}}" @selected(old('auxiliar_nombre') == $columnaNomina->nombre || $columnaNomina->nombre == $columna->auxiliar_nombre)>{{$columnaNomina->titulo_nomina}} => {{$columnaNomina->nombre}} - {{$columnaNomina->titulo}}</option>
                                                    @endforeach
                                                </select>
                                                @error('auxiliar_nombre')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="col-sm-12 col-md-3 col-lg-3 my-2">
                                                <label for="auxiliar_campo" class="form-label">Matriz Base Auxiliar</label>
                                                <select name="auxiliar_campo" class="select-basico">
                                                    <option value="">Elegir</option>
                                                    <option value="valor_1" @selected(old('auxiliar_campo') == 'valor_1' || $columna->auxiliar_campo == 'valor_1')>Valor 1</option>
                                                    <option value="valor_2" @selected(old('auxiliar_campo') == 'valor_2' || $columna->auxiliar_campo == 'valor_2')>Valor 2</option>
                                                    <option value="valor_3" @selected(old('auxiliar_campo') == 'valor_3' || $columna->auxiliar_campo == 'valor_3')>Valor 3</option>
                                                    <option value="valor_4" @selected(old('auxiliar_campo') == 'valor_4' || $columna->auxiliar_campo == 'valor_4')>Valor 4</option>
                                                </select>
                                                @error('auxiliar_campo')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="row border my-2 py-2">
                                            <div class="col-sm-12 col-md-12 col-lg-12 my-2">
                                                <label for="valor_matriz" class="form-label">Valor Matriz <br>Ejemplo: (<strong>Key=Valor</strong> separar con punto y coma ";")</label>
                                                <input class="form-control" size="6" name="valor_matriz" value="{{old('valor_matriz', $columna->valor_matriz)}}" />
                                                @error('valor_matriz')
                                                    <span class="text-danger">{{$message}}</span>
                                                @enderror
                                                <br>
                                                <button type="button" class="btn btn-warning-light m-1" data-bs-toggle="modal" data-bs-target="#guiaLlenadoValorMatrizModal">Guía</button>
                                            </div>

                                            <div wire:ignore.self class="modal fade" id="guiaLlenadoValorMatrizModal" tabindex="-1" aria-labelledby="guiaLlenadoValorMatrizModalLabel" data-bs-keyboard="false" aria-hidden="true">
                                                <div class="modal-dialog modal-lg">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h6 class="modal-title" id="guiaLlenadoValorMatrizModalLabel">
                                                                Guía Llenado <strong>Valor Matriz</strong>
                                                            </h6>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="text-start text-wrap">
                                                                <p>
                                                                    Este campo de llena dependiendo del valor seleccionado en:
                                                                    <ul>
                                                                        <li><strong>Origen = "Actualizar Índice"</strong></li>
                                                                        <li><strong>Formateo de Entrada = "Convertir UF" o "Matriz de Reemplazo"</strong></li>
                                                                    </ul>
                                                                </p>
                                                                <p>
                                                                    <strong>Convertir UF</strong>
                                                                </p>
                                                                <p>
                                                                    Índice:DiaUf:Decimales:ValorBruto:OrigenFactor:Factor:ÍndiceNomina:ÍndiceAuxiliar
                                                                </p>
                                                                <p>
                                                                    <ol>
                                                                        <li><strong>Índice</strong>: indice de columna de la planilla</li>
                                                                        <li><strong>Dia Uf</strong>: dia entre 1 y 31, número negativo para considerar mes anterior y el valor "d-30" para considerar el último día del mes del proceso</li>
                                                                        <li><strong>Decimales</strong>: valor entre 1 y 7</li>
                                                                        <li><strong>Valor Bruto</strong>: valores posibles si / no, si es "si" dividirá el monto por 1.19</li>
                                                                        <li><strong>Origen Factor</strong>: valores posibles
                                                                            <ul>
                                                                                <li><strong>factor:</strong> considera el valor definido en "factor"</li>
                                                                                <li><strong>auxiliar:</strong> considera el valor del key agregado en la tabla Auxiliares</li>
                                                                            </ul>
                                                                        </li>
                                                                        <li><strong>Factor</strong>: número entre 1 y 100 obligatorio para Origen factor = factor</li>
                                                                        <li><strong>Índice Nomina</strong>: indice de la columna del excel para buscar en el key de la tabla Auxiliares</li>
                                                                        <li><strong>Índice Auxiliar</strong>: nombre de la columna de la tabla Auxiliares (valor_1, valor_2, valor_3, valor_4)</li>
                                                                    </ol>
                                                                </p>
                                                                
                                                                <br>

                                                                <p>
                                                                    <strong>Matriz de Reemplazo</strong>
                                                                </p>
                                                                <p>
                                                                    Índice:Key1=Valor1,Key2=Valor2,Key3=Valor3,Key4=Valor4
                                                                </p>
                                                                <p>
                                                                    <ol>
                                                                        <li><strong>Índice</strong>: indice de columna de la planilla</li>
                                                                        <li><strong>Matriz</strong>: Se construye con Key=Valor, el Key es el valor que se buscará con el Índice para asignar el Valor en el campo que se está procesando.</li>
                                                                    </ol>
                                                                </p>

                                                                <p>
                                                                    <strong>Concatenar</strong>
                                                                </p>
                                                                <p>
                                                                    Índices:StringSeparador
                                                                </p>
                                                                <p>
                                                                    <ol>
                                                                        <li><strong>Índices</strong>: indices (números) de las columnas de la planilla a concatenar.</li>
                                                                        <li><strong>StringSeparador</strong>: Valores posibles (espacio, coma, coma-espacio).</li>
                                                                    </ol>
                                                                </p>

                                                                <p>
                                                                    <strong>Separar Datos</strong>
                                                                </p>
                                                                <p>
                                                                    ÍndiceColumna:ÍndiceMatriz:StringSeparador:ValorDefault
                                                                </p>
                                                                <p>
                                                                    <ol>
                                                                        <li><strong>ÍndiceColumna</strong>: índice de la columna donde se evaluará la información</li>
                                                                        <li><strong>ÍndiceMatriz</strong>: posición de separación que se almacenará en el campo, ejemplo: valor del archivo "12345-1-123", al separar por el guión medio se convierten en 3 datos por separado, en posición 1 = 12345 ; 2 = 1 ; 3 = 123</li>
                                                                        <li><strong>StringSeparador</strong>:caracter para separar, en el ejemplo es el guión medio.</li>
                                                                        <li><strong>ValorDefault</strong>:definir un valor por defecto en caso que la columna del archivo evaluadaesté vacía.</li>
                                                                    </ol>
                                                                </p>                                                                
                                                                <p>
                                                                    <strong>Días Entre Fechas</strong>
                                                                </p>
                                                                <p>
                                                                    ÍndiceColumna1:FormatoFecha1:ÍndiceColumna2:FormatoFecha2
                                                                </p>
                                                                <p>
                                                                    <ol>
                                                                        <li><strong>ÍndiceColumna1</strong>: índice de la columna donde se evaluará la primera fecha.</li>
                                                                        <li><strong>FormatoFecha1</strong>: Formato de la primeta fecha (Excel, DD-MM-AAAA, DD/MM/AAAA, DDMMAAAA, AAAAMMDD, AAAA-MM-DD, AAAA/MM/DD).</li>
                                                                        <li><strong>ÍndiceColumna2</strong>: índice de la columna donde se evaluará la segunda fecha.</li>
                                                                        <li><strong>FormatoFecha2</strong>: Formato de la primeta fecha (Excel, DD-MM-AAAA, DD/MM/AAAA, DDMMAAAA, AAAAMMDD, AAAA-MM-DD, AAAA/MM/DD).</li>
                                                                    </ol>
                                                                </p>

                                                                <hr>

                                                                <p>
                                                                    <ul>
                                                                        <li><strong>Origen = "Base Histórrica"</strong></li>
                                                                        <li><strong>Formateo de Entrada = "General"</strong></li>
                                                                    </ul>
                                                                </p>

                                                                <p>
                                                                    <strong>Búscar Cammpo Base Histórica</strong>
                                                                </p>
                                                                <p>
                                                                    CampoBuscar:matrizFiltroBusqueda(campo1,campo2,campo3):CampoFiltroBaseActual:OperadorFiltroActual:ValorFiltroActual
                                                                </p>
                                                                <p>
                                                                    <ol>
                                                                        <li><strong>CampoBuscar</strong>: Campo de la base que se desea buscar para llenar el campo.</li>
                                                                        <li><strong>matrizFiltroBusqueda</strong>: Campos que permiten para realizar el consumo de la búsqueda en la base histórica, separar por coma.</li>
                                                                        <li><strong>CampoFiltroBaseActual</strong>: Campo que se utilizará para aplicar un filtro a la base actualmente importada.</li>
                                                                        <li><strong>OperadorFiltroActual</strong>: Operador de comparación para el campo definido con anterioridad.</li>
                                                                        <li><strong>ValorFiltroActual</strong>: Condifición de comparación para el campo definido con anterioridad.</li>
                                                                    </ol>
                                                                </p>       
                                                                
                                                                <p>
                                                                    <strong>Convertir monto a UF con fecha dinámica</strong>
                                                                </p>
                                                                <p>
                                                                    IndiceMonto:IndiceFechaUF:Decimales
                                                                </p>
                                                                <p>
                                                                    <ol>
                                                                        <li><strong>IndiceMonto</strong>: Índice del campo de la base que contenga el monto a convertir.</li>
                                                                        <li><strong>IndiceFechaUF</strong>: Índice del campo de la base que contenga la fecha para la conversión.</li>
                                                                        <li><strong>Decimales</strong>: Número de decimales para redondear el resultado.</li>
                                                                    </ol>
                                                                </p>

                                                                <p>
                                                                    <strong>Calcular nueva fecha sumando tramo de tiempo</strong>
                                                                </p>
                                                                <p>
                                                                    IndiceFecha:Sumar:TipoTiempo
                                                                </p>
                                                                <p>
                                                                    <ol>
                                                                        <li><strong>IndiceFecha</strong>: Índice del campo de la base que contenga la fecha para la conversión.</li>
                                                                        <li><strong>Sumar</strong>: Cantidad de tiempo a sumar.</li>
                                                                        <li><strong>TipoTiempo</strong>: Tipo de tiempo a sumar, valores posibles (dias, meses, años).</li>
                                                                    </ol>
                                                                </p>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row border my-2 py-2">
                                            <div class="col-sm-12 col-md-12 col-lg-12 my-2">
                                                <label for="enlace_sql" class="form-label">Enlase SQL <br>Ejemplo: (SELECT tabla.campo as llave, tabla.campo as titulo FROM comunas;)</label>
                                                <textarea name="enlace_sql" rows="5" class="form-control">{{old('enlace_sql', $columna->enlace_sql)}}</textarea>
                                                @error('enlace_sql')
                                                    <span class="text-danger">{{$message}}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <div class="float-end">
                            <a href="{{ route('configuracion.columna.nomina', [$tipo, $cobroId]) }}"  class="btn btn-danger-light m-3">Volver a Configuraciones</a>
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