<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">Subnóminas</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Subnóminas</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Archivos</li>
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
                <div class="pt-4 pb-8 px-4">
                    <x-jet.msj-sesion />
                    @livewire('subnomina.subnomina-archivo-table', ['empresa_id' => $empresa_id])
                </div>
            </div>
        </div>
    </div>
@push('js')
<script>

function confirmacion(id, accion, titulo)
{

    Swal.fire({
                title: titulo,
                showCancelButton: true,
                confirmButtonText: 'Confirmar'
    }).then((result)=>{
        
        if (result.isConfirmed) {
            
            if( accion == 'descarga' ){
                window.location.href = route('subnominas.descarga', id);
            }else if( accion == 'reenviar' ){
                window.location.href = route('subnominas.reenviar', id);
            }
        
        }
    });
}
</script>
@endpush
</x-app-layout>