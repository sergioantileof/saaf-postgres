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
                                <div class="mail-info-body1 p-4" id="mail-info-body">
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
                                                <div class="row">
                                                    @foreach($emailArchivos as $emailArchivo)
                                                        <div class="col-12 my-2 p-3 border rounded">
                                                            {{$emailArchivo->nombre}}
                                                        </div>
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
