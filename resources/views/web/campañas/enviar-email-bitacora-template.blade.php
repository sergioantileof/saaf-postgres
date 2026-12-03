<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">Comunicación</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Comunicación</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Templates</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <!-- Page Header Close -->
    </x-slot> 

    <style>
        .ck-editor__editable {
            min-height: 400px;
        }
    </style>

    <div class="row">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">
                        Enviar Email Template
                    </div>
                </div>
                <div class="card-body">

                    <x-jet.msj-sesion />
               
                    <div class="row">
                        <form method="POST" action="{{route('cobros.proceso.gestion.campaña.envio.email.template')}}" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="deudaId" id="deudaId" value="{{$deuda->id}}" >
                            <div class="row">
                                <div class="row">
                                    <div class="col-12 border">
                                        <div class="mail-info-header d-flex flex-wrap align-items-center p-2">
                                            <div class="mail-action-icons">
                                                <a href="{{route('bitacoras.show', $deuda->id)}}" class="btn btn-secondary-light ms-1">
                                                    <i class="ri-file-list-line"></i> Bitácoras
                                                </a>

                                                <a href="{{route('cobros.gestion.campaña.envio.email', $deuda->id)}}" class="btn btn-warning-light ms-1">
                                                    <i class="ri-mail-send-line"></i> Envío Libre
                                                </a>

                                                <button type="submit" class="btn btn-success-light ms-1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Delete">
                                                    <i class="ri-mail-send-line"></i> Enviar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6 py-2 border">
                                        <label for="bandejaId" class="form-label">Casilla Envío de Email</label>
                                        <select class="form-select" name="bandejaId" required>
                                            <option value="">Elegir...</option>
                                            @foreach($bandejas as $bandeja)
                                                <option value="{{$bandeja->id}}">{{$bandeja->titulo}}</option>
                                            @endforeach
                                        </select>
                                        @error('bandejaId')
                                            <span class="text-danger">{{$message}}</span>
                                        @enderror
                                    </div>
                                    <div class="col-5 py-2 border">
                                        <label for="bandejaId" class="form-label">Selecciona el Template</label>
                                        <select class="form-select" name="templateId" id="templateId" required>
                                            <option value="">Elegir...</option>
                                            @foreach($templates as $template)
                                                <option value="{{$template->id}}" @selected($template->id == $idTemplate)>{{ucwords($template->nombre)}}</option>
                                            @endforeach
                                        </select>
                                        @error('templateId')
                                            <span class="text-danger">{{$message}}</span>
                                        @enderror
                                    </div>
                                    <div class="col-11 py-2 border">
                                        <label for="asunto" class="form-label">Asunto</label>
                                        <input type="text" class="form-control m-1" name="asunto" placeholder="Ingresa un asunto" required>
                                        @error('asunto')
                                            <span class="text-danger">{{$message}}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-4 py-2 border">
                                        <label for="nombre" class="form-label">Nombre</label>
                                        <input type="text" class="form-control m-1" name="nombre" placeholder="Escribe el nombre y apellidos" required>
                                        @error('nombre')
                                            <span class="text-danger">{{$message}}</span>
                                        @enderror
                                    </div>
                                    <div class="col-7 py-2 border">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="text" class="form-control m-1" name="email" placeholder="Escribe el email" required>
                                        @error('email')
                                            <span class="text-danger">{{$message}}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12 m-2 border">
                                        <div class="col-md-11 my-2">
                                            <label for="categoriaId" class="form-label">Adjuntar Archivos</label>
                                            <input type="file" name="archivo1" class="form-control">
                                        </div>
                                        <div class="col-md-12 my-2">
                                            <input type="file" name="archivo2" class="form-control">
                                        </div>
                                        <div class="col-md-12 my-2">
                                            <input type="file" name="archivo3" class="form-control">
                                        </div>
                                        <div class="col-md-12 my-2">
                                            <input type="file" name="archivo4" class="form-control">
                                        </div>
                                    </div>
                                </div>

                                <div class="mail-info-body1 p-4" id="mail-info-body">
                                    <div class="row">
                                        <div class="col-12 border">
                                            @empty($contenido)
                                                <h4 class="text-danger p-3">Debes seleccionar el Template que deseas enviar</h4>
                                            @else
                                                <x-web.email-html :html="$contenido" />
                                            @endempty

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@push('js')
<script>
    $(document).ready(function(){
        $("#templateId").on("change", function(){
            $deudaId = $("#deudaId");
            $templateId = $("#templateId");
            window.location.href = route('cobros.gestion.campaña.envio.email.template', [$deudaId.val(), $templateId.val()]);
        });
    });

    function alerta(msj)
    {
        Swal.fire('Mensaje', msj, 'info')
    }

    ClassicEditor
        .create( document.querySelector( '#mensaje' ),
        {
        toolbar: {
          items: [
            'heading',
            '|',
            'bold',
            'italic',
            'link',
            'bulletedList',
            'numberedList',
            '|',
            'outdent',
            'indent',
            '|',
            'imageUpload',
            'blockQuote',
            'insertTable',
            'mediaEmbed',
            'undo',
            'redo',
            'textPartLanguage',
            'todoList',
            'underline',
            'alignment',
            'code',
            'codeBlock',
            'findAndReplace',
            'fontBackgroundColor',
            'fontColor',
            'fontFamily',
            'highlight',
            'fontSize',
            'horizontalLine',
            'htmlEmbed',
            'imageInsert',
            'pageBreak',
            'removeFormat',
            'sourceEditing',
            'specialCharacters',
            'restrictedEditingException',
            'strikethrough',
            'subscript',
            'superscript'
          ]
        },
        image: {
          toolbar: [
            'imageTextAlternative',
            'imageStyle:inline',
            'imageStyle:block',
            'imageStyle:side',
            'linkImage'
          ]
        },
        table: {
          contentToolbar: [
            'tableColumn',
            'tableRow',
            'mergeTableCells',
            'tableCellProperties',
            'tableProperties'
          ]
        },
        language: 'es',
        heading: {
            options: [
                        { model: 'paragraph', title: 'Párrafo', class: 'ck-heading_paragraph' },
                        { model: 'heading1', view: 'h1', title: 'Encabezado 1', class: 'ck-heading_heading1' },
                        { model: 'heading2', view: 'h2', title: 'Encabezado 2', class: 'ck-heading_heading2' },
                        { model: 'heading3', view: 'h3', title: 'Encabezado 3', class: 'ck-heading_heading3' },
                        { model: 'heading4', view: 'h4', title: 'Encabezado 4', class: 'ck-heading_heading4' },
                        { model: 'heading5', view: 'h5', title: 'Encabezado 5', class: 'ck-heading_heading5' },
                        { model: 'heading6', view: 'h6', title: 'Encabezado 6', class: 'ck-heading_heading3' }
                    ]
                }
        })
        .then(function(editor){
            editor.model.document.on('change:data', () => {
                
            })
        })
        .catch( error => {
            console.error( error );
        } );
</script>
@endpush
</x-app-layout>