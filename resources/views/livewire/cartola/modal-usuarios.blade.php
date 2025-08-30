<div wire:ignore.self class="modal fade" id="usuarioCartola" tabindex="-1" aria-labelledby="usuarioCartolaModal" data-bs-keyboard="false" aria-hidden="true">
    <!-- Scrollable modal -->
    <div class="modal-dialog mmodal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="usuarioCartolaModal">
                    Crear nuevo usuario
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form wire:submit.prevent="createUser">
                <div class="modal-body">
                    <div class="col-xl-12">
                        <label for="input-placeholder" class="form-label">Nombres 2</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" placeholder="Nombres" wire:model="name">
                        @error('name')
                            <span class="text-danger">{{$message}}</span>
                        @enderror
                    </div>
                    <div class="col-xl-12">
                        <label for="input-placeholder" class="form-label">Apellidos</label>
                        <input type="text" class="form-control" id="lastname" name="lastname" placeholder="Nombres" wire:model="lastname">
                    </div>
                    <div class="col-xl-12">
                        <label for="input-placeholder" class="form-label">Correo Electrónico</label>
                        <input type="text" class="form-control" id="email" name="email" placeholder="Email" wire:model="email">
                    </div>
                    <div class="col-xl-12">
                        <table>
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>Nombre</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($usuarios as $usuario)
                            <tr>
                                <td>{{$usuario->id}}</td>
                                <td>{{ $usuario->name }} {{ $usuario->lastname }}</td>
                                <td>AC</td>
                            </tr>
                            @endforeach
                        </tbody>
                        </table>
                    </div>
                    <div class="col-xl-12">
                        <label for="input-placeholder" class="form-label">Agrega Usuarios</label>
                        <select class="form-select" name="user_id" wire:model="user_id">
                            <option value="" selected>Elegir</option>
                            @foreach($users as $user)
                            <option value="{{$user->id}}">{{ $user->name }} {{ $user->lastname }}</option>
                            @endforeach
                        </select>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary" wire:click="createUser" wire:loading.attr="disabled" wire:target="createUser" >Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>
@push('js')
<script>
    Livewire.on('abrirModal', function(msj){
        $('#usuarioCartola').modal('show');
    });
</script>
@endpush