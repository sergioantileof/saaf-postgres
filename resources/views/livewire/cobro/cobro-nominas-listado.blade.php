<div>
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


    <div class="card custom-card">
        <div class="row">
            <div class="my-3 px-4">
                @if(!empty($nominas))
                    <button class="btn btn-primary-light" wire:click="verContactos">Contactos</button>
                @else
                    <h6>No existen registros, comprueba la configuración de asignación de cartera.</h6>
                @endif
            </div>
        </div>

        <x-jet.msj-sesion />
    </div>

    <div class="row">
        @if(!empty($nominas))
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
        @endif
    </div>
@push('js')
<script>
    Livewire.on('abrir-modal', function(msj){
        if(msj.modal == 'detalle')
        {
            $('#detalleModal').modal('show');            
        }else{
            $('#formNuevoContactoModal').modal('show');
        }
    });
    Livewire.on('cerrar-modal', function(msj){
        if(msj.modal == 'detalle')
        {
            $('#detalleModal').modal('hide');            
        }else{
            $('#formNuevoContactoModal').modal('hide');
        }
    });
    Livewire.on('alerta', function(msj){
        Swal.fire('Mensaje', msj.titulo, 'info')
    });
</script>
@endpush
</div>