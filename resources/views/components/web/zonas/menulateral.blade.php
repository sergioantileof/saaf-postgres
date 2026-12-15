<div class="main-sidebar" id="sidebar-scroll">

    <style>
        .custom-scrollbar {
            height: 300px; /* Altura del div */
            overflow-y: auto; /* Scroll vertical */
        }

        /* Cambiar el color de la barra (solo navegadores Webkit: Chrome, Safari, Edge) */
        .custom-scrollbar::-webkit-scrollbar {
            width: 8px; /* Ancho de la barra */
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: #333335; /* Color del fondo de la barra */
            border-radius: 10px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #7e7d7d; /* Color de la barra (ej: azul Bootstrap) */
            border-radius: 10px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #7e7d7d; /* Color al pasar el mouse */
        }
    </style>
    <!-- Start::nav -->
    <nav class="main-menu-container nav nav-pills flex-column sub-open">
        <div class="slide-left" id="slide-left">
            <svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191" width="24" height="24" viewBox="0 0 24 24"> <path d="M13.293 6.293 7.586 12l5.707 5.707 1.414-1.414L10.414 12l4.293-4.293z"></path> </svg>
        </div>
        <ul class="main-menu">
            <!-- Start::slide__category -->
            <li class="slide__category"><span class="category-name">plataforma</span></li>
            <!-- End::slide__category -->
            @can('dashboard.lateral')
                <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item">
                        <i class="bx bx-bar-chart-alt-2 side-menu__icon"></i>
                        <span class="side-menu__label">Dashboards</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1 {{App\Helpers\RutaHelpers::activo('dashboard')}}">
                        <li class="slide side-menu__label1">
                            <a href="javascript:void(0)">Dashboards</a>
                        </li>
                        <li class="slide__category my-2"><span class="category-name">Administradores</span></li>

                        <li class="slide">
                            @can('dashboard.genericos.recaudacion')
                                <a href="{{route('dashboard.recaudaciones')}}" class="side-menu__item">Recaudación</a>
                            @endcan
                        </li>                        

                        <li class="slide__category my-2"><span class="category-name">Generales</span></li>

                        <li class="slide">
                            @can('dashboard.genericos.sponsor')
                                <a href="{{route('dashboard.general.sponsor')}}" class="side-menu__item">Sponsors</a>
                            @endcan
                            @can('dashboard.genericos.cartolas')
                                <a href="{{ route('dashboard.cartolas.bancarias')}}" class="side-menu__item">Cartolas Bancarias</a>
                            @endcan
                            @can('dashboard.genericos.procesamiento.formularios')
                                <a href="{{ route('dashboard.formularios') }}" class="side-menu__item">Procesamiento Formularios</a>
                            @endcan                            
                        </li>

                        @php
                            $nominas = \App\Models\User::getNominasUser();
                            $nominas2 = $nominas;
                        @endphp
                        <li class="slide__category my-2"><span class="category-name">Nómimas</span></li>
                        <div @if($nominas->count() >= 6) class="custom-scrollbar"@endif>
                            <li class="slide">
                                @foreach($nominas as $nomina)
                                    @if($nomina->panel == 'empleador')
                                    
                                        <a href="{{ route('dashboard.empleador', [$nomina->id, date("Y-m-01")]) }}" class="side-menu__item">{{ucwords($nomina->id)}} - {{ucwords($nomina->titulo)}}</a>
                                    
                                    @elseif($nomina->panel == 'recaudacion')
                                    
                                        <a href="{{ route('dashboard.recaudacion', [$nomina->id]) }}" class="side-menu__item">{{ucwords($nomina->id)}} - {{ucwords($nomina->titulo)}}</a>
                                    
                                    @elseif($nomina->panel == 'sponsor')

                                        <a href="{{ route('dashboard.sponsor', $nomina->id) }}" class="side-menu__item">{{ucwords($nomina->id)}} - {{ucwords($nomina->titulo)}}</a>

                                    @elseif($nomina->panel == 'colectivo')

                                        <a href="{{ route('dashboard.colectivo', [$nomina->id, 0, 0]) }}" class="side-menu__item">{{ucwords($nomina->id)}} - {{ucwords($nomina->titulo)}}</a>

                                    @elseif($nomina->panel == 'colectivo-bajas')

                                        <a href="{{ route('dashboard.colectivo.bajas', [$nomina->id, 0, 0]) }}" class="side-menu__item">{{ucwords($nomina->id)}} - {{ucwords($nomina->titulo)}}</a>

                                    @elseif($nomina->panel == 'colectivo-preexistencias')

                                        <a href="{{ route('dashboard.colectivo.preexistencias', [$nomina->id, 0, 0]) }}" class="side-menu__item">{{ucwords($nomina->id)}} - {{ucwords($nomina->titulo)}}</a>

                                    @elseif($nomina->panel == 'mandato')

                                        <a href="{{ route('dashboard.mandato', [$nomina->id]) }}" class="side-menu__item">{{ucwords($nomina->id)}} - {{ucwords($nomina->titulo)}}</a>

                                    @elseif($nomina->panel == 'campaña')

                                        <a href="{{ route('dashboard.campaña', [$nomina->id]) }}" class="side-menu__item">{{ucwords($nomina->id)}} - {{ucwords($nomina->titulo)}}</a>
                                    
                                    @elseif($nomina->panel == 'campaña-cobranza')

                                        <a href="{{ route('dashboard.campaña.cobranza', [$nomina->id]) }}" class="side-menu__item">{{ucwords($nomina->id)}} - {{ucwords($nomina->titulo)}}</a>

                                    @elseif($nomina->panel == 'conciliacion')

                                        <a href="{{ route('dashboard.conciliacion', [$nomina->id]) }}" class="side-menu__item">{{ucwords($nomina->id)}} - {{ucwords($nomina->titulo)}}</a>                                

                                    @elseif($nomina->panel == 'suscripcion')

                                        <a href="{{ route('dashboard.suscripcion', [$nomina->id]) }}" class="side-menu__item">{{ucwords($nomina->id)}} - {{ucwords($nomina->titulo)}}</a>                                

                                    @elseif($nomina->panel == 'cobranza-recaudacion')

                                        <a href="{{route('dashboard.cobranza.recaudacion', '&nominaId='.$nomina->id)}}" class="side-menu__item">{{ucwords($nomina->id)}} - {{ucwords($nomina->titulo)}}</a>   

                                    @endif
                                @endforeach
                            </li>
                        </div>
                        @php
                            $bandejas = DB::table('email_bandejas')->where("visible", "=", 1)->get();
                        @endphp
                        @if( $bandejas->count() > 0 )
                            <li class="slide__category my-2"><span class="category-name">Casillas</span></li>
                            <li class="slide">
                                @foreach($bandejas as $bandeja)
                                    <a href="{{ route('dashboard.requerimientos', $bandeja->id) }}" class="side-menu__item">{{ ucwords($bandeja->titulo) }}</a>
                                @endforeach
                            </li>
                        @endif

                        @php
                            $auditorias = \App\Models\User::getAuditoriasNominasUser();
                        @endphp
                        @if( $auditorias->count() > 0 )
                            <li class="slide__category my-2"><span class="category-name">Auditorías</span></li>
                            <li class="slide">
                                @foreach($auditorias as $auditoria)
                                    <a href="{{ route('dashboard.auditorias', $auditoria->id) }}" class="side-menu__item">{{ucwords($auditoria->titulo)}}</a>
                                @endforeach
                            </li>
                        @endif                        
                    </ul>
                </li>
            @endcan

            @can('productos.lateral')
                <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item">
                        <i class="bx bx-user-pin side-menu__icon"></i>
                        <span class="side-menu__label">Productos</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1 {{App\Helpers\RutaHelpers::activo('productos')}}">
                        <li class="slide side-menu__label1">
                            <a href="javascript:void(0)">Productos</a>
                        </li>
                        @can('productos.lateral.mis.productos')
                        <li class="slide">
                            <a href="{{ route('productos.mis.productos') }}" class="side-menu__item">Mis Productos</a>
                        </li>
                        @endcan
                    </ul>
                </li>
            @endcan

            @can('usuarios.lateral')
                <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item">
                        <i class="bx bx-user-pin side-menu__icon"></i>
                        <span class="side-menu__label">Usuarios</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1 {{App\Helpers\RutaHelpers::activo('users')}}{{App\Helpers\RutaHelpers::activo('roles')}}">
                        <li class="slide side-menu__label1">
                            <a href="javascript:void(0)">Usuarios</a>
                        </li>
                        <li class="slide">
                            <a href="{{ route('users') }}" class="side-menu__item">Usuarios</a>
                        </li>
                        @can('usuarios.lateral.roles')
                        <li class="slide">
                            <a href="{{ route('roles') }}" class="side-menu__item">Roles</a>
                        </li>
                        @endcan
                        @can('usuarios.lateral.roles.permisos')
                        <li class="slide">
                            <a href="{{ route('roles.permisos') }}" class="side-menu__item">Permisos</a>
                        </li>
                        @endcan
                    </ul>
                </li>
            @endcan

            @can('empresas.lateral')
                <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item">
                        <i class="bx bx-home side-menu__icon"></i>
                        <span class="side-menu__label">Empresas</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1 {{App\Helpers\RutaHelpers::activo('empresas')}}">
                        <li class="slide side-menu__label1">
                            <a href="javascript:void(0)">Empresas</a>
                        </li>
                        <li class="slide">
                            <a href="{{ route('empresas') }}" class="side-menu__item">Empresas</a>
                        </li>
                    </ul>
                </li>
            @endcan

            @can('nominas.lateral')
                <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item">
                        <i class="bx bx-notepad side-menu__icon"></i>
                        <span class="side-menu__label">Nóminas</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1 {{App\Helpers\RutaHelpers::activo('cobros')}}{{App\Helpers\RutaHelpers::activo('subnominas')}}{{App\Helpers\RutaHelpers::activo('configuracion')}}">
                        <li class="slide side-menu__label1">
                            <a href="javascript:void(0)">Nóminas</a>
                        </li>
                        <li class="slide">
                            <a href="{{ route('cobros', \Auth::user()->empresa_id) }}" class="side-menu__item">Nóminas</a>
                        </li>
                        @can('nominas.archivos.lateral')
                        <li class="slide">
                            <a href="{{ route('subnominas.archivos') }}" class="side-menu__item">Archivos Subnóminas</a>
                        </li>
                        @endcan
                        @can('nominas.habilitado.detalle')
                        <li class="slide">
                            <a href="{{ route('cobros.nominas') }}" class="side-menu__item">Nóminas Generadas</a>
                        </li>
                        @endcan
                        @can('nominas.subnominas.activas')
                        <li class="slide">
                            <a href="{{ route('subnominas.activas') }}" class="side-menu__item">Subnóminas Activas</a>
                        </li>
                        @endcan                        
                        @can('nominas.subnominas')
                        @php
                            $nominas = Auth::user()->nominas;
                        @endphp
                        <li class="slide has-sub">
                            <a href="javascript:void(0);" class="side-menu__item">Subnóminas<span class="badge bg-secondary-transparent ms-2">{{$nominas->count()}}</span>
                                <i class="fe fe-chevron-right side-menu__angle"></i></a>
                            <ul class="slide-menu child2">
                                @foreach($nominas as $nomina)
                                <li class="slide">
                                    <a href="{{ route('subnominas', [$nomina->cobro->id]) }}" class="side-menu__item">{{ucwords($nomina->cobro->id)}} - {{ucwords($nomina->cobro->titulo)}}</a>
                                </li>
                                @endforeach
                            </ul>
                        </li>
                        @endcan
                    </ul>
                </li>
            @endcan

            @can('unificadores.lateral')
                <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item">
                        <!--<i class="bx bx-edit-alt side-menu__icon"></i>-->
                        <i class="ri-file-text-line side-menu__icon"></i>
                        <span class="side-menu__label">Unificadores</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1 {{App\Helpers\RutaHelpers::activo('unificador')}}">
                        <li class="slide side-menu__label1">
                            <a href="javascript:void(0)">Unificadores</a>
                        </li>
                        @can('unificadores.lateral.clientes')
                            <li class="slide">
                                <a href="{{ route('unificador.clientes') }}" class="side-menu__item">Clientes</a>
                            </li>
                        @endcan
                    </ul>
                </li>
            @endcan

            @can('nominas.digitacion.lateral')
                <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item">
                        <i class="bx bx-edit-alt side-menu__icon"></i>
                        <span class="side-menu__label">Digitación</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1 {{App\Helpers\RutaHelpers::activo('digitacion')}}">
                        <li class="slide side-menu__label1">
                            <a href="javascript:void(0)">Digitación</a>
                        </li>
                        @can('nominas.digitacion')
                            <li class="slide">
                                <a href="{{ route('digitacion') }}" class="side-menu__item">Listado</a>
                            </li>
                        @endcan
                        @can('nominas.digitacion.mapeo.campos.formulario')
                            <li class="slide">
                                <a href="{{ route('form-reader.mapping') }}" class="side-menu__item">Mapeo de Campos</a>
                            </li>
                        @endcan                        
                        @can('nominas.digitacion.grilla')
                            <li class="slide">
                                <a href="{{ route('form-reader.index') }}" class="side-menu__item">Grilla de Trabajo</a>
                            </li>
                        @endcan
                        @can('nominas.digitacion.cargar')
                            <li class="slide">
                                <a href="{{ route('form-reader.upload') }}" class="side-menu__item">Importar Documento</a>
                            </li>
                        @endcan
                        @can('nominas.digitacion.buscar')
                            <li class="slide">
                                <a href="{{ route('form-reader.search') }}" class="side-menu__item">Consulta de Formularios</a>
                            </li>
                        @endcan
                        @can('nominas.digitacion.visualizar.importaciones')
                            <li class="slide">
                                <a href="{{ route('form-reader.imports') }}"  class="side-menu__item">Importaciones</a>
                            </li>
                        @endcan
                        @can('nominas.digitacion.emision.poliza')
                            <li class="slide">
                                <a href="{{ route('form-reader.emision-poliza') }}" class="side-menu__item">Envíos Emisión Póliza</a>
                            </li>
                        @endcan
                        @can('nominas.modificar')
                            <li class="slide">
                                <a href="{{ route('digitacion.modificar') }}" class="side-menu__item">Modificar</a>
                            </li>
                        @endcan                        
                        @can('nominas.digitacion.crear.solicitud')
                            <li class="slide">
                                <a href="{{ route('digitacion.form.upload') }}" class="side-menu__item">Crear Solicitud</a>
                            </li>
                        @endcan
                        @can('nominas.digitacion.generar.despacho')
                            <li class="slide">
                                <a href="{{ route('form-reader.generar.despacho') }}" class="side-menu__item">Generar Despacho</a>
                            </li>
                        @endcan                        
                    </ul>
                </li>
            @endcan
            
            @can('campañas.lateral')
                <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item">
                        <i class="bx bx-phone-call side-menu__icon"></i>
                        <span class="side-menu__label">Campañas</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1 {{App\Helpers\RutaHelpers::activo('callbot')}}{{App\Helpers\RutaHelpers::activo('campañas')}}{{App\Helpers\RutaHelpers::activo('contactabilidad')}}">
                        @can('nominas.gestion.campaña')
                        <li class="slide">
                            <a href="{{ route('cobros.gestion.campaña') }}" class="side-menu__item">Gestionar Campaña</a>
                        </li>
                        @endcan
                        @can('nominas.gestion.casos.grilla')
                        <li class="slide">
                            <a href="{{ route('cobros.gestion.casos.grilla') }}" class="side-menu__item">Gestionar Casos</a>
                        </li>
                        @endcan
                        @can('nominas.gestion.campaña.alertas')
                        <li class="slide">
                            <a href="{{ route('cobros.gestion.campaña.alertas') }}" class="side-menu__item">Gestionar Alertas</a>
                        </li>
                        @endcan
                        @can('nominas.gestion.campaña.llamadas.listado')
                        <li class="slide">
                            <a href="{{ route('contactabilidad.listado') }}" class="side-menu__item">Listado Llamados</a>
                        </li>
                        @endcan
                        @can('nominas.gestion.campaña.grilla.trabajo')
                        <li class="slide">
                            <a href="{{ route('callbot.cases.index') }}" class="side-menu__item">Grilla Trabajo</a>
                        </li>
                        @endcan
                        @can('nominas.gestion.campaña.script.listado')
                        <li class="slide">
                            <a href="{{ route('callbot.scripts.index') }}" class="side-menu__item">Guiones</a>
                        </li>
                        @endcan
                        @can('nominas.gestion.campaña.script.crear')
                        <li class="slide">
                            <a href="{{ route('callbot.scripts.create') }}" class="side-menu__item">Crear Guión</a>
                        </li>
                        @endcan                                                                        
                    </ul>
                </li>
            @endcan

            @can('nominas.lateral.busqueda')
                <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item">
                        <i class="bx bx-search-alt-2 side-menu__icon"></i>
                        <span class="side-menu__label">Búsqueda</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1 {{App\Helpers\RutaHelpers::activo('busquedas')}}">
                        <li class="slide side-menu__label1">
                            <a href="javascript:void(0)">Búsqueda</a>
                        </li>
                        @can('nominas.lateral.busqueda.asegurado')
                        <li class="slide">
                            <a href="{{ route('busquedas.asegurados') }}" class="side-menu__item">Personas</a>
                        </li>
                        @endcan
                        @can('nominas.lateral.busqueda.empresas')
                        <li class="slide">
                            <a href="{{ route('busquedas.debitos') }}" class="side-menu__item">Débitos</a>
                        </li>
                        @endcan
                        @can('nominas.lateral.busqueda.creditos')
                        <li class="slide">
                            <a href="{{ route('busquedas.creditos') }}" class="side-menu__item">Créditos</a>
                        </li>
                        @endcan

                    </ul>
                </li>
            @endcan

            @can('notificaciones.lateral')
                <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item">
                        <i class="bx bx-envelope side-menu__icon"></i>
                        <span class="side-menu__label">Notificaciones</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1 {{App\Helpers\RutaHelpers::activo('notificaciones')}}{{App\Helpers\RutaHelpers::activo('emails')}}">
                        <li class="slide side-menu__label1">
                            <a href="javascript:void(0)">Notificaciones</a>
                        </li>
                        @can('notificaciones.email.empresas')
                            <li class="slide has-sub">
                                <a href="javascript:void(0);" class="side-menu__item">Envíos Emails<span class="badge bg-secondary-transparent ms-2">{{Auth::user()->nominas->count()}}</span>
                                    <i class="fe fe-chevron-right side-menu__angle"></i></a>
                                <ul class="slide-menu child2">
                                    @foreach($nominas2 as $nomina2)
                                    <li class="slide">
                                        <a href="{{ route('emails.subnomina', [$nomina2->id]) }}" class="side-menu__item">{{ ucwords($nomina2->titulo) }}</a>
                                    </li>
                                    @endforeach
                                </ul>
                            </li>
                        @endcan
                    </ul>
                </li>
            @endcan

            @can('clientes.lateral')
                <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item">
                        <i class="bx bxs-user-detail side-menu__icon"></i>
                        <span class="side-menu__label">Clientes</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1 {{App\Helpers\RutaHelpers::activo('clientes')}}{{App\Helpers\RutaHelpers::activo('contactos')}}">
                        <li class="slide side-menu__label1">
                            <a href="javascript:void(0)">Clientes</a>
                        </li>
                        @can('clientes.lateral.clientes')
                        <li class="slide">
                            <a href="{{ route('clientes', \Auth::user()->empresa_id) }}" class="side-menu__item">Clientes</a>
                        </li>
                        @endcan
                        @can('clientes.lateral.contactos')
                        <li class="slide">
                            <a href="{{ route('contactos.actualizar') }}" class="side-menu__item">Contactos</a>
                        </li>
                        @endcan
                        @can('clientes.lateral.informacion')
                        <li class="slide">
                            <a href="{{ route('clientes.informacion') }}" class="side-menu__item">Información</a>
                        </li>
                        @endcan
                    </ul>
                </li>
            @endcan

            @can('requerimientos.lateral')
                <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item">
                        <i class='bx bx-book side-menu__icon'></i>
                        <span class="side-menu__label">Requerimientos</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1 {{App\Helpers\RutaHelpers::activo('requerimientos')}}">
                        <li class="slide side-menu__label1">
                            <a href="javascript:void(0)">Requerimientos</a>
                        </li>
                        <li class="slide">
                            @can('requerimientos.lateral.listado')
                                <a href="{{ route('requerimientos.index') }}" class="side-menu__item">Listado</a>
                            @endcan
                        </li>
                    </ul>
                </li>
            @endcan

            @can('bitacoras.lateral')
                <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item">
                        <i class="bx bx-book-content side-menu__icon"></i>
                        <span class="side-menu__label">Bitácora</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1 {{App\Helpers\RutaHelpers::activo('bitacoras')}}">
                        <li class="slide side-menu__label1">
                            <a href="javascript:void(0)">Bitácora</a>
                        </li>
                        <li class="slide">
                            @can('bitacoras.lateral.clientes')
                                <a href="{{ route('bitacoras', \Auth::user()->empresa_id) }}" class="side-menu__item">Bitácora Clientes</a>
                            @endcan
                            @can('bitacoras.lateral.procesos')
                                <a href="{{ route('bitacoras.procesos', \Auth::user()->empresa_id) }}" class="side-menu__item">Bitácora Procesos</a>
                            @endcan
                        </li>
                    </ul>
                </li>
            @endcan

            @can('importador.lateral')
                <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item">
                        <i class="bx bx-import side-menu__icon"></i>
                        <span class="side-menu__label">Importador</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1 {{App\Helpers\RutaHelpers::activo('importador')}}">
                        <li class="slide side-menu__label1">
                            <a href="javascript:void(0)">Importador</a>
                        </li>
                        <li class="slide">
                            <a href="{{ route('importador') }}" class="side-menu__item">Importador</a>
                        </li>
                    </ul>
                </li>
            @endcan

            @can('cartolas.lateral')
                <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item">
                        <i class='bx bxs-bank side-menu__icon'></i>
                        <span class="side-menu__label">Cartolas</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1 {{App\Helpers\RutaHelpers::activo('cartolas')}}">
                        <li class="slide side-menu__label1">
                            <a href="javascript:void(0)">Cartolas</a>
                        </li>
                        @can('cartolas.lateral')
                        <li class="slide">
                            <a href="{{ route('cartolas') }}" class="side-menu__item">Cartolas</a>
                        </li>
                        @endcan
                        @can('cartolas.lateral.resumen')
                        <li class="slide">
                            <a href="{{ route('cartolas.resumen') }}" class="side-menu__item">Resumen</a>
                        </li>
                        @endcan
                        @can('cartolas.lateral.exportar')
                        <li class="slide">
                            <a href="{{ route('cartolas.exportar') }}" class="side-menu__item">Exportar</a>
                        </li>
                        @endcan
                    </ul>
                </li>
            @endcan

            @can('recaudacion.app.lateral')
                <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item">
                        <i class="bx bx-dollar-circle side-menu__icon"></i>
                        <span class="side-menu__label">Recaudación App</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1 {{App\Helpers\RutaHelpers::activo('recaudacion')}}">
                        <li class="slide side-menu__label1">
                            <a href="javascript:void(0)">Recaudación App</a>
                        </li>
                        @can('recaudacion.app.menu')
                            <li class="slide">
                                <a href="{{ route('recaudacion.menu.principal') }}" class="side-menu__item">Menú Recaudación</a>
                            </li>
                        @endcan
                    </ul>
                </li>
            @endcan

            @can('mandatos.lateral')
                <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item">
                        <i class="bx bx-dollar-circle side-menu__icon"></i>
                        <span class="side-menu__label">Mandatos</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1 {{App\Helpers\RutaHelpers::activo('mandatos')}}">
                        <li class="slide side-menu__label1">
                            <a href="javascript:void(0)">Mandatos</a>
                        </li>
                        @can('mandatos.resumen')
                        <li class="slide">
                            <a href="{{ route('mandatos.resumen') }}" class="side-menu__item">Resumen</a>
                        </li>
                        @endcan
                        @can('mandatos.detalle')
                        <li class="slide">
                            <a href="{{ route('mandatos.listado') }}" class="side-menu__item">Búsqueda</a>
                        </li>
                        @endcan
                        @can('mandatos.novedades.importar')
                        <li class="slide">
                            <a href="{{ route('mandatos.novedades.importar') }}" class="side-menu__item">Importar Novedades</a>
                        </li>
                        @endcan                        
                    </ul>
                </li>
            @endcan

            @can('recaudacion.lateral')
                <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item">
                        <i class="bx bx-dollar-circle side-menu__icon"></i>
                        <span class="side-menu__label">Recaudaciones</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1 {{App\Helpers\RutaHelpers::activo('conciliacion')}}{{App\Helpers\RutaHelpers::activo('cajas')}}{{App\Helpers\RutaHelpers::activo('glosas')}}">
                        <li class="slide side-menu__label1">
                            <a href="javascript:void(0)">Recaudaciones</a>
                        </li>
                        @can('recaudacion.caja')
                        <li class="slide">
                            <a href="{{ route('cajas') }}" class="side-menu__item">Cajas</a>
                        </li>
                        @endcan
                        @can('recaudacion.conciliacion')
                        <li class="slide">
                            <a href="{{ route('conciliacion') }}" class="side-menu__item">Conciliación</a>
                        </li>
                        @endcan
                        @can('recaudacion.comprobante')
                        <li class="slide">
                            <a href="{{ route('conciliacion.comprobantes') }}" class="side-menu__item">Comprobantes</a>
                        </li>
                        @endcan
                        @can('recaudacion.caja.debitos')
                        <li class="slide">
                            <a href="{{route('conciliacion.debitos')}}" class="side-menu__item">Buscar Débitos</a>
                        </li>
                        @endcan
                        @can('recaudacion.caja.creditos')
                        <li class="slide">
                            <a href="{{route('conciliacion.debitos.comprobantes')}}" class="side-menu__item">Debitos Comprobantes</a>
                        </li>
                        @endcan
                        @can('recaudacion.conciliacion.resumen')
                        <li class="slide">
                            <a href="{{ route('conciliacion.resumen') }}" class="side-menu__item">Actividad de Créditos</a>
                        </li>
                        @endcan
                        
                        @can('recaudacion.conciliacion.resumen.usuario')
                        <li class="slide">
                            <a href="{{ route('conciliacion.resumen.usuario') }}" class="side-menu__item">Mi Actividad</a>
                        </li>
                        @endcan
                        @can('recaudacion.glosa')
                        <li class="slide">
                            <a href="{{ route('glosas') }}" class="side-menu__item">Glosa Históricas</a>
                        </li>
                        @endcan
                        @can('recaudacion.creditos.reporte')
                        <li class="slide">
                            <a href="{{ route('conciliacion.reporte') }}" class="side-menu__item">Generar Reporte</a>
                        </li>
                        @endcan
                    </ul>
                </li>
            @endcan

            @can('rendicion.lateral')
                <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item">
                        <i class="bx bx-dollar side-menu__icon"></i>
                        <span class="side-menu__label">Rendiciones</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1 {{App\Helpers\RutaHelpers::activo('rendiciones')}}">
                        <li class="slide side-menu__label1">
                            <a href="javascript:void(0)">Rendiciones</a>
                        </li>
                        @can('rendicion.lateral.detalle')
                        <li class="slide">
                            <a href="{{ route('rendiciones.listado') }}" class="side-menu__item">Detalle</a>
                        </li>
                        @endcan
                        @can('rendicion.lateral.busqueda')
                        <li class="slide">
                            <a href="{{ route('rendiciones.busqueda') }}" class="side-menu__item">Búsqueda</a>
                        </li>
                        @endcan
                        @can('rendicion.lateral.seguimiento')
                        <li class="slide">
                            <a href="{{ route('rendiciones.seguimiento') }}" class="side-menu__item">Seguimiento</a>
                        </li>
                        @endcan
                        @can('rendicion.lateral.miactividad')
                        <li class="slide">
                            <a href="{{ route('rendiciones.miactividad') }}" class="side-menu__item">Mi Actividad</a>
                        </li>
                        @endcan
                    </ul>
                </li>
            @endcan

            @can('recaudadores.lateral')
                <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item">
                        <i class="ri-bank-line side-menu__icon"></i>
                        <span class="side-menu__label">Recaudadores</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1 {{App\Helpers\RutaHelpers::activo('recaudadores')}}">
                        <li class="slide side-menu__label1">
                            <a href="javascript:void(0)">Recaudadores</a>
                        </li>
                        @can('rendicion.lateral.recaudador.listado')
                        <li class="slide">
                            <a href="{{ route('recaudadores.rendiciones.index') }}" class="side-menu__item">Recaudadores Rendiciones</a>
                        </li>
                        @endcan
                    </ul>
                </li>
            @endcan

            @can('mediopago.lateral')
                <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item">
                        <i class="bx bx-user-pin side-menu__icon"></i>
                        <span class="side-menu__label">Suscripciones</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1 {{App\Helpers\RutaHelpers::activo('mediopago')}}">
                        <li class="slide side-menu__label1">
                            <a href="javascript:void(0)">Suscripciones</a>
                        </li>
                        @can('mediopago.lateral.inscribir')
                        <li class="slide">
                            <a href="{{ route('mediopago.inscribir') }}" class="side-menu__item">Inscribir</a>
                        </li>
                        @endcan
                        @can('mediopago.lateral.inscribir.escaner')
                        <li class="slide">
                            <a href="{{ route('mediopago.inscribir.escaner') }}" class="side-menu__item">Inscribir Escáner</a>
                        </li>                        
                        @endcan
                        @can('mediopago.lateral.listado')
                        <li class="slide">
                            <a href="{{ route('mediopago.listado') }}" class="side-menu__item">Listado</a>
                        </li>
                        @endcan
                        @can('mediopago.lateral.pago.unico')
                        <li class="slide">
                            <a href="{{ route('mediopago.pago.unico') }}" class="side-menu__item">Pago Único</a>
                        </li>
                        @endcan
                    </ul>
                </li>
            @endcan

            <li class="slide__category"><span class="category-name">administrador</span></li>

            @can('monitor.lateral')
                <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item">
                        <i class="bx bx-desktop side-menu__icon"></i>
                        <span class="side-menu__label">Monitor Procesos</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1 {{App\Helpers\RutaHelpers::activo('monitor')}}">
                        <li class="slide side-menu__label1">
                            <a href="javascript:void(0)">Monitor Procesos</a>
                        </li>
                        <li class="slide">
                            <a href="{{ route('monitor.index') }}" class="side-menu__item">Listado</a>
                        </li>
                        @can('monitor.lateral.malla.table')
                        <li class="slide">
                            <a href="{{ route('monitor.malla') }}" class="side-menu__item">Mallas Procesos</a>
                        </li>
                        @endcan
                    </ul>
                </li>
            @endcan

            @can('configuracion.lateral')
                <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item">
                        <i class="bx bx-home side-menu__icon"></i>
                        <span class="side-menu__label">Configuraciones</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1 {{App\Helpers\RutaHelpers::activo('configuraciones')}}">
                        <li class="slide side-menu__label1">
                            <a href="javascript:void(0)">Configuraciones</a>
                        </li>
                        @can('configuracion.lateral.agrupadores')
                        <li class="slide">
                            <a href="{{ route('configuraciones.agrupadores') }}" class="side-menu__item">Agrupadores</a>
                        </li>
                        @endcan
                        @can('configuracion.lateral.apps')
                        <li class="slide">
                            <a href="{{ route('configuraciones.apps') }}" class="side-menu__item">Apps Parametrización</a>
                        </li>
                        @endcan
                        @can('configuracion.lateral.auditorias')
                        <li class="slide">
                            <a href="{{ route('configuraciones.auditorias') }}" class="side-menu__item">Auditorias</a>
                        </li>
                        @endcan
                        @can('configuracion.lateral.auxiliares')
                        <li class="slide">
                            <a href="{{ route('configuraciones.auxiliares') }}" class="side-menu__item">Auxiliares</a>
                        </li>
                        @endcan
                        @can('configuracion.lateral.bancos')
                        <li class="slide">
                            <a href="{{ route('configuraciones.bancos') }}" class="side-menu__item">Bancos</a>
                        </li>
                        @endcan
                        @can('configuracion.lateral.bovedas')
                        <li class="slide">
                            <a href="{{ route('configuraciones.bovedas') }}" class="side-menu__item">Bóvedas</a>
                        </li>
                        @endcan                        
                        @can('configuracion.lateral.bandejas')
                        <li class="slide">
                            <a href="{{ route('configuraciones.bandejas') }}" class="side-menu__item">Bandejas de Email</a>
                        </li>
                        @endcan
                        @can('configuracion.lateral.bitadoratipos')
                        <li class="slide">
                            <a href="{{ route('configuraciones.bitacoratipos') }}" class="side-menu__item">Bitácora de Tipos</a>
                        </li>
                        @endcan
                        @can('configuracion.lateral.codigos')
                        <li class="slide">
                            <a href="{{ route('configuraciones.codigos') }}" class="side-menu__item">Códigos</a>
                        </li>
                        @endcan
                        @can('configuracion.lateral.columnas')
                        <li class="slide">
                            <a href="{{ route('configuraciones.columnas') }}" class="side-menu__item">Columnas</a>
                        </li>
                        @endcan
                        @can('configuracion.lateral.codigos.comprobantes')
                        <li class="slide">
                            <a href="{{ route('configuraciones.codigos.comprobantes') }}" class="side-menu__item">Comprobantes Conceptos</a>
                        </li>
                        @endcan                        
                        @can('configuracion.lateral.globales')
                        <li class="slide">
                            <a href="{{ route('configuraciones.globales') }}" class="side-menu__item">Configuraciones Globales</a>
                        </li>
                        @endcan                        
                        @can('configuracion.lateral.destinatarios')
                        <li class="slide">
                            <a href="{{ route('configuraciones.destinatarios') }}" class="side-menu__item">Destinatarios</a>
                        </li>
                        @endcan
                        @can('configuracion.lateral.discos')
                        <li class="slide">
                            <a href="{{ route('configuraciones.discos') }}" class="side-menu__item">Discos</a>
                        </li>
                        @endcan
                        @can('configuracion.lateral.estados')
                        <li class="slide">
                            <a href="{{ route('configuraciones.estados') }}" class="side-menu__item">Estados</a>
                        </li>
                        @endcan
                        @can('configuracion.lateral.parentescos')
                        <li class="slide">
                            <a href="{{ route('configuraciones.parentescos') }}" class="side-menu__item">Parentescos</a>
                        </li>
                        @endcan
                        @can('configuracion.lateral.polizas')
                        <li class="slide">
                            <a href="{{ route('configuraciones.polizas') }}" class="side-menu__item">Pólizas</a>
                        </li>
                        @endcan
                        @can('configuracion.lateral.previsiones')
                        <li class="slide">
                            <a href="{{ route('configuraciones.previsiones') }}" class="side-menu__item">Previsiones</a>
                        </li>
                        @endcan
                        @can('configuracion.lateral.recaudadores')
                        <li class="slide">
                            <a href="{{ route('configuraciones.recaudadores') }}" class="side-menu__item">Recaudadores</a>
                        </li>
                        @endcan
                        @can('configuracion.lateral.requerimientos')
                        <li class="slide">
                            <a href="{{ route('configuraciones.requerimientos') }}" class="side-menu__item">Requerimientos</a>
                        </li>
                        @endcan
                        @can('configuracion.lateral.sucursales')
                        <li class="slide">
                            <a href="{{ route('configuraciones.sucursales') }}" class="side-menu__item">Sucursales</a>
                        </li>
                        @endcan
                        @can('configuracion.lateral.tareas.programadas')
                        <li class="slide">
                            <a href="{{ route('configuraciones.tareas.programadas') }}" class="side-menu__item">Tareas Programadas</a>
                        </li>
                        @endcan                        
                        @can('configuracion.lateral.tasascambios')
                        <li class="slide">
                            <a href="{{ route('configuraciones.tasascambios') }}" class="side-menu__item">Tasas de Cambio</a>
                        </li>
                        @endcan
                        @can('configuracion.lateral.templates')
                        <li class="slide">
                            <a href="{{ route('configuraciones.templates') }}" class="side-menu__item">Templates</a>
                        </li>
                        @endcan
                        @can('configuracion.lateral.tipopersonas')
                        <li class="slide">
                            <a href="{{ route('configuraciones.tipopersonas') }}" class="side-menu__item">Tipos de Personas</a>
                        </li>
                        @endcan
                        @can('configuracion.lateral.procesos.users')
                        <li class="slide">
                            <a href="{{ route('configuraciones.procesos.users') }}" class="side-menu__item">Usuarios Procesos</a>
                        </li>
                        @endcan
                    </ul>
                </li>
            @endcan

            @can('reportes.lateral')
                <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item">
                        <i class="bx bxs-report side-menu__icon"></i>
                        <span class="side-menu__label">Reportes</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1 {{App\Helpers\RutaHelpers::activo('reportes')}}">
                        <li class="slide side-menu__label1">
                            <a href="javascript:void(0)">Reportes</a>
                        </li>
                        @can('reportes.lateral')
                            <li class="slide">
                                <a href="{{ route('reportes.index') }}" class="side-menu__item">Listado</a>
                            </li>
                        @endcan
                    </ul>
                </li>
            @endcan

            @can('apigestion.lateral')
                <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item">
                        <i class='bx bx-box side-menu__icon'></i> 
                        <span class="side-menu__label">API Gestión</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1 {{App\Helpers\RutaHelpers::activo('apiGestion')}}">
                        <li class="slide side-menu__label1">
                            <a href="javascript:void(0)">API Gestión</a>
                        </li>
                        @can('apigestion.lateral.clientes.listado')
                            <li class="slide">
                                <a href="{{ route('api.gestion.clientes') }}" class="side-menu__item">Clientes</a>
                            </li>
                        @endcan
                        @can('apigestion.lateral.tokens.listado')
                            <li class="slide">
                                <a href="{{ route('api.gestion.tokens') }}" class="side-menu__item">Tokens</a>
                            </li>
                        @endcan 
                    </ul>
                </li>
            @endcan     

            @can('soporte.lateral')
                <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item">
                        <i class='bx bx-message-dots side-menu__icon'></i> 
                        <span class="side-menu__label">Soporte</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1 {{App\Helpers\RutaHelpers::activo('soporte')}}">
                        <li class="slide side-menu__label1">
                            <a href="javascript:void(0)">Soporte</a>
                        </li>
                        @can('soporte.lateral.chat.bandeja.administrador')
                            <li class="slide">
                                <a href="{{ route('soporte.chat.bandeja.administrador') }}" class="side-menu__item">Bandeja Chats</a>
                            </li>
                        @endcan
                        @can('soporte.lateral.chat.bandeja.usuario')
                            <li class="slide">
                                <a href="{{ route('soporte.chat.bandeja.usuario') }}" class="side-menu__item">Mis Chats</a>
                            </li>
                        @endcan 
                    </ul>
                </li>
            @endcan                 

            <li class="slide">
                <a href="javascript: void(0)" onclick="document.formSalir.submit()" class="side-menu__item"><i class="ti ti-logout fs-18 me-2 op-7"></i> 
                    <span class="side-menu__label">Cerrar Sesión</span>
                </a>
                <form method="POST" name="formSalir" action="{{ route('logout') }}">
                    @csrf
                </form>
            </li>

            <!-- End::slide -->
        </ul>
        <div class="slide-right" id="slide-right">
            <svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191" width="50" height="50" viewBox="0 0 24 24">
                <path d="M10.707 17.707 16.414 12l-5.707-5.707-1.414 1.414L13.586 12l-4.293 4.293z"></path>
            </svg>
        </div>
    </nav>
    <!-- End::nav -->
</div>