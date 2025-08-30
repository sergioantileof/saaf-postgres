<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">
                    Actualización de Preferencias
                </h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Parámetros</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Importar</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <!-- Page Header Close -->
    </x-slot>

    <!-- Start::row-1 -->
    <div class="row mb-5">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="col-12">
                    <p class="m-4">
                        Asigna el campo de la base a al atributo de la rendición para el proceso de cuadratura.
                    </p>
                </div>
                <form action="{{ route('configuracion.columna.cuadratura.store') }}" method="POST">
                    <div class="card-body">
                        <div class="tab-content">
                            <div class="tab-pane show active" id="personal-info" role="tabpanel">
                                <div class="row">
                                    @csrf

                                    <x-jet.msj-sesion />
                                    <div class="col-12">
                                        <table class="table text-nowrap table-bordered" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>Campo</th>
                                                    <th>Campo Título</th>
                                                    <th>Campo Cuadratura</th>
                                                    <th>Índice</th>
                                                    <th>Formato Entrada</th>
                                                    <th>Ancho</th>                                                    
                                                </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($columnaNominas as $pos => $columnaNomina)
                                                <tr>
                                                    <th>
                                                        <input type="hidden" name="id[]" value="{{$columnaNomina->id}}">
                                                        <input type="text" class="form-control" disabled value="{{$columnaNomina->titulo_nomina}} => {{$columnaNomina->nombre}}">
                                                    </th>
                                                    <td>
                                                        <select class="form-select select-basico" name="campo_cuadratura[]">
                                                            <option value="">Elegir...</option>
                                                            @foreach($columnas as $columna)
                                                                <option value="{{$columna->nombre}}" @selected(old('campo_cuadratura.'.$pos) == $columna->nombre || $columnaNomina->campo_cuadratura == $columna->nombre)>{{ucwords($columna->titulo_nomina)}} => {{$columna->nombre}}</option>
                                                            @endforeach
                                                        </select>
                                                        <br>
                                                        @error('campo_cuadratura.'.$pos)
                                                            <span class="text-danger">{{$message}}</span>
                                                        @enderror             
                                                    </td>
                                                    <td>
                                                        <select class="form-select" name="key_cuadratura[]">
                                                            <option value="si" @selected(old('key_cuadratura.'.$pos) == 'si' || $columnaNomina->key_cuadratura == 'si')>Si</option>
                                                            <option value="no" @selected(old('key_cuadratura.'.$pos) == 'no' || $columnaNomina->key_cuadratura == 'no')>No</option>
                                                        </select>
                                                        @error('key_cuadratura.'.$pos)
                                                            <br>
                                                            <span class="text-danger">{{$message}}</span>
                                                        @enderror             
                                                    </td>                                                    
                                                    <td>
                                                        <input type="text" class="form-control" disabled value="{{$columnaNomina->indice}}">
                                                    </td>
                                                    <td>
                                                        <input type="text" class="form-control" disabled value="{{$columnaNomina->formateo_entrada}}">
                                                    </td>
                                                    <td>
                                                        <input type="text" class="form-control" disabled value="{{$columnaNomina->ancho}}">
                                                    </td>
                                                </tr>
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="float-end">
                            <a href="{{route('recaudadores.rendiciones.index')}}" class="btn btn-success-light my-3 mx-3">Listado Rendiciones Recaudadores</a>
                            <button class="btn btn-primary-light my-3 mx-3" type="submit">Crear Preferencias</button>
                       </div>
                    </div>
                </form>
            </div>
        </div>
        @push('js')
        <script>
            $(document).ready(function(){
                $('.select-basico').select2({});
            });
        </script>
    @endpush   
    </div>
    <!--End::row-1 -->    
</x-app-layout>