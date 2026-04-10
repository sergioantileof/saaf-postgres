<div class="row">
    <div class="col-xxl-12 col-xl-12">
        <div class="row text-center">
            <div class="card custom-card overflow-hidden">
                <div class="row text-center py-2">
                    <div class="col-sm-12 col-md-6 col-lg-4">
                        <span class="badge ounded-pill bg-outline-success" style="font-size: 13px">Nómina: {{ ucwords($titulo) }}</span>
                    </div>
                    <div class="col-sm-12 col-md-6 col-lg-2">
                        <select name="periodo" class="form-select" onchange="fn_filtrarGrafico({{ $cobroId }}, this.value)">
                            <option value="">Elegir...</option>
                            @foreach($periodos as $periodo)
                                <option value="{{$periodo->periodo}}" @if($periodoActual == $periodo->periodo) selected @endif>{{$periodo->periodo}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>