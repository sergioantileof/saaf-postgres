<div>
    <p>
        <a href="{{route('deudas', $cobroId)}}" class="btn btn-primary mb-3" title="Volver a la lista de registros">Volver al Detalle</a>
    </p>
    <div class="table-responsive" wire:ignore>
        <table class="table text-nowrap table-bordered" style="width:100%">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Rut</th>
                </tr>
            </thead>
            <tbody>
                <tr scope="row">
                    <td>
                        @if( empty($detalle->nombres) && empty($detalle->apellidos_1) && !empty($detalle->razon_social) )
                            {{ucwords($detalle->razon_social)}}
                        @else
                            {{ucwords($detalle->nombres)}} {{ucwords($detalle->apellidos_1)}} {{ucwords($detalle->apellidos_2)}}
                        @endif
                    </td>
                    <td>
                        {{$detalle->rut}}-{{$detalle->dv}}
                    </td>
                </tr>
            </tbody>
        </table>
        <br>

        @if( !empty($detalle->imagen_1) || !empty($detalle->imagen_2) || !empty($detalle->imagen_3) || !empty($detalle->imagen_4) )
            <table class="table text-nowrap table-bordered" style="width:100%">
                <thead>
                    <tr>
                        @if(!empty($detalle->imagen_1))
                        <th>{{$detalle->imagen_1}}</th>
                        @endif
                        @if(!empty($detalle->imagen_2))
                        <th>{{$detalle->imagen_2}}</th>
                        @endif
                        @if(!empty($detalle->imagen_3))
                        <th>{{$detalle->imagen_3}}</th>
                        @endif
                        @if(!empty($detalle->imagen_4))
                        <th>{{$detalle->imagen_4}}</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    <tr scope="row">
                        @if(!empty($detalle->imagen_1))
                        <td>
                            <p><img src="{{asset('archivos/imagenes/cobro_'.$cobroId.'/'.trim($detalle->imagen_1).'.jpg')}}" height="250" /></p>
                            <p><button type="button" class="btn btn-primary" wire:click="verImagen('{{trim($detalle->imagen_1).".jpg"}}')">Ver Original</button></p>
                        </td>
                        @endif
                        @if(!empty($detalle->imagen_2))
                        <td>
                            <p><img src="{{asset('archivos/imagenes/cobro_'.$cobroId.'/'.trim($detalle->imagen_2).'.jpg')}}" height="250" /></p>
                            <p><button type="button" class="btn btn-primary" wire:click="verImagen('{{trim($detalle->imagen_2).".jpg"}}')">Ver Original</button></p>
                        </td>
                        @endif
                        @if(!empty($detalle->imagen_3))
                        <td>
                            <p><img src="{{asset('archivos/imagenes/cobro_'.$cobroId.'/'.trim($detalle->imagen_3).'.jpg')}}" height="250" /></p>
                            <p><button type="button" class="btn btn-primary" wire:click="verImagen('{{trim($detalle->imagen_3).".jpg"}}')">Ver Original</button></p>
                        </td>
                        @endif
                        @if(!empty($detalle->imagen_4))
                        <td>
                            <p><img src="{{asset('archivos/imagenes/cobro_'.$cobroId.'/'.trim($detalle->imagen_4).'.jpg')}}" height="250" /></p>
                            <p><button type="button" class="btn btn-primary" wire:click="verImagen('{{trim($detalle->imagen_4).".jpg"}}')">Ver Original</button></p>
                        </td>
                        @endif
                    </tr>
                </tbody>
            </table>
        @else
            <p>
                <h6>
                    No existen imágenes relacionadas
                </h6>
            </p>
        @endif
    </div>

    <div class="modal fade" id="mostrarImagenModal" tabindex="-1" aria-labelledby="mostrarImagenModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <!-- Scrollable modal -->
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="mostrarImagenModalLabel">
                        Imagen: {{$imagen}}
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p><img src="{{asset('archivos/imagenes/cobro_'.$cobroId.'/'.$imagen)}}" style="width: 95%;" /></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
@push('js')
<script>
    Livewire.on('abrir-modal', function(msj){
        $('#mostrarImagenModal').modal('show');
    });
    Livewire.on('alerta', function(msj){
        Swal.fire('Mensaje', msj.titulo, 'info')
    });
</script>
@endpush
</div>