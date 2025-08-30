<x-app-layout>
<style type="text/css">
    .dz-preview .dz-image img{
        width: 100% !important;
        height: 100% !important;
        object-fit: cover;
    }

</style>
<link href="https://unpkg.com/dropzone@6.0.0-beta.1/dist/dropzone.css" rel="stylesheet" type="text/css" />

    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">DropZone</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">DropZone</a></li>
                            <li class="breadcrumb-item active" aria-current="page">DropZone</li>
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
                    <h6>Archivos</h6>
                </div>
                <div class="card-body">
                    <div class="card mt-5">
                        <div class="card-body">
                            <form action="{{ route('dropzone.store') }}" method="post" enctype="multipart/form-data" id="image-upload" class="dropzone">
                                @csrf
                                <div>
                                    <h4>Subir PDF's</h4>
                                </div>
                            </form>
                            <!--<button id="uploadFile" class="btn btn-success mt-1">Upload Images</button>-->
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="float-end">
                        <button id="uploadFile" class="btn btn-success mt-1">Upload Images</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@push('js')

<script src="https://unpkg.com/dropzone@6.0.0-beta.1/dist/dropzone-min.js"></script>
<script type="text/javascript">
    Dropzone.autoDiscover = false;
    var images = [];
    var myDropzone = new Dropzone(".dropzone", { 
            init: function(){ 
            myDropzone = this;
                $.each(images, function(key,value) {
                    var mockFile = { name: value.name, size: value.filesize};
                    myDropzone.emit("addedfile", mockFile);
                    myDropzone.emit("thumbnail", mockFile, value.path);
                    myDropzone.emit("complete", mockFile);
                });
        },
            addRemoveLinks: true,
            autoProcessQueue: false,
            paramName: "files",
            uploadMultiple: true,
            parallelUploads: 5,
            maxFilesize: 5,
            maxFilesize: 1024 * 100,
            filesizeBase: 1024,
            acceptedFiles: ".jpeg,.jpg,.png,.gif,.pdf,.PDF,.xlsx"
    });

    myDropzone.on("complete", function(file) {
        console.log(file);
        // myDropzone.removeFile(file);
    });

    myDropzone.on("addedfile", file => {
        console.log("A file has been added");
        console.log(file);
    });

    $('#uploadFile').click(function(){
        myDropzone.processQueue();
    });
</script>

@endpush
</x-app-layout>