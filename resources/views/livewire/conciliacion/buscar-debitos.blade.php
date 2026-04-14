<div>
<style>
    .custom-scrollbar {
        height: 500px; /* Altura del div */
        overflow-y: auto; /* Scroll vertical */
    }

    /* Cambiar el color de la barra (solo navegadores Webkit: Chrome, Safari, Edge) */
    .custom-scrollbar::-webkit-scrollbar {
        width: 8px; /* Ancho de la barra */
    }

    .custom-scrollbar::-webkit-scrollbar-track {
        background: #333335; /* Color del fondo de la barra */
        border-radius: 10px;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #7e7d7d; /* Color de la barra (ej: azul Bootstrap) */
        border-radius: 10px;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: #7e7d7d; /* Color al pasar el mouse */
    }
</style>    
    <!-- INICIO MODAL -->
    <div wire:ignore.self class="modal fade" id="formAccionMasivaImportar" tabindex="-1" aria-labelledby="formAccionMasivaImportarLabel" data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formAccionMasivaImportarLabel">
                        Importar Archivo Excel
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="procesoAccionMasivaImportar">
                    <div class="modal-body">
                        <p class="my-2">
                            El archivo a importar no debe superar los 3 MB
                        </p>
                        <div class="row m-3">

                            <label for="excel" class="form-label">Archivo</label>
                            <input class="form-control form-control-lg" type="file" wire:model="excel" onclick="fnDeleteArrayErrores()">
                            @error('excel')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-12" wire:loading wire:target="excel">
                                <p class="text-success text-center">
                                    Subiendo archivo...
                                </p>
                            </div>

                            <div class="col-12" wire:loading wire:target="procesoAccionMasivaImportar">
                                <p class="text-success text-center">
                                    Procesando archivo...
                                </p>
                            </div>
                        </div>


                        @if(!empty($errores))
                            <div class="row m-2" wire:loading.remove id="contenedorErrores">
                                <div class="col-12">
                                    <h6 class="text-danger">
                                        Se detectaron {{count($errores)}} errores de validación 
                                    </h6>
                                    <div class="row @if(count($errores) > 10) custom-scrollbar @endif">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Fila</th>
                                                    <th>Campo</th>
                                                    <th>Errores</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($errores as $erro)
                                                <tr>
                                                    <td>{{$erro['row']}}</td>
                                                    <td>{{$erro['attribute']}}</td>
                                                    <td>
                                                        @foreach($erro['errors'] as $err)
                                                            {{ $err }}<br>
                                                        @endforeach
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="row border">
                            <div class="col-12 mx-2 my-4">
                                <p class="text-success">
                                    Formato archivo Excel a importar
                                </p>
                                <table class="table table-bordered">
                                    <thead>
                                        <tr class="text-center">
                                            <th>A</th>
                                            <th>B</th>
                                            <th>C</th>
                                            <th>D</th>
                                            <th>E</th>
                                            <th>F</th>
                                            <th>G</th>
                                            <th>H</th>
                                            <th>I</th>
                                        </tr>
                                        <tr>
                                            <th>Código</th>
                                            <th>Contrato</th>
                                            <th>Rut</th>
                                            <th>Período</th>
                                            <th>Vencimiento</th>
                                            <th>Razón Social</th>
                                            <th>Total</th>
                                            <th>Estado</th>
                                            <th>Observación</th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer d-flex justify-content-between">
                        <button type="button" class="btn btn-secondary-light" data-bs-dismiss="modal">Cerrar</button>
                        @if($excel)
                            <button type="button" class="btn btn-primary-light" wire:click="procesoAccionMasivaImportar" wire:loading.attr="disabled" wire:target="procesoAccionMasivaImportar">Procesar Archivo</button>
                        @endif                        
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- FIN MODAL -->   
    
    <!-- INICIO MODAL -->
    <div wire:ignore.self class="modal fade" id="formShowDetallePersonas" tabindex="-1" aria-labelledby="formShowDetallePersonasLabel" data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog" style="max-width: 95%; width: 100%;">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formShowDetallePersonasLabel">
                        Detalle de Personas
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="procesoCuadratura">
                    <div class="modal-body">

                        <div class="row border my-2">
                            <div class="col-6">
                                <div class="col-12 mx-1 my-2">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr class="text-center">
                                                <th>ID</th>
                                                <th>PERÍODO</th>
                                                <th>RUT</th>
                                                <th>CONTRATO</th>
                                                <th>FOLIO</th>
                                                <th>TOTAL</th>
                                                <th>ABONO</th>
                                            </tr>
                                            @empty(!$debitoDetalle)
                                                <tr>
                                                    <td>{{$debitoDetalle->id}}</td>
                                                    <td>{{$debitoDetalle->periodo}}</td>
                                                    <td>{{$debitoDetalle->rut}}</td>
                                                    <td>{{$debitoDetalle->contrato}}</td>
                                                    <td>{{$debitoDetalle->folio_documento}}</td>
                                                    <td>{{number_format($debitoDetalle->total, 0, ',', '.')}}</td>
                                                    <td>{{$debitoDetalle->abono}}</td>
                                                </tr>
                                            @endempty
                                        </thead>
                                    </table>
                                </div>
                                <div class="col-12 mx-1 my-2">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr class="text-center">
                                                <th>ID</th>
                                                <th>RUT</th>
                                                <th>NOMBRES APELLIDOS</th>
                                                <th>TOTAL</th>
                                                <th>ABONO</th>
                                            </tr>
                                            @empty(!$detalles)
                                                @foreach($detalles as $detalle)
                                                    <tr>
                                                        <td>{{$detalle->id}}</td>
                                                        <td>{{$detalle->rut_2}}</td>
                                                        <td>{{ucwords($detalle->nombres)}} {{ucwords($detalle->apellidos_1)}} {{ucwords($detalle->apellidos_2)}}</td>
                                                        <td>{{number_format($detalle->total, 0, ',', '.')}}</td>
                                                        <td><input type="number" class="form-control w-50" wire:model="detallesIds.{{$detalle->id}}"></td>
                                                    </tr>
                                                @endforeach
                                            @endempty
                                        </thead>
                                    </table>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="col-12 mx-1 my-2">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr class="text-center">
                                                <th>MONTO</th>
                                                <th>RUT</th>
                                            </tr>
                                            <tr>
                                                <td><input type="text" class="form-control w-25" wire:model="creditoBanco"></td>
                                                <td><input type="text" class="form-control w-25" wire:model="creditoBanco"></td>
                                                <td><button type="button" class="btn btn-secondary-light" wire:click="buscarCreditos">Buscar</button></td>
                                            </tr>
                                        </thead>
                                    </table>
                                </div>
                                <div class="col-12 mx-1 my-2">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr class="text-center">
                                                <th>ID</th>
                                                <th>BANCO</th>
                                                <th>GLOSA</th>
                                                <th>MONTO</th>
                                                <th>RUT</th>
                                            </tr>
                                            {{-- @empty(!$debitoDetalle) --}}
                                                <tr>
                                                    <td>CREDITO 1</td>
                                                    <td>CREDITO 1</td>
                                                    <td>CREDITO 1</td>
                                                    <td>CREDITO 1</td>
                                                    <td>CREDITO 1</td>
                                                </tr>
                                            {{-- @endempty --}}
                                        </thead>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer d-flex justify-content-between">
                        <button type="button" class="btn btn-secondary-light" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary-light" wire:click="procesoCuadratura" wire:loading.attr="disabled" wire:target="procesoCuadratura">Procesar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- FIN MODAL -->   
    
    <div class="row">
        <div class="card custom-card pt-4">
            <div class="row">
                <x-jet.msj-sesion />
            </div>
            <div class="row mb-2">
                <div class="col-xl-8">
                    <div class="input-group">
                        <select class="form-select" wire:model="nominaIdFiltro">
                            <option value="">Elegir Nómina...</option>
                            @foreach($nominasCobros as $nominaCobro)
                                <option value="{{$nominaCobro->id}}">{{$nominaCobro->id}} - {{ucwords($nominaCobro->titulo)}}</option>
                            @endforeach
                        </select>
                        <select class="form-select" wire:model="estadoFiltro">
                            <option value="">Elegir Estado...</option>
                            <option value="pendiente">Pendiente</option>
                            <option value="aprobado">Aprobado</option>
                            <option value="rechazado">Rechazado</option>
                        </select>
                        <input type="date" class="form-control" placeholder="Periodo" wire:model="periodoFiltro">
                        <input type="text" class="form-control" placeholder="Rut" wire:model="rutFiltro">
                        <input type="text" class="form-control" placeholder="Razón Social" wire:model="razonSocialFiltro">
                        <input type="text" class="form-control" placeholder="Monto" wire:model="montoFiltro">
                    </div>
                </div>
                <div class="col-xl-4">
                    <div class="btn-group">
                        <button type="button" class="btn btn-primary-light" wire:click="procesarFiltro" wire:loading.class="opacity-50" wire:loading.attr="disabled" wire:target="procesarFiltro">Filtrar</button>
                        <button type="button" class="btn btn-success-light" wire:click="exportarFiltroAplicado" wire:loading.class="opacity-50" wire:loading.attr="disabled" wire:target="exportarFiltroAplicado"><i class="ri-folder-download-fill"></i> Exportar</button>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="table-responsive">
                    <table class="table text-nowrap table-bordered" style="width:100%">
                        <thead class="table-ligth border">
                            <tr>
                                <th>Póliza/Contrato</th>
                                <th>Rut</th>
                                <th>Período</th>
                                <th>Razón Social</th>
                                <th>Total</th>
                                <th>Estado</th>
                                <th>&nbsp;</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($nominas->total() > 0)
                                @foreach($nominas as $nomina)
                                    <tr scope="row">
                                        <td>{{$nomina->contrato}}</td>
                                        <td>{{$nomina->rut}}</td>
                                        <td>{{$nomina->periodo}}</td>
                                        <td>{{ucwords($nomina->razon_social)}}</td>
                                        <td>{{number_format($nomina->total, 0, ',', '.')}}</td>
                                        <td>{{ucwords($nomina->estadoTable->titulo)}}</td>
                                        <td>
                                            <div class="btn-group my-1 me-2">
                                                <button class="btn btn-success-light" wire:click="showDetallePersonas('{{$nomina->id}}', '{{$nomina->rut}}', '{{$nomina->contrato}}', '{{$nomina->periodo}}')">Detalle</button>
                                            </div>                                            
                                        </td>
                                    </tr>
                                @endforeach
                            @elseif($nominas->total() === 0)
                                <tr scope="row">
                                    <td colspan="8" class="p-4 fs-12 text-center text-danger">No existen registros para la búsqueda</td>
                                </tr>
                            @endempty
                        </tbody>
                    </table>
                    @if( $nominas->hasPages())
                        <div class="row pt-3">{{ $nominas->links() }}</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@push('js')
<script>
    Livewire.on('modal', function(obj){
        $('#'+obj.id).modal(obj.estado);            
    });    
    Livewire.on('alerta', function(msj){
        Swal.fire('Mensaje', msj.titulo, msj.icono)
    });

    function fnDeleteArrayErrores()
    {
        const elemento = document.getElementById('contenedorErrores');
        if(elemento)
        {
            elemento.innerHTML = '';
            @this.errores = [];
        }
    }
</script>
@endpush
</div>