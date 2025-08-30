<div>
    <div class="row mb-5">
        <div class="col-xl-12">
            <div class="card custom-card">
                <form wire:submit="generarMandatoBancario">
                @csrf
                    <div class="card-body">
                        <div class="tab-content">
                             <div class="tab-pane show active" id="personal-info" role="tabpanel">
                                <div class="p-sm-3 p-0">
                                    <h6 class="fw-semibold mt-2 text-success">
                                        Información Bancaria:
                                    </h6>
                                    <div class="row my-3">
                                        <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                            <label for="cuenta" class="form-label">Cuenta:</label>
                                            <input type="text" class="form-control" name="cuenta" wire:model="cuenta"> 
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                            <label for="banco" class="form-label">Banco:</label>
                                            <select class="form-select" name="banco" wire:model="banco">
                                                <option value="">Eligir...</option>
                                                @foreach($bancos as $banco)
                                                    <option value="{{$banco->codigo}}">{{ucwords($banco->codigo)}} - {{ucwords($banco->titulo)}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                            <label for="tipo_cuenta" class="form-label">Tipo Cuenta</label>
                                            <select class="form-select" name="tipo_cuenta" wire:model="tipo_cuenta">
                                                <option value="">Eligir...</option>
                                                <option value="corriente">Corriente</option>
                                                <option value="vista">Vista</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer py-3">
                        <div class="float-start">
                            <a href="{{route('cobros.gestion.campaña.envio.email', $deuda->id)}}" class="btn btn-secondary-light m-1">Enviar Email</a>
                            <a href="{{route('cobros.gestion.campaña.envio.email.template', [$deuda->id, 0])}}" class="btn btn-warning-light ms-1">
                                <i class="ri-mail-send-line"></i> Enviar Templates
                            </a>
                            <a href="{{ route('bitacoras.show', $idDeuda) }}"  class="btn btn-success-light m-1">Bitacoras</a>
                        </div>

                        <div class="float-end">
                            @if($existeArchivo)
                                <button type="button" wire:click="descargarMandatoBancarioPDF" class="btn btn-danger-light m-1" wire:loading.class="opacity-50" wire:loading.attr="disabled">Descargar PDF</button>
                            @endif
                            <button type="submit" class="btn btn-primary-light m-1" wire:loading.class="opacity-50" wire:loading.attr="disabled">Generar PDF</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @push('js')
        <script>
            $(document).ready(function(){
                $('.select-basico-multiple').select2({
                    placeholder: "Elegir...",
                });
    
            });
            
        </script>
    @endpush
</div>
