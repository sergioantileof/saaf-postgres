<div class="col-sm-12 col-md-{{$espacio}} col-xl-{{$espacio}} m-0">
    <div class="card custom-card">
        <div class="card-header">
            <div class="card-title">{{$titulo}}</div>
        </div>
        <div class="card-body">
            <div id="{{$graficoId}}"></div>
        </div>
    </div>
@push('js')
    <script>
    $(document).ready(function(){
        graficoLINEBAR_DUO(@json($arrayGrafico), "#{{$graficoId}}", "{{$alto}}", @json($colores), "{{$titulo}}", "{{$tituloX}}", "{{$tituloY}}", "{{$tipografico}}");
    });
    </script>
@endpush
</div>