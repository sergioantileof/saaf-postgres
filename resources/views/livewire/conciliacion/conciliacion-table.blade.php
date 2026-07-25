<div>
<style>
.contenedor::-webkit-scrollbar {
    width: 8px;     /* Tamaño del scroll en vertical */
    height: 8px;    /* Tamaño del scroll en horizontal */
}
.contenedor::-webkit-scrollbar-thumb {
    background-color: rgb(159, 163, 159);
}
</style>

    <!-- Start:: row-4 -->
    <div class="row">
        <div class="card custom-card">
            <div class="card-body">
                <div class="row">
                    <div class="col-12 my-1">
                        <div class="row d-flex justify-content-center">
                            <div class="col-2">
                                <button type="button" class="btn btn-outline-secondary">
                                    Registros <span class="badge ms-2">{{number_format($totalCreditos, 0, ',', '.')}}</span>
                                </button>
                            </div>
                            <div class="col-2">
                                @if( isset($caja) )
                                    <button type="button" class="btn btn-outline-secondary">
                                        Número de Caja <span class="badge ms-2">{{$caja->id}}</span>
                                    </button>
                                @else
                                        <button type="button" class="btn btn-outline-secondary">
                                        No has abierto Caja
                                    </button>
                                @endif
                            </div>
                            <div class="col-2">
                                @if( isset($caja) )
                                    <button type="button" class="btn btn-outline-secondary">
                                        Fecha de Caja <span class="badge ms-2">{{$caja->fecha_apertura}}</span>
                                    </button>                                        
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-12 my-1" >
                        <div class="row d-flex justify-content-center">
                            <div class="col-12 pl-1 pt-3">
                                <div class="btn-group d-flex justify-content-center">
                                    <button type="button" class="btn btn-primary-light p-2" data-bs-toggle="modal" data-bs-target="#formModalFiltro">Filtrar</button>
                                    @can('recaudacion.conciliacion.aclarar.multiple')
                                        @if( isset($caja) )
                                            <button wire:click="aclararIndividualOtros" class="btn btn-success-light p-2" wire:loading.class="opacity-50" wire:loading.attr="disabled" wire:target="aclararIndividualOtros">Aclararación Multiple</button>
                                        @else
                                            <a href="javascript:alerta('Debes abrir caja')" class="btn btn-success-light p-2">Aclararación Multiple</a>
                                        @endif
                                    @endcan
                                    @can('recaudacion.conciliacion.aclarar.masivo')
                                        @if( isset($caja) )
                                            <button wire:click="procesoAclarar('masivo')" class="btn btn-danger-light p-2" wire:loading.class="opacity-50" wire:loading.attr="disabled" wire:target="procesoAclarar('masivo')">Aclarar Masivo</button>
                                        @else
                                            <a href="javascript:alerta('Debes abrir caja')" class="btn btn-danger-light p-2">Aclarar Masivo</a>
                                        @endif
                                    @endcan
                                    @can('recaudacion.conciliacion.derivar.masivo')
                                        <button wire:click="procesoAclarar('derivar_masivo')" class="btn btn-warning-light p-2" wire:loading.class="opacity-50" wire:loading.attr="disabled" wire:target="procesoAclarar('derivar_masivo')">Derivar Masivo</button>
                                    @endcan
                                    @can('recaudacion.conciliacion.aclarar.individual')
                                        @if( isset($caja) )
                                            <button wire:click="procesoAclarar('individual')" class="btn btn-teal-light p-2" wire:loading.class="opacity-50" wire:loading.attr="disabled" wire:target="procesoAclarar('individual')">Aclarar Individual</button>
                                        @else
                                            <a href="javascript:alerta('Debes abrir caja')" class="btn btn-teal-light p-2">Aclarar Individual</a>
                                        @endif
                                    @endcan
                                    @can('recaudacion.conciliacion.gestionar')
                                        <button wire:click="procesoAclarar('gestionar')" class="btn btn-primary-light p-2" wire:loading.class="opacity-50" wire:loading.attr="disabled" wire:target="procesoAclarar('derivar')">Gestionar Glosa</button>
                                    @endcan
                                    @can('recaudacion.conciliacion.derivar')
                                        <button wire:click="procesoAclarar('derivar')" class="btn btn-secondary-light p-2" wire:loading.class="opacity-25" wire:loading.attr="disabled">Derivar Individual</button>
                                    @endcan
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 my-1">
                        <div class="row">
                            @if(!empty($rut) Or !empty($cta_cte) Or !empty($fecha) Or !empty($monto) Or !empty($estado) Or !empty($glosa) Or !empty($fecha_fin)  Or !empty($sucursal)  Or !empty($sucursal1))
                                <div class="row d-flex justify-content-center mb-2">
                                    @if($filtrarUsuario == true)
                                    <div class="col-2">
                                        <span class="badge bg-primary-transparent text-dark font-weight-bold col-12 text-left">
                                            <div class="row p-1">
                                                <div class="col-10">Usuario: {{ ucwords($user->name) }}</div>
                                                <div class="col-1"><a href="javascript:void(0)" wire:click="borrarUrl('user')">x</a></div>
                                            </div>
                                        </span>
                                    </div>
                                    @elseif($filtrarUsuario == false)
                                    <div class="col-2">
                                        <span class="badge bg-primary-transparent text-dark font-weight-bold col-12 text-left">
                                            <div class="row p-1">
                                                <div class="col-11">Usuario: Todos</div>
                                                <div class="col-1"><a href="javascript:void(0)" wire:click="borrarUrl('userF')">+</a></div>
                                            </div>
                                        </span>
                                    </div>
                                    @endif

                                    @if(!empty($rut))
                                        <div class="col-2">
                                            <span class="badge bg-primary-transparent text-dark font-weight-bold col-12 text-left">
                                                <div class="row p-1">
                                                    <div class="col-10">Rut: {{ $rut }}</div>
                                                    <div class="col-1"><a href="javascript:void(0)" wire:click="borrarUrl('rut')">x</a></div>
                                                </div>
                                            </span>
                                        </div>
                                    @endif

                                    @if(!empty($bancoAbreviado))
                                        <div class="col-2">
                                            <span class="badge bg-primary-transparent text-dark font-weight-bold col-12 text-left">
                                                <div class="row p-1">
                                                    <div class="col-10">Banco: {{ ucwords($bancoAbreviado) }}</div>
                                                    <div class="col-1"><a href="javascript:void(0)" wire:click="borrarUrl('bancoAbreviado')">x</a></div>
                                                </div>
                                            </span>
                                        </div>
                                    @endif

                                    @if(!empty($cta_cte))
                                        <div class="col-2">
                                            <span class="badge bg-primary-transparent text-dark font-weight-bold col-12 text-left">
                                                <div class="row p-1">
                                                    <div class="col-10">Cuenta: {{ $cta_cte }}</div>
                                                    <div class="col-1"><a href="javascript:void(0)" wire:click="borrarUrl('cta_cte')">x</a></div>
                                                </div>
                                            </span>
                                        </div>
                                    @endif

                                    @if(!empty($fecha))
                                        <div class="col-2">
                                            <span class="badge bg-primary-transparent text-dark font-weight-bold col-12 text-left">
                                                <div class="row p-1">
                                                    <div class="col-10">Fecha: {{ $fecha }}</div>
                                                    <div class="col-1"><a href="javascript:void(0)" wire:click="borrarUrl('fecha')">x</a></div>
                                                </div>
                                            </span>
                                        </div>
                                    @endif

                                    @if(!empty($fecha_fin))
                                    <div class="col-2">
                                        <span class="badge bg-primary-transparent text-dark font-weight-bold col-12 text-left">
                                            <div class="row p-1">
                                                <div class="col-10">Hasta: {{ $fecha_fin }}</div>
                                                <div class="col-1"><a href="javascript:void(0)" wire:click="borrarUrl('fecha_fin')">x</a></div>
                                            </div>
                                        </span>
                                    </div>
                                    @endif

                                    @if(!empty($monto))
                                    <div class="col-2">
                                        <span class="badge bg-primary-transparent text-dark font-weight-bold col-12 text-left">
                                            <div class="row p-1">
                                                <div class="col-10">Monto: {{ $monto }}</div>
                                                <div class="col-1"><a href="javascript:void(0)" wire:click="borrarUrl('monto')">x</a></div>
                                            </div>
                                        </span>
                                    </div>
                                    @endif

                                    @if(!empty($glosa))
                                    <div class="col-2">
                                        <span class="badge bg-primary-transparent text-dark font-weight-bold col-12 text-left">
                                            <div class="row p-1">
                                                <div class="col-10">Glosa: {{ $glosa }}</div>
                                                <div class="col-1"><a href="javascript:void(0)" wire:click="borrarUrl('glosa')">x</a></div>
                                            </div>
                                        </span>
                                    </div>
                                    @endif

                                    @if(!empty($documento))
                                    <div class="col-2">
                                        <span class="badge bg-primary-transparent text-dark font-weight-bold col-12 text-left">
                                            <div class="row p-1">
                                                <div class="col-10">Documento: {{ $documento }}</div>
                                                <div class="col-1"><a href="javascript:void(0)" wire:click="borrarUrl('documento')">x</a></div>
                                            </div>
                                        </span>
                                    </div>
                                    @endif                                

                                    @if(!empty($cargo_abono))
                                    <div class="col-2">
                                        <span class="badge bg-primary-transparent text-dark font-weight-bold col-12 text-left">
                                            <div class="row p-1">
                                                <div class="col-10">Cargo/Abono: {{ $cargo_abono }}</div>
                                                <div class="col-1"><a href="javascript:void(0)" wire:click="borrarUrl('cargo_abono')">x</a></div>
                                            </div>
                                        </span>
                                    </div>
                                    @endif

                                    @if(!empty($sucursal))
                                    <div class="col-2">
                                        <span class="badge bg-primary-transparent text-dark font-weight-bold col-12 text-left">
                                            <div class="row p-1">
                                                <div class="col-10">Sucursal: {{ $sucursal }}</div>
                                                <div class="col-1"><a href="javascript:void(0)" wire:click="borrarUrl('sucursal')">x</a></div>
                                            </div>
                                        </span>
                                    </div>
                                    @endif

                                    @if(!empty($sucursal1))
                                    <div class="col-2">
                                        <span class="badge bg-primary-transparent text-dark font-weight-bold col-12 text-left">
                                            <div class="row p-1">
                                                <div class="col-10">Sucursal 1: {{ $sucursal1 }}</div>
                                                <div class="col-1"><a href="javascript:void(0)" wire:click="borrarUrl('sucursal1')">x</a></div>
                                            </div>
                                        </span>
                                    </div>
                                    @endif

                                    @if(!empty($estado))
                                    <div class="col-2">
                                        <span class="badge bg-primary-transparent text-dark font-weight-bold col-12 text-left">
                                            <div class="row p-1">
                                                <div class="col-9">Estado: {{ $estado }}</div>
                                                <div class="col-1"><a href="javascript:void(0)" wire:click="borrarUrl('estado')">x</a></div>
                                            </div>
                                        </span>
                                    </div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="col-12 my-2">
                        <div class="input-group">
                            <select wire:model.live="registrosPaginas" class="form-select">
                                <option value="0">Todos</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="150">150</option>
                                <option value="200">200</option>
                                <option value="300">300</option>
                            </select>                            
                            <input type="text" wire:model.live="rut" name="rut" class="form-control" placeholder="Ingresar Rut" size="5">
                            <select class="form-select" wire:model.live="bancoAbreviado">
                                <option value="" selected>Elegir Banco...</option>
                                    @foreach($infoBancos as $infoBanco)
                                    <option value="{{ $infoBanco->abreviado }}">{{ ucwords($infoBanco->abreviado) }}</option>
                                    @endforeach
                            </select>
                            <select class="form-select" wire:model.live="cta_cte">
                            <option value="" selected>Elegir Cuenta...</option>
                                @foreach($infoCuentas as $infoCuenta)
                                <option value="{{ $infoCuenta->cta_cte }}">{{ ucwords($infoCuenta->cta_cte) }}</option>
                                @endforeach
                            </select>
                            <input type="date" wire:model.live="fecha" name="fecha" class="form-control" placeholder="Elegir Fecha">
                            <input type="text" wire:model.live="monto" name="monto" class="form-control" placeholder="Ingresar Monto" size="5">
                            <input type="text" wire:model.live="glosa" name="glosa" class="form-control" placeholder="Ingresar Glosa" size="10">
                            <input type="text" wire:model.live="documento" name="documento" class="form-control" placeholder="Documento" size="10">
                            <select class="form-select" wire:model.live="cargo_abono">
                                <option value="" selected>Elegir...</option>
                                <option value="A">Abono</option>
                                <option value="C">Cargo</option>
                            </select>
                            <select class="form-select" wire:model.live="estado">
                                <option value="" selected>Elegir...</option>
                                @foreach($infoEstados as $infoEstado)
                                <option value="{{ $infoEstado->id }}">{{ ucwords($infoEstado->titulo) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="table-responsive">
                        <table class="table text-nowrap table-bordered" style="width:100%">
                            <thead class="table-ligth border">
                                <tr>
                                    <th><input type="checkbox" id="marcarTodos" name="todos"></th>
                                    <th>Rut</th>
                                    <th>Banco <br> Cta. Cte.</th>
                                    <th>Fecha</th>
                                    <th>Monto</th>
                                    <th>Glosa</th>
                                    <th>Documento</th>
                                    <th>SLA</th>
                                    <th>Contar</th>
                                    <th>Usuario<br>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($creditos as $credito)
                                    <tr scope="row">
                                        <td><input type="checkbox" name="selectedIds[]" wire:model.live="selectedIds" value="{{ $credito->id }}"></td>
                                        <td>{{$credito->rut}}</td>
                                        <td>
                                            {{ucwords($credito->abreviado)}}
                                            <br>
                                            {{$credito->cta_cte}}
                                        </td>
                                        <td>{{$credito->fecha}}</td>
                                        <td>{{number_format($credito->monto, 0, ',', '.')}}</td>
                                        <td>{{$credito->descripcion_movimiento}}</td>
                                        <td>{{$credito->documento}}</td>
                                        <td>
                                            @if( empty($credito->sla) )
                                                @php
                                                    $datetimeFechaAbono = date_create($credito->fecha);
                                                    $datetimeFechaActual = date_create(date('Y-m-d'));
                                                    $tiempo = date_diff($datetimeFechaAbono, $datetimeFechaActual);
                                                    $dias = $tiempo->format('%a');
                                                @endphp
                                                {{$dias}}

                                            @else
                                                {{$credito->sla}}
                                            @endif
                                        </td>
                                        <td>{{$credito->cantidad}}</td>
                                        <td>
                                            {{ucwords($credito->user->name)}}
                                            <br> 
                                            <span class="badge bg-success-transparent font-weight-bold">{{ucwords($credito->titulo)}}</span>
                                        </td>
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
        </div>
    </div>
    <!-- End:: row-4 -->    

    {{-- INICIO MODAL --}}
    <div wire:ignore.self class="modal fade" id="aclararIndividualOtrosModal" tabindex="-1" aria-labelledby="aclararIndividualOtrosModalLabel" aria-hidden="true">
        <!-- Scrollable modal -->
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="aclararIndividualOtrosModalLabel">
                        Aclaración Masiva
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Cuerpo</p>
                </div>
                <div class="modal-footer d-flex justify-content-between">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-primary">Procesar</button>
                </div>
                </form>
            </div>
        </div>
    </div>
    {{-- FIN MODAL --}}

    {{-- INICIO MODAL --}}    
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
                            <div class="col-6 mb-3">
                                <label for="banco" class="col-form-label">Banco:</label>
                                <select wire:model="bancoF" class="form-control">
                                    <option value="">Elegir...</option>
                                    @foreach($infoBancos as $infoBanco)
                                        <option value="{{$infoBanco->id}}">{{ucwords($infoBanco->abreviado)}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-6 mb-3">
                                <label for="cuenta" class="col-form-label">Cuenta:</label>
                                <select wire:model="cuentaF" class="form-control">
                                    <option value="">Elegir...</option>
                                    @foreach($infoCuentas as $infoCuenta)
                                        <option value="{{$infoCuenta->cta_cte}}">{{ucwords($infoCuenta->cta_cte)}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-6 mb-3">
                                <label for="rut" class="col-form-label">Rut:</label>
                                <input wire:model="rutF" type="text" class="form-control">
                            </div>
                            <div class="col-6 mb-3">
                                <label for="glosa" class="col-form-label">Glosa:</label>
                                <input wire:model="glosaF" type="text" class="form-control">
                            </div>
                            <div class="col-6 mb-3">
                                <label for="fecha_inicio" class="col-form-label">Fecha Inicio:</label>
                                <input wire:model="fecha_inicioF" type="date" class="form-control">
                            </div>
                            <div class="col-6 mb-3">
                                <label for="fecha_fin" class="col-form-label">Fecha Fin:</label>
                                <input wire:model="fecha_finF" type="date" class="form-control">
                            </div>
                            <div class="col-6 mb-3">
                                <label for="fecha_fin" class="col-form-label">Estado:</label>
                                <select class="form-select" wire:model="estadoF">
                                    <option value="" selected>Elegir...</option>
                                    @foreach($infoEstados as $infoEstado)
                                    <option value="{{ $infoEstado->id }}">{{ ucwords($infoEstado->titulo) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-6 mb-3">
                                <label for="sucursal" class="col-form-label">Sucursal 1:</label>
                                <select class="form-select" wire:model="sucursal1F">
                                    <option value="" selected>Elegir...</option>
                                    @foreach($matrizSucursales as $matrizSucursal)
                                        <option value="{{ $matrizSucursal->sucursal_1 }}">{{ ucwords($matrizSucursal->sucursal_1) }}</option>
                                    @endforeach
                                </select>
                            </div>    
                            <div class="col-6 mb-3">
                                <label for="sucursal1" class="col-form-label">Sucursal:</label>
                                <select class="form-select" wire:model="sucursalF">
                                    <option value="" selected>Elegir...</option>
                                    @foreach($sucursales as $sucursal)
                                        <option value="{{ $sucursal->sucursal }}">{{ ucwords($sucursal->sucursal) }}</option>
                                    @endforeach
                                </select>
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
    {{-- FIN MODAL --}}

    {{-- INICIO MODAL --}}
    <div wire:ignore.self class="modal fade" id="aclararModal" tabindex="-1" aria-labelledby="aclararModalLabel" aria-hidden="true">
        <!-- Scrollable modal -->
        <div class="modal-dialog" style="max-width: 95%; width: @if($proceso === 'individual') 100% @else 60% @endif">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="aclararModalLabel">
                        @if($proceso == 'masivo')
                            Aclaración Masiva
                        @elseif($proceso == 'individual')
                            Aclaración Individual
                        @elseif($proceso == 'gestionar')
                            Gestionar Recaudación
                        @elseif($proceso == 'derivar')
                            Derivación de Recaudación
                        @endif
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="procesoConciliacion">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-8">                        
                                <!-- siempre se muestran los CRÉDITOS -->
                                <div class="row text-left text-bold text-success m-1 border">
                                    <h6>Créditos<h6>
                                    <div class="row mx-1">
                                        <div id="contenedor" class="table-responsive contenedor" @if( (!empty($creditosElegidos)) && ($creditosElegidos->count() > 10)) style="height: 550px;" @endif>
                                            <table id="file-export" class="table table-bordered text-nowrap" style="width:100%">
                                                <thead>
                                                    <tr>
                                                        <th>&nbsp;</th>
                                                        <th>Rut</th>
                                                        <th>Cta. Cte.</th>
                                                        <th>Fecha</th>
                                                        <th>Monto</th>
                                                        <th>Glosa</th>
                                                        <td>Concepto Ingreso</td>
                                                        @if($proceso == 'masivo')
                                                        <th>Documento</th>
                                                        <th>Período</th>
                                                        @endif
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @empty(!$creditosElegidos)
                                                        @php
                                                            $arrayDocumentos = [];
                                                        @endphp
                                                        @foreach($creditosElegidos as $i => $creditosElegido)
                                                            <tr>
                                                                <td>
                                                                    @if($proceso == 'individual')
                                                                        <input type="checkbox" value="{{$creditosElegido->id}}" wire:model.live="selectedIds2">
                                                                    @else    
                                                                        <input type="checkbox" value="{{$creditosElegido->id}}" wire:model="selectedIds2">
                                                                    @endif
                                                                </td>
                                                                <td>{{$creditosElegido->rut}}</td>
                                                                <td>{{$creditosElegido->cta_cte}}</td>
                                                                <td>{{$creditosElegido->fecha}}</td>
                                                                <td>{{number_format($creditosElegido->monto, 0, ',', '.')}}</td>
                                                                <td>{{$creditosElegido->descripcion_movimiento}}<br>{{$creditosElegido->clasificacion}}</td>
                                                                <td>
                                                                    <select class="form-select" wire:model="conceptoIngresoCredito.{{$creditosElegido->id}}">
                                                                        <option value="">Elegir...</option>
                                                                        @foreach($conceptosCreditos as $idCred => $conceptoCredito)
                                                                        <option value="{{$idCred}}">{{$conceptoCredito["codigo"]}} - {{ucwords($conceptoCredito["titulo"])}}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </td>                                                                
                                                                @if($proceso == 'masivo')
                                                                <td>{{$creditosElegido->folio_documento}}</td>
                                                                <td>{{$creditosElegido->periodo}}</td>
                                                                @endif
                                                            </tr>
                                                            @php
                                                                array_push($arrayDocumentos, $creditosElegido->folio_documento);
                                                            @endphp
                                                        @endforeach
                                                    @endempty
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                @if($proceso == 'individual')
                                    <div class="row text-left text-bold text-success pt-2 m-4 border">
                                        <h6>Débitos</h6>
                                        <div class="row mx-1">
                                            <table id="tabla-buscar-debitos" class="table table-bordered text-nowrap" style="width:100%">
                                                <thead>
                                                    <tr>
                                                        <th>
                                                            <select class="form-select" wire:model="nominaIdDebitoFiltro">
                                                                <option value="">Elegir...</option>
                                                                @foreach($nominas as $nomina)
                                                                    <option value="{{$nomina->id}}">{{$nomina->id}} - {{ucwords($nomina->titulo)}}</option>
                                                                @endforeach
                                                            </select>
                                                        </th>
                                                        <th>
                                                            <input type="number" class="form-control" placeholder="Busca por Rut" wire:model="rutDebitoFiltro">
                                                        </th>
                                                        <th>
                                                            <input type="text" class="form-control" placeholder="Busca por Razón Social / Nombre" wire:model="razonSocialDebitoFiltro">
                                                        </th>
                                                        <th>
                                                            <input type="text" class="form-control" placeholder="Busca por Monto" wire:model="montoDebitoFiltro">
                                                        </th>
                                                        <th>
                                                            <button type="button" class="btn btn-primary-light m-2 mt-4" wire:click="buscarDebitos" wire:target="buscarDebitos" wire:loading.class="opacity-50" wire:loading.attr="disabled">
                                                                <span wire:loading.remove wire:target="buscarDebitos">Buscar</span>
                                                                <span wire:loading wire:target="buscarDebitos">Buscando</span>            
                                                            </button>                                                            
                                                        </th>
                                                    </tr>
                                                </thead>
                                            </table>
                                        </div>
                                            
                                        <div class="row mx-1 overflow-auto" style="max-height: 400px;">
                                            <table id="tabla-paginada" class="table table-bordered text-nowrap" style="width:100%">
                                                <thead>
                                                    <tr>
                                                        <th>Rut</th>
                                                        <th>Contrato<br>Documento</th>
                                                        <th>Fecha Docto.</th>
                                                        <th>Monto</th>
                                                        <th>Monto Pagado</th>
                                                        <th>Concepto Ingreso</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @empty(!$debitos)
                                                        @foreach($debitos as $debito)
                                                            @php
                                                                $debitoId = $debito->id;
                                                            @endphp
                                                            <tr>
                                                                <th>
                                                                    {{$debito->id}}
                                                                    <br>
                                                                    {{$debito->rut}}
                                                                    <br>
                                                                    {{ucwords($debito->razon_social)}}
                                                                </th>
                                                                <th>{{$debito->contrato}}<br>{{$debito->folio_documento}}</th>
                                                                <td>{{$debito->periodo}}</td>
                                                                <td>{{number_format($debito->total, 0, ',', '.')}}</td>
                                                                {{-- <td><input type="number" class="form-control" wire:model.blur="montoPagar.{{$debitoId}}"></td> --}}
                                                                <td><input type="number" class="form-control" wire:model="montoPagar.{{$debitoId}}" onblur="fn_calcular(this.value, this.id)" id="{{$debitoId}}" value=""></td>
                                                                <td>
                                                                    <select class="form-select" wire:model="conceptoIngreso.{{$debitoId}}">
                                                                        <option value="">Elegir...</option>
                                                                        @foreach($conceptos as $id => $concepto)
                                                                        <option value="{{$id}}">{{$concepto["codigo"]}} - {{ucwords($concepto["titulo"])}}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    @endempty
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="form-check my-2 pl-4">
                                        <input class="form-check-input" type="checkbox" wire:model="formarCuadratura" >
                                        <label class="form-check-label" for="checkebox">
                                            Forzar cuadratura
                                        </label>
                                    </div>
                                @endif
                            </div>
                            @if($proceso == 'individual')
                                <div class="col-4">
                                    <div class="row text-left text-bold text-success m-1 border">
                                        @if($proceso == 'masivo')
                                            <div class="d-flex justify-content-between text-center border py-2 my-2">
                                                <div class="col">
                                                    <h6 class="text-primary">
                                                        Procesados: {{ $totalProcesados }}
                                                    </h6>
                                                </div>
                                                <div class="col">
                                                    <h6 class="text-success">
                                                        Encontrados: {{ $totalEncontrados }}
                                                    </h6>
                                                </div>
                                            </div>
                                        @elseif($proceso == 'individual')
                                            <div class="row d-flex justify-content-between text-left">
                                                <div class="col-12 mb-2">
                                                    <table id="file-export" class="table table-bordered text-nowrap" style="width:60%">
                                                        <thead>
                                                            <tr>
                                                                <th>Total Créditos</th>
                                                                <th>: {{number_format($sumaCreditos, 0, ',', '.')}}</th>
                                                            </tr>
                                                            <tr>
                                                                <th>Total Débitos</th>
                                                                <th>: {{number_format($sumaDebitos, 0, ',', '.')}}</th>
                                                            </tr>
                                                            <tr>
                                                                <th>Diferencial</th>
                                                                <th>:                                                               
                                                                    <span class="@if($diferenciaCreditosDebitos < 0) text-danger @else text-success @endif">
                                                                        {{number_format($diferenciaCreditosDebitos, 0, ',', '.')}}
                                                                    </span>
                                                        </tr>
                                                        </thead>
                                                    </table>
                                                </div>
                                                <div class="col-12 mb-2">
                                                    <table id="file-export" class="table table-bordered text-nowrap" style="width:60%">
                                                        <thead>
                                                            <tr>
                                                                <th>Rut Pagador:</th>
                                                                <th><input type="text" class="form-control" wire:model="rutPagador"></th>
                                                            </tr>
                                                        </thead>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="col-12 my-4">
                                                <div class="d-flex justify-content-between p-4">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                                    <button type="submit" class="btn btn-primary" @if($diferenciaCreditosDebitos !== 0) disabled @endif>Procesar</button>
                                                </div>
                                            </div>
                                        @elseif($proceso == 'gestionar')
                
                                        @elseif($proceso == 'derivar')
                                            <div class="d-flex justify-content-between text-center border py-2 my-2">

                                            </div>
                                        @elseif($proceso == 'derivar_masivo')
                                            <div class="d-flex justify-content-between text-center border py-2 my-2">
                                                <div class="col">
                                                    <h6 class="text-primary">
                                                        Derivarás: {{(!empty($creditosElegidos)) ? $creditosElegidos->count() : NULL}} registros
                                                    </h6>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>

                        @if($proceso == 'gestionar')
                            <div class="row text-left text-bold text-success pt-2 m-4 border">
                                <h6>Configurar Histórico</h6>
                                <input type="hidden" wire:model="gestionaId">
                                <div class="row">
                                    <div class="col-3 mb-2">
                                        <label for="accion" class="form-label">Acción</label>
                                        <select class="form-select" wire:model="gestionaAccion">
                                            <option value="">Elegir...</option>
                                            <option value="procesa">Procesar</option>
                                            <option value="deriva">Derivar</option>
                                        </select>
                                        @error('gestionaAccion')
                                            <span class="text-danger">{{$message}}</span>
                                        @enderror
                                    </div>
                                    <div class="col-3 mb-1">
                                        <label for="rut" class="form-label">Rut</label>
                                        <input type="text" class="form-control" value="" wire:model="gestionaRut">
                                        @error('gestionaRut')
                                            <span class="text-danger">{{$message}}</span>
                                        @enderror                       
                                    </div>
                                    <div class="col-3 mb-1">
                                        <label for="poliza" class="form-label">Póliza</label>
                                        <input type="text" class="form-control" value="" wire:model="gestionaPoliza"> 
                                        @error('gestionaPoliza')
                                            <span class="text-danger">{{$message}}</span>
                                        @enderror                           
                                    </div>
                                    <div class="col-3 mb-1">
                                        <label for="contrato" class="form-label">Contrato</label>
                                        <input type="text" class="form-control" value="" wire:model="gestionaContrato">  
                                        @error('gestionaContrato')
                                            <span class="text-danger">{{$message}}</span>
                                        @enderror                          
                                    </div>
                                    <div class="col-3 mb-1">
                                        <label for="poliza" class="form-label">Agrupa Nómina</label>
                                        <select class="form-select" wire:model="gestionaAgrupa">
                                            <option value="">Elegir...</option>
                                            <option value="1">Si</option>
                                            <option value="0">No</option>
                                        </select>
                                        @error('gestionaAgrupa')
                                            <span class="text-danger">{{$message}}</span>
                                        @enderror
                                    </div>
                                    <div class="col-3 mb-2">
                                        <label for="accion" class="form-label">Nómina Cuadratura</label>
                                        <select class="form-select" id="choices-multiple-groups" wire:model="gestionaNomina">
                                            <option value="">Elegir...</option>
                                            @foreach($nominas as $nomina)
                                                <option value="{{$nomina->id}}">{{ ucwords($nomina->titulo) }}</option>
                                            @endforeach
                                        </select>
                                        @error('gestionaNomina')
                                            <span class="text-danger">{{$message}}</span>
                                        @enderror
                                    </div>
                                    <div class="col-3 mb-1">
                                        <label for="cobro_agrupa" class="form-label">Campos Agrupa</label>
                                        <input type="text" class="form-control" value="" placeholder="rut, periodo" wire:model="gestionaAgrupaCampos"> 
                                        @error('gestionaAgrupaCampos')
                                            <span class="text-danger">{{$message}}</span>
                                        @enderror                           
                                    </div>
                                    <div class="col-3 mb-1">
                                        <label for="poliza" class="form-label">Deriva</label>
                                        <select class="form-select" wire:model="gestionaDeriva">
                                            <option value="">Elegir...</option>
                                            <option value="1">Si</option>
                                            <option value="0">No</option>
                                        </select>
                                        @error('gestionaDeriva')
                                            <span class="text-danger">{{$message}}</span>
                                        @enderror
                                    </div>
                                    <div class="col-3 mb-2">
                                        <label for="accion" class="form-label">Usuario</label>
                                        <select class="form-select" wire:model="gestionaDerivaUserId">
                                            <option value="">Elegir...</option>
                                            @foreach($derivarUsers as $derivarUser)
                                                <option value="{{$derivarUser->id}}">{{ucwords($derivarUser->name)}} {{ucwords($derivarUser->lastname)}}</option>
                                            @endforeach
                                        </select>
                                        @error('gestionaDerivaUserId')
                                            <span class="text-danger">{{$message}}</span>
                                        @enderror
                                    </div>
                                    <div class="col-3 mb-2">
                                        <label for="estado_id" class="form-label">Estado</label>
                                        <select class="form-select" wire:model="gestionaDerivaEstadoId">
                                            <option value="">Elegir...</option>
                                            @foreach($infoEstados as $infoEstado)
                                                <option value="{{$infoEstado->id}}">{{ucwords($infoEstado->titulo)}}</option>
                                            @endforeach
                                        </select>
                                        @error('gestionaDerivaEstadoId')
                                            <span class="text-danger">{{$message}}</span>
                                        @enderror
                                    </div>
                                    <div class="col-12 mb-2">
                                        <label for="accion" class="form-label">Observación</label>
                                        <textarea class="form-control" wire:model="gestionaObservacion"></textarea>
                                    </div>
                                    @error('gestionaObservacion')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                            </div>
                        @endif
                        
                        @if($proceso == 'derivar')
                            <div class="row text-left text-bold text-success pt-2 m-4 border">
                                <h6>Información para derivar</h6>
                                <div class="row">
                                    <div class="col-4 mb-1">
                                        <label for="poliza" class="form-label">Póliza</label>
                                        <input type="text" name="derivarPoliza" class="form-control" wire:model="derivarPoliza">
                                        @error('derivarPoliza')
                                            <span class="text-danger">{{$message}}</span>
                                        @enderror                     
                                    </div>
                                    <div class="col-4 mb-1">
                                        <label for="contrato" class="form-label">Contrato</label>
                                        <input type="text" name="derivarContrato" class="form-control" wire:model="derivarContrato">  
                                        @error('derivarContrato')
                                            <span class="text-danger">{{$message}}</span>
                                        @enderror                          
                                    </div>
                                    <div class="col-4 mb-2">
                                        <label for="accion" class="form-label">Usuario</label>
                                        <select wire:model="derivarUserId" class="form-control">
                                            <option value="">Elegir...</option>
                                            @foreach($derivarUsers as $derivarUser)
                                                <option value="{{$derivarUser->id}}">{{ucwords($derivarUser->name)}} {{ucwords($derivarUser->lastname)}}</option>
                                            @endforeach
                                        </select>
                                        @error('derivarUserId')
                                            <span class="text-danger">{{$message}}</span>
                                        @enderror
                                    </div>
                                    <div class="col-3 mb-2">
                                        <label for="estado_id" class="form-label">Estado Destino</label>
                                        <select class="form-select" wire:model="derivarEstadoId">
                                            <option value="">Elegir...</option>
                                            @foreach($infoEstados as $infoEstado)
                                                <option value="{{$infoEstado->id}}">{{ucwords($infoEstado->titulo)}}</option>
                                            @endforeach
                                        </select>
                                        @error('derivarEstadoId')
                                            <span class="text-danger">{{$message}}</span>
                                        @enderror
                                    </div>
                                    <!--
                                    <div class="col-12 mb-2">
                                        <label for="accion" class="form-label">Adjuntar Respaldo</label>
                                        <input class="form-control form-control-lg" id="formFileLg" type="file" wire:model="derivarArchivo">
                                    </div>
                                    -->
                                    <div class="col-12 mb-2">
                                        <label for="accion" class="form-label">Observación</label>
                                        <textarea class="form-control" wire:model="derivarObservacion"></textarea>
                                        @error('derivarObservacion')
                                            <span class="text-danger">{{$message}}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($proceso == 'derivar_masivo')
                            <div class="row text-left text-bold text-success pt-2 m-4 border">
                                <h6>Información para derivar</h6>
                                <div class="row">
                                    <div class="col-4 mb-2">
                                        <label for="accion" class="form-label">Usuario</label>
                                        <select wire:model="derivarUserId" class="form-select">
                                            <option value="">Elegir...</option>
                                            @foreach($derivarUsers as $derivarUser)
                                                <option value="{{$derivarUser->id}}">{{ucwords($derivarUser->name)}} {{ucwords($derivarUser->lastname)}}</option>
                                            @endforeach
                                        </select>
                                        @error('derivarUserId')
                                            <span class="text-danger">{{$message}}</span>
                                        @enderror
                                    </div>
                                    <div class="col-3 mb-2">
                                        <label for="estado_id" class="form-label">Estado Destino</label>
                                        <select class="form-select" wire:model="derivarEstadoId">
                                            <option value="">Elegir...</option>
                                            @foreach($infoEstados as $infoEstado)
                                                <option value="{{$infoEstado->id}}">{{ucwords($infoEstado->titulo)}}</option>
                                            @endforeach
                                        </select>
                                        @error('derivarEstadoId')
                                            <span class="text-danger">{{$message}}</span>
                                        @enderror
                                    </div>
                                    <div class="col-12 mb-2">
                                        <label for="accion" class="form-label">Observación</label>
                                        <textarea class="form-control" wire:model="derivarObservacion"></textarea>
                                    </div>
                                    @error('derivarObservacion')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                    @if($proceso !== 'individual')
                        <div class="modal-footer d-flex justify-content-between">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                            <button type="submit" class="btn btn-primary">Procesar</button>
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </div>
    {{-- FIN MODAL --}}

@push('js')
    <script>
        $(document).ready(function(){
            $("#marcarTodos").on('click', function(){
                var $ids = $("input[name='selectedIds[]']");
                $ids.each(function(i, el){
                    $(el).prop('checked', true);
                });
            });

        });

        function fn_calcular(valor, id)
        {

            const inputsNumericos = document.querySelectorAll('input[type="number"]');
            const sumaCreditos = @this.sumaCreditos;
            
            let nuevaSumaDebitos = 0;
            let nuevaDiferenciaCreditosDebitos = 0;

            inputsNumericos.forEach(input => {

                if(input.value != '' && parseInt(input.id) > 0)
                {
                    nuevaSumaDebitos = parseInt(input.value) + parseInt(nuevaSumaDebitos);
                }

            }); 

            nuevaDiferenciaCreditosDebitos = parseInt(sumaCreditos) - parseInt(nuevaSumaDebitos);
            
            @this.set('sumaDebitos', nuevaSumaDebitos);
            @this.set('diferenciaCreditosDebitos', nuevaDiferenciaCreditosDebitos);
            
        }

        function alerta(msj)
        {
            Swal.fire('Mensaje', msj, 'info')
        }

        function asignarMonto(id, monto)
        {
            @this.modificaMonto(id, monto);
        }

        Livewire.on('alerta', function(msj){
            Swal.fire('Mensaje', msj.titulo, 'info')
        });

        Livewire.on('abrirModalAclararIndividual', function(){
                $('#aclararIndividualOtrosModal').modal('show');
        });

        Livewire.on('cerrarModalFiltros', function(){
                $('#formModalFiltro').modal('hide');
        });

        Livewire.on('procesoConciliacion', function(msg){

            Swal.fire('Mensaje', msg.titulo, 'info')
            
        });

        Livewire.on('aclararCerrarModal', function(){
                $('#aclararModal').modal('hide');
        });


        Livewire.on('aclararAbrirModal', function(msj){
            
            if( msj > 0 )
            {
                $('#aclararModal').modal('show');
            }else
            {
                Swal.fire(
                    'Validación',
                    'Debes seleccionar al menos 1 registro',
                    'warning'
                )
            }

        });
    </script>
@endpush
</div>