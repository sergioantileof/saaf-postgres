<div>
    <div class="row my-4">
        <div class="col-sm-12 col-md-6 col-lg-6 my-2">
            <label for="nomina_id" class="form-label">Nóminas</label>
            <select class="form-select" wire:model="nomina_id">
                <option value="">Elegir...</option>
                @foreach ($nominas as $nomina)
                <option value="{{$nomina->id}}">{{ucwords($nomina->id)}} - {{ucwords($nomina->titulo)}}</option>                                    
                @endforeach
            </select>
        </div>
    </div>

    <div class="row">
        <div class="table-responsive">
            <table class="table text-nowrap table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>Categoría</th>
                        <th>Tipo</th>
                        <th>Cantidad Columnas</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($columnasTipos as $columnaTipo)
                        <tr scope="row">
                            <td>Nómina</td>
                            <td>{{ucwords($columnaTipo->tipo)}}</td>
                            <td>{{ucwords($columnaTipo->tipo)}}</td>
                            <td>
                                <button class="btn btn-success-light m-2" onclick="generarCopiado('{{$columnaTipo->tipo}}', 'nominas')">Copiar</button>
                            </td>
                        </tr>
                    @endforeach
                    @foreach($columnasInformes as $columnaInforme)
                        <tr scope="row">
                            <td>Informe</td>
                            <td>{{ucwords($columnaInforme->tipo)}}</td>
                            <td>{{ucwords($columnaInforme->titulo)}}</td>
                            <td>
                                <button class="btn btn-success-light m-2" onclick="generarCopiado('{{$columnaInforme->id}}', 'informes')">Copiar</button>
                            </td>
                        </tr>
                    @endforeach
                    @foreach($columnasGraficos as $columnaGrafico)
                        <tr scope="row">
                            <td>Gráfico</td>
                            <td>{{ucwords($columnaGrafico->tipo)}}</td>
                            <td>{{ucwords($columnaGrafico->titulo)}}</td>
                            <td>
                                <button class="btn btn-success-light m-2" onclick="generarCopiado('{{$columnaGrafico->id}}', 'graficos')">Copiar</button>
                            </td>
                        </tr>
                    @endforeach                                        
                </tbody>
            </table>
        </div>

        <div class="card-footer d-sm-flex d-block align-items-center justify-content-between my-5">
            <div class="m-2 mt-sm-0 mt-2">
                &nbsp;
            </div>
            <div class="m-2 mt-sm-0 mt-2">
                <a href="{{ route('cobros', [$userEmpresaId]) }}" class="btn btn-primary-light" >Listado de Nóminas</a>
            </div>
        </div>
    </div>
@push('js')
<script>
    function generarCopiado(tipo, tabla)
    {
        Swal.fire({
            title: "Confirmación",
            text: "Estas seguro que deseas clonar la configuración?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Si, clonar",
            cancelButtonText: "Cancelar"
        }).then((result) => {
            if (result.isConfirmed)
            {
                @this.generarCopiado(tipo, tabla);
                Swal.fire({
                    title: "Proceso ejecutándose",
                    html: "Espere mientras se ejecuta el proceso.",
                    timer: 40000,
                didOpen: () => {
                    Swal.showLoading();
                },
                }).then((result) => {
                });
            }
        });
    }

    Livewire.on('alerta', function(msj){
        Swal.fire('Mensaje', msj.titulo, msj.icono)
    });
</script>
@endpush    
</div>
