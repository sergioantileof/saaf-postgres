<div>
    <!-- Start:: row-4 -->
    <div class="row">
        <div class="col-xl-12">
            <!--<form>-->
                <div class="card custom-card">
                    <div class="row">
                        <div class="d-flex justify-content-between m-1 p-1 border">
                            <div class="col-2">
                                <span>
                                    @if( isset($caja) )
                                        Caja: <strong>{{ $caja->id }}</strong> 
                                        <br> 
                                        Fecha: <strong>{{ $caja->fecha_apertura }}</strong>
                                    @else
                                        <p class="text-bold text-success pt-2">
                                            No has abierto Caja
                                        </p>
                                    @endif
                                </span>
                            </div>
                            <div class="col-10" >
                                <div class="row">
                                    <div class="d-flex justify-content-end">
                                        <div class="col-1">
                                            <span class="px-2">
                                                <select wire:model.live="registrosPaginas" class="form-select">
                                                    <option value="0">Todos</option>
                                                    <option value="30">30</option>
                                                    <option value="50">50</option>
                                                    <option value="150">150</option>
                                                    <option value="200">200</option>
                                                    <option value="300">300</option>
                                                </select>
                                            </span>
                                        </div>
                                        <div class="col-7 pt-3">
                                            <span class="px-2">
                                                <button type="button" class="btn btn-primary-transparent mb-1" data-bs-toggle="modal" data-bs-target="#formModalFiltro">Filtrar</button>
                                            </span>
                                            <span class="px-2">
                                                @can('recaudacion.caja')
                                                    @if( isset($caja) && ($total_diferencia === 0) )
                                                        <button wire:click="cerrarCaja(false)" class="btn btn-danger-light btn-wave" wire:loading.class="opacity-50" wire:loading.attr="disabled">
                                                            <span wire:loading.remove wire:target="cerrarCaja">Cerrar Caja</span>
                                                            <span wire:loading wire:target="cerrarCaja">Ejecutando</span>            
                                                        </button>
                                                    @elseif( isset($caja) && ($total_diferencia <> 0) )
                                                        <a href="javascript:alerta('La caja no está cuadrada')" class="btn btn-danger-light btn-wave">Cerrar Caja</a>                                                        
                                                    @else
                                                        <a href="javascript:alerta('No tienes caja abierta')" class="btn btn-danger-light btn-wave">Cerrar Caja</a>
                                                    @endif
                                                @endcan
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-body">
                        @if(!empty($rut) Or !empty($cta_cte) Or !empty($fecha) Or !empty($monto) Or !empty($estado) Or !empty($glosa) Or !empty($fecha_fin)  Or !empty($sucursal)  Or !empty($sucursal1))
                            <div class="row mb-2">
                                @if(!empty($rut))
                                    <div class="col-2">
                                        <span class="badge bg-primary-transparent text-dark font-weight-bold col m-1 text-left">
                                            <div class="row p-1">
                                                <div class="col-8">Rut: {{ $rut }}</div>
                                                <div class="col-2"><a href="javascript:void(0)" wire:click="borrarUrl('rut')">x</a></div>
                                            </div>
                                        </span>
                                    </div>
                                @endif
                                @if(!empty($cta_cte))
                                    <div class="col-2">
                                        <span class="badge bg-primary-transparent text-dark font-weight-bold col m-1 text-left">
                                            <div class="row p-1">
                                                <div class="col-8">Cuenta: {{ $cta_cte }}</div>
                                                <div class="col-2"><a href="javascript:void(0)" wire:click="borrarUrl('cta_cte')">x</a></div>
                                            </div>
                                        </span>
                                    </div>
                                @endif
                                @if(!empty($fecha))
                                    <div class="col-2">
                                        <span class="badge bg-primary-transparent text-dark font-weight-bold col m-1 text-left">
                                            <div class="row p-1">
                                                <div class="col-8">Fecha: {{ $fecha }}</div>
                                                <div class="col-2"><a href="javascript:void(0)" wire:click="borrarUrl('fecha')">x</a></div>
                                            </div>
                                        </span>
                                    </div>
                                @endif
                                @if(!empty($fecha_fin))
                                <div class="col-2">
                                    <span class="badge bg-primary-transparent text-dark font-weight-bold col m-1 text-left">
                                        <div class="row p-1">
                                            <div class="col-8">Hasta: {{ $fecha_fin }}</div>
                                            <div class="col-2"><a href="javascript:void(0)" wire:click="borrarUrl('fecha_fin')">x</a></div>
                                        </div>
                                    </span>
                                </div>
                                @endif
                                @if(!empty($monto))
                                <div class="col-2">
                                    <span class="badge bg-primary-transparent text-dark font-weight-bold col m-1 text-left">
                                        <div class="row p-1">
                                            <div class="col-8">Monto: {{ $monto }}</div>
                                            <div class="col-2"><a href="javascript:void(0)" wire:click="borrarUrl('monto')">x</a></div>
                                        </div>
                                    </span>
                                </div>
                                @endif
                                @if(!empty($glosa))
                                <div class="col-2">
                                    <span class="badge bg-primary-transparent text-dark font-weight-bold col m-1 text-left">
                                        <div class="row p-1">
                                            <div class="col-8">Glosa: {{ $glosa }}</div>
                                            <div class="col-2"><a href="javascript:void(0)" wire:click="borrarUrl('glosa')">x</a></div>
                                        </div>
                                    </span>
                                </div>
                                @endif
                                @if(!empty($sucursal))
                                <div class="col-2">
                                    <span class="badge bg-primary-transparent text-dark font-weight-bold col m-1 text-left">
                                        <div class="row p-1">
                                            <div class="col-8">Sucursal: {{ $sucursal }}</div>
                                            <div class="col-2"><a href="javascript:void(0)" wire:click="borrarUrl('sucursal')">x</a></div>
                                        </div>
                                    </span>
                                </div>
                                @endif
                                @if(!empty($sucursal1))
                                <div class="col-2">
                                    <span class="badge bg-primary-transparent text-dark font-weight-bold col m-1 text-left">
                                        <div class="row p-1">
                                            <div class="col-8">Sucursal 1: {{ $sucursal1 }}</div>
                                            <div class="col-2"><a href="javascript:void(0)" wire:click="borrarUrl('sucursal1')">x</a></div>
                                        </div>
                                    </span>
                                </div>
                                @endif
                                @if(!empty($estado))
                                <div class="col-2">
                                    <span class="badge bg-primary-transparent text-dark font-weight-bold col m-1 text-left">
                                        <div class="row p-1">
                                            <div class="col-8">Estado: {{ $estado }}</div>
                                            <div class="col-2"><a href="javascript:void(0)" wire:click="borrarUrl('estado')">x</a></div>
                                        </div>
                                    </span>
                                </div>
                                @endif
                            </div>
                        @endif
                       <div class="table-responsive">
                            <table class="table text-nowrap table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th colspan="3" class="text-end">
                                            @if($total_diferencia < 0)
                                                <input type="checkbox" class="form-checkbox" name="forzarCierre" wire:model.live="forzarCierre"> Forzar cierre
                                            @endif
                                        </th>
                                        <th colspan="2" class="text-end">
                                            Diferencia: <span class="text-danger">{{ number_format($total_diferencia, 0, ',', '.') }}</span>
                                        </th>
                                        <th><span class="text-bold text-success">{{ number_format($total_debito, 0, ',', '.') }}</span></th>
                                        <th><span class="text-bold text-success">{{ number_format($total_credito, 0, ',', '.') }}</span></th>
                                        <th colspan="2">&nbsp;</th>
                                    </tr>
                                    <tr>
                                        <th>&nbsp;</th>
                                        <th>Comprobante</th>
                                        <th>Rut</th>
                                        <th>Pagador</th>
                                        <th>Fecha</th>
                                        <th>Monto Débito</th>
                                        <th>Monto Crédito</th>
                                        <th>Medio Pago</th>
                                        <th>Detalle</th>
                                        <th>Acción</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($comprobantes as $comprobante)
                                        <tr scope="row">
                                            <td><input type="checkbox" name="selectedIds[]" wire:model="selectedIds" wire:click="activar({{ $comprobante->id }}, {{ $comprobante->activo }})" value="{{ $comprobante->id }}"></td>
                                            <td>{{ $comprobante->id }}</td>
                                            <td>{{ $comprobante->rut_pagador }}</td>
                                            <td>{{ $comprobante->nombre_pagador }}</td>
                                            <td>{{ $comprobante->fecha }}</td>
                                            <td>{{ number_format($comprobante->total_debito, 0, ',', '.') }}</td>
                                            <td>{{ number_format($comprobante->total_credito, 0, ',', '.') }}</td>
                                            <td>{{ ucwords($comprobante->medio_pago) }}</td>
                                            <td>
                                                @can('recaudacion.comprobante.ver')
                                                    <a wire:click="verDeralleComprobante({{ $comprobante->id }})" class="px-2 btn btn-success-light btn-wave" wire:loading.class="opacity-50" wire:loading.attr="disabled">Ver</a>
                                                @endcan
                                            </td>
                                            <td>
                                                @can('recaudacion.comprobante.reversar')
                                                    <a wire:click="reversarComprobante(false, {{ $comprobante->id }})" class="px-2 btn btn-danger-light btn-wave" wire:loading.class="opacity-50" wire:loading.attr="disabled">Reversar</a>
                                                @endcan
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            @if( $comprobantes->hasPages())
                                <div class="row pt-3">{{ $comprobantes->links() }}</div>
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
                        Búsqueda Avanzada
                    </p>
                    <form wire:submit.prevent="filtroAvanzado">
                        <div class="row">
                            <div class="col-3 mb-3">
                                <label for="rut" class="col-form-label">Rut:</label>
                                <input wire:model="rut" type="text" class="form-control">
                            </div>
                            <div class="col-6 mb-3">
                                <label for="glosa" class="col-form-label">Glosa:</label>
                                <input wire:model="glosa" type="text" class="form-control">
                            </div>
                            <div class="col-3 mb-3">
                                <label for="monto" class="col-form-label">Monto:</label>
                                <input wire:model="monto" type="text" class="form-control">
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

    <div class="modal fade" id="formModalDetalle" tabindex="-1" aria-labelledby="formModalDetalleLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="formModalDetalleLabel">Detalle de Comprobante</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @if( !empty($comprobanteEncabezado) )
                    <p>Revisa el detalle del comprobante</p>
                    <div class="row">
                        <div class="col-3 mb-3 border">
                            <strong>Rut:</strong>
                            <br>
                            {{$comprobanteEncabezado->rut_pagador}}
                        </div>
                        <div class="col-9 mb-3 border">
                            <strong>Pagador:</strong>
                            <br>
                            {{$comprobanteEncabezado->nombre_pagador}}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 mb-3 border">
                            <strong>Código:</strong>
                            <br>
                            {{$comprobanteEncabezado->id}}
                        </div>
                        <div class="col-4 mb-3 border">
                            <strong>Fecha:</strong>
                            <br>
                            {{$comprobanteEncabezado->fecha}}
                        </div>
                        <div class="col-4 mb-3 border">
                            <strong>Medio Pago:</strong>
                            <br>
                            {{ ucwords($comprobanteEncabezado->medio_pago) }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 mb-3">
                            <table class="table text-nowrap table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Fecha</th>
                                        <th>Débito</th>
                                        <th>Crédito</th>
                                        <th>Diferencia</th>
                                        <th>Documento</th>
                                        <th>Tipo Documento</th>
                                        <th>Código Caja</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($comprobanteDetalles as $comprobanteDetalle)
                                        <tr scope="row">
                                            <td>{{ $comprobanteDetalle->fecha }}</td>
                                            <td>{{ number_format($comprobanteDetalle->total_debito, 0, ',', '.') }}</td>
                                            <td>{{ number_format($comprobanteDetalle->total_credito, 0, ',', '.') }}</td>
                                            <td>{{ number_format($comprobanteDetalle->total_diferencia, 0, ',', '.') }}</td>
                                            <td>{{ ucwords($comprobanteDetalle->documento) }}</td>
                                            <td>{{ ucwords($comprobanteDetalle->tipo_documento) }}</td>
                                            <td>{{ $comprobanteDetalle->caja_id }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>                    
                        <div class="modal-footer d-flex justify-content-between">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                            <button type="submit" class="btn btn-danger" wire:click="reversarComprobante(false, {{$comprobanteEncabezado->id}})" wire:loading.class="opacity-50" wire:loading.attr="disabled">Reversar</button>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @push('js')
    <script>
        Livewire.on('abrirModalDetalle', function(){
                $('#formModalDetalle').modal('show');
        });
        
        Livewire.on('formModalFiltro', function(){
                $('#formModalFiltro').modal('hide');
        });

        Livewire.on('eventoCerrarCaja', function(msg){
            Swal.fire({
                title: msg.titulo,
                //showDenyButton: true,
                showCancelButton: true,
                confirmButtonText: 'Confirmar',
                //denyButtonText: `Don't save`,
            }).then((result) => {
                /* Read more about isConfirmed, isDenied below */
                if (result.isConfirmed) {
                    @this.cerrarCaja(true);
                }
            })
        });
        
        Livewire.on('eventoReversaComprobante', function(msg){
            //Swal.fire('Mensaje', msg.titulo, 'info')
            $('#formModalDetalle').modal('hide');
            Swal.fire({
                title: msg.titulo,
                //showDenyButton: true,
                showCancelButton: true,
                confirmButtonText: 'Confirmar',
                //denyButtonText: `Don't save`,
            }).then((result) => {
                /* Read more about isConfirmed, isDenied below */
                if (result.isConfirmed) {
                    @this.reversarComprobante(true, msg.id);
                }else{
                    $('#formModalDetalle').modal('show');
                }
            })
        });
        
        Livewire.on('eventoRespuesta', function(msg){
            Swal.fire('Mensaje', msg.titulo, 'info')
        })

        function alerta(titulo)
        {
            Swal.fire('Mensaje', titulo, 'info');
        }
    </script>
    @endpush
</div>
