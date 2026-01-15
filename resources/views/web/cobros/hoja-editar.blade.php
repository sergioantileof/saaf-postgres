<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">Crear Hoja Reporte</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Hojas</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Crear</li>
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
                <div class="card-header d-sm-flex d-block">
                    <ul class="nav nav-tabs nav-tabs-header mb-0 d-sm-flex d-block" role="tablist">
                        <li class="nav-item m-1">
                            <a class="nav-link active">{{$informe->titulo}}</a>
                        </li>
                    </ul>
                </div>
                <form method="POST" action="{{route('cobros.configuracion.hoja.editar.update')}}">
                @csrf
                <input type="hidden" name="informeId" value="{{$informe->id}}" />
                <input type="hidden" name="hojaId" value="{{$hoja->id}}" />
                <input type="hidden" name="urlRedireccion" value="{{URL::previous()}}" />
                <input type="hidden" name="union_variables" value="">
                <div class="card-body">
                        <div class="tab-content">
                            <div class="tab-pane show active">
                                <div class="p-sm-3 p-0">
                                    <div class="row gy-4 mb-4">
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="posicion" class="form-label">Posición</label>
                                            <input type="number" class="form-control" name="posicion" value="{{old('posicion', $hoja->posicion)}}">
                                            @error('posicion')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="titulo" class="form-label">Título</label>
                                            <input type="text" class="form-control" name="titulo" value="{{old('titulo', $hoja->titulo)}}">
                                            @error('titulo')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="fila_inicio" class="form-label">Fila Inicio</label>
                                            <input type="text" class="form-control" name="fila_inicio" value="{{old('fila_inicio', $hoja->fila_inicio)}}">
                                            @error('fila_inicio')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="logo" class="form-label">Logo</label>
                                            <input type="text" class="form-control" name="logo" value="{{old('logo', $hoja->logo)}}">
                                            @error('logo')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="estado_id" class="form-label">Estado</label>
                                            <select class="form-select" name="estado_id">
                                                <option value="1" @selected($hoja->estado_id == '1')>Activo</option> 
                                                <option value="2" @selected($hoja->estado_id == '2')>Inactivo</option>
                                            </select>
                                            @error('estado_id')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 col-md-6 col-lg-3">
                                            <label for="union" class="form-label">Unión Cobertura</label>
                                            <select class="form-select" name="union">
                                                <option value="0" @selected($hoja->union == '0')>No</option> 
                                                <option value="1" @selected($hoja->union == '1')>Si</option>
                                            </select>                                            
                                            @error('union')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row gy-4 mb-4">
                                        <div class="col-sm-12 col-md-6 col-lg-5">
                                            <label for="union" class="form-label">Relleno de Celdas </label>
                                            <table id="tablaRellenoCeldas" class="table table-striped">
                                                <thead>
                                                    <tr class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                                        <th scope="col" class="px-6 py-3">
                                                            Celda (Ejem: A1)
                                                        </th>
                                                        <th scope="col" class="px-6 py-3">
                                                            Valor
                                                        </th>
                                                        <th scope="col" class="px-6 py-3">
                                                            <button type="button" class="btn btn-success-light" onclick="agregarFila()">Nueva Fila</button>
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($rellenos as $r => $relleno)
                                                    <tr>
                                                        <td>
                                                            <input type="text" name="relleno_celdas[]" class="form-control" value="{{$relleno->celda}}">
                                                        </td>
                                                        <td>
                                                            <input type="text" name="relleno_valores[]" class="form-control" value="{{$relleno->valor}}">
                                                        </td>
                                                        <td>
                                                            <button type="button" class="btn btn-danger-light" onclick="eliminarFila({{$r+1}})">Eliminar</button>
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
                    </div>
                    <div class="card-footer">
                        <div class="float-start my-4">
                            <a href="{{route('cobros.configuracion', $informe->cobro_id)}}" class="btn btn-danger-light m-2">Configuraciones</a>
                            <a href="{{ route('cobros.configuracion.hoja', $informe->id) }}" class="btn btn-success-light m-2">Listado Hojas</a>
                            <button type="submit" class="btn btn-primary-light m-2">Actualizar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@push('js')
<script>
    function agregarFila()
    {
        const tabla = document.getElementById("tablaRellenoCeldas");
        var numFilas = tabla.getElementsByTagName('tr').length;
        var nuevoIndice = (numFilas)*1;

        const nuevaFila = tabla.insertRow(nuevoIndice);

        const celda1 = nuevaFila.insertCell();
        const celda2 = nuevaFila.insertCell();
        const celda3 = nuevaFila.insertCell();

        celda1.innerHTML = '<input type="text" name="relleno_celdas[]" class="form-control" value="">';
        celda2.innerHTML = '<input type="text" name="relleno_valores[]" class="form-control" value="">';
        celda3.innerHTML = '<button name="button" class="btn btn-danger-light" onclick="eliminarFila('+(nuevoIndice)*1+')">Eliminar</button>';
    }
    function eliminarFila(indice)
    {
        const tabla = document.getElementById("tablaRellenoCeldas");
        tabla.deleteRow(indice);
    }    
</script>
@endpush
    <!--End::row-1 -->    
</x-app-layout>