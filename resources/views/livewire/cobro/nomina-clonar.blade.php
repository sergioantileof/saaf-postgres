<div>
    <div class="row">
        <div class="card-body">
            <div class="tab-content">
                <div class="tab-pane show active">
                    <div class="p-sm-3 p-0">
                        <div class="row my-3">
                            <div class="col-xl-6 my-2">
                                <label for="titulo" class="form-label">Título</label>
                                <input type="text" class="form-control" wire:model="titulo">
                                @error('titulo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="disco_ruta" class="form-label">Ruta Nómina</label>
                                <input type="text" class="form-control" wire:model="disco_ruta">
                                @error('disco_ruta')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col-xl-6 my-2">
                                <label for="disco_archivo" class="form-label">Nombre del Archivo</label>
                                <input type="text" class="form-control" wire:model="disco_archivo">
                                @error('disco_archivo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>                                                         
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <div class="float-end m-4">
                <a href="{{ route('cobros', [$userEmpresaId]) }}" class="btn btn-primary-light" >Listado de Nóminas</a>
                <button type="button" class="btn btn-secondary-light m-1" wire:click="generarCopiado" wire:loading.attr="disabled" wire:target="generarCopiado">Clonar Nómina</button>
            </div>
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
