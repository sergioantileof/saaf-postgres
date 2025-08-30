<x-app-layout>
<link href="https://unpkg.com/dropzone@6.0.0-beta.1/dist/dropzone.css" rel="stylesheet" type="text/css" />
<style type="text/css">
    .dz-preview .dz-image img{
        width: 100% !important;
        height: 100% !important;
        object-fit: cover;
    }

    .dz-default {
        height: 150px;
        border: 1px solid red;
    } 

    .dz-message {
        margin-top: 15px;
        padding-top: 40px;
        background-color: #f5f2f2;
        border: 2px solid #f5f2f2;
        height: 150px;
        border-radius: 5px;
    }
</style>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">Digitación</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Digitación</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Detalle</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <!-- Page Header Close -->
    </x-slot> 

    <div class="row">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">
                        @empty($matrizInfoApp->titulo)
                            Upload
                        @else
                            {{ucfirst($matrizInfoApp->titulo)}}
                        @endempty
                    </div>
                </div>
                <div class="card-body">
                    <x-jet.msj-sesion />
                    <div class="row">
                        <p>
                            @empty($matrizInfoApp->parrrafo)
                                Ingresa los datos
                            @else
                                {{ucwords($matrizInfoApp->parrrafo)}}
                            @endempty
                        </p>
                    </div>
                    <div class="row">
                        @php
                            if(empty($matrizInfoApp->nominaDefault)){
                                $nominaDefault = 0;
                            }else{
                                $nominaDefault = $matrizInfoApp->nominaDefault;
                            }
                        @endphp
                        <form action="{{ route('digitacion.proceso.upload') }}" method="post" enctype="multipart/form-data" id="image-upload" class="dropzone">
                            @csrf
                            @empty($matrizInfoApp->rutaStore)
                                <input type="hidden" name="rutaStore" value="archivos">
                            @else
                                <input type="hidden" name="rutaStore" value="{{$matrizInfoApp->rutaStore}}">
                            @endempty
                            <div class="row py-4">
                                <div class="col-sm-12 col-md-12 col-xl-12 my-3">
                                   <label for="password_confirmation" class="form-label">Nómina</label>
                                   <select class="form-select" name="nomina_id" id="nomina_id">
                                    <option value="">Elegir nómina</option>
                                    @foreach($nominas as $nomina)
                                        <option value="{{$nomina->id}}" @selected($nomina->id == $nominaDefault)>{{ucwords($nomina->titulo)}}</option>
                                    @endforeach
                                   </select>
                                </div>

                                @empty($matrizInfoApp->inputRut)
                                    <input class="form-control m-2" type="hidden" name="rut" id="rut">
                                @else
                                    <div class="col-sm-12 col-md-4 col-xl-4">
                                        <label for="rut" class="form-label">{{ucwords($matrizInfoApp->inputRut)}}</label>
                                        <input class="form-control m-2" type="number" name="rut" id="rut">
                                    </div>
                                @endempty

                                @empty($matrizInfoApp->inputPoliza)
                                    <input class="form-control m-2" type="hidden" name="poliza" id="poliza">
                                @else
                                    <div class="col-sm-12 col-md-4 col-xl-4">
                                        <label for="poliza" class="form-label">{{ucwords($matrizInfoApp->inputPoliza)}} (separar con ",")</label>
                                        <input class="form-control m-2" type="text" name="poliza" id="poliza">
                                    </div>
                                @endempty

                                @empty($matrizInfoApp->inputGrupo)
                                    <input class="form-control m-2" type="hidden" name="poliza" id="poliza">
                                @else
                                    <div class="col-sm-12 col-md-4 col-xl-4">
                                        <label for="grupo" class="form-label">{{ucwords($matrizInfoApp->inputGrupo)}} (separar con ",")</label>
                                        <input class="form-control m-2" type="text" name="grupo" id="grupo">
                                    </div>
                                @endempty

                            </div>
                        </form>
                        <div class="float-end my-2">
                                @empty($matrizInfoApp->boton)
                                    <button id="uploadFile" class="btn btn-secondary-light mt-1">Subir Archivos</button>
                                @else
                                    <button id="uploadFile" class="btn btn-secondary-light mt-1">{{ucwords($matrizInfoApp->boton)}}</button>
                                @endempty
                        </div>

                        <p class="my-4">
                            Los archivos quedan almacenados en: 
                            <strong>
                            @empty($matrizInfoApp->rutaStore)
                                "archivos"
                            @else
                                "{{$matrizInfoApp->rutaStore}}"
                            @endempty
                            </strong>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@php
if(empty($matrizInfoApp->mensaje)){
    $mensaje = 'Arrastre y suelte los archivos aquí para cargarlos';
}else{
    $mensaje = ucfirst($matrizInfoApp->mensaje);
}

if(empty($matrizInfoApp->extensiones)){
    $extensiones = '.jpeg,.jpg,.png,.pdf,.PDF,.xlsx';
}else{
    $extensiones = $matrizInfoApp->extensiones;
}
if(empty($matrizInfoApp->cantidadArchivos)){
    $cantidadArchivos = 1;
}else{
    $cantidadArchivos = $matrizInfoApp->cantidadArchivos;
}
@endphp
@push('js')
<script src="https://unpkg.com/dropzone@6.0.0-beta.1/dist/dropzone-min.js"></script>
<script type="text/javascript">
    Dropzone.autoDiscover = false;
    var myDropzone = new Dropzone(".dropzone", 
        { 
            dictDefaultMessage: "{{$mensaje}}",
            addRemoveLinks: true,
            autoProcessQueue: false,
            paramName: "files",
            uploadMultiple: true,
            parallelUploads: {{$cantidadArchivos}},
            maxFilesize: {{$cantidadArchivos}},
            maxFilesize: 1024 * 100,
            filesizeBase: 1024,
            acceptedFiles: "{{$extensiones}}"
        });

    myDropzone.on("success", function(file, response){
        
        if( response.status == 'ok')
        {
                Swal.fire({
                    position: "top-end",
                    icon: "success",
                    title: response.mensaje,
                    showConfirmButton: false,
                    timer: 2500
                });

                myDropzone.removeFile(file);

                var $rut = $('#rut');
                var $poliza = $('#poliza');
                var $grupo = $('#grupo');

                $rut.val("");
                $poliza.val("");
                $grupo.val("");

        }else if( response.status == 'error'){

            Swal.fire({
                title: response.mensaje,
                icon: "warning"
            });
        
        }else if( response.status == 'nook'){

            Swal.fire({
                title: response.mensaje,
                icon: "warning"
            });

        }
    });

    myDropzone.on("uploadprogress", function(file, response){
        Swal.fire({
            title: "Espere mientras se realiza la subida de los archivos.",
            timer: 22000,
            timerProgressBar: true,
        didOpen: ()=>{
            Swal.showLoading();
        },
        }).then((result) => {

        });
    });

    $('#uploadFile').click(function(){
    
        var $nominaId = $("#nomina_id");
        var $rut = $('#rut');
        var $poliza = $('#poliza');
        var $grupo = $('#grupo');

        if($nominaId.val() == "")
        {

            $nominaId.focus();
            Swal.fire({title: "Debes seleccionar la Nómina", icon: "warning"});

        }else if($rut.val() == "")
        {

            $rut.focus();
            Swal.fire({title: "Debes ingresar el Rut", icon: "warning"});

        }else if($poliza.val() == "")
        {
            $poliza.focus();
            Swal.fire({title: "Debes ingresar el Rut", icon: "warning"});
        
        }else if($grupo.val() == "")
        {
            $grupo.focus();
            Swal.fire({title: "Debes ingresar el o los Grupos", icon: "warning"});

        }else{
            
            myDropzone.processQueue();

        }
    });
</script>
@endpush
</x-app-layout>