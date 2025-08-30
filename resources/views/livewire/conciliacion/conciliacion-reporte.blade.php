<div>
    <!-- Start:: row-4 -->
    <div class="row">
        <div class="col-xl-12">
            <!--<form>-->
                <div class="card custom-card">
                    <div class="row">
                        <div class="d-flex justify-content-between m-1 p-1 border">
                            <div class="col-11" >
                                <div class="row">
                                    <div class="d-flex justify-content-end">
                                        <div class="col-9 pt-3">
                                            <span class="px-2">
                                                <button type="button" class="btn btn-primary-light mb-1" data-bs-toggle="modal" data-bs-target="#formModalFiltro">Filtro Avanzado</button>
                                            </span>
                                            <span class="px-2">
                                                <button type="button" class="btn btn-success-light mb-1" wire:click="exportarExcel" wire:loading.class="opacity-50" wire:loading.attr="disabled">Exportar</button>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="tableConciliaciones1" class="table text-nowrap table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>
                                            <input type="text" wire:model.live="rut" name="rut" class="form-control" placeholder="Ingresar Rut" size="5">
                                        </th>
                                        <th>
                                            <select class="form-select" wire:model.live="bancoAbreviado">
                                                <option value="" selected>Elegir Banco...</option>
                                                    @foreach($infoBancos as $infoBanco)
                                                    <option value="{{ $infoBanco->abreviado }}">{{ ucwords($infoBanco->abreviado) }}</option>
                                                    @endforeach
                                            </select>
                                        </th>
                                        <th>                                        
                                            <select class="form-select" wire:model.live="cta_cte">
                                            <option value="" selected>Elegir Cuenta...</option>
                                                @foreach($infoCuentas as $infoCuenta)
                                                <option value="{{ $infoCuenta->cta_cte }}">{{ ucwords($infoCuenta->cta_cte) }}</option>
                                                @endforeach
                                            </select>
                                        </th>
                                        <th><input type="date" wire:model.live="fecha" name="fecha" class="form-control" placeholder="Elegir Fecha"></th>
                                        <th><input type="text" wire:model.live="monto" name="monto" class="form-control" placeholder="Ingresar Monto" size="5"></th>
                                        <th><input type="text" wire:model.live="glosa" name="glosa" class="form-control" placeholder="Ingresar Glosa" size="10"></th>
                                        <th>
                                            <select class="form-select" wire:model.live="cargo_abono">
                                                <option value="" selected>Elegir...</option>
                                                <option value="A">Abono</option>
                                                <option value="C">Cargo</option>
                                            </select>
                                        </th>
                                        <th>
                                            <select class="form-select" wire:model.live="estado">
                                            <option value="" selected>Elegir...</option>
                                                @foreach($infoEstados as $infoEstado)
                                                <option value="{{ $infoEstado->id }}">{{ ucwords($infoEstado->titulo) }}</option>
                                                @endforeach
                                            </select>
                                        </th>
                                    </tr>
                                    <tr>
                                        <th>Rut</th>
                                        <th>Banco</th>
                                        <th>Cta. Cte.</th>
                                        <th>Fecha</th>
                                        <th>Monto</th>
                                        <th>Glosa</th>
                                        <th>Estado</th>
                                        <th>Usuario</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($creditos as $credito)
                                        <tr scope="row">
                                            <td>{{ $credito->rut }}</td>
                                            <td>{{ ucwords($credito->abreviado) }}</td>
                                            <td>{{ $credito->cta_cte }}</td>
                                            <td>{{ $credito->fecha }}</td>
                                            <td>{{ number_format($credito->monto, 0, ',', '.') }}</td>
                                            <td>{{ $credito->descripcion_movimiento }}</td>
                                            <td><span class="badge bg-success-transparent font-weight-bold">{{ ucwords($credito->titulo) }}</span></td>
                                            <td>{{ ucwords($credito->user->name) }} {{ ucwords($credito->user->lastname) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            @if( $creditos->hasPages())
                                <div class="row pt-3">{{ $creditos->links() }}</div>
                            @endif
                        </div>
                    </div>
                </div>
            <!--</form>-->
        </div>
    </div>
    <!-- End:: row-4 -->

    <div class="modal fade" id="formModalFiltro" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Filtros</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>
                        Configura la búsqueda avanzada
                    </p>
                    <form wire:submit.prevent="filtroAvanzado">
                        <div class="row">
                            <div class="col-3 mb-3">
                                <label for="fecha_fin" class="form-label">Estado</label>
                                <select class="form-select" wire:model="estadoF">
                                    <option value="" selected>Elegir...</option>
                                    @foreach($infoEstados as $infoEstado)
                                    <option value="{{ $infoEstado->id }}">{{ ucwords($infoEstado->titulo) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-3 mb-3">
                                <label for="banco" class="form-label">Banco</label>
                                <select wire:model="bancoF" class="form-control">
                                    <option value="">Elegir...</option>
                                    @foreach($infoBancos as $infoBanco)
                                        <option value="{{$infoBanco->id}}">{{ucwords($infoBanco->abreviado)}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-3 mb-3">
                                <label for="rut" class="form-label">Rut</label>
                                <input wire:model="rutF" type="text" class="form-control">
                            </div>
                            <div class="col-3 mb-3">
                                <label for="glosa" class="form-label">Glosa</label>
                                <input wire:model="glosaF" type="text" class="form-control">
                            </div>
                            <div class="col-3 mb-3">
                                <label for="fecha_inicio" class="form-label">Fecha Inicio</label>
                                <input wire:model="fecha_inicioF" type="date" class="form-control">
                            </div>
                            <div class="col-3 mb-3">
                                <label for="fecha_fin" class="form-label">Fecha Fin</label>
                                <input wire:model="fecha_finF" type="date" class="form-control">
                            </div>
                            <div class="col-3 mb-3">
                                <label for="sucursal" class="form-label">Sucursal 1</label>
                                <select class="form-select" wire:model="sucursal1F">
                                    <option value="" selected>Elegir...</option>
                                    @foreach($matrizSucursales as $matrizSucursal)
                                        <option value="{{ $matrizSucursal->sucursal_1 }}">{{ ucwords($matrizSucursal->sucursal_1) }}</option>
                                    @endforeach
                                </select>
                            </div>    
                            <div class="col-3 mb-3">
                                <label for="sucursal1" class="form-label">Sucursal</label>
                                <select class="form-select" wire:model="sucursalF">
                                    <option value="" selected>Elegir...</option>
                                    @foreach($sucursales as $sucursal)
                                        <option value="{{ $sucursal->sucursal }}">{{ ucwords($sucursal->sucursal) }}</option>
                                    @endforeach
                                </select>
                            </div> 

                            <div class="col-12 mb-3">
                                <label for="cuenta" class="form-label">Selecciona una o varias cuentas</label>
                                <div class="row border mt-2">
                                    @foreach($infoCuentas as $i => $infoCuenta)
                                        <div class="col-4 mb-2 mt-2">
                                            <div class="form-check">
                                                <input class="form-check-input"  wire:model="ctas_ctesF" type="checkbox" value="{{$infoCuenta->cta_cte}}" id="{{$infoCuenta->cta_cte}}">
                                                <label class="form-check-label" for="{{$infoCuenta->cta_cte}}">{{ucwords($infoCuenta->abreviado)}} - {{$infoCuenta->cta_cte}}</label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="modal-footer d-flex justify-content-between">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                <button type="submit" class="btn btn-primary">Filtrar</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@push('js')
    <script>
        Livewire.on('alerta', function(msj){
            Swal.fire('Mensaje', msj.titulo, 'info')
        });

        Livewire.on('cerrarModalFiltros', function(){
                $('#formModalFiltro').modal('hide');
        });
    </script>
@endpush
</div>