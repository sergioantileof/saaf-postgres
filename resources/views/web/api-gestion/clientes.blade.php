<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">Gestión de API</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">API</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Listado</li>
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
                        Gestión de API
                    </div>
                </div>
                <div class="card-body">
                    <x-jet.msj-sesion />
               
                    <div class="py-4">
                        <div id="appAPI">
                            <div class="row my-3">
                                <div class="col-12">
                                    @can('apigestion.lateral.crear.cliente')
                                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#crearClienteModal">Nuevo Cliente</button>
                                    @endcan
                                </div>
                            </div>
                            <div class="row my-3">
                                <div class="col-xl-12">
                                    <div class="table-responsive">
                                        <table class="table text-nowrap table-bordered" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>Nombre</th>
                                                    <th>Proveedor</th>
                                                    <th>URL</th>
                                                    <th>Cliente</th>
                                                    <th>Password</th>
                                                    <th>Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr scope="row" v-if="loading" class="text-center">
                                                    <td colspan="6"><span class="text-success">Cargando información de clientes...</span></td>
                                                </tr>
                                                <tr scope="row" v-for="client in clients">
                                                    <td>@{{client.name}}</td>
                                                    <td>@{{client.provider}}</td>
                                                    <td>@{{client.redirect}}</td>
                                                    <td>@{{client.personal_access_client}}</td>
                                                    <td>@{{client.password_client}}</td>
                                                    <td>
                                                        <button v-on:click="showClient(client)" type="button" class="btn btn-secondary-light m-2">Ver</button>
                                                        <button v-on:click="editClient(client)" type="button" class="btn btn-danger-light m-2">Editar</button>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- MODALES -->
                            <div class="modal fade" id="crearClienteModal" tabindex="-1" aria-labelledby="crearClienteModalLabel" data-bs-keyboard="false" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h6 class="modal-title" id="crearClienteModalLabel">
                                                Crear Nuevo Cliente API
                                            </h6>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="col-12" v-if="formCliente.errors.length > 0">
                                                    <div class="alert alert-danger alert-dismissible fade show my-2">
                                                        <h6>Errores:</h6>
                                                        <ul>
                                                            <li v-for="errorClient in formCliente.errors">
                                                                @{{errorClient}}
                                                            </li>
                                                        </ul>
                                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"><i class="bi bi-x"></i></button>
                                                    </div>
                                                </div> 
                                                <div class="col-xl-12 my-2">
                                                    <label for="name" class="form-label">Nombre</label>
                                                    <input type="text" class="form-control" v-model="formCliente.name">
                                                    @error('name')
                                                        <span class="text-danger">{{$message}}</span>
                                                    @enderror
                                                </div>
                                                <div class="col-xl-12 my-2">
                                                    <label for="redirect" class="form-label">URL Redirección</label>
                                                    <input type="text" class="form-control" v-model="formCliente.redirect">
                                                    @error('redirect')
                                                        <span class="text-danger">{{$message}}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                            <button type="button" class="btn btn-primary" v-on:click="storeCliente" v-bind:disabled="formCliente.disabled">Crear Cliente</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="modal fade" id="editarClienteModal" tabindex="-1" aria-labelledby="editarClienteModalLabel" data-bs-keyboard="false" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h6 class="modal-title" id="editarClienteModalLabel">
                                                Editar Cliente API
                                            </h6>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="col-12" v-if="formClienteEdit.errors.length > 0">
                                                    <div class="alert alert-danger alert-dismissible fade show my-2">
                                                        <h6>Errores:</h6>
                                                        <ul>
                                                            <li v-for="errorClientEdit in formClienteEdit.errors">
                                                                @{{errorClientEdit}}
                                                            </li>
                                                        </ul>
                                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"><i class="bi bi-x"></i></button>
                                                    </div>
                                                </div> 
                                                <div class="col-xl-12 my-2">
                                                    <label for="name" class="form-label">Nombre</label>
                                                    <input type="text" class="form-control" v-model="formClienteEdit.name">
                                                </div>
                                                <div class="col-xl-12 my-2">
                                                    <label for="redirect" class="form-label">URL Redirección</label>
                                                    <input type="text" class="form-control" v-model="formClienteEdit.redirect">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                            <button type="button" class="btn btn-primary" v-on:click="updateCliente" v-bind:disabled="formClienteEdit.disabled">Actualizar Cliente</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="modal fade" id="verClienteModal" tabindex="-1" aria-labelledby="verClienteModalLabel" data-bs-keyboard="false" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h6 class="modal-title" id="verClienteModalLabel">
                                                Credenciales Cliente API
                                            </h6>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="col-xl-12 my-2">
                                                    <label for="name" class="form-label">Nombre</label>
                                                    <br>
                                                    <span v-text="formClienteShow.name"></span>
                                                </div>
                                                <div class="col-xl-12 my-2">
                                                    <label for="id" class="form-label">Cliente Id</label>
                                                    <br>
                                                    <span v-text="formClienteShow.id"></span>
                                                </div>
                                                <div class="col-xl-12 my-2">
                                                    <label for="secret" class="form-label">Cliente Secret</label>
                                                    <br>
                                                    <span v-text="formClienteShow.secret"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                        </div>
                                    </div>
                                </div>
                            </div> 
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@push('js')
<script src="https://cdn.jsdelivr.net/npm/vue@2.5.16/dist/vue.js"></script>
<script src="https://cdn.jsdelivr.net/npm/axios@1.6.7/dist/axios.min.js"></script>
<script>
    new Vue({
            el: "#appAPI",
            data: {
                clients: [],
                loading: true,
                formCliente: {
                    name: '',
                    redirect: '',
                    scopes: [],
                    errors: [],
                    disabled: false
                },
                formClienteEdit: {
                    open: false,
                    id: '',
                    name: '',
                    redirect: '',
                    errors: [],
                    disabled: false
                },
                formClienteShow: {
                    id: '',
                    name: '',
                    secret: ''
                }                                                    
            },
            mounted(){
                this.getClients();
            },
            methods: {
                storeCliente(){
                    this.formCliente.errors = [];
                    this.formCliente.disabled = true;
                    axios.post('/oauth/clients', this.formCliente)
                    .then(response => {
                        $('#crearClienteModal').modal('hide');
                        this.getClients();
                        this.formCliente.name = '';
                        this.formCliente.redirect = '';
                        this.formCliente.errors = [];
                        this.formCliente.disabled = false;
                        Swal.fire({html: "<p>Cliente creado exitosamente</p>", icon: "success"});
                    })
                    .catch(error => {
                    
                        this.formCliente.errors = Object.values(error.response.data.errors).flat();
                        this.formCliente.disabled = false;
                    
                    });
                },
                updateCliente(){
                    this.formClienteEdit.errors = [];
                    this.formClienteEdit.disabled = true;
                    axios.put('/oauth/clients/' + this.formClienteEdit.id, this.formClienteEdit)
                    .then(response => {
                        $('#editarClienteModal').modal('hide');
                        this.getClients();
                        this.formClienteEdit.id = '';
                        this.formClienteEdit.name = '';
                        this.formClienteEdit.redirect = '';
                        this.formClienteEdit.errors = [];
                        this.formClienteEdit.disabled = false;
                        Swal.fire({html: "<p>Cliente actualizado exitosamente</p>", icon: "success"});
                    })
                    .catch(error => {
                    
                        this.formClienteEdit.errors = Object.values(error.response.data.errors).flat();
                        this.formClienteEdit.disabled = false;
                    
                    });
                },            
                getClients(){
                    axios.get('/oauth/clients')
                    .then(response => {
                        this.clients = response.data;
                        this.loading = false;
                    })
                    .catch(error => {
                        Swal.fire({html: "<p>Se ha generado un error al cargar los clientes</p>", icon: "error"});
                    });                
                },
                editClient(client){
                    $('#editarClienteModal').modal('show');
                    this.formClienteEdit.id = client.id;
                    this.formClienteEdit.name = client.name;
                    this.formClienteEdit.redirect = client.redirect;
                    this.formClienteEdit.open = true;
                },
                showClient(client){
                    $('#verClienteModal').modal('show');
                    this.formClienteShow.id = client.id;
                    this.formClienteShow.secret = client.secret;
                    this.formClienteShow.name = client.name;
                }
            }
        });
</script>
@endpush
</x-app-layout>