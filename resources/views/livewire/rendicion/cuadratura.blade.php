<div>
    <div class="row border my-2">
        <div class="col-sm-12 col-md-6 col-xl-2 py-3">
            <label for="fechaFiltro" class="form-label">Fecha</label>
            <select wire:model="fechaFiltro" class="form-select">
                <option value="">Elegir.....</option>
                @foreach($periodos as $periodo)
                    <option value="{{$periodo->periodo}}">{{$periodo->periodo}}</option>
                @endforeach
            </select>
        </div>
        <div class="col-sm-12 col-md-6 col-xl-2 py-3">
            <label for="documentoFiltro" class="form-label">Documento</label>
            <select wire:model="documentoFiltro" class="form-select">
                <option value="">Elegir.....</option>
                @foreach($auxiliares as $auxiliar)
                    <option value="{{$auxiliar->key}}">{{$auxiliar->key}} - {{ucwords($auxiliar->valor_1)}}</option>
                @endforeach
            </select>
        </div>        
        <div class="col-sm-12 col-md-6 col-xl-2 py-3">
            <br>
            <button type="button" class="m-1 btn btn-primary-light btn-wave" wire:click="generarResumen" wire:loading.class="opacity-50" wire:loading.attr="disabled">Generar Resumen</button>
        </div>
        <div class="col-sm-12 col-md-6 col-xl-2 py-3">
            @can('rendicion.lateral.detalle')
                <br>
                <a href="{{route('rendiciones.listado')}}" class="m-1 btn btn-success-light btn-wave">Listado Rendiciones</a>
            @endcan
        </div>
    </div>

    <div wire:loading wire:target="generarResumen">
        <div class="row">
            <div class="alert alert-success alert-dismissible fade show my-2">
                <div class="col-12">
                    <div class="d-flex align-items-center">
                        <strong>Generando cuadratura...</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        <div class="spinner-border ms-auto" role="status" aria-hidden="true"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @empty(!$cuadraturasTotales && !$cuadraturas)
        <div id="contenidoResumen" class="row border my-2" wire:loading.remove>
            <div class="table-responsive">
                <table class="table text-nowrap table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>Tipo</th>
                            <th>Cantidad</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    @php
                        $cantidades = 0;
                        $totales = 0;
                    @endphp
                        <tr scope="row">
                            <td>Saldo Anterior:</td>
                            <td>{{number_format(0, 0, ',', '.')}}</td>
                            <td>{{number_format($disponible_total_pesosAnterior, 0, ',', '.')}}</td>
                        </tr>                
                    <tbody>
                        @foreach($cuadraturasTotales as $cuadraturaTotal)
                        @php
                        if($cuadraturaTotal->tipo == 'debito')
                        {
                            $cantidadesA = $cuadraturaTotal->cantidad;
                            $totalesA = $cuadraturaTotal->total*-1;
                        }else{
                            $cantidadesA = $cuadraturaTotal->cantidad;
                            $totalesA = $cuadraturaTotal->total;                            
                        }
                        @endphp
                        <tr scope="row">
                            <td>{{ucwords($cuadraturaTotal->tipo)}}</td>
                            <td>{{number_format($cantidadesA, 0, ',', '.')}}</td>
                            <td>{{number_format($totalesA, 0, ',', '.')}}</td>
                        </tr>
                        @php
                            $cantidades += $cantidadesA;
                            $totales += $totalesA;
                        @endphp
                        @endforeach
                        <tr scope="row">
                            <td>Totales:</td>
                            <td>{{number_format($cantidades, 0, ',', '.')}}</td>
                            <td>{{number_format($totales, 0, ',', '.')}}</td>
                        </tr>
                        <tr scope="row">
                            @php
                                $disponible_total_pesosActual = $disponible_total_pesosAnterior+$totales;
                            @endphp
                            <td>Saldo Final:</td>
                            <td>{{number_format(0, 0, ',', '.')}}</td>
                            <td>{{number_format($disponible_total_pesosActual, 0, ',', '.')}}</td>
                        </tr>
                        @php
                            $totalGeneralPesos = ($disponible_total_pesosAnterior + $totales);
                            $diferenciaPesos = ($disponible_total_pesosAnterior - $disponible_total_pesosActual);
                        @endphp                        
                        {{-- <tr scope="row">
                            <td>Diferencia:</td>
                            <td>&nbsp;</td>
                            <td>{{number_format($diferenciaPesos, 0, ',', '.')}}</td>
                        </tr>                         --}}
                    </tbody>
                </table>
            </div>
        </div>
        <br>
        <br>
        <div id="contenidoDetalle" class="row border my-2" wire:loading.remove>
            <div class="table-responsive">
                <table class="table text-nowrap table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>Período</th>
                            <th>Tipo</th>
                            <th>Título</th>
                            <th>Factura</th>
                            <th>Cantidad</th>
                            <th>Total</th>
                            <th colspan="2" class="bg-success">Cuadradas</th>
                            <th colspan="2" class="bg-warning">No Cuadradas</th>
                            <th colspan="2" class="bg-danger">Histórico</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cuadraturas as $cuadratura)
                            @if($cuadratura->cantidad > 0)
                                <tr scope="row">
                                    <td>{{ucwords($cuadratura->periodo)}}</td>
                                    <td>{{ucwords($cuadratura->tipo)}}</td>
                                    <td>{{ucwords($cuadratura->titulo)}}</td>
                                    <td>{{$cuadratura->documento}}</td>
                                    <td>{{number_format($cuadratura->cantidad, 0, ',', '.')}}</td>
                                    <td>{{number_format($cuadratura->total, 0, ',', '.')}}</td>
                                    <td>{{number_format($cuadratura->cuadrada_cantidad, 0, ',', '.')}}</td>
                                    <td>{{number_format(\App\Helpers\NumerosHelpers::getNumeroSigno($cuadratura->cuadrada_pesos, $cuadratura->tipo), 0, ',', '.')}}</td>
                                    <td>{{number_format($cuadratura->no_cuadrada_cantidad, 0, ',', '.')}}</td>
                                    <td>{{number_format(\App\Helpers\NumerosHelpers::getNumeroSigno($cuadratura->no_cuadrada_pesos, $cuadratura->tipo), 0, ',', '.')}}</td>
                                    <td>{{number_format($cuadratura->historico_cantidad, 0, ',', '.')}}</td>
                                    <td>{{number_format(\App\Helpers\NumerosHelpers::getNumeroSigno($cuadratura->historico_pesos, $cuadratura->tipo), 0, ',', '.')}}</td>   
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endempty

@push('js')
<script>
    Livewire.on('ocultarDiv', function(msj){
        $('#contenidoResumen, #contenidoDetalle').addClass('d-none');
    });
    Livewire.on('mostrarDiv', function(msj){
        $('#contenidoResumen, #contenidoDetalle').removeClass('d-none');
    });    
</script>
@endpush    
</div>