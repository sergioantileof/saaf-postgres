<x-app-layout>
    <x-slot name="header">
        <!-- Page Header -->
        <div class="container-fluid">
            <div class="d-md-flex d-block align-items-center justify-content-between page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">Importador</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Importador</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Formularios</li>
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
                <x-jet.msj-sesion />
                <div class="pt-4 pb-8 px-4">
                    <div class="pt-4 pb-8 px-4">
                        <form method="POST" action="{{ route('importador.agendar.importar.contactos') }}">
                            @csrf
                            <div class="row mb-3">
                                <div class="col-sm-12 col-md-6 col-xl-4">
                                    <label for="cobro_id" class="form-label">Nómina</label>
                                    <select name="cobro_id" class="form-control">
                                        <option value="">Elegir...</option>
                                        @foreach($cobros as $cobro)
                                            <option value="{{$cobro->id}}" @selected($cobro->id == old('cobro_id'))>{{ucwords($cobro->titulo)}}</option>
                                        @endforeach
                                    </select>
                                    @error('cobro_id')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror                                    
                                </div>
                                <div class="col-sm-12 col-md-6 col-xl-4">
                                    <label for="tratamiento" class="form-label">Tratamiento</label>
                                    <select name="tratamiento" class="form-control">
                                        <option value="">Elegir...</option>
                                        <option value="filas" @selected(old('tratamiento') == 'filas')>Filas</option>
                                        <option value="columnas" @selected(old('tratamiento') == 'columnas')>Columnas</option>
                                    </select>
                                    @error('tratamiento')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror                                     
                                </div>
                                <div class="col-sm-12 col-md-6 col-xl-4">
                                    <label for="nivel_alacenamiento" class="form-label">Nivel de Alacenamiento</label>
                                    <select name="nivel_alacenamiento" class="form-control">
                                        <option value="">Elegir...</option>
                                        <option value="rut" @selected(old('nivel_alacenamiento') == 'rut')>Rut</option>
                                        <option value="codigos" @selected(old('nivel_alacenamiento') == 'codigos')>Códigos</option>
                                    </select>
                                    @error('nivel_alacenamiento')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror                                     
                                </div>                                
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-12 col-md-4 col-xl-4">
                                    <label for="indice_rut" class="form-label">Índice de columna Rut</label>
                                    <input type="text" name="indice_rut" class="form-control" value="{{old('indice_rut')}}">
                                    @error('indice_rut')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror                                     
                                </div>
                                <div class="col-sm-12 col-md-4 col-xl-4">
                                    <label for="formato_rut" class="form-label">Formato Rut</label>
                                    <select name="formato_rut" class="form-control">
                                        <option value="">Elegir...</option>
                                        <option value="9999999" @selected(old('formato_rut') == '9999999')>9999999</option>
                                        <option value="99999999" @selected(old('formato_rut') == '99999999')>99999999</option>
                                        <option value="9999999-9" @selected(old('formato_rut') == '9999999-9')>9999999-9</option>                                        
                                    </select>
                                    @error('formato_rut')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror                                     
                                </div>                                   
                                <div class="col-sm-12 col-md-4 col-xl-4">
                                    <label for="indice_contactos" class="form-label">Indices inicio de contactos</label>
                                    <input type="text" name="indice_contactos" class="form-control" value="{{old('indice_contactos')}}">
                                    @error('indice_contactos')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror                                     
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-12 col-md-4 col-xl-4">
                                    <label for="celulares" class="form-label">Importar Celulares</label>
                                    <select name="celulares" class="form-control">
                                        <option value="">Elegir...</option>
                                        <option value="si" @selected(old('celulares') == 'si')>Si</option>
                                        <option value="no" @selected(old('celulares') == 'no')>No</option>
                                    </select>
                                    @error('celulares')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror                                     
                                </div>
                                <div class="col-sm-12 col-md-4 col-xl-4">
                                    <label for="fijos" class="form-label">Importar Fijos</label>
                                    <select name="fijos" class="form-control">
                                        <option value="">Elegir...</option>
                                        <option value="si" @selected(old('fijos') == 'si')>Si</option>
                                        <option value="no" @selected(old('fijos') == 'no')>No</option>
                                    </select>
                                    @error('fijos')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror                                     
                                </div>
                                <div class="col-sm-12 col-md-4 col-xl-4">
                                    <label for="emails" class="form-label">Importar Emails</label>
                                    <select name="emails" class="form-control">
                                        <option value="">Elegir...</option>
                                        <option value="si" @selected(old('emails') == 'si')>Si</option>
                                        <option value="no" @selected(old('emails') == 'no')>No</option>
                                    </select>
                                    @error('emails')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror                                     
                                </div>                                
                            </div>                            
                            <div class="row mb-3">
                                <label for="archivo" class="form-label">Archivo</label>
                                <input type="text" name="archivo" accept="csv, xlsx" class="form-control" value="{{old('archivo')}}">
                                @error('archivo')
                                    <span class="text-danger">{{$message}}</span>
                                @enderror                                 
                            </div>
                            <div class="my-3">
                                <a href="{{ route('importador') }}" class="btn btn-secondary">Listado</a>
                                <button type="submit" class="btn btn-secondary">Importar Archivo</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>