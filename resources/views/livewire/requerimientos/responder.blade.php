<div>
<style>
.ck-editor__editable {
    min-height: 350px;
}
</style>
    <!-- Start:: row-4 -->
    <div class="row border p-3">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="row">
                    <div class="d-flex justify-content-between m-1 p-1">
                        <form wire:submit="procesarRespuesta">
                            <div class="row">
                                <div class="col-12">
                                    <div class="mail-info-header d-flex flex-wrap align-items-center p-2">
                                        <div class="flex-fill">
                                            <div class="form-check form-check-md">
                                                <input class="form-check-input" type="radio" wire:model="estadoId" value="20">
                                                <label class="form-check-label" for="Radio-md">
                                                    Respuesta Final
                                                </label>
                                            </div>

                                            <div class="form-check form-check-md">
                                                <input class="form-check-input" type="radio" wire:model="estadoId" value="4">
                                                <label class="form-check-label" for="Radio-md">
                                                    Observación de Seguimiento
                                                </label>
                                            </div>
                                        </div>
                                        <div class="mail-action-icons">
                                            <a href="{{route('requerimientos.index')}}" class="btn btn-secondary btn-light ms-1">
                                                <i class="ri-file-list-line"></i> Listado
                                            </a>

                                            <button type="submit" class="btn btn-success btn-light ms-1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Delete">
                                                <i class="ri-mail-send-line"></i> Enviar
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="row">
                                        <div class="col-1 bg-light border py-2 text-right"> Para:</div>
                                        <div class="col-11 border px-1 py-2">
                                            @if( !empty($emailMailTo) )
                                                @foreach($emailMailTo as $mailTo)
                                                    <button class="btn btn-primary m-1" type="button" wire:click="eliminarMail('to', '{{$mailTo}}')">
                                                        <span class="text-body">x</span> {{$mailTo}}
                                                    </button> 
                                                @endforeach
                                            @endif

                                            @if( !empty($emailMailFrom) )
                                                @foreach($emailMailFrom as $mailFrom)
                                                    <button class="btn btn-primary m-1" type="button" wire:click="eliminarMail('from', '{{$mailFrom}}')">
                                                        <span class="text-body">x</span> {{$mailFrom}}
                                                    </button> 
                                                @endforeach
                                            @endif
                                            <input type="text" class="form-control m-1" name="emailMailToAdd" wire:model="emailMailToAdd" placeholder="Agrega nuevos emails separados por ;">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="row">
                                        <div class="col-1 bg-light border py-2 text-right">Copia:</div>
                                        <div class="col-11 border px-1 py-2">
                                            @if( !empty($emailMailCc) )
                                                @foreach($emailMailCc as $mailCc)
                                                    <button class="btn btn-primary m-1" type="button" wire:click="eliminarMail('cc', '{{$mailCc}}')">
                                                        <span class="text-body">x</span> {{$mailCc}}
                                                    </button> 
                                                @endforeach
                                            @endif
                                            <input type="text" class="form-control m-1" name="emailMailCCAdd" wire:model="emailMailCCAdd" placeholder="Agrega nuevos emails separados por ;">
                                        </div>
                                    </div>
                                </div>
                                <div class="mail-info-body1 p-4" id="mail-info-body">
                                    <div class="row">
                                        <div class="col-9">
                                            <div wire:ignore>
                                                <textarea type="text" name="mensaje" id="mensaje" wire:model="mensaje"></textarea>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="col-md-12 my-2">
                                                <label for="categoriaId" class="form-label">Categoría</label>
                                                <select id="categoriaId" class="form-select" wire:model="categoriaId">
                                                    <option value="">Elegir...</option>
                                                    @if(!empty($categorias))
                                                        @foreach($categorias as $categoria)
                                                            <option value="{{$categoria->id}}" @if($categoria->id == $categoriaId) selected @endif>{{ucwords($categoria->titulo)}}</option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                            </div>
                                            <div class="col-md-12 my-2">
                                                <label for="subcategoriaId" class="form-label">Subcategoría</label>
                                                <select id="subcategoriaId" class="form-select" wire:model="subcategoriaId">
                                                    <option value="">Elegir...</option>
                                                    @if(!empty($subcategorias))
                                                        @foreach($subcategorias as $subcategoria)
                                                            <option value="{{$subcategoria->id}}" @if($subcategoria->id == $subcategoriaId) selected @endif>{{ucwords($subcategoria->titulo)}}</option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                            </div>
                                        
                                        <p><hr class="border border-primary" /></p>

                                            @if(!empty($label_parametro_1))
                                                <div class="col-md-12 my-2">
                                                    <label for="parametro_1" class="form-label">{{ucwords($label_parametro_1)}}</label>
                                                    <input type="text" id="parametro_1" class="form-control" wire:model="parametro_1" @if($valida_parametro_1 == 'si') required @endif>
                                                </div>
                                            @endif

                                            @if(!empty($label_parametro_2))
                                                <div class="col-md-12 my-2">
                                                    <label for="parametro_2" class="form-label">{{ucwords($label_parametro_2)}}</label>
                                                    <input type="text" id="parametro_2" class="form-control" wire:model="parametro_2" @if($valida_parametro_2 == 'si') required @endif>
                                                </div>
                                            @endif

                                            @if(!empty($label_parametro_3))
                                                <div class="col-md-12 my-2">
                                                    <label for="parametro_3" class="form-label">{{ucwords($label_parametro_3)}}</label>
                                                    <input type="text" id="parametro_3" class="form-control" wire:model="parametro_3" @if($valida_parametro_3 == 'si') required @endif>
                                                </div>
                                            @endif

                                            @if(!empty($label_parametro_4))
                                                <div class="col-md-12 my-2">
                                                    <label for="parametro_4" class="form-label">{{ucwords($label_parametro_4)}}</label>
                                                    <input type="text" id="parametro_4" class="form-control" wire:model="parametro_4" @if($valida_parametro_4 == 'si') required @endif>
                                                </div>
                                            @endif

                                            @if(!empty($label_parametro_5))
                                                <div class="col-md-12 my-2">
                                                    <label for="parametro_5" class="form-label">{{ucwords($label_parametro_5)}}</label>
                                                    <input type="text" id="parametro_5" class="form-control" wire:model="parametro_5" @if($valida_parametro_5 == 'si') required @endif>
                                                </div>
                                            @endif

                                            @if(!empty($label_parametro_6))
                                                <div class="col-md-12 my-2">
                                                    <label for="parametro_6" class="form-label">{{ucwords($label_parametro_6)}}</label>
                                                    <input type="text" id="parametro_6" class="form-control" wire:model="parametro_6" @if($valida_parametro_6 == 'si') required @endif>
                                                </div>
                                            @endif

                                            @if(!empty($label_parametro_7))
                                                <div class="col-md-12 my-2">
                                                    <label for="parametro_7" class="form-label">{{ucwords($label_parametro_7)}}</label>
                                                    <input type="text" id="parametro_7" class="form-control" wire:model="parametro_7" @if($valida_parametro_7 == 'si') required @endif>
                                                </div>
                                            @endif

                                            @if(!empty($label_parametro_8))
                                                <div class="col-md-12 my-2">
                                                    <label for="parametro_8" class="form-label">{{ucwords($label_parametro_8)}}</label>
                                                    <input type="text" id="parametro_8" class="form-control" wire:model="parametro_8" @if($valida_parametro_8 == 'si') required @endif>
                                                </div>
                                            @endif
                                                
                                            <p><hr class="border border-primary" /></p>

                                            <div class="col-md-12 my-2">
                                                <label for="subcategoriaId" class="form-label">Archivos a Incluir</label>
                                                    @if(!empty($emailEnviarArchivos))
                                                        @foreach($emailEnviarArchivos as $emailEnviarArchivo)
                                                            <p>{{$emailEnviarArchivo->nombre}}</p>
                                                        @endforeach
                                                    @endif
                                            </div>
                                        </div>
                                    </div>
                                    <hr />

                                    <div class="d-sm-flex d-block align-items-center justify-content-between mt-2 mb-4">
                                        <div>
                                            <p class="fs-20 fw-semibold mb-0">{{(empty($email)) ? NULL : $email->asunto}}</p>
                                        </div>
                                        <div class="float-end">
                                            <span class="me-2 fs-12 text-muted">{{(empty($email)) ? NULL : $email->fecha->diffForHumans()}}</span>  
                                            <span class="me-2 fs-12 text-muted">{{(empty($email)) ? NULL : $email->fecha->format("d M Y")}}</span>
                                            <span class="me-2 fs-12 text-muted">{{(empty($email)) ? NULL : $email->fecha->format("H:i")}} hrs.</span>
                                        </div>
                                    </div>
                                    <div class="main-mail-content mb-4">
                                        <x-web.email-html :html="(empty($email)) ? null : $email->cuerpo" />
                                    </div>

                                    <!-- Si existen archivos se muestran -->
                                    @if( !empty($emailArchivos) )
                                        @if( $emailArchivos->count() > 0 )
                                            <div class="mail-attachments mb-4 mx-1">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div class="mb-0"> 
                                                        <span class="fs-14 fw-semibold"><i class="ri-attachment-2 me-1 align-middle"></i>Adjuntos ({{$totalPesoArchivos}} KB):</span>
                                                    </div>
                                                </div>    
                                                <div class="mt-2 d-flex">
                                                    @foreach($emailArchivos as $emailArchivo)
                                                    <a wire:click="descargarAdjunto({{ $emailArchivo->id }})" class="mail-attachment border mx-1" wire:loading.class="opacity-50" wire:loading.attr="disabled">
                                                        <div class="attachment-icon">
                                                            @if($emailArchivo->extension == 'xlsx' || $emailArchivo->extension == 'xls' || $emailArchivo->extension == 'csv')
                                                                <i class="ri-file-excel-line"></i>
                                                            @elseif($emailArchivo->extension == 'pdf')
                                                                <i class="ri-file-pdf-line"></i>
                                                            @elseif($emailArchivo->extension == 'docx' || $emailArchivo->extension == 'doc')
                                                                <i class="ri-file-word-line"></i>
                                                            @elseif($emailArchivo->extension == 'png' || $emailArchivo->extension == 'jpg' || $emailArchivo->extension == 'jpeg' || $emailArchivo->extension == 'gif')
                                                                <i class="ri-image-line"></i>
                                                            @endif
                                                        </div>
                                                        <div class="lh-1">
                                                            <p class="mb-1 attachment-name text-truncate">
                                                                {{$emailArchivo->nombre}}
                                                            </p>
                                                            <p class="mb-0 fs-11 text-muted">
                                                                {{ round(($emailArchivo->size/1024),0) }} KB
                                                            </p>
                                                        </div>
                                                    </a>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif
                                    @endif
                                </div>
                                @if(!empty($emailRespuestas))
                                    @foreach($emailRespuestas as $emailRespuesta)
                                        <hr />
                                        <div class="mail-info-body p-4" id="mail-info-body">
                                            <div class="d-sm-flex d-block align-items-center justify-content-between mb-4">
                                                <div>
                                                    <p class="fs-20 fw-semibold mb-0">{{$emailRespuesta->asunto}}</p>
                                                </div>
                                                <div class="float-end">
                                                    <span class="me-2 fs-12 text-muted">{{$emailRespuesta->fecha->diffForHumans()}}</span>  
                                                    <span class="me-2 fs-12 text-muted">{{$emailRespuesta->fecha->format("d M Y")}}</span>
                                                    <span class="me-2 fs-12 text-muted">{{$emailRespuesta->fecha->format("H:i")}} hrs.</span>
                                                </div>
                                            </div>
                                            <div class="main-mail-content mb-4">
                                                <x-web.email-html :html="$emailRespuesta->cuerpo" :alto="260" />
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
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
    $("#categoriaId").on("change", function(){
        const $this = $(this);
        const $subcategoriaId = $("#subcategoriaId");
        $.ajax({
            url: "{{route('api.requerimiento.subcategoria')}}",
            data: {
                    idCategoria: $this.val() 
            },
            success: function(data){
                $subcategoriaId.html("<option value='' selected>Elegir...</option>");
                $.each(data, function(id, value){
                    $subcategoriaId.append("<option value='"+id+"'>"+capitalizarPrimeraLetra(value)+"</option>");
                });
            }
        });
    });
});

Livewire.on('alerta', function(msg){
    Swal.fire('Mensaje', msg.titulo, 'info')
})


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
                @this.set('mensaje', editor.getData());
            })
        })
        .catch( error => {
            console.error( error );
        } );
</script>
@endpush
</div>
