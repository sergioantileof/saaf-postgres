<?php

/*
|--------------------------------------------------------------------------
| Permisos requeridos por ruta (verificación en el servidor)
|--------------------------------------------------------------------------
|
| Lo usa el middleware App\Http\Middleware\VerificarPermisoRuta. Para cada
| ruta con nombre se busca el permiso Spatie que el usuario debe tener:
|
|  1. Nombre exacto en 'rutas'.
|  2. Si no está, el nombre "padre" más largo: 'cobros.edit' usa el permiso
|     de 'cobros'; 'agenda.reportes.form.proceso' el de 'agenda.reportes.form'.
|     Las rutas de 'sin_herencia' no heredan (se usan desde varios módulos).
|  3. Si no hay permiso, la ruta queda libre (y se registra en el log si
|     SEGURIDAD_PERMISOS_REGISTRAR_SIN_MAPA=true).
|
| Con varios permisos basta uno. El mapa se generó desde el menú lateral
| (components/web/zonas/menulateral.blade.php) y los botones con @can de las
| vistas: es el mismo criterio con que hoy se muestran las opciones.
|
| Al agregar una ruta nueva al menú, agregue aquí su permiso.
*/

return [

    // Permiso por ruta, generado desde el menú lateral.
    'rutas' => [
        'api.gestion.clientes' => ['apigestion.lateral.clientes.listado'],
        'api.gestion.tokens' => ['apigestion.lateral.tokens.listado'],
        'bitacoras' => ['bitacoras.lateral.clientes'],
        'bitacoras.procesos' => ['bitacoras.lateral.procesos'],
        'busquedas.asegurados' => ['nominas.lateral.busqueda.asegurado'],
        'busquedas.creditos' => ['nominas.lateral.busqueda.creditos'],
        'busquedas.debitos' => ['nominas.lateral.busqueda.empresas'],
        'cajas' => ['recaudacion.caja'],
        'callbot.cases.index' => ['nominas.gestion.campaña.grilla.trabajo'],
        'callbot.scripts.create' => ['nominas.gestion.campaña.script.crear'],
        'callbot.scripts.index' => ['nominas.gestion.campaña.script.listado'],
        'cartolas' => ['cartolas.lateral'],
        'cartolas.exportar' => ['cartolas.lateral.exportar'],
        'cartolas.resumen' => ['cartolas.lateral.resumen'],
        'clientes' => ['clientes.lateral.clientes'],
        'clientes.informacion' => ['clientes.lateral.informacion'],
        'cobros' => ['nominas.lateral'],
        'cobros.gestion.campaña' => ['nominas.gestion.campaña'],
        'cobros.gestion.campaña.alertas' => ['nominas.gestion.campaña.alertas'],
        'cobros.gestion.casos.grilla' => ['nominas.gestion.casos.grilla'],
        'cobros.nominas' => ['nominas.habilitado.detalle'],
        'conciliacion' => ['recaudacion.conciliacion'],
        'conciliacion.comprobantes' => ['recaudacion.comprobante'],
        'conciliacion.debitos' => ['recaudacion.caja.debitos'],
        'conciliacion.debitos.comprobantes' => ['recaudacion.caja.creditos'],
        'conciliacion.reporte' => ['recaudacion.creditos.reporte'],
        'conciliacion.resumen' => ['recaudacion.conciliacion.resumen'],
        'conciliacion.resumen.usuario' => ['recaudacion.conciliacion.resumen.usuario'],
        'configuraciones.agrupadores' => ['configuracion.lateral.agrupadores'],
        'configuraciones.apps' => ['configuracion.lateral.apps'],
        'configuraciones.auditorias' => ['configuracion.lateral.auditorias'],
        'configuraciones.auxiliares' => ['configuracion.lateral.auxiliares'],
        'configuraciones.bancos' => ['configuracion.lateral.bancos'],
        'configuraciones.bandejas' => ['configuracion.lateral.bandejas'],
        'configuraciones.bitacoratipos' => ['configuracion.lateral.bitadoratipos'],
        'configuraciones.bovedas' => ['configuracion.lateral.bovedas'],
        'configuraciones.codigos' => ['configuracion.lateral.codigos'],
        'configuraciones.codigos.comprobantes' => ['configuracion.lateral.codigos.comprobantes'],
        'configuraciones.columnas' => ['configuracion.lateral.columnas'],
        'configuraciones.destinatarios' => ['configuracion.lateral.destinatarios'],
        'configuraciones.discos' => ['configuracion.lateral.discos'],
        'configuraciones.estados' => ['configuracion.lateral.estados'],
        'configuraciones.globales' => ['configuracion.lateral.globales'],
        'configuraciones.parentescos' => ['configuracion.lateral.parentescos'],
        'configuraciones.polizas' => ['configuracion.lateral.polizas'],
        'configuraciones.previsiones' => ['configuracion.lateral.previsiones'],
        'configuraciones.procesos.users' => ['configuracion.lateral.procesos.users'],
        'configuraciones.recaudadores' => ['configuracion.lateral.recaudadores'],
        'configuraciones.requerimientos' => ['configuracion.lateral.requerimientos'],
        'configuraciones.sucursales' => ['configuracion.lateral.sucursales'],
        'configuraciones.tareas.programadas' => ['configuracion.lateral.tareas.programadas'],
        'configuraciones.tasascambios' => ['configuracion.lateral.tasascambios'],
        'configuraciones.templates' => ['configuracion.lateral.templates'],
        'configuraciones.tipopersonas' => ['configuracion.lateral.tipopersonas'],
        'contactabilidad.listado' => ['nominas.gestion.campaña.llamadas.listado'],
        'contactos.actualizar' => ['clientes.lateral.contactos'],
        'dashboard.auditorias' => ['dashboard.lateral'],
        'dashboard.campaña' => ['dashboard.lateral'],
        'dashboard.campaña.cobranza' => ['dashboard.lateral'],
        'dashboard.cartolas.bancarias' => ['dashboard.genericos.cartolas'],
        'dashboard.cobranza.recaudacion' => ['dashboard.lateral'],
        'dashboard.colectivo' => ['dashboard.lateral'],
        'dashboard.colectivo.bajas' => ['dashboard.lateral'],
        'dashboard.colectivo.preexistencias' => ['dashboard.lateral'],
        'dashboard.conciliacion' => ['dashboard.lateral'],
        'dashboard.empleador' => ['dashboard.lateral'],
        'dashboard.formularios' => ['dashboard.genericos.procesamiento.formularios'],
        'dashboard.general.sponsor' => ['dashboard.genericos.sponsor'],
        'dashboard.mandato' => ['dashboard.lateral'],
        'dashboard.recaudacion' => ['dashboard.lateral'],
        'dashboard.recaudaciones' => ['dashboard.genericos.recaudacion'],
        'dashboard.requerimientos' => ['dashboard.lateral'],
        'dashboard.sponsor' => ['dashboard.lateral'],
        'dashboard.suscripcion' => ['dashboard.lateral'],
        'digitacion' => ['nominas.digitacion'],
        'digitacion.form.upload' => ['nominas.digitacion.crear.solicitud'],
        'digitacion.modificar' => ['nominas.modificar'],
        'emails.subnomina' => ['notificaciones.email.empresas'],
        'empresas' => ['empresas.lateral'],
        'form-reader.emision-poliza' => ['nominas.digitacion.emision.poliza'],
        'form-reader.generar.despacho' => ['nominas.digitacion.generar.despacho'],
        'form-reader.imports' => ['nominas.digitacion.visualizar.importaciones'],
        'form-reader.index' => ['nominas.digitacion.grilla'],
        'form-reader.mapping' => ['nominas.digitacion.mapeo.campos.formulario'],
        'form-reader.search' => ['nominas.digitacion.buscar'],
        'form-reader.upload' => ['nominas.digitacion.cargar'],
        'glosas' => ['recaudacion.glosa'],
        'importador' => ['importador.lateral'],
        'mandatos.listado' => ['mandatos.detalle'],
        'mandatos.novedades.importar' => ['mandatos.novedades.importar'],
        'mandatos.resumen' => ['mandatos.resumen'],
        'mediopago.inscribir' => ['mediopago.lateral.inscribir'],
        'mediopago.inscribir.escaner' => ['mediopago.lateral.inscribir.escaner'],
        'mediopago.listado' => ['mediopago.lateral.listado'],
        'mediopago.pago.unico' => ['mediopago.lateral.pago.unico'],
        'monitor.index' => ['monitor.lateral'],
        'monitor.malla' => ['monitor.lateral.malla.table'],
        'productos.mis.productos' => ['productos.lateral.mis.productos'],
        'recaudacion.menu.principal' => ['recaudacion.app.menu'],
        'recaudadores.rendiciones.index' => ['rendicion.lateral.recaudador.listado'],
        'rendiciones.busqueda' => ['rendicion.lateral.busqueda'],
        'rendiciones.listado' => ['rendicion.lateral.detalle'],
        'rendiciones.miactividad' => ['rendicion.lateral.miactividad'],
        'rendiciones.seguimiento' => ['rendicion.lateral.seguimiento'],
        'reportes.index' => ['reportes.lateral'],
        'requerimientos.index' => ['requerimientos.lateral.listado'],
        'roles' => ['usuarios.lateral.roles'],
        'roles.permisos' => ['usuarios.lateral.roles.permisos'],
        'soporte.chat.bandeja.administrador' => ['soporte.lateral.chat.bandeja.administrador'],
        'soporte.chat.bandeja.usuario' => ['soporte.lateral.chat.bandeja.usuario'],
        'subnominas' => ['nominas.subnominas'],
        'subnominas.activas' => ['nominas.subnominas.activas'],
        'subnominas.archivos' => ['nominas.archivos.lateral'],
        'unificador.clientes' => ['unificadores.lateral.clientes'],
        'users' => ['usuarios.lateral'],

        // Generado desde botones protegidos con @can en otras vistas.
        'agenda.envio.emails.empleador.proceso' => ['nominas.subnominas.generar.envio.emails'],
        'agenda.rendiciones.form' => ['recaudadores.importar.rendiciones'],
        'agenda.rendiciones.manuales.form' => ['recaudadores.importar.rendiciones'],
        'agenda.reportes.default.form' => ['nominas.exportar.reporte.default'],
        'agenda.reportes.form' => ['nominas.configuracion.informe.agendar.exportacion'],
        'comunicaciones.email.procesar.campana' => ['nominas.subnominas.generar.envio.emails'],
        'comunicaciones.sms.procesar.campana' => ['nominas.subnominas.generar.envio.emails'],
        'configuracion.columna.cliente.crear' => ['clientes.configurar.archivo.respuesta', 'clientes.configurar.archivo.salida'],
        'configuracion.columna.cuadratura' => ['recaudadores.configurar.cuadratura'],
        'configuracion.grafico.columna.create' => ['nominas.configuracion.graficos.crear.atributos'],
        'configuracion.grafico.columna.editar' => ['nominas.configuracion.graficos.editar.atributos'],
        'configuracion.grafico.create' => ['nominas.configuracion.graficos.crear'],
        'configuracion.grafico.editar' => ['nominas.configuracion.graficos.editar'],
        'deudas.create.mandato.bancario' => ['mandato.bancario.generar.pdf'],
        'deudas.edit' => ['nominas.deuda.editar.detalle'],
        'deudas.imagenes' => ['nominas.deuda.ver.imagenes'],
    ],

    // Rutas que NO heredan el permiso de su ruta padre (se usan desde otros módulos).
    'sin_herencia' => [
        'bitacoras.show',
        'bitacoras.create',
        'bitacoras.store',
        'bitacoras.store.direct',
        'bitacoras.edit',
        'bitacoras.update',
        'bitacoras.linea.tiempo',
        'cobros.gestion.campaña.envio.email',
        'cobros.gestion.campaña.envio.email.template',
        'cobros.proceso.gestion.campaña.envio.email',
        'cobros.proceso.gestion.campaña.envio.email.template',
    ],

    // Rutas siempre permitidas a un usuario autenticado (admite comodín *).
    'libres' => [
        'logout',
        'users.perfil',
        'users.cambio.password',
        'profile.*',
        'google2fa.*',
        'livewire.*',
        'main',
        'onboarding.*',
        'api.*',
        'dropzone.*',
        'descargas.*',
    ],

    /*
     | Rutas autenticadas sin permiso asignado ({len(sinmapa)}). Quedan libres para no
     | bloquear a nadie. Asigne el permiso que corresponda moviéndolas a 'rutas'.
     |
     |   agenda.cartola.dia.form
     |   agenda.cartola.dia.form.proceso
     |   agenda.exportar.universo.mandatos.form
     |   agenda.impotar.universo.mandatos.form
     |   agenda.reporte.seguros.cmf.form
     |   agenda.reporte.seguros.form
     |   agenda.unificador.form
     |   agenda.update.nomina.form
     |   agenda.update.nomina.form.proceso
     |   campaña.crear.alerta
     |   campaña.gestionar.alerta
     |   campaña.proceso.crear.alerta
     |   campaña.proceso.gestionar.alerta
     |   cargas
     |   cobranzas
     |   cobranzas.create
     |   cobranzas.edit
     |   cobranzas.show
     |   cobranzas.store
     |   cobranzas.update
     |   cobroLogica
     |   cobroLogica.create
     |   cobroLogica.edit
     |   cobroLogica.show
     |   cobroLogica.store
     |   cobroLogica.update
     |   columnanominas.create
     |   columnanominas.editar
     |   columnanominas.index
     |   columnanominas.store
     |   columnanominas.update
     |   configuracion.columna.informe
     |   configuracion.columna.informe.store
     |   configuracion.columna.nomina
     |   configuracion.columna.nomina.create
     |   configuracion.columna.nomina.create.store
     |   configuracion.columna.nomina.edit
     |   configuracion.columna.nomina.edit.store
     |   configuracion.columna.nomina.listado
     |   configuracion.columna.nomina.store
     |   contactos
     |   contactos.create
     |   contactos.edit
     |   contactos.show
     |   contactos.store
     |   contactos.update
     |   dashboard
     |   deudas
     |   deudas.archivo.generar
     |   deudas.archivo.show
     |   deudas.create
     |   deudas.descargar
     |   deudas.descargar.id
     |   deudas.detalle
     |   deudas.email.lectura
     |   deudas.email.procesar
     |   deudas.exportar
     |   deudas.exportar.show
     |   deudas.generar.importar
     |   deudas.generar.mandato.bancario
     |   deudas.importar
     |   deudas.importar.resultado
     |   deudas.show
     |   deudas.store
     |   deudas.update
     |   exportar.descarga.archivo.mail
     |   exportar.descarga.archivo.user.codigos.filtros
     |   exportar.deudas
     |   exportar.reporte.informe.deuda
     |   form-reader.cotizacion
     |   form-reader.csv
     |   form-reader.editor
     |   form-reader.json
     |   form-reader.original
     |   form-reader.page-image
     |   form-reader.show
     |   form-reader.view
     |   form-reader.viewer
     |   mediopago.detalle.inscripcion
     |   mediopago.detalle.pago.unico
     |   ocr.ci.analyze
     |   ocr.ci.form
     |   pdf.reporte.caja
     |   procesos
     |   procesos.edit
     |   procesos.editar.configuraciones
     |   procesos.update
     |   procesos.update.configuraciones
     |   recaudacion.menu.recaudar
     |   recaudacion.menu.seguimiento
     |   recaudacion.menu.socios
     |   rendiciones.cuadratura
     |   rendiciones.descargar
     |   rendiciones.detalle
     |   rendiciones.detalle.dinamico
     |   reportes.create
     |   requerimientos.detalle
     |   requerimientos.procesar.archivos
     |   requerimientos.responder
     |   requerimientos.visualizacion.requerimiento
     |   unificador.archivos
     |   unificador.columnas
     */

];
