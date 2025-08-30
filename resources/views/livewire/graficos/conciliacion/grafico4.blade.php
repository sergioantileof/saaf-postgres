<div class="col-sm-12 col-md-{{$espacio}} col-xl-{{$espacio}}">
    <div class="card custom-card">
        <div class="card-header">
            <div class="card-title">{{$titulo}}</div>
        </div>
        <div class="card-body">
            <div id="grafico4"></div>
        </div>
    </div>
    <br>
@push('js')
    <script>
    $(document).ready(function(){
        graficoBARCOMB(@json($arrayGrafico), "#grafico4", "{{$alto}}", @json($colores), "{{$titulo}}", "{{$tituloX}}", "{{$tituloY}}", "{{$tipografico}}");
    });
    </script>
@endpush
</div>
