<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">Nómina: {{ucwords($cobro->titulo)}}</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Digitación</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Nóminas</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <!-- Page Header Close -->
    </x-slot>

    <div class="py-4">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <form id="formDigitar" name="formDigitar" method="POST" action="{{ route('digitacion.proceso.digitar') }}">
                    @csrf
                    <input type="hidden" name="id" id="id" value="{{ $deuda->id }}" />
                    <input type="hidden" name="cobro_id" value="{{ $deuda->cobro_id }}" />
                    <input type="hidden" name="empresa_id" value="{{ $deuda->empresa_id }}" />
                    <input type="hidden" name="cliente_id" value="{{ $deuda->cliente_id }}" />
                    <input type="hidden" name="estado_id" value="{{ $deuda->estado_id }}" />
                    
                    <x-jet.msj-sesion />

                    <div class="pt-4 pb-8 px-3">
                        <div class="row py-2">
                            <div class="col-xl-5">
                                <a href="{{ route('deudas', $deuda->cobro_id) }}" class="btn btn-primary-light">Listado</a>
                                <a href="{{ route('deudas.show', $deuda->id) }}" class="btn btn-success-light">Ver Detalle</a>
                                <button type="submit" class="btn btn-secondary-light">Actualizar</button>
                                <a href="{{ route('digitacion.digitar.cerrar', [$deuda->id, 'finalizado']) }}" class="btn btn-danger-light">Finalizar Digitación</a>

                            </div>
                        </div>
                        <div class="row py-2 my-2 bg-light border">
                            <div class="col-3 m-2">
                                <label for="categoria" class="form-label">Tipo Digitación <br>&nbsp;</label>
                                <select name="categoria" class="form-select" id="categoria" required>
                                    <option value="">Elegir...</option>
                                    <option value="titular" @selected($categoria == "titular")>Alta Titular</option>
                                    <option value="dependiente" @selected($categoria == "dependiente")>Alta Dependientes</option>
                                    <option value="beneficiario" @selected($categoria == "beneficiario")>Designación Beneficiarios</option>
                                    <option value="baja-titular" @selected($categoria == "baja-titular")>Baja Titular</option>
                                    <option value="baja-dependiente" @selected($categoria == "baja-dependiente")>Baja Dependientes</option>
                                </select>
                            </div>
                            <div class="col-3 m-2">
                                <label for="estado" class="form-label">Estado <br>(para cerrar la digitación selecciona estado finalizado)</label>
                                <select name="estado" class="form-select" id="estado" required>
                                    <option value="por digitar" @selected($estado == "por digitar")>Por Digitar</option>
                                    <option value="finalizado" @selected($estado == "finalizado")>Finalizado</option>
                                    <option value="parcial" @selected($estado == "parcial")>Digitación Parcial</option>
                                </select>
                            </div>
                        </div>
                        <div class="row py-2">
                            @foreach($matrizCampos as $i => $matrizCampo)
                            @php
                            $tipo_input = $matrizTipoInput[$i];
                            $disabled = ($matrizOrigenes[$i] == 'visualizacion') ? 'disabled' : NULL;
                            @endphp
                                <div class="col-sm-12 col-md-6 col-lg-4 col-xl-2 my-2">
                                    <label for="{{$matrizCampo}}" class="form-label">{{$matrizTitulos[$i]}}</label>
                                    
                                    @if($tipo_input == 'select' || $tipo_input == 'select_multiple')
                                        @php
                                            $sql = $matrizEnlacesSQLs[$i];
                                            $matriz = $matrizMatrices[$i];
                                            $matrizSelects = [];
                                            if(!empty($sql)){
                                                $selects = DB::select($sql);
                                                foreach($selects as $a => $select){
                                                    $matrizSelects[$a]['key'] = $select->llave;
                                                    $matrizSelects[$a]['titulo'] = $select->titulo;
                                                }

                                            }elseif(!empty($matriz)){
                                                $valores = explode(';', $matriz);
                                                foreach($valores as $e => $valor){
                                                    list($k, $v) = explode('=', $valor);
                                                    $matrizSelects[$e]['key'] = $k;
                                                    $matrizSelects[$e]['titulo'] = $v;
                                                }
                                            }
                                        @endphp
                                        
                                            @if($tipo_input == 'select')

                                                <select class="form-select selectDigitacion select" name="{{$matrizCampo}}" {{$disabled}} id="{{$i}}" @required($matrizNuloCol[$i]) validate="0:{{$matrizNulos[$i]}}">
                                                    <option value="">Elegir...</option>
                                                    @foreach($matrizSelects as $matrizSelect)
                                                        <option value="{{$matrizSelect['key']}}">{{ucwords($matrizSelect['titulo'])}}</option>
                                                    @endforeach
                                                </select>

                                            @elseif($tipo_input == 'select_multiple')
                                            
                                                <select class="form-select selectDigitacion select" multiple name="{{$matrizCampo}}[]" {{$disabled}} id="{{$i}}" validate="0:{{$matrizNulos[$i]}}">
                                                    <option value="">Elegir...</option>
                                                    @foreach($matrizSelects as $matrizSelect)
                                                        <option value="{{$matrizSelect['key']}}">{{ucwords($matrizSelect['titulo'])}}</option>
                                                    @endforeach
                                                </select>                                        

                                            @endif
                                    
                                    @else
                                    
                                        <input type="{{$tipo_input}}" class="form-control inputDigitacion" name="{{$matrizCampo}}" value="{{$detalle->$matrizCampo}}" {{$disabled}} id="{{$i}}" validate="{{$matrizNuloCol[$i]}}">
                                    
                                    @endif
                                </div>

                            @endforeach
                        </div>
                        <div class="row py-3">
                            @foreach($matrizImagenes as $Imagen)
                                <div class="col-sm-12 col-md-12 col-lg-4 col-xl-2">
                                    <a target="__blank" href="{{route('deudas.descargar', str_replace('/', ';', $Imagen))}}" class="btn btn-primary">
                                        <i class="ri-file-download-fill"></i> {{str_replace('archivos/digitacion/formularios/', '', $Imagen)}}
                                    </a>    
                                </div>
                            @endforeach
                        </div>
                        <div class="row py-4">
                            <div class="col-xl-5">
                                <a href="{{ route('deudas', $deuda->cobro_id) }}" class="btn btn-primary-light">Listado</a>
                                <a href="{{ route('deudas.show', $deuda->id) }}" class="btn btn-success-light">Ver Detalle</a>
                                <button type="submit" class="btn btn-secondary-light">Actualizar</button>
                                <a href="{{ route('digitacion.digitar.cerrar', [$deuda->id, 'finalizado']) }}" class="btn btn-danger-light">Finalizar Digitación</a>
                            </div>
                        </div>
                    </div>
                </form>
                <div class="row m-2">
                    <h5>Digitación</h5>
                    <div class="table-responsive">
                        @if($digitados->count() === 0)
                            <p>
                                <h6 class="text-danger p-3">
                                    No existe digitación
                                </h6>
                            </p>
                        @else
                            <table class="table text-nowrap table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Id</th>
                                        <th>Póliza</th>
                                        <th>Grupo</th>
                                        <th>Rut Contratante</th>
                                        <th>Rut Titular</th>
                                        <th>Rut Carga/Beneficiario</th>
                                        <th>Nombres</th>
                                        <th>Ape. Paterno</th>
                                        <th>Ape. Materno</th>
                                        <th>Categoría</th>
                                        <th>Detalle</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($digitados as $digitado)
                                        <tr scope="row">
                                            <td>{{$digitado->id}}</td>
                                            <td>{{ucwords($digitado->poliza)}}</td>
                                            <td>{{ucwords($digitado->grupo)}}</td>
                                            <td>{{ucwords($digitado->rut)}}</td>
                                            <td>{{ucwords($digitado->rut_2)}}</td>
                                            <td>{{ucwords($digitado->rut_3)}}</td>
                                            <td>{{ucwords($digitado->nombres)}}</td>
                                            <td>{{ucwords($digitado->apellidos_1)}}</td>
                                            <td>{{ucwords($digitado->apellidos_2)}}</td>
                                            <td>{{ucwords($digitado->categoria)}}</td>
                                            <td>
                                                @can('nominas.deuda.ver.detalle')
                                                    <a href="{{ route('deudas.show', $digitado->id)}}" target="_blank" class="btn btn-success-light m-1">Ver</a>
                                                @endcan
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@push('js')
    <script>
        $(document).ready(function(){
            $('#0').focus();

            $("#categoria").on("change", function(){
                $id = $("#id");
                window.location.href = route('digitacion.digitar', [$id.val(), $(this).val()]);
            });
        });

        $(document).ready(function(){
            $('.select').select2();
        });

        $('form input').keydown(function (e) {
            if (e.keyCode == 13) {
                e.preventDefault();
                return false;
            }
        });
        //#formDigitar
        
        $(document).keydown(function(event) {
            //F1 = 112 genera una acción
            //F2 = 113
            //F3 = 114
            //F4 = 116
            //F5 = 116
            //F6 = 117
            //F7 = 118
            //F8 = 119
            //e.preventDefault();

            if(event.which == 119)
            {
                return enviarFormulario();
                //alert('You pressed the "F8" key!');
            }
        });


        function enviarFormulario()
        {

            $inputs = $(".inputDigitacion");

            $inputs.each(function(i, v){

                $input = $inputs.eq(i);

                console.log('Indice: ' + i + ' | ' + 'Valor: ' + v.value + ' | ' + 'Id: ' + v.id + ' | ' + 'Validate: ' + $input.attr("validate"));
            });

            return false;

            let formDigitar = document.getElementById('formDigitar');
            
            console.log(formDigitar);

            //formDigitar.submit();

            //document.formDigitar.submit();


        }
    </script>
@endpush
</x-app-layout>