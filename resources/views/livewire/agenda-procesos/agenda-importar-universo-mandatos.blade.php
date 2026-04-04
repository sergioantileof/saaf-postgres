<div class="card custom-card">
    <div class="card-header">
        <div class="card-title">
            Agendar Exportación Reporte Seguros
        </div>
    </div>
    <div class="card-body">
        <x-jet.msj-sesion />
        <div class="pt-3 pb-3 px-4">
            <form wire:submit.prevent="agendarProceso">
                <div class="row">
                    <div class="col-7 p-2 m-1 border">
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-xl-6 my-2">
                                    <label for="archivo" class="form-label">Nombre Archivo</label>
                                    <input type="text" class="form-control" placeholder="Nombre Archivo" wire:model="archivo">
                                    @error('archivo')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-xl-6 my-2">
                                    <label for="categoria" class="form-label">Categoría</label>
                                    <select class="form-select" wire:model="categoria">
                                        <option value="">Elegir...</option>
                                        @foreach($tiposUniversos as $tipoUniverso)
                                            <option value="{{$tipoUniverso}}">{{ucwords($tipoUniverso)}}</option>                                            
                                        @endforeach
                                    </select>
                                    @error('categoria')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-xl-6 my-2">
                                    <label for="banco" class="form-label">Banco</label>
                                    <select class="form-select" wire:model="bancoCodigo">
                                        <option value="">Elegir...</option>
                                        <option value="000">000 - Transbank</option> 
                                        @foreach($bancos as $banco)
                                            <option value="{{$banco->codigo}}">{{$banco->codigo}} - {{ucwords($banco->abreviado)}}</option>                                            
                                        @endforeach
                                    </select>
                                    @error('bancoCodigo')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>                                
                            </div>
                        </div>
                    </div>
                    <div class="col-7 p-2 m-1 border">
                        <h6>Ejecutar en fecha y hora específica</h6>
                        <br>
                        <div class="row">
                            <div class="col-6 my-3">
                                <label for="fecha_ejecucion" class="form-label">Fecha Ejecución</label>
                                <input type="date" class="form-control" wire:model="fecha_ejecucion" value="{{old('fecha_ejecucion')}}">
                                @error('fecha_ejecucion')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-6 my-3">
                                <label for="hora_ejecucion" class="form-label">Hora Ejecucion</label>
                                <input type="time" class="form-control" wire:model="hora_ejecucion" value="{{old('hora_ejecucion')}}">
                                @error('hora_ejecucion')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex items-center justify-center my-4">
                    <div class="row my-2">
                        <div class="col-4">
                            <button type="submit" class="btn btn-success-light m-1">Agendar Proceso</button>
                        </div>
                        <div class="col-3 d-flex justify-content-end">
                            <a href="{{ route('importador') }}" class="btn btn-secondary-light m-1">Importadores</a>
                        </div>
                    </div>
                </div>    
            </form>
        </div>
    </div>
    @push('js')
        <script>
            Livewire.on('alerta', function(msj){
                Swal.fire('Mensaje', msj.titulo, msj.icono)
            });
        </script>
    @endpush    
</div>