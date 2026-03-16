<div class="col-xxl-{{$espacio}} col-lg-6 col-md-6 col-sm-6">
    <div class="card custom-card">
        <div class="card-header">
            <div class="card-title">{{$tituloHtml}}</div>
        </div>
        <div class="card-body">
            <div id="{{$idContenedor}}"></div>
        </div>
    </div>
    <br>
@push('js')
    <script>
    $(document).ready(function(){
        graficoLINEBAR(@json($arrayGrafico), "#{{$idContenedor}}", "{{$alto}}", @json($colores), "{{$titulo}}", "{{$tituloX}}", "{{$tituloY}}", "{{$tipografico}}", "{{$apilar}}", "{{$msjY}}", "{{$msjX}}");
    });
    </script>
@endpush
</div>