<div class="row">
    <div class="col-xl-{{$col}}">
        <div class="card custom-card">
            <div class="card-header">
                <div class="card-title">Llamadas Saliente por Fecha</div>
            </div>
            <div class="card-body">
                <div id="llamadas-out-por-fecha"></div>
            </div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="card custom-card">
            <div class="card-header">
                <div class="card-title">Evolución Estados Llamadas</div>
            </div>
            <div class="card-body">
                <div id="pie-estados-llamadas-out"></div>
            </div>
        </div>
    </div>    
</div>
@push('js')
    <script>
        $(document).ready(function(){
            graficoA(@json($llamadasOUTFechas), "#llamadas-out-por-fecha");
            graficoC(@json($llamadasOUTEstados), "#pie-estados-llamadas-out", "evento");
        });
    </script>
@endpush