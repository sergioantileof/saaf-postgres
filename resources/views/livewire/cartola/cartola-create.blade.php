<div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#crearUsuarioModal">Nueva Cartola</button>

    <div wire:ignore.self class="modal fade" id="crearUsuarioModal" tabindex="-1" aria-labelledby="crearUsuarioModal" data-bs-keyboard="false" aria-hidden="true">
        <!-- Scrollable modal -->
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="staticBackdropLabel2">
                        Crear nueva cartola
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form wire:submit.prevent="createCartola">
                    
                    <input type="hidden" name="user_id" value="{{ $user_id }}" />
                    <input type="hidden" name="empresa_id" value="{{ $empresa_id }}" />
                 
                    <div class="modal-body">
                        <div class="container">
                            <div class="row my-2">
                                <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                    <label for="input-placeholder" class="form-label">Banco</label>
                                    <select class="form-select" name="banco_id" wire:model="banco_id">
                                        <option>Elegir...</option>
                                        @foreach ($bancos as $banco)
                                            <option value="{{ $banco->id }}">{{ ucwords($banco->abreviado) }}</option>
                                        @endforeach
                                    </select>
                                    @error('banco_id')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                    <label for="input-placeholder" class="form-label">Cuenta Corriente</label>
                                    <input type="text" class="form-control @error('cta_cte') is-invalid @enderror" id="cta_cte" name="cta_cte" placeholder="Cuenta Corriente" wire:model="cta_cte">
                                    @error('cta_cte')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                    <label for="input-placeholder" class="form-label">Cargo/Abono</label>
                                    <select class="form-select" name="cargo_abono" wire:model="cargo_abono" required>
                                        <option>Elegir...</option>
                                        <option value="A,C">Cargos y Abonos</option>
                                        <option value="A">Abonos</option>
                                        <option value="C">Cargos</option>
                                    </select>
                                    @error('cargo_abono')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                    <label for="input-placeholder" class="form-label">Frecuencia</label>
                                    <input type="text" class="form-control" id="frecuencia" name="frecuencia" placeholder="Frecuencia" wire:model="frecuencia">
                                    @error('frecuencia')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                    <label for="input-placeholder" class="form-label">Moneda</label>
                                    <select class="form-select" name="moneda" wire:model="moneda" required>
                                        <option>Elegir...</option>
                                        <option value="clp">Pesos Chileno</option>
                                        <option value="usd">Dolar Americado</option>
                                        <option value="eur">Euro</option>
                                    </select>
                                    @error('moneda')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                    <label for="input-placeholder" class="form-label">Ejecución</label>
                                    <select class="form-select" name="ejecucion" wire:model="ejecucion" required>
                                        <option>Elegir...</option>
                                        <option value="upload">Upload</option>
                                        <option value="sftp">STFP</option>
                                        <option value="api">API Rest</option>
                                        <option value="s3">AWS</option>
                                    </select>
                                    @error('ejecucion')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                    <label for="input-placeholder" class="form-label">Formato</label>
                                    <select class="form-select" name="formato" wire:model="formato" required>
                                        <option>Elegir...</option>
                                        <option value="excel">Excel</option>
                                        <option value="csv">CSV</option>
                                        <option value="txt">TXT</option>
                                    </select>
                                    @error('formato')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                    <label for="input-placeholder" class="form-label">Descripción</label>
                                    <input type="text" class="form-control" id="descripcion" name="descripcion" placeholder="Descripción" wire:model="descripcion">
                                    @error('descripcion')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                    <label for="input-placeholder" class="form-label">Tolerancia $</label>
                                    <input type="text" class="form-control" id="tolerancia_pesos" name="tolerancia_pesos" placeholder="Tolerancia $" wire:model="tolerancia_pesos" required>
                                    @error('tolerancia_pesos')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                    <label for="input-placeholder" class="form-label">Tolerancia %</label>
                                    <input type="text" class="form-control" id="tolerancia_porcentaje" name="tolerancia_porcentaje" placeholder="Tolerancia %" wire:model="tolerancia_porcentaje" required>
                                    @error('tolerancia_porcentaje')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                    <label for="input-placeholder" class="form-label">Retroactivo</label>
                                    <input type="text" class="form-control" id="retroactivo" name="retroactivo" placeholder="Tolerancia %" wire:model="retroactivo" required>
                                    @error('tolerancia_porcentaje')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                    <label for="input-placeholder" class="form-label">Nómina</label>
                                    <br />
                                    <select name="cobro_id" wire:model="cobro_id" class="select-basico-multiple form-select">
                                        <option value="">Elegir nómina</option>
                                        @foreach ($cobros as $cobro)
                                            <option value="{{ $cobro->id }}">{{ ucwords($cobro->titulo) }}</option>
                                        @endforeach
                                    </select>
                                    @error('cobro_id')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="row my-2">
                                <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                    <label for="input-placeholder" class="form-label">Cajero Principal</label>
                                    <br />
                                    <select name="user_cajero_id" wire:model="user_cajero_id" class="select-basico-multiple form-select" required>
                                        <option value="" selected disabled>Elegir Usuario</option>
                                        @foreach ($users as $user)
                                            <option value="{{ $user->id }}">{{ ucwords($user->name) }} {{ ucwords($user->lastname) }}</option>
                                        @endforeach
                                    </select>
                                    @error('user_cajero_id')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col-sm-12 col-md-6 col-lg-4 my-2">
                                    <label for="input-placeholder" class="form-label">Usuarios</label>
                                    <br />
                                    <select name="usersCartola" wire:model="usersCartola" class="select-basico-multiple form-select" multiple>
                                        <option value="" selected disabled>Elegir Usuarios</option>
                                        @foreach ($users as $user)
                                            <option value="{{ $user->id }}">{{ ucwords($user->name) }} {{ ucwords($user->lastname) }}</option>
                                        @endforeach
                                    </select>
                                    @error('usersCartola')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary" wire:click="createCartola" wire:loading.attr="disabled" wire:target="createCartola" >Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @push('js')
        <script>
            Livewire.on('alert', function(msj){
                Swal.fire('Mensaje', msj.titulo, 'info')
                $('#crearUsuarioModal').modal('hide');
            });
            
            $(document).ready(function(){
                $('.select-basico-multiple').select2({
                    dropdownParent: $('#crearUsuarioModal'),
                    placeholder: "Elegir...",
                });

            });
            
        </script>
    @endpush
</div>