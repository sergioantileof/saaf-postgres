<div>
    <div class="tab-pane show active" id="personal-info" role="tabpanel">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-xl-7">
                <form wire:submit="agendarCargaDebito">

                    @if($procesoDebito == 2)
                        <div class="alert alert-danger alert-dismissible fade show my-2">
                            <p>La nómina seleccionada no tiene habilitado el proceso para importar nóminas.</p>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"><i class="bi bi-x"></i></button>
                        </div>
                    @endif

                    <div class="mb-3">
                        <label for="cobro_id" class="form-label">Nómina</label>
                        <select class="form-select" name="cobroId" wire:model.live="cobroId">
                            <option value="">Elegir...</option>
                            @foreach($nominas as $nomina)
                            <option value="{{$nomina->id}}">{{$nomina->id}} - {{ucwords($nomina->titulo)}}</option>
                            @endforeach
                        </select>
                    </div>
                    @if($categoria == 'colectivo')
                        <div class="mb-3">
                            <label for="first-name" class="form-label">Fecha Recepción</label>
                            <input class="form-control" type="date" placeholder="Fecha Entrega" name="fecha_entrega" wire:model="fecha_entrega">
                            <p>Completar si es colectivo</p>
                        </div>
                    @endif
                    <div class="mb-3">
                        <label for="first-name" class="form-label">Período Proceso</label>
                        <input class="form-control" type="date" placeholder="Período" name="periodo" wire:model="periodo">
                    </div>
                    <div class="mb-3">
                        <label for="first-name" class="form-label">Nombre Nómina a Importar</label>
                        <input class="form-control" type="text" placeholder="Nombre del archivo con extensión" name="archivo" wire:model="archivo">
                        <p>Si no ingresa el nombre del archivo, la plataforma buscará el nombre configurado por defecto.</p>
                    </div>
                    <div class="mb-3">
                        <label for="first-name" class="form-label">Acción</label>
                        <select class="form-select" wire:model="accion">
                            <option value="ejecutar">Ejecutar</option>
                            <option value="validar">Validar</option>
                        </select>
                    </div>
                    @if($aprobacion_importacion == '1')
                        <div class="mb-3">
                            <label for="first-name" class="form-label">Observación</label>
                            <div class="col-sm-12 col-md-12 col-xl-8">
                                <p class="fs-5 text-success">
                                    {!! \App\Support\HtmlSeguro::limpiar(nl2br((string) $observacion_importacion)) !!}
                                </p>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="form-check form-check-lg form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" id="aprobacion" wire:model="aprobacion">
                                <label class="form-check-label" for="aprobacion">Aprobar Importación</label>
                            </div>
                        </div>                        
                    @endif
                    <div class="col-12 text-center mb-3">
                        <a href="{{ route('cobros',1) }}" class="btn btn-success">Listado</a>
                        <button type="submit" class="btn btn-success" @disabled($procesoDebito == 2)>Importar Archivo</button>
                    </div>
                </form>
            </div>
            <div class="col-sm-12 col-md-12 col-xl-5">
                <div class="row mb-2">
                    <div class="col-sm-12 col-md-12 col-xl-4">Método</div>
                    <div class="col-sm-12 col-md-12 col-xl-8">: <span class="font-weight-bold">{{$importar}}</span></div>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-12 col-md-12 col-xl-4">Formato</div>
                    <div class="col-sm-12 col-md-12 col-xl-8">: <span class="font-weight-bold">{{$importar_formato}}</span></div>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-12 col-md-12 col-xl-4">Estructura Archivo</div>
                    <div class="col-sm-12 col-md-12 col-xl-8">: <span class="font-weight-bold">{{$disco_archivo}}</span></div>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-12 col-md-12 col-xl-4">Ruta en Disco</div>
                    <div class="col-sm-12 col-md-12 col-xl-8">: <span class="font-weight-bold">{{$disco_ruta}}</span></div>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-12 col-md-12 col-xl-4">Categoría</div>
                    <div class="col-sm-12 col-md-12 col-xl-8">: <span class="font-weight-bold">{{$categoria}}</span></div>
                </div>

                <br>

                @empty(!$configuraciones)
                    @foreach($configuraciones as $key => $configuracion)
                        <div class="row mb-2">
                            <div class="col-sm-12 col-md-12 col-xl-4">{{ucwords($configuracion['titulo'])}}</div>
                            <div class="col-sm-12 col-md-12 col-xl-8">: 
                                <span class="font-weight-bold">
                                    @if($configuracion['tipoDato'] == 'array' || $configuracion['tipoDato'] == 'textArray' || $configuracion['tipoDato'] == 'keyArray')
                                    
                                        @if(is_array($configuracion['valor']))
                                        
                                            @foreach($configuracion['valor'] as $val)
                                            
                                                {{trim($val)}}
                                                <br>
                                            
                                            @endforeach
                                        
                                        @endif  
                                    
                                    @else

                                        {{$configuracion['valor']}}
                                    
                                     @endif
                                </span>
                            </div>
                        </div>
                    @endforeach
                @endempty
            </div>
        </div>
    </div>
@push('js')
<script>
    Livewire.on('alerta', function(msj){
        Swal.fire('Mensaje', msj.titulo, 'info')
    });
</script>
@endpush
</div>