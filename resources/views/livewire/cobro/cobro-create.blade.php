<div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#crearUsuarioModal">Nueva Nómina</button>

    <div wire:ignore.self class="modal fade" id="crearUsuarioModal" tabindex="-1" aria-labelledby="crearUsuarioModal" data-bs-keyboard="false" aria-hidden="true">
        <!-- Scrollable modal -->
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="staticBackdropLabel2">
                        Crear Nueva Nómina
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form wire:submit.prevent="createCobro">
                    <input type="hidden" name="empresa_ide" value="{{ $empresa_ide }}" />
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-xl-12">
                                <div class="card custom-card">
                                    <div class="card-body p-0 product-checkout">
                                        <ul class="nav nav-tabs tab-style-2 d-sm-flex d-block border-bottom border-block-end-dashed" id="myTab1" role="tablist">
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link active" id="order-tab" data-bs-toggle="tab" data-bs-target="#datos-generales" type="button" role="tab" aria-controls="order-tab" aria-selected="true">
                                                    <i class="ri-tools-line me-2 align-middle"></i>Datos Generales</button>
                                            </li>
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link" id="confirmed-tab" data-bs-toggle="tab" data-bs-target="#reglas-negocio" type="button" role="tab" aria-controls="confirmed-tab" aria-selected="false">
                                                    <i class="ri-booklet-line me-2 align-middle"></i>Reglas</button>
                                            </li>
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link" id="shipped-tab" data-bs-toggle="tab" data-bs-target="#conexion" type="button" role="tab" aria-controls="shipped-tab" aria-selected="false">
                                                    <i class="ri-file-cloud-line me-2 align-middle"></i>Conexión</button>
                                            </li>
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link" id="delivered-tab" data-bs-toggle="tab" data-bs-target="#credenciales" type="button" role="tab" aria-controls="delivered-tab" aria-selected="false">
                                                    <i class="ri-lock-line me-2 align-middle"></i>Credenciales</button>
                                            </li>
                                        </ul>
                                        <div class="tab-content" id="myTabContent">
                                            <div class="tab-pane fade show active border-0 p-0" id="datos-generales" role="tabpanel" aria-labelledby="datos-generales" tabindex="0">
                                                <div class="p-4">
                                                    <p class="mb-1 fw-semibold text-muted op-5 fs-20">Datos Generales</p>
                                                    <div class="row gy-4 mb-4">
                                                        <div class="col-xl-6">
                                                            <div class="form-floating">
                                                                <input type="text" class="form-control" id="titulo" placeholder="Título" wire:model="titulo">
                                                                <label for="titulo">Título</label>
                                                                @error('titulo')
                                                                    <span class="text-danger">{{$message}}</span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-xl-6">
                                                            <div class="form-floating">
                                                                <input type="date" class="form-control" id="desde" placeholder="Desde" wire:model="desde">
                                                                <label for="desde">Desde</label>
                                                                @error('desde')
                                                                    <span class="text-danger">{{$message}}</span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-xl-6">
                                                            <div class="form-floating">
                                                                <input type="date" class="form-control" id="hasta" placeholder="Hasta" wire:model="hasta">
                                                                <label for="hasta">Hasta</label>
                                                                @error('hasta')
                                                                    <span class="text-danger">{{$message}}</span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-xl-6">
                                                            <div class="form-floating">
                                                                <select class="form-control" data-trigger wire:model="categoria" required>
                                                                    <option value="">Elegir...</option>
                                                                    <option value="campaña">Campaña</option>
                                                                    <option value="clientes-directos">Clientes Directos</option>
                                                                    <option value="colectivo">Colectivo Asegurados</option>
                                                                    <option value="colectivo-facturas">Colectivo Facturas</option>
                                                                    <option value="empresa">Empresa</option>
                                                                    <option value="empresa-apv">Empresa APV</option>
                                                                    <option value="generico">Genérico</option>
                                                                    <option value="individual">Individual</option>
                                                                    <option value="mandatos">Mandato Bancario</option>
                                                                    <option value="masivo">Masivo</option>
                                                                    <option value="pac">PAC</option>
                                                                    <option value="pat">PAT</option>
                                                                    <option value="recaudación">Recaudación</option>
                                                                    <option value="suscripcion">Suscripción</option>
                                                                    <option value="suscripcion-cliente">Suscribir Clientes</option>
                                                                </select>
                                                                <label for="categoria">Categoría</label>
                                                                @error('agrupa')
                                                                    <span class="text-danger">{{$message}}</span>
                                                                @enderror                                                                
                                                            </div>
                                                        </div>
                                                        <div class="col-xl-6">
                                                            <div class="form-floating">
                                                                <select class="form-control" data-trigger wire:model="agrupa" required>
                                                                    <option value="">Elegir...</option>
                                                                    <option value="si">Si</option>
                                                                    <option value="no">No</option>
                                                                </select>
                                                                <label for="agrupa">Agrupa</label>
                                                            @error('agrupa')
                                                                <span class="text-danger">{{$message}}</span>
                                                            @enderror
                                                            </div>
                                                        </div>  
                                                        <div class="col-xl-6">
                                                            <div class="form-floating">
                                                                <input type="text" class="form-control" id="reintento" placeholder="Reintentos" wire:model="reintento">
                                                                <label for="reintento">Reintento</label>
                                                                @error('reintento')
                                                                    <span class="text-danger">{{$message}}</span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-xl-6">
                                                            <div class="form-floating">
                                                                <input type="text" class="form-control" id="agrupa_por" placeholder="Agrupa Por" wire:model="agrupa_por">
                                                                <label for="agrupa_por">Agrupa Por</label>
                                                                @error('agrupa_por')
                                                                    <span class="text-danger">{{$message}}</span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-xl-6">
                                                            <div class="form-floating">
                                                                <select class="form-control" data-trigger wire:model="panel" required>
                                                                    <option value="">Elegir...</option>
                                                                    <option value="campaña">Campaña</option>
                                                                    <option value="campaña-cobranza">Campaña Cobranza</option>
                                                                    <option value="cobranza-recaudacion">Cobranza Recaudación</option>
                                                                    <option value="colectivo">Colectivo</option>
                                                                    <option value="colectivo-bajas">Colectivo Bajas</option>
                                                                    <option value="colectivo-preexistencias">Colectivo Preexistencias</option>
                                                                    <option value="conciliacion">Conciliación</option>
                                                                    <option value="empleador">Empleador</option>
                                                                    <option value="mandato">Mandatos</option>
                                                                    <option value="recaudacion">Recaudación</option>
                                                                    <option value="sponsor">Sponsor</option>
                                                                    <option value="suscripcion-cliente">Suscribir Cliente</option>
                                                                </select>
                                                                <label for="panel">Dashboard</label>
                                                            @error('panel')
                                                                <span class="text-danger">{{$message}}</span>
                                                            @enderror
                                                            </div>
                                                        </div>                                                                                                                 
                                                    </div>
                                                </div>
                                                <div class="px-4 py-3 border-top border-block-start-dashed d-sm-flex justify-content-between">
                                                    <button type="button" class="btn btn-success-light m-1" id="ir-a-reglas-negocios">Continuar a Reglas<i class="ri-booklet-line align-middle ms-2 d-inline-block"></i></button>
                                                </div>
                                            </div>
                                            <div class="tab-pane fade border-0 p-0" id="reglas-negocio" role="tabpanel" aria-labelledby="reglas-negocio" tabindex="0">
                                                <div class="p-4">
                                                    <div class="fs-15 fw-semibold d-sm-flex d-block align-items-center justify-content-between mb-3">
                                                        <div>Reglas de Negocio:</div>
                                                    </div>
                                                    <div class="row gy-4">
                                                        <div class="col-xl-6">
                                                            <div class="form-floating">
                                                                <select class="form-control" data-trigger wire:model="email_empresa" required>
                                                                    <option value="">Elegir...</option>
                                                                    <option value="0">NO</option>
                                                                    <option value="1">SI</option>
                                                                </select>
                                                                <label for="email_empresa">Envío Email Empresa</label>
                                                                @error('email_empresa')
                                                                    <span class="text-danger">{{$message}}</span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-xl-6">
                                                            <div class="form-floating">
                                                                <select class="form-control" data-trigger wire:model="email_cliente" required>
                                                                    <option value="">Elegir...</option>
                                                                    <option value="0">NO</option>
                                                                    <option value="1">SI</option>
                                                                </select>
                                                                <label for="email_cliente">Envío Email Cliente</label>
                                                                @error('email_cliente')
                                                                    <span class="text-danger">{{$message}}</span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-xl-6">
                                                            <div class="form-floating">
                                                                <select class="form-control" data-trigger wire:model="email_intermediario" required>
                                                                    <option value="">Elegir...</option>
                                                                    <option value="0">NO</option>
                                                                    <option value="1">SI</option>
                                                                </select>
                                                                <label for="email_intermediario">Envío Email Intermediario</label>
                                                                @error('email_intermediario')
                                                                    <span class="text-danger">{{$message}}</span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-xl-6">
                                                            <div class="form-floating">
                                                                <select class="form-control" data-trigger wire:model="actualiza_cartera" required>
                                                                    <option value="">Elegir...</option>
                                                                    <option value="0">NO</option>
                                                                    <option value="1">SI</option>
                                                                </select>
                                                                <label for="actualiza_cartera">Requiere Actualización de Cartera</label>
                                                                @error('actualiza_cartera')
                                                                    <span class="text-danger">{{$message}}</span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-xl-6">
                                                            <div class="form-floating">
                                                                <input type="text" class="form-control" id="plazo_sla" placeholder="Plazo SLA" wire:model="plazo_sla">
                                                                <label for="plazo_sla">Plazo SLA (Días)</label>
                                                                @error('plazo_sla')
                                                                    <span class="text-danger">{{$message}}</span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-xl-6">
                                                            <div class="form-floating">
                                                                <input type="text" class="form-control" id="plazo_vencimiento" placeholder="Plazo Vencimiento" wire:model="plazo_vencimiento">
                                                                <label for="plazo_vencimiento">Plazo Vencimiento (Días)</label>
                                                                @error('plazo_vencimiento')
                                                                    <span class="text-danger">{{$message}}</span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-xl-6">
                                                            <div class="form-floating">
                                                                <input type="text" class="form-control" id="tipo_documento" placeholder="Tipo Documento" wire:model="tipo_documento">
                                                                <label for="tipo_documento">Tipo Documento</label>
                                                                @error('tipo_documento')
                                                                    <span class="text-danger">{{$message}}</span>
                                                                @enderror
                                                            </div>
                                                        </div>                                                        
                                                        <div class="col-xl-6">
                                                            <div class="form-floating">
                                                                <select class="form-control" data-trigger wire:model="recauda" required>
                                                                    <option value="">Elegir...</option>
                                                                    <option value="0">NO</option>
                                                                    <option value="1">SI</option>
                                                                </select>
                                                                <label for="recauda">Nómina de Recaudación</label>
                                                                @error('recauda')
                                                                    <span class="text-danger">{{$message}}</span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-xl-6">
                                                            <div class="form-floating">
                                                                <select class="form-control" data-trigger wire:model="cobro_acumulado" required>
                                                                    <option value="">Elegir...</option>
                                                                    <option value="0">NO</option>
                                                                    <option value="1">SI</option>
                                                                </select>
                                                                <label for="cobro_acumulado">Cobro Acumulado</label>
                                                                @error('cobro_acumulado')
                                                                    <span class="text-danger">{{$message}}</span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-xl-6">
                                                            <div class="form-floating">
                                                                <select class="form-control" data-trigger wire:model="agrupa_cobro" required>
                                                                    <option value="">Elegir...</option>
                                                                    <option value="1">No Agrupar</option>
                                                                    <option value="2">Rut</option>
                                                                    <option value="3">Rut y Póliza/Contrato</option>
                                                                </select>
                                                                <label for="agrupa_cobro">Agrupar Cobros</label>
                                                                @error('agrupa_cobro')
                                                                    <span class="text-danger">{{$message}}</span>
                                                                @enderror
                                                            </div>
                                                        </div>                                                        
                                                        <div class="col-xl-6">
                                                            <div class="form-floating">
                                                                <select class="form-control" data-trigger wire:model="imagenes">
                                                                    <option value="">Elegir...</option>
                                                                    <option value="1">SI</option>
                                                                    <option value="0">NO</option>
                                                                </select>
                                                                <label for="imagenes">Utiliza Imágenes</label>
                                                                @error('imagenes')
                                                                    <span class="text-danger">{{$message}}</span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-xl-6">
                                                            <div class="form-floating">
                                                                <input type="text" class="form-control" id="imagenes_ruta" placeholder="Ruta de Imágenes" wire:model="imagenes_ruta">
                                                                <label for="imagenes_ruta">Ruta de Imágenes</label>
                                                                @error('imagenes_ruta')
                                                                    <span class="text-danger">{{$message}}</span>
                                                                @enderror
                                                            </div>
                                                        </div>                                                        
                                                    </div>
                                                </div>
                                                <div class="px-4 py-3 border-top border-block-start-dashed d-sm-flex justify-content-between">
                                                    <button type="button" class="btn btn-danger-light m-1" id="volver-a-datos-generales"><i class="ri-tools-line me-2 align-middle d-inline-block"></i>Volver a Datos Generales</button>
                                                    <button type="button" class="btn btn-success-light m-1" id="ir-a-conexiones">Continuar a Conexión<i class="ri-file-cloud-line align-middle ms-2 d-inline-block"></i></button>
                                                </div>
                                            </div>
                                            <div class="tab-pane fade border-0 p-0" id="conexion" role="tabpanel" aria-labelledby="conexion" tabindex="0">
                                                <div class="p-4">
                                                    <div class="fs-15 fw-semibold d-sm-flex d-block align-items-center justify-content-between mb-3">
                                                        <div>Conexión:</div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="card-header">
                                                            <div class="card-title">
                                                                Importar Entrada
                                                            </div>
                                                        </div>

                                                        <div class="row">
                                                            <div class="col-xl-4">
                                                                <div class="form-floating">
                                                                    <select class="form-control" data-trigger wire:model="importar" required>
                                                                        <option value="">Elegir...</option>
                                                                        <option value="s3">AWS - S3</option>
                                                                        <option value="upload">Upload</option>
                                                                        <option value="api">Api</option>
                                                                        <option value="robot">Robot</option>
                                                                        <option value="sftp">Sftp</option>
                                                                        <option value="arch-api">Upload-Api</option>
                                                                    </select>
                                                                    <label for="importar">Importar</label>
                                                                    @error('importar')
                                                                        <span class="text-danger">{{$message}}</span>
                                                                    @enderror
                                                                </div>
                                                            </div>
                                                            <div class="col-xl-4">
                                                                <div class="form-floating">
                                                                    <select class="form-control" data-trigger wire:model="importar_formato" required>
                                                                        <option value="">Elegir...</option>
                                                                        <option value="excel">Excel</option>
                                                                        <option value="csv">CSV</option>
                                                                        <option value="txt">TXT</option>
                                                                    </select>
                                                                    <label for="importar_formato">Formato</label>
                                                                    @error('importar_formato')
                                                                        <span class="text-danger">{{$message}}</span>
                                                                    @enderror
                                                                </div>
                                                            </div>
                                                            <div class="col-xl-4">
                                                                <div class="form-floating">
                                                                    <select class="form-control" data-trigger wire:model="importar_delimitador" required>
                                                                        <option value="">Elegir...</option>
                                                                        <option value="punto coma">Punto Coma</option>
                                                                        <option value="coma">Coma</option>
                                                                        <option value="ancho fijo">Ancho Fijo</option>
                                                                    </select>
                                                                    <label for="importar_delimitador">Delimitador</label>
                                                                    @error('importar_delimitador')
                                                                        <span class="text-danger">{{$message}}</span>
                                                                    @enderror
                                                                </div>
                                                            </div>                                                                                                                        
                                                        </div>
                                                        <div class="card-header">
                                                            <div class="card-title">
                                                                Importar Respuestas
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                                <div class="col-xl-4">
                                                                    <div class="form-floating">
                                                                        <select class="form-control" data-trigger wire:model="respuesta" required>
                                                                            <option value="">Elegir...</option>
                                                                            <option value="s3">AWS - S3</option>
                                                                            <option value="upload">Upload</option>
                                                                            <option value="api">Api</option>
                                                                            <option value="robot">Robot</option>
                                                                            <option value="sftp">Sftp</option>
                                                                            <option value="arch-api">Upload-Api</option>
                                                                        </select>
                                                                        <label for="respuesta">Importar Respuesta</label>
                                                                        @error('respuesta')
                                                                            <span class="text-danger">{{$message}}</span>
                                                                        @enderror
                                                                    </div>
                                                                </div>
                                                                <div class="col-xl-4">
                                                                    <div class="form-floating">
                                                                        <select class="form-control" data-trigger wire:model="respuesta_formato" required>
                                                                            <option value="">Elegir...</option>
                                                                            <option value="excel">Excel</option>
                                                                            <option value="csv">CSV</option>
                                                                            <option value="txt">TXT</option>
                                                                        </select>
                                                                        <label for="respuesta_formato">Formato Respuesta</label>
                                                                        @error('respuesta_formato')
                                                                            <span class="text-danger">{{$message}}</span>
                                                                        @enderror
                                                                    </div>
                                                                </div>
                                                                <div class="col-xl-4">
                                                                    <div class="form-floating">
                                                                        <select class="form-control" data-trigger wire:model="respuesta_delimitador" required>
                                                                            <option value="">Elegir...</option>
                                                                            <option value="punto coma">Punto Coma</option>
                                                                            <option value="coma">Coma</option>
                                                                            <option value="ancho fijo">Ancho Fijo</option>
                                                                        </select>
                                                                        <label for="respuesta_delimitador">Delimitador Respuesta</label>
                                                                        @error('respuesta_delimitador')
                                                                            <span class="text-danger">{{$message}}</span>
                                                                        @enderror
                                                                    </div>
                                                                </div>                                                                                                                        
                                                            </div>

                                                        </div>
                                                </div>
                                                <div class="px-4 py-3 border-top border-block-start-dashed d-sm-flex justify-content-between">
                                                    <button type="button" class="btn btn-danger-light m-1" id="volver-a-reglas-negocio"><i class="ri-booklet-line me-2 align-middle d-inline-block"></i>Volver a Reglas</button>
                                                    <button type="button" class="btn btn-success-light m-1" id="ir-a-credenciales">Continuar a Credenciales<i class="ri-lock-line align-middle ms-2 d-inline-block"></i></button>
                                                </div>
                                            </div>
                                            <div class="tab-pane fade border-0 p-0" id="credenciales" role="tabpanel" aria-labelledby="credenciales" tabindex="0">
                                                <div class="p-4">
                                                    <div class="fs-15 fw-semibold d-sm-flex d-block align-items-center justify-content-between mb-3">
                                                        <div>Credenciales:</div>
                                                    </div>
                                                    <div class="row gy-4">
                                                        <div class="col-xl-6">
                                                            <div class="form-floating">
                                                                <input type="text" class="form-control" id="disco_archivo" placeholder="Nombre del Archivo" wire:model="disco_archivo">
                                                                <label for="plazo_sla">Nombre del Archivo</label>
                                                                @error('disco_archivo')
                                                                    <span class="text-danger">{{$message}}</span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-xl-6">
                                                            <div class="form-floating">
                                                                <input type="text" class="form-control" id="disco_ruta" placeholder="Ruta del Archivo" wire:model="disco_ruta">
                                                                <label for="plazo_sla">Ruta del Archivo</label>
                                                                @error('disco_ruta')
                                                                    <span class="text-danger">{{$message}}</span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-xl-6">
                                                            <div class="form-floating">
                                                                <input type="text" class="form-control" id="disco_key" placeholder="Key Seguridad / Host" wire:model="disco_key">
                                                                <label for="disco_key">Key Seguridad / Host</label>
                                                                @error('disco_key')
                                                                    <span class="text-danger">{{$message}}</span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-xl-6">
                                                            <div class="form-floating">
                                                                <input type="password" class="form-control" id="disco_clave" placeholder="Contraseña" wire:model="disco_clave">
                                                                <label for="disco_clave">Contraseña</label>
                                                                @error('disco_clave')
                                                                    <span class="text-danger">{{$message}}</span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-xl-6">
                                                            <div class="form-floating">
                                                                <input type="text" class="form-control" id="disco_nombre" placeholder="Nombre del Espacio" wire:model="disco_nombre">
                                                                <label for="disco_nombre">Nombre del Espacio</label>
                                                                @error('disco_nombre')
                                                                    <span class="text-danger">{{$message}}</span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-xl-6">
                                                            <div class="form-floating">
                                                                <input type="text" class="form-control" id="disco_region" placeholder="Región" wire:model="disco_region">
                                                                <label for="disco_region">Región</label>
                                                                @error('disco_region')
                                                                    <span class="text-danger">{{$message}}</span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-xl-6">
                                                            <div class="form-floating">
                                                                <input type="text" class="form-control" id="disco_url" placeholder="URL" wire:model="disco_url">
                                                                <label for="disco_url">URL</label>
                                                                @error('disco_url')
                                                                    <span class="text-danger">{{$message}}</span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>                                                    
                                                </div>
                                                <div class="px-4 py-3 border-top border-block-start-dashed d-sm-flex justify-content-between">
                                                    <button type="button" class="btn btn-danger-light m-1" id="volver-a-conexion"><i class="ri-file-cloud-line me-2 align-middle d-inline-block"></i>Volver a Conexión</button>
                                                </div>                                                
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary" wire:click="createCobro" wire:loading.attr="disabled" wire:target="createCobro" >Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @push('js')
    <script>
        Livewire.on('cerrar-modal', function(msj){
            $('#crearUsuarioModal').modal('hide');
        });
        Livewire.on('alerta', function(msj){
            Swal.fire('Mensaje', msj.titulo, 'info')
        });
        document.getElementById("ir-a-reglas-negocios").onclick= ()=>{
            document.getElementById("confirmed-tab").click()
        }

        document.getElementById("ir-a-conexiones").onclick= ()=>{
            document.getElementById("shipped-tab").click()
        }
        
        document.getElementById("ir-a-credenciales").onclick= ()=>{
            document.getElementById("delivered-tab").click()
        }      

        document.getElementById("volver-a-datos-generales").onclick= ()=>{
            document.getElementById("order-tab").click()
        }

        document.getElementById("volver-a-reglas-negocio").onclick= ()=>{
            document.getElementById("confirmed-tab").click()
        }

        document.getElementById("volver-a-conexion").onclick= ()=>{
            document.getElementById("shipped-tab").click()
        }



  
    </script>
    @endpush
</div>