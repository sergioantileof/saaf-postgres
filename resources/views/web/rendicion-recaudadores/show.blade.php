<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">Nóminas</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Nóminas</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Detalle</li>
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
                            <a class="nav-link active" data-bs-toggle="tab" role="tab" aria-current="page" href="#personal-info" aria-selected="true">Información de la nómina</a>
                        </li>
                    </ul>
                </div>
                <form method="POST" action="{{ route('cobros.update') }}">
                @csrf
                <input type="hidden" name="id" value="{{ $cobro->id }}" />
                    <div class="card-body">
                        <div class="tab-content">
                            <div class="tab-pane show active" id="personal-info"
                                role="tabpanel">
                                <div class="p-sm-3 p-0">
                                    <h6 class="fw-semibold mb-3">
                                        Información:
                                    </h6>
                                    <div class="row gy-4 mb-4">
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="first-name" class="form-label">Título</label>
                                            <input type="text" class="form-control" id="titulo" name="titulo" placeholder="Título" value="{{ $cobro->titulo }}" disabled>
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="first-name" class="form-label">Desde</label>
                                            <input type="text" class="form-control" id="desde" name="desde" placeholder="Desde" value="{{ $cobro->desde }}" disabled>
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="first-name" class="form-label">Hasta</label>
                                            <input type="text" class="form-control" id="hasta" name="hasta" placeholder="Hasta" value="{{ $cobro->hasta }}" disabled>
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="importar" class="form-label">Importar</label>
                                            <select class="form-select" name="importar" disabled>
                                                <option value="s3" @php if($cobro->importar == "s3"){ @endphp selected @php } @endphp>AWS - S3</option>
                                                <option value="upload" @php if($cobro->importar == "upload"){ @endphp selected @php } @endphp>Upload</option>
                                                <option value="api" @php if($cobro->importar == "api"){ @endphp selected @php } @endphp>Api</option>
                                                <option value="robot" @php if($cobro->importar == "robot"){ @endphp selected @php } @endphp>Robot</option>
                                                <option value="sftp" @php if($cobro->importar == "sftp"){ @endphp selected @php } @endphp>Sftp</option>
                                                <option value="arch-api" @php if($cobro->importar == "arch-api"){ @endphp selected @php } @endphp>Upload-Api</option>
                                            </select>
                                            @error('importar')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="input-placeholder" class="form-label">Importar Formato</label>
                                            <select class="form-select" name="importar_formato" disabled>
                                                <option value="">Elegir...</option>
                                                <option value="excel" @php if($cobro->importar_formato == "excel"){ @endphp selected @php } @endphp>Excel</option>
                                                <option value="csv" @php if($cobro->importar_formato == "csv"){ @endphp selected @php } @endphp>CSV</option>
                                                <option value="txt" @php if($cobro->importar_formato == "txt"){ @endphp selected @php } @endphp>TXT</option>
                                            </select>
                                            @error('importar_formato')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="input-placeholder" class="form-label">Importar Delimitador</label>
                                            <select class="form-select" name="importar_delimitador" disabled>
                                                <option value="punto coma" @php if($cobro->importar_delimitador == "punto coma"){ @endphp selected @php } @endphp>Punto Coma</option>
                                                <option value="coma" @php if($cobro->importar_delimitador == "coma"){ @endphp selected @php } @endphp>Coma</option>
                                                <option value="ancho fijo" @php if($cobro->importar_delimitador == "ancho fijo"){ @endphp selected @php } @endphp>Ancho Fijo</option>
                                            </select>
                                            @error('importar_delimitador')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="input-placeholder" class="form-label">Categoría</label>
                                            <select class="form-select" name="categoria" disabled>
                                                <option value="pac" @php if($cobro->categoria == "pac"){ @endphp selected @php } @endphp>PAC</option>
                                                <option value="pat" @php if($cobro->categoria == "pat"){ @endphp selected @php } @endphp>PAT</option>
                                                <option value="empresa" @php if($cobro->categoria == "empresa"){ @endphp selected @php } @endphp>Empresa</option>
                                                <option value="colectivo" @php if($cobro->categoria == "colectivo"){ @endphp selected @php } @endphp>Colectivo</option>
                                                <option value="individual" @php if($cobro->categoria == "individual"){ @endphp selected @php } @endphp>Individual</option>
                                                <option value="masivo" @php if($cobro->categoria == "masivo"){ @endphp selected @php } @endphp>Masivo</option>
                                                <option value="suscripcion" @php if($cobro->categoria == "suscripcion"){ @endphp selected @php } @endphp>Suscripción</option>
                                                <option value="mandatos" @php if($cobro->categoria == "mandatos"){ @endphp selected @php } @endphp>Mandato Bancario</option>
                                                <option value="campaña" @php if($cobro->categoria == "campaña"){ @endphp selected @php } @endphp>Campaña</option>
                                                <option value="generico" @php if($cobro->categoria == "generico"){ @endphp selected @php } @endphp>Genérico</option>
                                            </select>
                                            @error('categoria')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="input-placeholder" class="form-label">Respuesta</label>
                                            <select class="form-select" name="respuesta" disabled>
                                                <option value="s3" @php if($cobro->respuesta == "s3"){ @endphp selected @php } @endphp>AWS - S3</option>
                                                <option value="upload" @php if($cobro->respuesta == "upload"){ @endphp selected @php } @endphp>Upload</option>
                                                <option value="api" @php if($cobro->respuesta == "api"){ @endphp selected @php } @endphp>Api</option>
                                                <option value="robot" @php if($cobro->respuesta == "robot"){ @endphp selected @php } @endphp>Robot</option>
                                                <option value="sftp" @php if($cobro->respuesta == "sftp"){ @endphp selected @php } @endphp>Sftp</option>
                                                <option value="arch-api" @php if($cobro->respuesta == "arch-api"){ @endphp selected @php } @endphp>Upload-Api</option>
                                            </select>
                                            @error('respuesta')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="input-placeholder" class="form-label">respuesta_formato</label>
                                            <select class="form-select" name="respuesta_formato" disabled>
                                                <option value="excel" @php if($cobro->respuesta_formato == "excel"){ @endphp selected @php } @endphp>Excel</option>
                                                <option value="csv" @php if($cobro->respuesta_formato == "csv"){ @endphp selected @php } @endphp>CSV</option>
                                                <option value="txt" @php if($cobro->respuesta_formato == "txt"){ @endphp selected @php } @endphp>TXT</option>
                                            </select>
                                            @error('respuesta_formato')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>                                        
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="input-placeholder" class="form-label">Delimitador Respuesta</label>
                                            <select class="form-select" name="respuesta_delimitador" disabled>
                                                <option value="punto coma" @php if($cobro->respuesta_delimitador == "punto coma"){ @endphp selected @php } @endphp>Punto Coma</option>
                                                <option value="coma" @php if($cobro->respuesta_delimitador == "coma"){ @endphp selected @php } @endphp>Coma</option>
                                                <option value="ancho fijo" @php if($cobro->respuesta_delimitador == "ancho fijo"){ @endphp selected @php } @endphp>Ancho Fijo</option>
                                            </select>
                                            @error('respuesta_delimitador')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>                        
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="input-placeholder" class="form-label">Agrupa</label>
                                            <select class="form-select" name="agrupa" disabled>
                                                <option value="si" @php if($cobro->agrupa == "si"){ @endphp selected @php } @endphp>Si</option>
                                                <option value="no" @php if($cobro->agrupa == "no"){ @endphp selected @php } @endphp>No</option>
                                            </select>
                                            @error('agrupa')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div> 
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="input-placeholder" class="form-label">Reintento</label>
                                            <input type="text" class="form-control" id="reintento" name="reintento" placeholder="reintento" value="{{ $cobro->reintento }}" disabled>
                                            @error('reintento')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="input-placeholder" class="form-label">Agrupa Por</label>
                                            <input type="text" class="form-control" id="agrupa_por" name="agrupa_por" placeholder="agrupa_por" value="{{ $cobro->agrupa_por }}" disabled>
                                            @error('agrupa_por')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="input-placeholder" class="form-label">Dashboard</label>
                                            <select class="form-select" name="panel" disabled>
                                                <option value="" @php if($cobro->panel == "no"){ @endphp selected @php } @endphp>Elegir...</option>
                                                <option value="empleador" @php if($cobro->panel == "empleador"){ @endphp selected @php } @endphp>Empleador</option>
                                                <option value="colectivo" @php if($cobro->panel == "colectivo"){ @endphp selected @php } @endphp>Colectivo</option>
                                                <option value="recaudacion" @php if($cobro->panel == "recaudacion"){ @endphp selected @php } @endphp>Recaudación</option>
                                                <option value="conciliacion" @php if($cobro->panel == "conciliacion"){ @endphp selected @php } @endphp>Conciliación</option>
                                                <option value="mandato" @php if($cobro->panel == "mandato"){ @endphp selected @php } @endphp>Mandatos</option>
                                                <option value="campaña" @php if($cobro->panel == "campaña"){ @endphp selected @php } @endphp>Campaña</option>
                                            </select>
                                            @error('panel')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="input-placeholder" class="form-label">Envío Email Empresa</label>
                                            <select class="form-select" name="email_empresa" disabled>
                                                <option value="0" @php if($cobro->email_empresa == "0"){ @endphp selected @php } @endphp>NO</option>
                                                <option value="1" @php if($cobro->email_empresa == "1"){ @endphp selected @php } @endphp>SI</option>
                                            </select>
                                            @error('email_empresa')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="input-placeholder" class="form-label">Envío Email Cliente</label>
                                            <select class="form-select" name="email_cliente" disabled>
                                                <option value="0" @php if($cobro->email_cliente == "0"){ @endphp selected @php } @endphp>NO</option>
                                                <option value="1" @php if($cobro->email_cliente == "1"){ @endphp selected @php } @endphp>SI</option>
                                            </select>
                                            @error('email_cliente')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="input-placeholder" class="form-label">Envío Email Intermediario</label>
                                            <select class="form-select" name="email_intermediario" disabled>
                                                <option value="0" @php if($cobro->email_intermediario == "0"){ @endphp selected @php } @endphp>NO</option>
                                                <option value="1" @php if($cobro->email_intermediario == "1"){ @endphp selected @php } @endphp>SI</option>
                                            </select>
                                            @error('email_intermediario')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="input-placeholder" class="form-label">Requiere Actualización de Cartera</label>
                                            <select class="form-select" name="actualiza_cartera" disabled>
                                                <option value="0" @php if($cobro->actualiza_cartera == "0"){ @endphp selected @php } @endphp>NO</option>
                                                <option value="1" @php if($cobro->actualiza_cartera == "1"){ @endphp selected @php } @endphp>SI</option>
                                            </select>
                                            @error('actualiza_cartera')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="input-placeholder" class="form-label">Plazo SLA (días)</label>
                                            <input type="text" class="form-control" id="plazo_sla" name="plazo_sla" placeholder="Plazo SLA" wire:model="plazo_sla" value="{{ $cobro->plazo_sla }}" disabled>
                                            @error('plazo_sla')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="plazo_vencimiento" class="form-label">Plazo Vencimiento (Días)</label>
                                            <input type="text" class="form-control" id="plazo_vencimiento" name="plazo_vencimiento" placeholder="Plazo Vencimiento" value="{{ $cobro->plazo_vencimiento }}" disabled>
                                            @error('tipo_documento')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="tipo_documento" class="form-label">Tipo Documento</label>
                                            <input type="text" class="form-control" id="tipo_documento" name="tipo_documento" placeholder="Tipo Documento" value="{{ $cobro->tipo_documento }}" disabled>
                                            @error('tipo_documento')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="input-placeholder" class="form-label">Nómina Recauda?</label>
                                            <select class="form-select" name="recauda" disabled>
                                               <option value="1" @php if($cobro->recauda == "1"){ @endphp selected @php } @endphp>SI</option>
                                               <option value="0" @php if($cobro->recauda == "0"){ @endphp selected @php } @endphp>NO</option>
                                            </select>
                                            @error('recauda')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="disco_archivo" class="form-label">Nombre del Archivo</label>
                                            <input type="text" class="form-control" id="disco_archivo" name="disco_archivo" placeholder="Nombre del Archivo" value="{{ $cobro->disco_archivo }}" disabled>
                                            @error('disco_archivo')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="disco_ruta" class="form-label">Ruta Directorios</label>
                                            <input type="text" class="form-control" id="disco_ruta" name="disco_ruta" placeholder="Ruta Directorios" value="{{ $cobro->disco_ruta }}" disabled>
                                            @error('disco_ruta')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="disco_key" class="form-label">Key Seguridad</label>
                                            <input type="text" class="form-control" id="disco_key" name="disco_key" placeholder="Key Seguridad" value="{{ $cobro->disco_key }}" disabled>
                                            @error('disco_key')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="disco_clave" class="form-label">Contraseña</label>
                                            <input type="password" autocomplete="new-password" class="form-control" id="disco_clave" name="disco_clave" placeholder="Contraseña" value="{{ $cobro->disco_clave }}" disabled>
                                            @error('disco_clave')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
        
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="disco_nombre" class="form-label">Nombre del Espacio (S3)</label>
                                            <input type="text" class="form-control" id="disco_nombre" name="disco_nombre" placeholder="Nombre del Espacio" value="{{ $cobro->disco_nombre }}" disabled>
                                            @error('disco_nombre')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="disco_region" class="form-label">Región (S3)</label>
                                            <input type="text" class="form-control" id="disco_region" name="disco_region" placeholder="Región" value="{{ $cobro->disco_region }}" disabled>
                                            @error('disco_region')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="disco_url" class="form-label">URL (S3)</label>
                                            <input type="text" class="form-control" id="disco_url" name="disco_url" placeholder="URL" value="{{ $cobro->disco_url }}" disabled>
                                            @error('disco_url')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="imagenes" class="form-label">Incluye Imágenes?</label>
                                            <select class="form-select" name="imagenes" disabled>
                                                <option value="1" @if($cobro->imagenes == "1") selected @endif>SI</option>
                                                <option value="0" @if($cobro->imagenes == "0") selected @endif>NO</option>
                                            </select>
                                            @error('imagenes')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="imagenes_ruta" class="form-label">Ruta Imágenes</label>
                                            <input type="text" class="form-control" id="imagenes_ruta" name="imagenes_ruta" placeholder="imagenes/" value="{{$cobro->imagenes_ruta}}" disabled>
                                            @error('imagenes_ruta')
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
                            <a href="{{ route('cobros', $cobro->empresa_id) }}" class="btn btn-light m-1">Listado</a>
                            <a href="{{ route('cobros.edit', $cobro->id) }}" class="btn btn-primary m-1">Editar</a>
                            <!--<button type="submit" class="btn btn-primary m-1">Actualizar</button>-->
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!--End::row-1 -->    
</x-app-layout>