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
                                    @can('apigestion.lateral.crear.token')
                                        <button type="button" class="btn btn-primary" v-on:click="showFormCreateToken">Nuevo Token</button>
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
                                                    <th>Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr scope="row" v-if="loadingTokens" class="text-center">
                                                    <td colspan="6"><span class="text-success">Cargando información de tokens...</span></td>
                                                </tr>
                                                <tr scope="row" v-for="tokenGenerado in tokens">
                                                    <td>@{{tokenGenerado.name}}</td>
                                                    <td>
                                                        <button v-on:click="showModalToken(tokenGenerado)" type="button" class="btn btn-secondary-light m-2">Ver</button>
                                                        <button v-on:click="revocar(tokenGenerado)" v-bind:disabled="disabledRevoque" type="button" class="btn btn-danger-light m-2">Revocar</button>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- MODALES -->
                            <div class="modal fade" id="crearTokenModal" tabindex="-1" aria-labelledby="crearTokenModalLabel" data-bs-keyboard="false" aria-hidden="true">
                                <!-- Scrollable modal -->
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h6 class="modal-title" id="crearTokenModalLabel">
                                                Crear Token Cliente
                                            </h6>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="col-12" v-if="formToken.errors.length > 0">
                                                <div class="alert alert-danger alert-dismissible fade show my-2">
                                                    <h6>Errores:</h6>
                                                    <ul>
                                                        <li v-for="errorToken in formToken.errors">
                                                            @{{errorToken}}
                                                        </li>
                                                    </ul>
                                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"><i class="bi bi-x"></i></button>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <!--
                                                <div class="col-xl-12 my-2">
                                                    <label for="grant_type" class="form-label">grant_type</label>
                                                    <select class="form-select" v-model="grant_type">
                                                        <option value="">Elegir...</option>
                                                        <option value="client_credentials">Client Credentials</option>
                                                        <option value="password">Password</option>
                                                    </select>
                                                </div>
                                                -->
                                                <div class="col-xl-12 my-2">
                                                    <label for="name" class="form-label">Nombre</label>
                                                    <input type="text" class="form-control" id="name" v-model="formToken.name">
                                                </div>
                                                <!--                                                
                                                <div class="col-xl-12 my-2">
                                                    <label for="client_id" class="form-label">client_id</label>
                                                    <input type="text" class="form-control" id="client_id" v-model="client_id">
                                                </div>
                                                <div class="col-xl-12 my-2">
                                                    <label for="client_secret" class="form-label">client_secret</label>
                                                    <input type="text" class="form-control" id="client_secret" v-model="client_secret">
                                                </div>
                                                <div class="col-xl-12 my-2">
                                                    <label for="username" class="form-label">username</label>
                                                    <input type="text" class="form-control" id="username" v-model="username">
                                                </div>
                                                <div class="col-xl-12 my-2">
                                                    <label for="password" class="form-label">password</label>
                                                    <input type="text" class="form-control" id="redirect" v-model="password">
                                                </div>
                                                -->
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary-light" data-bs-dismiss="modal">Cerrar</button>
                                            <button type="button" class="btn btn-primary-light" v-on:click="createToken" v-bind:disabled="formToken.disabled">Generar Token</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal fade" id="verTokenModal" tabindex="-1" aria-labelledby="verTokenModalLabel" data-bs-keyboard="false" aria-hidden="true">
                                <!-- Scrollable modal -->
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h6 class="modal-title" id="crearTokenModalLabel">
                                                Token: <span v-text="dataVerToken.name"></span>
                                            </h6>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="col-xl-12 my-2">
                                                    <textarea class="form-control" v-model="dataVerToken.token" cols="100%" rows="5"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary-light" data-bs-dismiss="modal">Cerrar</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <p class="d-none" id="miTexto" v-text="formToken.token"></p>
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
    async function copiarAlPortapapeles(idElemento)
    {
        // Crea un campo de texto "oculto"
        var aux = document.createElement("input");
        // Asigna el contenido del elemento especificado al valor del campo
        aux.setAttribute("value", document.getElementById(idElemento).innerHTML);
        // Añade el campo a la página
        document.body.appendChild(aux);
        // Selecciona el contenido del campo
        aux.select();
        // Copia el texto seleccionado
        document.execCommand("copy");
        // Elimina el campo de la página
        document.body.removeChild(aux);
    }

    function dividirString(str, inicio, fin)
    {
        var strFinal = '';
        const stringMatriz = str.split("");

        for(i = 0 ; i < stringMatriz.length ; i++)
        {
            if(i >= inicio && i <= fin)
            {
                strFinal += "*";
            }else
            {
                strFinal += stringMatriz[i];
            }
        }

        return strFinal;

    }

    new Vue({
            el: "#appAPI",
            data: {
                tokens: [],
                loadingTokens: true,
                disabledRevoque: false,
                formToken: {
                    name: '',
                    token: '',
                    errors: [],
                    disabled: false
                },
                dataVerToken: {
                    token: '',
                    name: '',
                    disabled: false
                }                
            },
            mounted(){
                this.getTokens();
            },
            methods: {
                getTokens(){
                    axios.get('/oauth/personal-access-tokens')
                    .then(response => {
                        this.tokens = response.data;
                        this.loadingTokens = false;
                    })
                    .catch(error => {
                        Swal.fire({html: "<p>Se ha generado un error al cargar los tokens</p>", icon: "error"});
                    });                
                },                
                createToken(){
                    this.formToken.errors = [];
                    this.formToken.disabled = true;
                    axios.post('/oauth/personal-access-tokens', this.formToken)
                    .then(response => {
                        this.getTokens();
                        this.formToken.name = '';
                        this.formToken.errors = [];
                        this.formToken.disabled = false;
                        $('#crearTokenModal').modal('hide');
                        this.formToken.token = response.data.accessToken;
                        var tokenOfuscado = dividirString(response.data.accessToken, 5, 600);
                        Swal.fire({html: "<br><br><p>Token creado exitosamente.</p><p>Token: <br><br><div class='border m-4 p-2'><p>"+tokenOfuscado+"</p></div><br><br><button class='btn btn-success-light' onclick='copiarAlPortapapeles(\"miTexto\")'>Copiar</button></p>", icon: "success"});
                    })
                    .catch(error => {
                        this.formToken.errors = Object.values(error.response.data.errors).flat();
                        this.formToken.disabled = false;
                    });
                },
                revocar(tokenGenerado){
                    Swal.fire({
                        title: "Deseas revocar el token?",
                        text: "Asegúrate de no estar utilizando este token para que no genere errores en la integración.",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonText: "Confirmar",
                        cancelButtonText: "Cancelar",
                    }).then((result) => {
                        if (result.isConfirmed)
                        {
                            this.disabledRevoque = true;
                            axios.delete('/oauth/personal-access-tokens/' + tokenGenerado.id)
                                .then(response => {
                                    this.getTokens();
                                    this.disabledRevoque = false;
                                    Swal.fire({html: "<p>Token revocado exitosamente</p>", icon: "success"});
                                })
                                .catch(error => {
                                    console.log(error.response.data.errors);
                                    this.disabledRevoque = false;
                                });  
                        }
                    });
                },
                showFormCreateToken(){
                    this.formToken.token = '';
                    $('#crearTokenModal').modal('show');
                },
                showModalToken(tokenSeleccionado){
                    this.dataVerToken.token = tokenSeleccionado.id;
                    this.dataVerToken.name = tokenSeleccionado.name;
                    $('#verTokenModal').modal('show');
                }
            }
        });
</script>
@endpush
</x-app-layout>