<div class="row">
    <div class="col-xxl-12 col-xl-12">
        <div class="row text-center">
            <div class="card custom-card overflow-hidden">
                <div class="row text-center py-4">
                    <div class="col-sm-12 col-md-6 col-lg-4">
                        <span class="badge ounded-pill bg-outline-success" style="font-size: 13px">
                            Nómina: {{ ucwords($nomina->titulo) }}
                        </span>
                    </div>
                    <div class="col-sm-12 col-md-6 col-lg-2">
                        <select name="periodo" class="form-select" onchange="fn_filtrarGrafico({{$cobro_id}}, this.value)">
                            <option value="">Elegir...</option>
                            @foreach($periodos as $periodo)
                                <option value="{{$periodo->periodo}}" @if($periodoActual == $periodo->periodo) selected @endif>{{$periodo->periodo}} - {{$periodo->archivo}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-6 col-lg-2">
                        <span class="badge ounded-pill bg-outline-primary" style="font-size: 13px">
                            Actual: {{$subnominaPeriodo}} - {{$subnominaTitulo}}
                        </span>
                        @empty(!$subnominaAnteriorPeriodo && !$subnominaAnteriorTitulo)
                        <br>
                        <br>
                        <span class="badge ounded-pill bg-outline-secondary" style="font-size: 13px">
                            Anterior: {{$subnominaAnteriorPeriodo}} - {{$subnominaAnteriorTitulo}}
                        </span>
                        @endempty
                    </div>                    
                </div>
            </div>
        </div>
    </div>
</div>
