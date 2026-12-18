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
                            <a class="nav-link active" data-bs-toggle="tab" role="tab" aria-current="page" href="#personal-info" aria-selected="true">Información de la nómina</a>
                        </li>
                    </ul>
                </div>
                <form method="POST" action="{{ route('cobros.update') }}">
                @csrf
                <input type="hidden" name="id" value="{{ $cobro->id }}" />
                <input type="hidden" name="empresa_id" value="{{ $cobro->empresa_id }}" />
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
                                            <input type="text" class="form-control" id="titulo" name="titulo" placeholder="Título" value="{{ $cobro->titulo }}">
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="first-name" class="form-label">Desde</label>
                                            <input type="text" class="form-control" id="desde" name="desde" placeholder="Desde" value="{{ $cobro->desde }}">
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="first-name" class="form-label">Hasta</label>
                                            <input type="text" class="form-control" id="hasta" name="hasta" placeholder="Hasta" value="{{ $cobro->hasta }}">
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="importar" class="form-label">Importar</label>
                                            <select class="form-select" name="importar">
                                                <option value="s3" @selected($cobro->importar == "s3")>AWS - S3</option>
                                                <option value="upload" @selected($cobro->importar == "upload")>Upload</option>
                                                <option value="api" @selected($cobro->importar == "api")>Api</option>
                                                <option value="robot" @selected($cobro->importar == "robot")>Robot</option>
                                                <option value="sftp" @selected($cobro->importar == "sftp")>Sftp</option>
                                                <option value="arch-api" @selected($cobro->importar == "arch-api")>Upload-Api</option>
                                            </select>
                                            @error('importar')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="input-placeholder" class="form-label">Importar Formato</label>
                                            <select class="form-select" name="importar_formato" required>
                                                <option value="">Elegir...</option>
                                                <option value="excel" @selected($cobro->importar_formato == "excel")>Excel</option>
                                                <option value="csv" @selected($cobro->importar_formato == "csv")>CSV</option>
                                                <option value="txt" @selected($cobro->importar_formato == "txt")>TXT</option>
                                            </select>
                                            @error('importar_formato')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="input-placeholder" class="form-label">Importar Delimitador</label>
                                            <select class="form-select" name="importar_delimitador" required>
                                                <option value="punto coma" @selected($cobro->importar_delimitador == "punto coma")>Punto Coma</option>
                                                <option value="coma" @selected($cobro->importar_delimitador == "coma")>Coma</option>
                                                <option value="ancho fijo" @selected($cobro->importar_delimitador == "ancho fijo")>Ancho Fijo</option>
                                            </select>
                                            @error('importar_delimitador')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="input-placeholder" class="form-label">Categoría</label>
                                            <select class="form-select" name="categoria" required>
                                                <option value="">Elegir...</option>
                                                <option value="campaña" @selected($cobro->categoria == "campaña")>Campaña</option>
                                                <option value="clientes-directos" @selected($cobro->categoria == "clientes-directos")>Clientes Directos</option>
                                                <option value="colectivo" @selected($cobro->categoria == "colectivo")>Colectivo Asegurados</option>
                                                <option value="colectivo-facturas" @selected($cobro->categoria == "colectivo-facturas")>Colectivo Facturas</option>
                                                <option value="empresa" @selected($cobro->categoria == "digitacion")>Digitación</option>
                                                <option value="empresa" @selected($cobro->categoria == "empresa")>Empresa</option>
                                                <option value="empresa-apv" @selected($cobro->categoria == "empresa-apv")>Empresa APV</option>
                                                <option value="generico" @selected($cobro->categoria == "generico")>Genérico</option>
                                                <option value="individual" @selected($cobro->categoria == "individual")>Individual</option>
                                                <option value="mandatos" @selected($cobro->categoria == "mandatos")>Mandato Bancario</option>
                                                <option value="masivo" @selected($cobro->categoria == "masivo")>Masivo</option>
                                                <option value="pac" @selected($cobro->categoria == "pac")>PAC</option>
                                                <option value="pat" @selected($cobro->categoria == "pat")>PAT</option>
                                                <option value="recaudación" @selected($cobro->categoria == "recaudación")>Recaudación</option>
                                                <option value="suscripcion" @selected($cobro->categoria == "suscripcion")>Suscripción</option>
                                                <option value="suscripcion-cliente" @selected($cobro->categoria == "suscripcion-cliente")>Suscribir Clientes</option>
                                            </select>
                                            @error('categoria')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="input-placeholder" class="form-label">Respuesta</label>
                                            <select class="form-select" name="respuesta" required>
                                                <option value="s3" @selected($cobro->respuesta == "s3")>AWS - S3</option>
                                                <option value="upload" @selected($cobro->respuesta == "upload")>Upload</option>
                                                <option value="api" @selected($cobro->respuesta == "api")>Api</option>
                                                <option value="robot" @selected($cobro->respuesta == "robot")>Robot</option>
                                                <option value="sftp" @selected($cobro->respuesta == "sftp")>Sftp</option>
                                                <option value="arch-api" @selected($cobro->respuesta == "arch-api")>Upload-Api</option>
                                            </select>
                                            @error('respuesta')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="input-placeholder" class="form-label">respuesta_formato</label>
                                            <select class="form-select" name="respuesta_formato" required>
                                                <option value="excel" @selected($cobro->respuesta_formato == "excel")>Excel</option>
                                                <option value="csv" @selected($cobro->respuesta_formato == "csv")>CSV</option>
                                                <option value="txt" @selected($cobro->respuesta_formato == "txt")>TXT</option>
                                            </select>
                                            @error('respuesta_formato')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>                                        
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="input-placeholder" class="form-label">Delimitador Respuesta</label>
                                            <select class="form-select" name="respuesta_delimitador" required>
                                                <option value="punto coma" @selected($cobro->respuesta_delimitador == "punto coma")>Punto Coma</option>
                                                <option value="coma" @selected($cobro->respuesta_delimitador == "coma")>Coma</option>
                                                <option value="ancho fijo" @selected($cobro->respuesta_delimitador == "ancho fijo")>Ancho Fijo</option>
                                            </select>
                                            @error('respuesta_delimitador')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>                        
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="input-placeholder" class="form-label">Agrupa</label>
                                            <select class="form-select" name="agrupa" required>
                                                <option value="si" @selected($cobro->agrupa == "si")>Si</option>
                                                <option value="no" @selected($cobro->agrupa == "no")>No</option>
                                            </select>
                                            @error('agrupa')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div> 
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="input-placeholder" class="form-label">Reintento</label>
                                            <input type="text" class="form-control" id="reintento" name="reintento" placeholder="reintento" value="{{ $cobro->reintento }}">
                                            @error('reintento')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="input-placeholder" class="form-label">Agrupa Por</label>
                                            <input type="text" class="form-control" id="agrupa_por" name="agrupa_por" placeholder="agrupa_por" value="{{ $cobro->agrupa_por }}">
                                            @error('agrupa_por')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="input-placeholder" class="form-label">Dashboard</label>
                                            <select class="form-select" name="panel" required>
                                                <option value="" @selected($cobro->panel == "")>Elegir...</option>
                                                <option value="campaña" @selected($cobro->panel == "campaña")>Campaña</option>
                                                <option value="campaña-cobranza" @selected($cobro->panel == "campaña-cobranza")>Campaña Cobranza</option>
                                                <option value="cobranza-recaudacion" @selected($cobro->panel == "cobranza-recaudacion")>Cobranza Recaudación</option>                                                
                                                <option value="colectivo" @selected($cobro->panel == "colectivo")>Colectivo</option>
                                                <option value="colectivo-bajas" @selected($cobro->panel == "colectivo-bajas")>Colectivo Bajas</option>
                                                <option value="colectivo-preexistencias" @selected($cobro->panel == "colectivo-preexistencias")>Colectivo Preexistencias</option>
                                                <option value="conciliacion" @selected($cobro->panel == "conciliacion")>Conciliación</option>
                                                <option value="empleador" @selected($cobro->panel == "empleador")>Empleador</option>
                                                <option value="mandato" @selected($cobro->panel == "mandato")>Mandatos</option>
                                                <option value="recaudacion" @selected($cobro->panel == "recaudacion")>Recaudación</option>
                                                <option value="sponsor" @selected($cobro->panel == "sponsor")>Sponsor</option>
                                                <option value="suscripcion-cliente" @selected($cobro->panel == "suscripcion-cliente")>Suscribir Cliente</option>
                                            </select>
                                            @error('panel')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="input-placeholder" class="form-label">Envío Email Empresa</label>
                                            <select class="form-select" name="email_empresa" required>
                                                <option value="0" @selected($cobro->email_empresa == "0")>NO</option>
                                                <option value="1" @selected($cobro->email_empresa == "1")>SI</option>
                                            </select>
                                            @error('email_empresa')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="input-placeholder" class="form-label">Envío Email Cliente</label>
                                            <select class="form-select" name="email_cliente" required>
                                                <option value="0" @selected($cobro->email_cliente == "0")>NO</option>
                                                <option value="1" @selected($cobro->email_cliente == "1")>SI</option>
                                            </select>
                                            @error('email_cliente')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="input-placeholder" class="form-label">Envío Email Intermediario</label>
                                            <select class="form-select" name="email_intermediario" required>
                                                <option value="0" @selected($cobro->email_intermediario == "0")>NO</option>
                                                <option value="1" @selected($cobro->email_intermediario == "1")>SI</option>
                                            </select>
                                            @error('email_intermediario')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="input-placeholder" class="form-label">Requiere Actualización de Cartera</label>
                                            <select class="form-select" name="actualiza_cartera" required>
                                                <option value="0" @selected($cobro->actualiza_cartera == "0")>NO</option>
                                                <option value="1" @selected($cobro->actualiza_cartera == "1")>SI</option>
                                            </select>
                                            @error('actualiza_cartera')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="input-placeholder" class="form-label">Plazo SLA (días)</label>
                                            <input type="text" class="form-control" id="plazo_sla" name="plazo_sla" placeholder="Plazo SLA" value="{{ $cobro->plazo_sla }}">
                                            @error('plazo_sla')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="plazo_vencimiento" class="form-label">Plazo Vencimiento (Días)</label>
                                            <input type="text" class="form-control" id="plazo_vencimiento" name="plazo_vencimiento" placeholder="Plazo Vencimiento" value="{{ $cobro->plazo_vencimiento }}">
                                            @error('tipo_documento')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="tipo_documento" class="form-label">Tipo Documento</label>
                                            <input type="text" class="form-control" id="tipo_documento" name="tipo_documento" placeholder="Tipo Documento" value="{{ $cobro->tipo_documento }}">
                                            @error('tipo_documento')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="input-placeholder" class="form-label">Nómina Recauda?</label>
                                            <select class="form-select" name="recauda" required>
                                               <option value="1" @selected($cobro->recauda == "1")>SI</option>
                                               <option value="0" @selected($cobro->recauda == "0")>NO</option>
                                            </select>
                                            @error('recauda')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="disco_archivo" class="form-label">Nombre del Archivo</label>
                                            <input type="text" class="form-control" id="disco_archivo" name="disco_archivo" placeholder="Nombre del Archivo" value="{{ $cobro->disco_archivo }}">
                                            @error('disco_archivo')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="disco_ruta" class="form-label">Ruta Directorios</label>
                                            <input type="text" class="form-control" id="disco_ruta" name="disco_ruta" placeholder="Ruta Directorios" value="{{ $cobro->disco_ruta }}">
                                            @error('disco_ruta')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="disco_key" class="form-label">Key Seguridad</label>
                                            <input type="text" class="form-control" id="disco_key" name="disco_key" placeholder="Key Seguridad" value="{{ $cobro->disco_key }}">
                                            @error('disco_key')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="disco_clave" class="form-label">Contraseña</label>
                                            <input type="password" autocomplete="new-password" class="form-control" id="disco_clave" name="disco_clave" placeholder="Contraseña" value="{{ $cobro->disco_clave }}">
                                            @error('disco_clave')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
        
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="disco_nombre" class="form-label">Nombre del Espacio (S3)</label>
                                            <input type="text" class="form-control" id="disco_nombre" name="disco_nombre" placeholder="Nombre del Espacio" value="{{ $cobro->disco_nombre }}">
                                            @error('disco_nombre')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="disco_region" class="form-label">Región (S3)</label>
                                            <input type="text" class="form-control" id="disco_region" name="disco_region" placeholder="Región" value="{{ $cobro->disco_region }}">
                                            @error('disco_region')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="disco_url" class="form-label">URL (S3)</label>
                                            <input type="text" class="form-control" id="disco_url" name="disco_url" placeholder="URL" value="{{ $cobro->disco_url }}">
                                            @error('disco_url')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="imagenes" class="form-label">Incluye Imágenes?</label>
                                            <select class="form-select" name="imagenes" required>
                                                <option value="1" @selected($cobro->imagenes == "1")>SI</option>
                                                <option value="0" @selected($cobro->imagenes == "0")>NO</option>
                                            </select>
                                            @error('imagenes')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="imagenes_ruta" class="form-label">Ruta Imágenes</label>
                                            <input type="text" class="form-control" id="imagenes_ruta" name="imagenes_ruta" placeholder="imagenes/" value="{{$cobro->imagenes_ruta}}">
                                            @error('imagenes_ruta')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="row gy-4 mb-4">
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="aprobacion_importacion" class="form-label">Importación Requiere Aprobación</label>
                                            <select class="form-select" name="aprobacion_importacion">
                                                <option value="0" @selected($cobro->parametro->aprobacion_importacion == "0")>No</option>
                                                <option value="1" @selected($cobro->parametro->aprobacion_importacion == "1")>Si</option>
                                            </select>
                                            @error('aprobacion_importacion')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-4">
                                            <label for="observacion_importacion" class="form-label">Observación</label>
                                            <textarea class="form-control" rows="10" id="observacion_importacion" name="observacion_importacion" placeholder="Observación">{{$cobro->parametro->observacion_importacion}}</textarea>
                                            @error('observacion_importacion')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="agrupador_alto" class="form-label">Segmentación de Nóminas</label>
                                            <p>Nivel Alto</p>
                                            <input type="text" class="form-control" id="agrupador_alto" name="agrupador_alto" placeholder="Agrupador 1" value="{{$cobro->parametro->agrupador_alto}}">
                                            <br>
                                            <p>Nivel Medio</p>
                                            <input type="text" class="form-control" id="agrupador_medio" name="agrupador_medio" placeholder="Agrupador 1" value="{{$cobro->parametro->agrupador_medio}}">
                                            <br>
                                            <p>Nivel Bajo</p>
                                            <input type="text" class="form-control" id="agrupador_bajo" name="agrupador_bajo" placeholder="Agrupador 1" value="{{$cobro->parametro->agrupador_bajo}}">
                                            @error('agrupador_alto')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror                                            
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-2">
                                            <label for="agrupador_alto" class="form-label">Agrupadores</label>
                                            <input type="text" class="form-control" id="limite_descarga" name="limite_descarga" placeholder="Límite Descarga" value="{{$cobro->parametro->limite_descarga}}">
                                            @error('limite_descarga')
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
                            <button type="submit" class="btn btn-primary m-1">Actualizar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!--End::row-1 -->    
</x-app-layout>