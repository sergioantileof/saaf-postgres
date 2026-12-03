<div>
    <style>

        .modal-dialog.modal-custom {
        max-width: 90%; /* o por ejemplo 80% */
        }
    </style>

    <div class="row">
        <div class="col-xl-12 my-3 border border-light">
            <div class="row py-2">
                <div class="col-2">
                    <label for="clasificaciones" class="form-label">Clasificación</label>
                    <select class="form-select" wire:model="clasificaciones">
                        <option value="">Elegir...</option>
                        @foreach($clasificacionesListados as $clasificacionListado)
                            <option value="{{$clasificacionListado->key}}">{{ucwords($clasificacionListado->titulo)}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-2">
                    <label for="categorias" class="form-label">Rut</label>
                    <input class="form-control" type="number"  wire:model="rut">
                </div>
                <div class="col-2">
                    <label for="categorias" class="form-label">Glosa</label>
                    <input class="form-control" type="text"  wire:model="glosa">
                </div>
                <div class="col-3">
                    <button type="button" class="btn btn-primary-light mt-4 mr-1" wire:click="aplicarFiltros" wire:loading.class="opacity-50" wire:loading.attr="disabled" wire:target="aplicarFiltros">Buscar</button>
                    <button type="button" class="btn btn-secondary-light mt-4" wire:click="borrarFiltros" wire:loading.class="opacity-50" wire:loading.attr="disabled" wire:target="borrarFiltros">Borrar Filtros</button>
                </div>
            </div>
        </div>
        <div class="col-xl-12">
            <div class="table-responsive">
                <table class="table text-nowrap table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>Categoría</th>
                            <th>Glosa</th>
                            <th>Rut</th>
                            <th>Fecha</th>
                            <th>Clasificación</th>
                            <th>Usuario</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bitacoras as $bitacora)
                            <tr scope="row">
                                <td>{{ucwords($bitacora->categoria)}}</td>
                                <td>{{ucwords($bitacora->glosa)}}</td>
                                <td>{{$bitacora->rut}}</td>
                                <td>{{$bitacora->fecha}}</td>
                                <td>{{ucwords($bitacora->clasificacion)}}</td>
                                <td>{{ucwords($bitacora->user->name)}} {{ucwords($bitacora->user->lastname)}}</td>
                                <td>
                                    <button wire:click="formDetalle({{$bitacora->id}})" class="btn btn-success-light" wire:loading.class="opacity-50" wire:loading.attr="disabled">Detalle</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                @if( $bitacoras->hasPages())
                    <div class="row pt-3">{{ $bitacoras->links() }}</div>
                @endif
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="verBitacoraModal" tabindex="-1" aria-labelledby="verBitacoraModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <!-- Scrollable modal -->
        <div class="modal-dialog modal-dialog-scrollable" style="max-width: 95%; width: 95%;">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="verBitacoraModalLabel">
                        Detalle Bitácora
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                @empty(!$bitacoraVista)
                    <div class="modal-body">
                        <div class="row">
                            <div class="table-responsive">
                                <table class="table text-nowrap table-bordered my-2" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>Rut</th>
                                            <th>Categoria</th>
                                            <th>Fecha</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr scope="row">
                                            <td>{{$bitacoraVista->rut}}</td>
                                            <td>{{$bitacoraVista->categoria}}</td>
                                            <td>{{$bitacoraVista->fecha->diffForHumans()}}</td>
                                        </tr>
                                    </tbody>
                                </table>
                                <table class="table text-nowrap table-bordered my-2" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>Asunto</th>
                                        </tr>
                                        <tr scope="row">
                                            <td>{{$bitacoraVista->glosa}}</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if($bitacoraVista->categoria != 'modificación manual')
                                        <tr>
                                            <th>Texto</th>
                                        </tr>
                                        <tr scope="row">
                                            @if($this->jsonValido === true)
                                                <td>
                                                    <table class="table text-nowrap table-bordered my-2" style="width:100%">
                                                        <thead>
                                                            @foreach(json_decode($bitacoraVista->texto) as $titulo => $text)
                                                                <tr>
                                                                    <th class="bg-light"><strong>{{ucwords($titulo)}}</strong></th>
                                                                    <th>{{ucwords($text)}}</th>
                                                                </tr>
                                                            @endforeach
                                                        </thead>
                                                    </table>
                                                </td>
                                            @elseif($this->jsonValido === false)
                                                <td>
                                                    <button onclick="exportarCSV('tablaContenido')" type="button" class="btn btn-success-light">
                                                        Descargar CSV
                                                    </button>
                                                    <span id="estadoCopia"></span>
                                                    <br>
                                                    <br>
                                                    {!! \App\Support\HtmlSeguro::limpiar($bitacoraVista->texto) !!}
                                                </td>
                                            @endif
                                        </tr>
                                        @endif
                                    </tbody>
                                </table>
                                <table class="table text-nowrap table-bordered my-2" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>Parámetro 1</th>
                                            <th>Parámetro 2</th>
                                            <th>Parámetro 3</th>
                                            <th>Parámetro 4</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr scope="row">
                                            <td>{{$bitacoraVista->parametro1}}</td>
                                            <td>{{$bitacoraVista->parametro2}}</td>
                                            <td>{{$bitacoraVista->parametro3}}</td>
                                            <td>{{$bitacoraVista->parametro4}}</td>
                                        </tr>
                                    </tbody>
                                </table>                                
                            </div>
                        </div>
                        @if($bitacoraVista->categoria == 'modificación manual')
                            <div class="row">
                                <div class="col-xl-6 my-2">
                                    <h6 class="text-danger">Antiguo</h6>
                                    <div class="table-responsive">
                                        <table class="table text-nowrap table-bordered" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>Campo</th>
                                                    <th>Valor</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($texto->anterior as $key => $txt)
                                                    <tr scope="row">
                                                        <td>{{$key}}</td>
                                                        <td>{{$txt}}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="col-xl-6 my-2">
                                    <h6 class="text-success">Nuevo</h6>
                                    <div class="table-responsive">
                                        <table class="table text-nowrap table-bordered" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>Campo</th>
                                                    <th>Valor</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($texto->actual as $keyA => $txtA)
                                                    <tr scope="row">
                                                        <td>{{$keyA}}</td>
                                                        <td>{{$txtA}}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                @endempty
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>    
@push('js')
<script>
    $(document).ready(function(){
        $('.select-basico-multiple').select2();
    });
    Livewire.on('modal', function(msj){
        $('#verBitacoraModal').modal(msj.estado);
    });
    Livewire.on('alerta', function(msj){
        Swal.fire('Mensaje', msj.titulo, 'info');
    });
</script>
@endpush
</div>