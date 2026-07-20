<div class="mt-3">
    <div class="row">
        <div class="card custom-card">
            <div class="card-header">
                <div class="col-xl-12 text-left">
                    <h5>
                        Información Histórica
                    </h5>
                </div>
            </div>
        </div>
    </div>    
    
    <div class="row border">
        <div class="card custom-card">
            <div class="card-header">        
                <div class="col-xl-2">
                    <label for="nomina" class="form-label">Nómina</label>
                    <select class="form-select" wire:model.live="nomina">
                        <option value="">Elegir...</option>
                        @foreach($nominas as $nomina)
                        <option value="{{$nomina->id}}">{{ucwords($nomina->titulo)}}</option>                                    
                        @endforeach
                    </select>
                </div>
                <div class="col-xl-2">
                    <label for="tiempo" class="form-label">Tiempo</label>
                    <select class="form-select" wire:model.live="tiempo">
                        <option value="">Todos...</option>
                        <option value="3">Últimos 3 meses</option>
                        <option value="6">Últimos 6 meses</option>
                        <option value="9">Últimos 9 meses</option>
                        <option value="12">Últimos 12 meses</option>
                        <option value="18">Últimos 18 meses</option>
                    </select>
                </div>
                <div class="col-xl-2">
                    <label for="visualizar" class="form-label">Visualizar</label>
                    <select class="form-select" wire:model.live="visualizar">
                        <option value="">Todos...</option>
                        <option value="cantidad">Cantidad</option>
                        {{-- <option value="porcentaje">Porcentaje</option> --}}
                        <option value="total">Total</option>
                    </select>
                </div>
                <div class="col-xl-2">
                    <button type="button" class="btn btn-primary-light m-2 mt-4" wire:click="actualizar" wire:target="actualizar" wire:loading.class="opacity-50" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="actualizar">Actualizar</span>
                        <span wire:loading wire:target="actualizar">Actualizando</span>            
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="row border">
        <div class="col-12 my-3 py-2 text-center bg-white" style="height: 100px;" wire:loading="boot">
            <h5 class="text-success pt-3">
                Actualizando y generando gráficos
            </h5>
        </div>
    </div>

    <div class="row my-2" wire:loading.remove="boot">
        <div class="col-sm-12 col-md-12 col-xl-8">
            <div class="card custom-card h-100">
                <div class="card-header">
                    <div class="card-title">Devengo por Período</div>
                </div>
                <div class="card-body">
                    <div wire:ignore id="grafico-recaudacion-mes"></div>
                </div>
            </div>
        </div>
        <div class="col-sm-12 col-md-12 col-xl-4">
            <div class="card custom-card h-100">
                <div class="card-header">
                    <div class="card-title">Distribución de Devengo</div>
                </div>
                <div class="card-body">
                    <div wire:ignore id="distribucion-cobranza-pie"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row my-2" wire:loading.remove="boot">
        <div class="col-sm-12 col-md-12 col-xl-6">
            <div class="card custom-card h-100">
                <div class="card-header">
                    <div class="card-title">Nómina y Devengo por Período</div>
                </div>
                <div class="card-body">
                    <div wire:ignore id="grafico-nomina-devengo"></div>
                </div>
            </div>
        </div>
        <div class="col-sm-12 col-md-12 col-xl-6">
            <div class="card custom-card h-100">
                <div class="card-header">
                    <div class="card-title">Porcentaje de Efectividad por Período</div>
                </div>
                <div class="card-body">
                    <div wire:ignore id="grafico-efectividad"></div>
                </div>
            </div>
        </div>
    </div>

    @push('js')
        <script>
            document.addEventListener('livewire:init', () => {

                var chart = graficoLINEBAR_DUO(@json($arrayGrafico), "#grafico-recaudacion-mes", 500, @json($colores), "Devengo por Período", "Período", "Cantidad", "bar");

                Livewire.on('actualizarGrafico', (event) => {
                    chart.updateSeries(event.datos.series);
                    chart.updateOptions({xaxis: { categories: event.datos.categorias }});
                });


                var chartPIE = graficoPIE(@json($arrayGraficoPie), "#distribucion-cobranza-pie", 500, @json($colores), "Distribución de Devengo", null, null, "donut");

                Livewire.on('actualizarGraficoPIE', (event2) => {
                    chartPIE.updateSeries(event2.datos.cantidad);
                    chartPIE.updateOptions({xaxis: { categories: event2.datos.campo }});
                });

                var chart2 = graficoLINEBAR(@json($arrayGraficoDevengoPeriodo), "#grafico-nomina-devengo", 500, @json($colores), "Nómina y Devengo por Período", "Período", "Cantidad", "bar", true);

                Livewire.on('actualizarGraficoDevengo', (event) => {
                    chart2.updateSeries(event.datos.series);
                    chart2.updateOptions({xaxis: { categories: event.datos.categorias }});
                });
                
                var chart3 = graficoLINEBAR(@json($getQueryEfectividad), "#grafico-efectividad", 500, @json($colores), "Efectividad por Período", "Período", "Cantidad", "bar", false);

                Livewire.on('actualizarGraficoEfectividad', (event) => {
                    chart3.updateSeries(event.datos.series);
                    chart3.updateOptions({xaxis: { categories: event.datos.categorias }});
                });                

            }); 
        </script>
    @endpush    
</div>