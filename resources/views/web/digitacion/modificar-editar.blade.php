<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">Nómina: {{ucwords($cobro->titulo)}}</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Edición</a></li>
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
                <form id="formDigitar" name="formDigitar" method="POST" action="{{ route('digitacion.proceso.modificar.editar') }}">
                    @csrf
                    <input type="hidden" name="id" id="id" value="{{ $deuda->id }}" />
                    <input type="hidden" name="cobro_id" value="{{ $deuda->cobro_id }}" />
                    <input type="hidden" name="empresa_id" value="{{ $deuda->empresa_id }}" />
                    <input type="hidden" name="cliente_id" value="{{ $deuda->cliente_id }}" />
                    <input type="hidden" name="estado_id" value="{{ $deuda->estado_id }}" />
                    
                    <x-jet.msj-sesion />

                    <div class="row px-4">
                        <div class="row py-2 d-flex justify-content-center">
                            <div class="col-xl-5">
                                <a href="{{ route('digitacion.modificar') }}" class="btn btn-primary-light m-2">Listado</a>
                                <a href="{{ route('deudas.show', $deuda->id) }}" class="btn btn-success-light m-2">Ver Detalle</a>
                                <button type="submit" class="btn btn-secondary-light m-2">Actualizar</button>
                            </div>
                        </div>
                        <div class="row py-2 my-3 d-flex justify-content-center">
                            <div class="col-xl-4">
                                <div class="custom-toggle-switch d-flex align-items-center mb-4">
                                    <input id="cerrar_modificacion" name="cerrar_modificacion" type="checkbox" checked="">
                                    <label for="cerrar_modificacion" class="label-primary"></label><span class="ms-3">Cerrar Modificación</span>
                                </div>
                            </div>
                        </div>
                        <div class="row py-2">
                            @foreach($matrizCampos as $i => $matrizCampo)
                                @php
                                $tipoDato = $matrizTipoDatos[$i];
                                $input = $matrizTipoInput[$i];
                                $tipo_input = $matrizTiposInputs[$tipoDato];// $matrizTipoInput[$i]
                                $editable = $matrizEditables[$i];
                                $requerido = ($matrizNulos[$i] == 'si') ? false : true;
                                $disabled = ($editable == '0') ? 'disabled' : NULL;
                                $valorActual = $detalle->$matrizCampo;
                                @endphp
                                    <div class="col-sm-12 col-md-6 col-lg-4 col-xl-2 my-2">

                                        <label for="{{$matrizCampo}}" class="form-label">{{$matrizTitulos[$i]}}</label>
                                        
                                        @if($input == 'select' || $input == 'select_multiple')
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
                                            
                                                @if($input == 'select')

                                                    <select class="form-select selectDigitacion select" name="{{$matrizCampo}}" {{$disabled}} id="{{$i}}" @required($requerido) validate="0:{{$matrizNulos[$i]}}">
                                                        <option value="">Elegir...</option>
                                                        @foreach($matrizSelects as $matrizSelect)
                                                            <option value="{{$matrizSelect['key']}}" @selected(strtolower($matrizSelect['key']) == strtolower($valorActual))>{{ucwords($matrizSelect['titulo'])}}</option>
                                                        @endforeach
                                                    </select>

                                                @elseif($input == 'select_multiple')
                                                
                                                    <select class="form-select selectDigitacion select" multiple name="{{$matrizCampo}}[]" {{$disabled}} id="{{$i}}" validate="0:{{$matrizNulos[$i]}}" @required($requerido)>
                                                        <option value="">Elegir...</option>
                                                        @foreach($matrizSelects as $matrizSelect)
                                                            <option value="{{$matrizSelect['key']}}" @selected(strtolower($matrizSelect['key']) == strtolower($valorActual))>{{ucwords($matrizSelect['titulo'])}}</option>
                                                        @endforeach
                                                    </select>                                        

                                                @endif
                                        
                                        @else
                                            <input type="{{$tipo_input}}" @if($tipoDato == 'decimal') step="any" @endif class="form-control inputDigitacion" name="{{$matrizCampo}}" value="{{$valorActual}}" {{$disabled}} id="{{$i}}" validate="{{$matrizNuloCol[$i]}}" @required($requerido)>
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
                        <div class="row">
                            <div class="row py-2 d-flex justify-content-center">
                                <div class="col-xl-5">
                                    <a href="{{ route('digitacion.modificar') }}" class="btn btn-primary-light m-2">Listado</a>
                                    <a href="{{ route('deudas.show', $deuda->id) }}" class="btn btn-success-light m-2">Ver Detalle</a>
                                    <button type="submit" class="btn btn-secondary-light m-2">Actualizar</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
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