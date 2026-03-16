<div>
<style>
    .custom-scrollbar {
        height: 500px; /* Altura del div */
        overflow-y: auto; /* Scroll vertical */
    }

    /* Cambiar el color de la barra (solo navegadores Webkit: Chrome, Safari, Edge) */
    .custom-scrollbar::-webkit-scrollbar {
        width: 8px; /* Ancho de la barra */
    }

    .custom-scrollbar::-webkit-scrollbar-track {
        background: #333335; /* Color del fondo de la barra */
        border-radius: 10px;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #7e7d7d; /* Color de la barra (ej: azul Bootstrap) */
        border-radius: 10px;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: #7e7d7d; /* Color al pasar el mouse */
    }
</style>    
    <div wire:ignore.self class="modal fade" id="detalleModal" tabindex="-1" aria-labelledby="detalleModalLabel" aria-hidden="true">
        <!-- Scrollable modal -->
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="detalleModalLabel">
                        Contactos
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                @if(!empty($contactos))
                    <div class="modal-body">
                        <div class="row text-left text-bold text-success pt-2 m-4 border">
                            <div class="row mx-1">
                                <table id="tabla-paginada" class="table table-bordered text-nowrap" style="width:100%;">
                                    <thead>
                                        <tr>
                                            <th>Código</th>
                                            <th>Nombre</th>
                                            <th>Valor</th>
                                            <th>Monto</th>
                                            <th>Estado</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($contactos as $contacto)
                                        <tr>
                                            <th>{{$contacto->codigo }}</th>
                                            <td>{{ucwords($contacto->nombre) }}</td>
                                            <td>{{$contacto->valor }}</td>
                                            <td>{{ucwords($contacto->tipo) }}</td>
                                            <td>{{ucwords($contacto->estado->titulo) }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="modal-footer d-flex justify-content-between">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                            <button type="button" class="btn btn-success" wire:click="formAgregarContactos">Nuevo Contacto</button>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="formNuevoContactoModal" tabindex="-1" aria-labelledby="formNuevoContactoModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formNuevoContactoModalLabel">
                        Crear nuevo contacto
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="createContacto">
                    <div class="modal-body">
                        <div class="col-xl-12 my-2">
                            <label for="cliente_id" class="form-label">Rut</label>
                            <select class="form-select" name="cliente_id" wire:model="cliente_id">
                                <option>Elegir...</option>
                                @foreach($clientes as $cliente)
                                    <option value="{{$cliente->id}}">{{ucwords($cliente->nombres)}}</option>
                                @endforeach
                            </select>
                            @error('tipo')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 my-2">
                            <label for="codigo" class="form-label">Código</label>
                            <select class="form-select" name="codigo" wire:model="codigo">
                                <option>Elegir...</option>
                                @foreach($codigosDeuda as $codigoDeuda)
                                    <option value="{{$codigoDeuda->codigo}}">{{ucwords($codigoDeuda->codigo)}}</option>
                                @endforeach
                            </select>
                            @error('codigo')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 my-2">
                            <label for="nombre" class="form-label">Nombres</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Nombres" wire:model="nombre">
                            @error('nombre')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 my-2">
                            <label for="tipo" class="form-label">Tipo Contacto</label>
                            <select class="form-select" aria-label="Default select example" name="tipo" wire:model="tipo">
                                <option>Elegir...</option>
                                <option value="email">Email</option>
                                <option value="celular">Celular</option>
                                <option value="teléfono">Teléfono</option>
                            </select>
                            @error('tipo')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="col-xl-12 my-2">
                            <label for="valor" class="form-label">Valor (Email, Celular o Teléfono Fijo)</label>
                            <input type="text" class="form-control" id="valor" name="valor" placeholder="Valor" wire:model="valor">
                            @error('valor')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary" wire:click="createContacto" wire:loading.attr="disabled" wire:target="createContacto" >Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- INICIO MODAL -->
    <div wire:ignore.self class="modal fade" id="formAprobarRechazarModal" tabindex="-1" aria-labelledby="formAprobarRechazarModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formAprobarRechazarModalLabel">
                        Haz seleccionado {{count($debitosIds)}} 
                        @if(count($debitosIds) > 1)
                        registros
                        @elseif(count($debitosIds) == 1)
                        registro
                        @endif
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="ejecutarPago">
                    <div class="modal-body">
                        <p class="my-2">
                            {{$textoExplicativo}}
                        </p>
                        <hr class="my-3" style="border: 1px solid black;" />
                        <div class="row m-3">
                            <label for="estadoDebito" class="form-label">Estado</label>
                            <select class="form-select" wire:model="estadoDebito">
                                <option value="">Elegir...</option>
                                <option value="aprobado">Aprobado</option>
                                <option value="rechazado">Rechazado</option>
                            </select>
                        </div>

                        <div class="row m-3">
                            <label for="observacion" class="form-label">Observación</label>
                            <textarea class="form-control" wire:model="observacion" rows="5"></textarea>
                        </div>
                    
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary-light" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary-light" wire:click="ejecutarAprobarRechazar" wire:loading.attr="disabled" wire:target="ejecutarAprobarRechazar">Cambiar Estado</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- FIN MODAL -->

    <!-- INICIO MODAL -->
    <div wire:ignore.self class="modal fade" id="formAccionMasivaImportar" tabindex="-1" aria-labelledby="formAccionMasivaImportarLabel" data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formAccionMasivaImportarLabel">
                        Sube el archivo Excel
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="procesoAccionMasivaImportar">
                    <div class="modal-body">
                        <p class="my-2">
                            Debes subir un archivo excel que no pese más de 3 MB
                        </p>
                        <div class="row m-3">

                            <label for="excel" class="form-label">Archivo</label>
                            <input class="form-control form-control-lg" type="file" wire:model="excel" onclick="fnDeleteArrayErrores()">
                            @error('excel')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-12" wire:loading wire:target="excel">
                                <p class="text-success text-center">
                                    Subiendo archivo...
                                </p>
                            </div>

                            <div class="col-12" wire:loading wire:target="procesoAccionMasivaImportar">
                                <p class="text-success text-center">
                                    Procesando archivo...
                                </p>
                            </div>
                        </div>


                        @if(!empty($errores))
                            <div class="row m-2" wire:loading.remove id="contenedorErrores">
                                <div class="col-12">
                                    <h6 class="text-danger">
                                        Se detectaron {{count($errores)}} errores de validación 
                                    </h6>
                                    <div class="row @if(count($errores) > 10) custom-scrollbar @endif">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Fila</th>
                                                    <th>Campo</th>
                                                    <th>Errores</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($errores as $erro)
                                                <tr>
                                                    <td>{{$erro['row']}}</td>
                                                    <td>{{$erro['attribute']}}</td>
                                                    <td>
                                                        @foreach($erro['errors'] as $err)
                                                            {{ $err }}<br>
                                                        @endforeach
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="row border">
                            <div class="col-12 mx-2 my-4">
                                <p class="text-success">
                                    Formato archivo Excel a importar
                                </p>
                                <table class="table table-bordered">
                                    <thead>
                                        <tr class="text-center">
                                            <th>A</th>
                                            <th>B</th>
                                            <th>C</th>
                                            <th>D</th>
                                            <th>E</th>
                                            <th>F</th>
                                            <th>G</th>
                                            <th>H</th>
                                            <th>I</th>
                                        </tr>
                                        <tr>
                                            <th>Código</th>
                                            <th>Contrato</th>
                                            <th>Rut</th>
                                            <th>Período</th>
                                            <th>Vencimiento</th>
                                            <th>Razón Social</th>
                                            <th>Total</th>
                                            <th>Estado</th>
                                            <th>Observación</th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer d-flex justify-content-between">
                        <button type="button" class="btn btn-secondary-light" data-bs-dismiss="modal">Cerrar</button>
                        @if($excel)
                        {{-- {{ $excel->temporaryUrl() }} --}}
                            <button type="button" class="btn btn-primary-light" wire:click="procesoAccionMasivaImportar" wire:loading.attr="disabled" wire:target="procesoAccionMasivaImportar">Procesar Archivo</button>
                        @endif                        
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- FIN MODAL -->    

    <div class="row">
        @if(!empty($nominas))

            @if( $showGrilla === false )

                <div class="row">
                    <div class="my-3 px-4">
                        @if( $showGrilla === false )
                            <button class="btn btn-primary-light" wire:click="verContactos">Contactos</button>
                        @endif
                        <br>
                        <x-jet.msj-sesion />
                   </div>
                </div>

                @foreach($nominas as $nomina)
                    <div class="col-xl-6 col-xxl-3 col-lg-6 col-md-6 col-sm-12">
                        <div class="card custom-card">
                            <div class="card-header d-block">
                                <div class="d-sm-flex d-block align-items-center">
                                    <div class="flex-fill">
                                        <span class="fs-14 fw-semibold">{{ App\Helpers\Fechas::getfechaMesAnio($nomina->periodo) }}</span>
                                        <span class="d-block text-success">$ {{ number_format($nomina->total, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="flex-fill text-sm-center">
                                        <span class="fs-14 fw-semibold">Rut</span>
                                        <span class="d-sm-block">{{ $nomina->rut }}</span>
                                    </div>
                                    <div class="text-sm-center">
                                        <span class="fs-14 fw-semibold">Póliza</span>
                                        <span class="d-sm-block">{{ $nomina->poliza }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="orders-delivery-address">
                                        <p class="mb-1 fw-semibold">Empresa</p>
                                        <p class="text-muted mb-0">
                                            {{ ucwords($nomina->razon_social) }}
                                        </p>
                                    </div>
                                </div>
                                @php
                                $archivo = DB::table("documentos")->where("documentos.rut", "=", $nomina->rut)
                                                    ->where("documentos.parametro1", "=", $nomina->poliza)
                                                    ->where("documentos.parametro3", "=", $nomina->periodo)
                                                    ->first();
                                @endphp
                                <div class="d-flex align-items-center">
                                    <div class="orders-delivery-address mt-2">
                                        <p class="mb-1 fw-semibold">Archivo</p>
                                        <p class="text-muted mb-0">
                                            @if(!empty($archivo))
                                                {{ucwords($archivo->titulo)}}
                                            @endif
                                        </p>
                                    </div>
                                </div>
                                @php
                                $emails = DB::table("envio_emails")->where("envio_emails.rut", "=", $nomina->rut)
                                                ->where("envio_emails.parametro4", "=", $nomina->poliza)
                                                ->where("envio_emails.parametro2", "=", str_replace("-", "", $nomina->periodo))
                                                ->get();
                            @endphp
                            <div class="d-flex align-items-center">
                                <div class="orders-delivery-address1 mt-2">
                                    <p class="mb-1 fw-semibold">Envíos Emails</p>
                                        @if(!empty($emails))
                                            @foreach($emails as $email)
                                                <p class="text-muted mb-0">
                                                    {{ $email->email }} - <span class="badge bg-success-transparent">{{ App\Helpers\Fechas::getfechaCompleta($email->fecha, "corto") }}</span>
                                                </p>
                                            @endforeach
                                        @endif
                                </div>
                            </div>
                            </div>
                            <div class="card-footer d-sm-flex d-block align-items-center justify-content-between">
                                <div class="m-2 mt-sm-0 mt-2">
                                    @if(!empty($archivo))
                                        <a href="{{ route('subnominas.descarga', $archivo->id) }}" class="btn btn-sm btn-primary-light">
                                            <i class="ri-download-2-line align-middle me-2 d-inline-block"></i> Descargar
                                        </a>
                                    @endif
                                </div>
                                <div class="m-2 mt-sm-0 mt-2">
                                    @if(!empty($nomina->rut) && !empty($nomina->poliza) && !empty($nomina->periodo))
                                        <a href="{{route('cobros.detalles', [$nomina->rut, $nomina->poliza, $nomina->periodo])}}" class="btn btn-sm btn-danger-light">Detalle</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

            @elseif( $showGrilla === true )

               <div class="card custom-card">

                    <div class="row">
                        <div class="my-3 px-4">
                            <x-jet.msj-sesion />
                        </div>
                    </div>

                    <div class="row m-2 px-2 border">
                        <div class="col-xl-2 my-2">
                            <label for="estadoFiltro" class="form-label">Estado</label>
                            <select class="form-select" wire:model="estadoFiltro">
                                <option value="">Elegir...</option>
                                <option value="pendiente">Pendiente</option>
                                <option value="aprobado">Aprobado</option>
                                <option value="rechazado">Rechazado</option>
                            </select>
                        </div>
                        <div class="col-xl-2 my-2">
                            <label for="periodoFiltro" class="form-label">Periodo</label>
                            <input type="date" class="form-control" placeholder="Periodo" wire:model="periodoFiltro">
                        </div>                        
                        <div class="col-xl-2 my-2">
                            <label for="rutFiltro" class="form-label">Rut</label>
                            <input type="text" class="form-control" placeholder="Rut" wire:model="rutFiltro">
                        </div>
                        <div class="col-xl-2 my-2">
                            <label for="montoFiltro" class="form-label">Monto</label>
                            <input type="text" class="form-control" placeholder="Monto" wire:model="montoFiltro">
                        </div>
                        <div class="col-xl-4 my-2 pt-4">
                            <button type="button" class="btn btn-primary-light m-2" wire:click="procesarFiltro" wire:loading.class="opacity-50" wire:loading.attr="disabled" wire:target="procesarFiltro">Filtrar</button>
                            <button type="button" class="btn btn-warning-light m-2" wire:click="formAccionMasiva" wire:loading.class="opacity-50" wire:loading.attr="disabled" wire:target="formAccionMasiva">Acción Masiva</button>
                            <button type="button" class="btn btn-success-light m-2" wire:click="accionMasivaExportar" wire:loading.class="opacity-50" wire:loading.attr="disabled" wire:target="accionMasivaExportar"><i class="ri-folder-download-fill"></i> Exportar</button>
                            {{-- <button type="button" class="btn btn-secondary-light m-2" wire:click="formAccionMasivaImportar" wire:loading.class="opacity-50" wire:loading.attr="disabled" wire:target="formAccionMasivaImportar"><i class="ri-file-excel-2-fill"></i> Importar</button> --}}
                            <button type="button" class="btn btn-secondary-light m-2" data-bs-toggle="modal" data-bs-target="#formAccionMasivaImportar"><i class="ri-folder-upload-fill"></i> Importar</button>
                        </div>
                    </div>

                    <div class="row my-3 px-4">
                        <div class="table-responsive">
                            <table class="table text-nowrap table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>&nbsp;</th>
                                        <th>Póliza</th>
                                        <th>Rut</th>
                                        <th>Período</th>
                                        <th>Razón Social</th>
                                        <th>Total</th>
                                        <th>Archivo</th>
                                        <th>Emails</th>
                                        <th>Estado</th>
                                        <th>Detalle</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($nominas as $nomina)
                                        <tr scope="row">
                                            <td>
                                                @if( $nomina->estado == "pendiente" )
                                                    <input type="checkbox" class="form-checbox" value="{{$nomina->id}}" wire:model="debitosIds">
                                                @endif
                                            </td>
                                            <td>{{ $nomina->poliza }}</td>
                                            <td>{{ $nomina->rut }}</td>
                                            <td>{{App\Helpers\Fechas::getfechaMesAnio($nomina->periodo)}}</td>
                                            <td>{{ $nomina->razon_social }}</td>
                                            <td>{{ number_format($nomina->total, 0, ',', '.') }}</td>
                                            <td>
                                                @php
                                                $archivo = DB::table("documentos")->where("documentos.rut", "=", $nomina->rut)->where("documentos.parametro1", "=", $nomina->poliza)
                                                                    ->where("documentos.parametro3", "=", $nomina->periodo)->first();
                                                @endphp
                                                <p class="text-muted mb-0">
                                                    @if(!empty($archivo))
                                                        {{ucwords($archivo->titulo)}}
                                                        <br>
                                                        <a href="{{ route('subnominas.descarga', $archivo->id) }}" class="btn btn-sm btn-primary-light">
                                                            <i class="ri-download-2-line align-middle me-2 d-inline-block"></i> Descargar
                                                        </a>                                                        
                                                    @endif
                                                </p>
                                            </td>
                                            <td>
                                                @php
                                                $emails = DB::table("envio_emails")->where("envio_emails.rut", "=", $nomina->rut)->where("envio_emails.parametro4", "=", $nomina->poliza)
                                                                ->where("envio_emails.parametro2", "=", str_replace("-", "", $nomina->periodo))->get();
                                                @endphp
                                                @if(!empty($emails))
                                                    @foreach($emails as $email)
                                                        <p class="text-muted mb-0">
                                                            {{ $email->email }} - <span class="badge bg-success-transparent">{{ App\Helpers\Fechas::getfechaCompleta($email->fecha, "corto") }}</span>
                                                        </p>
                                                    @endforeach
                                                @endif
                                            </td>
                                            <td>{{ucwords($nomina->estado)}}</td>
                                            <td>
                                                @if(!empty($nomina->rut) && !empty($nomina->poliza) && !empty($nomina->periodo) )
                                                    <a href="{{route('cobros.detalles', [$nomina->rut, $nomina->poliza, $nomina->periodo])}}" class="btn btn-sm btn-danger-light">Detalle</a>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            @if( $nominas->hasPages())
                                <div class="row pt-3">{{ $nominas->links() }}</div>
                            @endif
                        </div>
                    </div>
               </div>

            @endif

        @else

            <div class="card custom-card">
                <div class="row m-2 px-2 border">
                    <div class="col-xl-2 my-2">
                        <h6>No existen registros, comprueba la configuración de asignación de cartera.</h6>
                    </div>
                </div>
            </div>
               
        @endif
    </div>
@push('js')
<script>
    Livewire.on('modal', function(obj){
        $('#'+obj.id).modal(obj.estado);            
    });    
    Livewire.on('alerta', function(msj){
        Swal.fire('Mensaje', msj.titulo, msj.icono)
    });

    function fnDeleteArrayErrores()
    {
        const elemento = document.getElementById('contenedorErrores');
        if(elemento)
        {
            elemento.innerHTML = '';
            @this.errores = [];
        }
    }
</script>
@endpush
</div>