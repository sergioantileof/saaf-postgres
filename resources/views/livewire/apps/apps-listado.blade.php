<div>
    <div class="row my-3">
        <div class="col-xl-12">
            <div class="table-responsive">
                <table class="table text-nowrap table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Título</th>
                            <th>Tipo</th>
                            <th>Nómina</th>
                            <th>Valores</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($appsLabels as $appLabel)
                            <tr scope="row">
                                <td>{{$appLabel->id}}</td>
                                <td>{{ucwords($appLabel->titulo)}}</td>
                                <td>{{$appLabel->tipo}}</td>
                                <td>{{(isset($appLabel->appsable->titulo)) ? ucwords($appLabel->appsable->titulo) : NULL}}</td>
                                <td>
                                    @if($appLabel->tipo == 'json-n-0' || $appLabel->tipo == 'json-n-1' || $appLabel->tipo == 'json-n-2')
                                    <pre>
                                        {!! \App\Support\HtmlSeguro::limpiar($appLabel->valor) !!}
                                    </pre>
                                    @elseif($appLabel->tipo == 'unico')
                                        {{substr($appLabel->valor, 0, 50)}}
                                        @if(strlen($appLabel->valor) > 50) ... @endif                                    
                                    @endif
                                </td>
                                <td>{{ucwords($appLabel->estado->titulo)}}</td>
                                <td>
                                    <button type="button" class="btn btn-warning-light m-1" wire:click="formActualizar({{$appLabel->id}})" title="Editar"><i class="ri-edit-line"></i></button> 
                                    @if(!empty($appLabel->url))
                                        <a class="btn btn-success-light m-1" target="_blank" href="{{url($appLabel->url)}}" title="Ir a: {{url($appLabel->url)}}"><i class="ri-eye-line"></i></a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div wire:ignore.self class="modal fade" id="formActualizarAppModal" tabindex="-1" aria-labelledby="formActualizarAppModalLabel" data-bs-keyboard="false" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="formActualizarAppModalLabel">
                        Actualizar App ID: {{$id}}
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{route('configuraciones.apps.update')}}"  method="POST">
                    @csrf
                    <input type="hidden" name="id" value="{{$id}}">
                    <div class="modal-body">
                        <div class="col-xl-12 my-2">
                            <label for="titulo" class="form-label">Título</label>
                            <input class="form-control m-2" type="text" value="{{ucwords($titulo)}}" disabled>
                        </div>
                        <div class="col-xl-12 my-2">
                            <label for="titulo" class="form-label">URL</label>
                            <input class="form-control m-2" type="text" wire:model="url" name="url">
                        </div>
                        <div class="col-xl-12 mb-1">
                            <label for="valores" class="form-label">Matriz de Datos</label>
                            <div class="table-responsive">
                                @if($tipo == 'json-n-2')
                                    <table class="table text-nowrap table-bordered" style="width:100%">
                                        <thead>
                                            <tr>
                                                @empty(!$campo_key && !$campo_valores)
                                                    @foreach($campo_valores as $c => $campo_valor)
                                                        <th>{{ucwords($campo_valor)}}</th>
                                                    @endforeach
                                                @endempty
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @empty(!$valor)
                                                @foreach($valor as $p => $val)
                                                    <tr scope="row">
                                                        @foreach($campo_valores as $c => $campo_valor)
                                                            <td>{{$val->$campo_valor}}</td>
                                                        @endforeach
                                                    </tr>
                                                @endforeach
                                            @endempty
                                        </tbody>
                                    </table>
                                @elseif($tipo == 'json-n-1')

                                    <table class="table text-nowrap table-bordered" style="width:100%">
                                        <tbody>
                                            @empty(!$valor)
                                                @foreach($valor as $key => $value)
                                                    <tr scope="row">
                                                        <td>{{$key}}
                                                            <input type="hidden" class="form-control" name="var0[]" value="{{$key}}">
                                                        </td>
                                                        <td><input type="text" class="form-control" name="var1[]" value="{{$value}}"></td>
                                                    </tr>
                                                @endforeach
                                            @endempty
                                        </tbody>
                                    </table>
                                @elseif($tipo == 'json-n-0')

                                    <table class="table text-nowrap table-bordered" style="width:100%">
                                        <tbody>
                                            @empty(!$valor)
                                                @foreach($valor as $key => $value)
                                                    <tr scope="row">
                                                        <td><input type="text" class="form-control" name="var0[]" value="{{$value}}"></td>
                                                    </tr>
                                                @endforeach
                                            @endempty
                                        </tbody>
                                    </table>

                                @elseif($tipo == 'unico')

                                    <input type="text" class="form-control" name="var0[0]" value="{{$valor}}">

                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary">Actualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@push('js')
    @session('mensaje')
        <script>
            Swal.fire({
                position: "top-end",
                icon: "success",
                title: "{{session('mensaje')}}",
                showConfirmButton: false,
                timer: 2000
            });
        </script>    
    @endsession
    <script>
        Livewire.on('abrir-modal', function(msj){
            $('#formActualizarAppModal').modal('show');
        });
        Livewire.on('cerrar-modal', function(msj){
            $('#formActualizarAppModal').modal('hide');
        });
        Livewire.on('alerta', function(msj){
            Swal.fire('Mensaje', msj.titulo, 'info')
        });
    </script>
@endpush
</div>
</div>