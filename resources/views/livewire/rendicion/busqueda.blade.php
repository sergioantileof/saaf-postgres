<div>
    <div class="row border my-2">
        <div class="col-sm-12 col-md-6 col-xl-8 py-3">
            <div class="table-responsive">
                <table class="table text-nowrap table-bordered" style="width:100%">
                    <tbody>
                        <tr>
                            <th>Rut (Rendición)</th>
                            <th>Nro Depósito (Rendición)</th>
                            <th>Fecha (Cartola)</th>
                            <th>Monto (Cartola)</th>
                            <th>Documento (Cartola)</th>
                        </tr>
                        <tr>
                            <td><input type="text" wire:model.live="rutFiltro" class="form-control"></td>
                            <td><input type="text" wire:model.live="nroDepositoFiltro" class="form-control"></td>

                            <td><input type="date" wire:model.live="fechaCreditoFiltro" class="form-control"></td>
                            <td><input type="number" wire:model.live="montoCreditoFiltro" class="form-control"></td>
                            <td><input type="text" wire:model.live="documentoCreditoFiltro" class="form-control"></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="row border my-1">
        <div class="col-sm-12 col-md-6 col-xl-4 py-3">
            <div class="text-success">
                <p class="text-success" wire:loading wire:target="rutFiltro, nroDepositoFiltro">
                    <i class="ri-loader-line"></i> Realizando la búsqueda...
                </p>
            </div>
        </div>
    </div>

    <div class="row border my-2">
        <div class="table-responsive">
            @if($rendiciones->count() > 0)
                @foreach($rendiciones as $rendicion)
                    <table class="table text-nowrap table-bordered" style="width:100%">
                        <thead>
                            <tr>
                                <th>Cuenta</th>
                                <th>F. Rendición</th>
                                <th>F. Cartola</th>
                                <th>Nro Depósito</th>
                                <th>Monto</th>
                                <th>Sucursal</th>
                                <th>Recaudador</th>
                                <th>Rut</th>
                                <th>Fecha Conciliación</th>
                                <th>Estado</th>
                                <th>Usuario</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr scope="row" class="bg-light">
                                <td>{{$rendicion->cta_cte}}</td>
                                <td>{{$rendicion->fecha_rendicion}}</td>
                                <td>{{$rendicion->fecha_cartola}}</td>
                                <td>{{$rendicion->nro_deposito}}</td>
                                <td>{{number_format($rendicion->monto, 0, ',', '.')}}</td>
                                <td>{{$rendicion->sucursal_rendicion}}</td>
                                <td>{{$rendicion->codigo_recaudador}}</td>
                                <td>{{$rendicion->rut}}</td>
                                <td>
                                    @if(!empty($rendicion->fecha_conciliacion))
                                        {{$rendicion->fecha_conciliacion->format('d-m-Y H:i')}}
                                    @endif
                                </td>
                                <td>{{ucwords($rendicion->titulo)}}</td>
                                <td>{{ucwords($rendicion->user->name)}} {{ucwords($rendicion->user->lastname)}}</td>
                            </tr>
                            <tr scope="row">
                                <td colspan="10">
                                    <p class="text-success">Información de Cartola</p>
                                    <table class="table text-nowrap table-bordered" style="width:60%">
                                        <thead>
                                            <tr>
                                                <th>Id Cartola</th>
                                                <th>Rut</th>
                                                <th>Fecha</th>
                                                <th>Cta Cte</th>
                                                <th>Glosa</th>
                                                <th>Documento</th>
                                                <th>Monto</th>
                                                <th>Sucursal</th>
                                                <th>Sucursal 1</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr scope="row" class="bg-light">
                                                <td>{{$rendicion->id}}</td>
                                                <td>{{$rendicion->rut_cartola}}</td>
                                                <td>{{$rendicion->fecha}}</td>
                                                <td>{{$rendicion->cta_cte}}</td>
                                                <td>{{$rendicion->descripcion_movimiento}}</td>
                                                <td>{{$rendicion->documento}}</td>
                                                <td>{{$rendicion->monto_cartola}}</td>
                                                <td>{{ucwords($rendicion->sucursal)}}</td>
                                                <td>{{ucwords($rendicion->sucursal_1)}}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                            <tr scope="row">
                                <td colspan="10">
                                    <p class="text-secondary">Información del Comprobante</p>
                                    <table class="table text-nowrap table-bordered" style="width:60%">
                                        <thead>
                                            <tr>
                                                <th>Id</th>
                                                <th>Rut</th>
                                                <th>Nombre</th>
                                                <th>Medio Pago</th>
                                                <th>Fecha</th>
                                                <th>Usuario</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr scope="row" class="bg-light">
                                                <td>{{$rendicion->id_comprobante}}</td>
                                                <td>{{$rendicion->rut_pagador}}-{{strtoupper($rendicion->dv_pagador)}}</td>
                                                <td>{{$rendicion->nombre_pagador}}</td>
                                                <td>{{ucwords($rendicion->medio_pago)}}</td>
                                                <td>
                                                    @if(!empty($rendicion->created_at))
                                                        {{$rendicion->created_at->format('d-m-Y H:i')}}
                                                    @endif
                                                </td>
                                                <td>{{ucwords($rendicion->name)}} {{ucwords($rendicion->lastname)}}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <hr />
                @endforeach
            @else
                <div class="row">
                    <div class="col-12 py-2 px-5 text-success border">
                        <p>
                            No existen registros
                        </p>
                    </div>
                </div>
            @endif
            <div>
                @if($rendiciones->hasPages())
                    <div class="row pt-3">{{$rendiciones->links()}}</div>
                @endif
            </div>
        </div>
    @push('js')
        <script>
            Livewire.on('alerta', function(msj){
                Swal.fire('Mensaje', msj.titulo, 'info')
            });
            Livewire.on('abrirModal', function(msj){
                $('#'+msj.id).modal(msj.estado);
            });
        </script>
    @endpush
</div>