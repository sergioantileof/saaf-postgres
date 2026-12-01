<div class="row">
    <div class="col-xl-6">
        <div class="card custom-card">
            <div class="card-header">
                <div class="card-title">Distribución Estados de Casos</div>
            </div>
            <div class="card-body">
                <div id="pie-estados-mes-historico"></div>
            </div>
        </div>
    </div>
    <div class="col-xl-6">
        <div class="card custom-card">
            <div class="card-header">
                <div class="card-title">Gestiones</div>
            </div>
            <div class="card-body">
                <div id="pie-bitacora-acciones-clasificacion"></div>
            </div>
        </div>
    </div>
</div>
@push('js')
    <script>
        $(document).ready(function(){
            graficoC1(@json($estadosHistorico), "#pie-estados-mes-historico", "evento");
            graficoC2(@json($bitacoraAccionesClasificacion), "#pie-bitacora-acciones-clasificacion", "evento");
        });
    </script>
@endpush