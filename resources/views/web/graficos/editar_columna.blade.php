<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">Graficos</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Graficos</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Editar</li>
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
                
                <h5 class="m-4">Editar configuración de atributos gráfico: {{ucwords($grafico->titulo)}}</h5>

                <form method="POST" action="{{ route('configuracion.grafico.columna.editar.proceso') }}">
                    @csrf
                    <input type="hidden" name="cobroId" value="{{$cobroId}}">
                    <input type="hidden" name="graficoId" value="{{$grafico->id}}">
                    <input type="hidden" name="graficoTitulo" value="{{ucwords($grafico->titulo)}}">
                    <input type="hidden" name="modulo" value="deudas">
                    <div class="card-body">
                        <div class="tab-content">
                            <div class="tab-pane show active" role="tabpanel">
                                <div class="p-sm-3 p-0">
                                    <div class="col-12">
                                        <table class="table text-nowrap table-bordered" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>Campo</th>
                                                    <th>Título</th>
                                                    <th>Categoría</th>
                                                    <th>Estado</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($graficoColumnas as $pos => $graficoColumna)
                                                    <tr>
                                                        <th>
                                                            <input type="hidden" name="id[]" value="{{$graficoColumna->id}}">
                                                            <select name="columna_id[]" class="select-basico columna_id">
                                                                <option value="">Elegir...</option>
                                                                @foreach ($columnas as $columna)
                                                                    <option value="{{ $columna->id_columna }}" @selected($columna->id_columna == old('columna_id.'.$pos) || $columna->id_columna == $graficoColumna->columna_id)>
                                                                        @if(!empty($columna->titulo_nomina))
                                                                            {{$columna->titulo_nomina}} 
                                                                        @else
                                                                            {{$columna->titulo}}
                                                                        @endif
                                                                        &nbsp;&nbsp;&nbsp; ( Nulo: {{ $columna->nulo }}, Tipo: {{ $columna->tipo_dato }} )
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                            <br>
                                                            @error('columna_id.'.$pos)
                                                                <span class="text-danger">{{$message}}</span>
                                                            @enderror                                                            
                                                        </th>
                                                        <td>
                                                            <input type="text" class="form-control" size="10" name="titulo[]" value="{{old('titulo.'.$pos, $graficoColumna->titulo)}}">
                                                            @error('titulo.'.$pos)
                                                                <span class="text-danger">{{$message}}</span>
                                                            @enderror
                                                        </td>
                                                        <th>
                                                            <select name="categoria[]" class="form-select">
                                                                <option value="">Elegir...</option>
                                                                <option value="atributo" @selected(old('categoria.'.$pos) == 'atributo'  || $graficoColumna->categoria == 'atributo')>Atributo</option>
                                                                <option value="COUNT([atributo])" @selected(old('categoria.'.$pos) == 'COUNT([atributo])' || $graficoColumna->categoria == 'COUNT([atributo])')>Contar</option>
                                                                <option value="SUM([atributo])" @selected(old('categoria.'.$pos) == 'SUM([atributo])' || $graficoColumna->categoria == 'SUM([atributo])')>Sumar</option>
                                                                <option value="AVG([atributo])" @selected(old('categoria.'.$pos) == 'AVG([atributo])' || $graficoColumna->categoria == 'AVG([atributo])')>Promedio</option>
                                                            </select>
                                                            @error('categoria.'.$pos)
                                                                <span class="text-danger">{{$message}}</span>
                                                            @enderror                                                            
                                                        </th>
                                                        <th>
                                                            <select name="estado_id[]" class="form-select">
                                                                <option value="">Elegir...</option>
                                                                <option value="1" @selected(old('estado_id.'.$pos) == 1 || $graficoColumna->estado_id == 1)>Activo</option>
                                                                <option value="2" @selected(old('estado_id.'.$pos) == 2 || $graficoColumna->estado_id == 2)>Inactivo</option>
                                                            </select>
                                                            @error('estado_id.'.$pos)
                                                                <span class="text-danger">{{$message}}</span>
                                                            @enderror                                                            
                                                        </th>                                                        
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
                        <div class="float-end m-4">
                            <a href="{{route('cobros.configuracion', $cobroId)}}" class="btn btn-danger-light m-1">Configuraciones</a>
                            <button type="submit" class="btn btn-primary m-1">Guardar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@push('js')
    <script>
        $(document).ready(function(){
            $('.select-basico').select2();
        });
        
    </script>
@endpush
    <!--End::row-1 -->    
</x-app-layout>