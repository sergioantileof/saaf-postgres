<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

// ===== RUTAS SAML + DIAGNÓSTICO, TODAS CON MIDDLEWARE 'web' =====
Route::middleware(['web'])->group(function () {
    // ---- SAML SP endpoints ----
    Route::get('/saml/metadata', [\App\Http\Controllers\SAMLController::class, 'metadata'])->name('saml.metadata');
    Route::get('/saml/login', [\App\Http\Controllers\SAMLController::class, 'login'])->name('saml.login');
    // ACS: POST desde Azure. Sin CSRF.
    Route::post('/saml/acs', [\App\Http\Controllers\SAMLController::class, 'acs'])->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class])->name('saml.acs');
    Route::get('/saml/sls', [\App\Http\Controllers\SAMLController::class, 'sls'])->name('saml.sls');
    // ---- Diagnóstico: ver si quedaste autenticado con la sesión web ----
    Route::get('/saml/ping', function () {
        // SEGURIDAD: no se expone el identificador de sesión.
        return response()->json([
            'auth' => auth()->check(),
            'user' => optional(auth()->user())->email,
        ]);
    })->name('saml.ping');
    // ---- Ruta interna mínima para aterrizar tras el SSO ----
    // Requiere estar autenticado con el guard web (no sanctum).
    Route::get('/intranet', function () {
        return response()->json([
            'ok'    => true,
            'email' => optional(auth()->user())->email,
            'guard' => auth()->getDefaultDriver(),
        ]);
    })->middleware('auth')->name('intranet');
});

Route::get('/health/db', function () {
    $start = microtime(true);

    try {
        DB::statement('SELECT 1');
        $time = round((microtime(true) - $start) * 1000, 2);

        return response()->json([
            'status'      => 'OK DB',
            'latency_ms'  => $time,
        ], 200);
    } catch (\Throwable $e) {
        // SEGURIDAD: el detalle del error queda en el log, no en la respuesta pública.
        \Illuminate\Support\Facades\Log::error('Health DB: '.$e->getMessage());

        return response()->json([
            'status'  => 'ERROR DB',
        ], 500);
    }
})->name('health.db');
Route::get('/health/sura', [\App\Http\Controllers\HealthController::class, 'persona'])->name('health.sura');

Route::get('whatsappRecepcion', [App\Http\Controllers\WhatsappController::class, 'whatsappVerificacion'])->name('whatsapp.verificacion');
Route::post('whatsappRecepcion', [App\Http\Controllers\WhatsappController::class, 'whatsappRecepcion'])->middleware('webhook.whatsapp')->name('whatsapp.recepcion');
// SEGURIDAD: se eliminó la ruta pública de prueba POST webhookRecepcion (no realizaba ninguna acción).

Route::get('/', function(){ return view('web.login.index');})->name('login');
// SEGURIDAD (H-06): rutas de demostración de Dropzone desactivadas. dropzone/store subía cualquier
// archivo (incluido .php) a public/images. MainController::store() quedó validado por si se reactiva.
// Route::middleware(['auth:sanctum'])->get('dropzone', [App\Http\Controllers\MainController::class, 'index']);
// Route::middleware(['auth:sanctum'])->post('dropzone/store', [App\Http\Controllers\MainController::class, 'store'])->name('dropzone.store');
// SEGURIDAD: se eliminaron las rutas públicas de prueba POST postTest y GET enviaEmailApi.
// Webhooks de Brevo: validan el token compartido (?token=BREVO_WEBHOOK_TOKEN).
Route::post('respuestaEmailBrevo', [App\Http\Controllers\EmailEnvioController::class, 'respuestaEmailBrevo'])->middleware('webhook.brevo')->name('respuestaEmailBrevo');
Route::post('brevoRespuestas', [App\Http\Controllers\EmailEnvioController::class, 'brevoRespuestas'])->middleware('webhook.brevo')->name('brevoRespuestas');
Route::post('estadosEmailApi', [App\Http\Controllers\EmailApiController::class, 'estadosEmailApi'])->middleware('webhook.brevo')->name('estados.email.api');
// Importación automática de cartolas: sólo con el token interno (cron / procesos).
Route::get('carga', [App\Http\Controllers\ImportadorController::class, 'importarCartolaAutomatica'])->middleware('token.interno')->name('carga');
// OCR de cédula: requiere sesión iniciada.
Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/ocr-ci', [App\Http\Controllers\OcrCiChileController::class, 'showForm'])->name('ocr.ci.form');
    Route::post('/ocr-ci', [App\Http\Controllers\OcrCiChileController::class, 'analyze'])->name('ocr.ci.analyze');
});

// SEGURIDAD: endpoints JSON usados por las páginas internas vía AJAX. Antes estaban en
// routes/api.php sin autenticación; ahora exigen la sesión del usuario. Se conservan la
// URL (/api/...) y el nombre de cada ruta, por lo que las vistas no cambian.
Route::middleware(['auth:sanctum'])->prefix('api')->group(function () {
    Route::get('requerimientoSubcategoria', [App\Http\Controllers\RequerimientoSubcategoriaController::class, 'requerimientoSubcategoria'])->name('api.requerimiento.subcategoria');
    Route::get('proceso/{idProceso}/{estado}', [App\Http\Controllers\Api\ProcesoController::class, 'update'])->name('api.proceso.update.estado');

    Route::prefix('graficos')->group(function () {
        Route::get('graficoEventoEntrega', [App\Http\Controllers\GraficosController::class, 'graficoEventoEntrega'])->name('api.graficos.evento.entrega');
        Route::get('graficoEventoLectura', [App\Http\Controllers\GraficosController::class, 'graficoEventoLectura'])->name('api.graficos.evento.lectura');
        Route::get('graficoColectivoTotalDia/{id}', [App\Http\Controllers\GraficosController::class, 'graficoColectivoTotalDia'])->name('api.graficos.colectivo.total.dia');
        Route::get('detalleEvento/{label}/{evento}', [App\Http\Controllers\Api\EnvioEmailDetalleController::class, 'detalleEvento'])->name('api.graficos.detalle.evento');
        Route::get('detalleEventoLlamadas/{label}/{evento}', [App\Http\Controllers\Api\EventoGraficoController::class, 'detalleEventoLlamadas'])->name('api.graficos.detalle.evento.llamadas');
        Route::get('detalleEventoCampaña/{label}/{evento}', [App\Http\Controllers\Api\EventoGraficoController::class, 'detalleEventoCampaña'])->name('api.graficos.detalle.evento.campaña');
        Route::get('detalleEventoBitacoras/{label}/{evento}', [App\Http\Controllers\Api\EventoGraficoController::class, 'detalleEventoBitacoras'])->name('api.graficos.detalle.evento.bitacoras');
    });
});

Route::prefix('productos')->group(function(){
    Route::get('/', [App\Http\Controllers\PublicoController::class, 'productos'])->name('productos');
    Route::get('/planes', [App\Http\Controllers\PublicoController::class, 'planes'])->name('productos.planes');
    Route::get('/detalle/{slug}', [App\Http\Controllers\PublicoController::class, 'detalle'])->name('productos.detalle');
    Route::get('/contratar/{slug}', [App\Http\Controllers\PublicoController::class, 'contratar'])->name('productos.contratar');
    Route::get('/contratar/registroEmpresa/{slug}/{userId}', [App\Http\Controllers\PublicoController::class, 'contratarRegistroEmpresa'])->name('productos.contratar.registro.empresa');
    Route::get('/contratar/medioPago/{slug}/{userId}', [App\Http\Controllers\PublicoController::class, 'contratarMedioPago'])->name('productos.contratar.medio.pago');

    Route::middleware(['auth:sanctum'])->group(function(){
        Route::get('misproductos', [App\Http\Controllers\ProductoController::class, 'misproductos'])->name('productos.mis.productos');
    });
});

Route::prefix('transbank')->group(function(){
    Route::get('redireccionar/{userId}/{suscripcionId}', [App\Http\Controllers\TransbankController::class, 'redireccionar'])->name('transbank.redireccionar');
    Route::get('respuesta/{userId}/{suscripcionId}', [App\Http\Controllers\TransbankController::class, 'respuesta'])->name('transbank.respuesta');
    // SEGURIDAD (H-05): sólo con el enlace firmado que genera TransbankController::respuesta().
    Route::get('comprobante/{userId}/{suscripcionId}/{suscripcionTokenId}', [App\Http\Controllers\TransbankController::class, 'comprobante'])->middleware('signed')->name('transbank.comprobante');
});

Route::middleware(['auth:sanctum'])->prefix('unificador')->group(function(){
    Route::get('clientes', [\App\Http\Controllers\UnificadorController::class, 'clientes'])->name('unificador.clientes');
    Route::get('archivos/{idCli}', [\App\Http\Controllers\UnificadorController::class, 'archivos'])->name('unificador.archivos');
    Route::get('columnas/{idArch}', [\App\Http\Controllers\UnificadorController::class, 'columnas'])->name('unificador.columnas');
});

Route::middleware(['auth:sanctum'])->prefix('soporte')->group(function(){
    Route::get('/chat/administrador', [\App\Http\Controllers\SoporteController::class, 'chatAdministrador'])->name('soporte.chat.bandeja.administrador');
    Route::get('/chat/usuario', [\App\Http\Controllers\SoporteController::class, 'chatUsuario'])->name('soporte.chat.bandeja.usuario');
});

Route::middleware(['auth:sanctum'])->prefix('google2fa')->group(function(){
    Route::get('/setup', [\App\Http\Controllers\TwoFactorController::class, 'setup'])->name('google2fa.2fa.setup');
    Route::get('/disable', [\App\Http\Controllers\TwoFactorController::class, 'showDisableForm'])->name('google2fa.2fa.form.disabled');
    Route::post('/enable', [\App\Http\Controllers\TwoFactorController::class, 'enable'])->name('google2fa.2fa.otp');
    Route::post('/disable', [\App\Http\Controllers\TwoFactorController::class, 'disable'])->name('google2fa.2fa.disabled');
});

// SEGURIDAD (H-04): verificación del código de Google en el login. Va fuera del grupo "auth"
// porque el usuario todavía NO tiene sesión: queda pendiente en la sesión (LoginDobleFactor)
// hasta validar el código. Límite de 10 envíos por minuto por IP.
Route::middleware(['guest', 'throttle:10,1'])->prefix('google2fa')->group(function(){
    Route::get('/validar/form', [\App\Http\Controllers\TwoFactorController::class, 'formValidar'])->name('google2fa.2fa.form.validar');
    Route::post('/validar', [\App\Http\Controllers\TwoFactorController::class, 'validar'])->name('google2fa.2fa.validar');
});

Route::middleware(['auth:sanctum'])->prefix('apiGestion')->group(function(){
    Route::get('/clientes', [App\Http\Controllers\ApiGestionController::class, 'clientes'])->name('api.gestion.clientes');
    Route::get('/tokens', [App\Http\Controllers\ApiGestionController::class, 'tokens'])->name('api.gestion.tokens');
});

Route::middleware(['auth:sanctum'])->prefix('contactabilidad')->group(function(){
    Route::get('detalleLlamados', [App\Http\Controllers\ContactabilidadController::class, 'detalleLlamados'])->name('contactabilidad.listado');
});

Route::middleware(['auth:sanctum'])->prefix('rendiciones')->group(function(){
    Route::get('listado', [App\Http\Controllers\RendicionController::class, 'listado'])->name('rendiciones.listado');
    Route::get('busqueda', [App\Http\Controllers\RendicionController::class, 'busqueda'])->name('rendiciones.busqueda');
    Route::get('cuadratura', [App\Http\Controllers\RendicionController::class, 'cuadratura'])->name('rendiciones.cuadratura');    
    Route::get('detalle/{idEncab}', [App\Http\Controllers\RendicionController::class, 'detalle'])->name('rendiciones.detalle');
    Route::get('detalleDinamico/{idEncab}', [App\Http\Controllers\RendicionController::class, 'detalleDinamico'])->name('rendiciones.detalle.dinamico');        
    Route::get('rendicionesDescargar/{codigo}', [App\Http\Controllers\RendicionController::class, 'getReporteRendicion'])->name('rendiciones.descargar');
    Route::get('seguimiento', [App\Http\Controllers\RendicionController::class, 'seguimiento'])->name('rendiciones.seguimiento');
    Route::get('miactividad', [App\Http\Controllers\RendicionController::class, 'miactividad'])->name('rendiciones.miactividad');
});

Route::middleware(['auth:sanctum'])->prefix('requerimientos')->group(function(){
    Route::get('/', [App\Http\Controllers\RequerimientoController::class, 'index'])->name('requerimientos.index');
    Route::get('responder/{id}', [App\Http\Controllers\RequerimientoController::class, 'responder'])->name('requerimientos.responder');
    Route::get('detalle', [App\Http\Controllers\RequerimientoController::class, 'detalle'])->name('requerimientos.detalle');
    Route::post('procesarArchivos', [App\Http\Controllers\RequerimientoController::class, 'procesarArchivos'])->name('requerimientos.procesar.archivos');
    Route::get('visualizacionRequerimiento/{id}', [App\Http\Controllers\RequerimientoController::class, 'visualizacionRequerimiento'])->name('requerimientos.visualizacion.requerimiento');
});

Route::get('email/anular/suscripcion/{email}', [App\Http\Controllers\EmailEnvioController::class, 'anularSuscripcion'])->name('emails.suscripcion.anular');
    Route::middleware(['auth:sanctum'])->prefix('roles')->group(function(){
    Route::get('listado', [App\Http\Controllers\RolesController::class, 'roles'])->name('roles');
    Route::get('permisos', [App\Http\Controllers\RolesController::class, 'permisos'])->name('roles.permisos');
    Route::get('accesos/{idRol}', [App\Http\Controllers\RolesController::class, 'accesos'])->name('roles.permisos.accesos');
});

Route::middleware(['auth:sanctum'])->prefix('reportes')->group(function(){
    Route::get('/', [App\Http\Controllers\ReportesController::class, 'index'])->name('reportes.index');
    Route::get('create', [App\Http\Controllers\ReportesController::class, 'create'])->name('reportes.create');
});

Route::middleware(['auth:sanctum'])->prefix('dashboard')->group(function(){
    Route::get('/', [App\Http\Controllers\GraficosController::class, 'graficoDashboard'])->name('dashboard');
    Route::get('empleador/{cobro_id}/{periodo}', [App\Http\Controllers\GraficosController::class, 'graficoEnvioSeguimiento'])->name('dashboard.empleador');
    Route::get('recaudacion/{cobro_id}', [App\Http\Controllers\GraficosController::class, 'graficoRecaudacion'])->name('dashboard.recaudacion');
    Route::get('conciliacion/{cobro_id}', [App\Http\Controllers\GraficosController::class, 'graficoConciliacion'])->name('dashboard.conciliacion');
    Route::get('colectivo/{cobro_id}/{fecha}/{corredor}', [App\Http\Controllers\GraficosController::class, 'graficoColectivo'])->name('dashboard.colectivo');
    Route::get('colectivoBajas/{cobro_id}/{fecha}/{corredor}', [App\Http\Controllers\GraficosController::class, 'graficoColectivoBajas'])->name('dashboard.colectivo.bajas');
    Route::get('colectivoPreexistencias/{cobro_id}/{fecha}/{corredor}', [App\Http\Controllers\GraficosController::class, 'graficoColectivoPreexistencias'])->name('dashboard.colectivo.preexistencias');
    Route::get('requerimientos/{idBandeja}', [App\Http\Controllers\GraficosController::class, 'requerimientos'])->name('dashboard.requerimientos');
    Route::get('mandato/{idBandeja}', [App\Http\Controllers\GraficosController::class, 'mandato'])->name('dashboard.mandato');
    Route::get('campaña/{idBandeja}', [App\Http\Controllers\GraficosController::class, 'campaña'])->name('dashboard.campaña');
    Route::get('campañaCobranza/{idBandeja}', [App\Http\Controllers\GraficosController::class, 'campañaCobranza'])->name('dashboard.campaña.cobranza');
    Route::get('sponsor/{idBandeja}', [App\Http\Controllers\GraficosController::class, 'sponsor'])->name('dashboard.sponsor');
    Route::get('suscripcion/{cobro_id}', [App\Http\Controllers\GraficosController::class, 'suscripcion'])->name('dashboard.suscripcion');
    Route::get('auditorias/{auditId}', [App\Http\Controllers\GraficosController::class, 'auditorias'])->name('dashboard.auditorias');
    Route::get('dashboardGeneralSponsor', [App\Http\Controllers\GraficosController::class, 'dashboardGeneralSponsor'])->name('dashboard.general.sponsor');
    Route::get('dashboardCobranzaRecaudacion', [App\Http\Controllers\GraficosController::class, 'dashboardCobranzaRecaudacion'])->name('dashboard.cobranza.recaudacion');    
    Route::get('cartolasBancarias', [App\Http\Controllers\GraficosController::class, 'cartolasBancarias'])->name('dashboard.cartolas.bancarias'); 
    Route::get('recaudaciones', [App\Http\Controllers\GraficosController::class, 'recaudaciones'])->name('dashboard.recaudaciones');
    Route::livewire('formularios', App\Livewire\FormReader\FormReaderDashboard::class)->name('dashboard.formularios');    
});

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('main', [App\Http\Controllers\MainController::class, 'main'])->name('main');
    Route::get('procesos', [App\Http\Controllers\MainController::class, 'procesos'])->name('procesos');
});

Route::middleware(['auth:sanctum'])->prefix('conciliacion')->group(function () {
    Route::get('/', [App\Http\Controllers\ConciliacionController::class, 'index'])->name('conciliacion');
    Route::get('reporte', [App\Http\Controllers\ConciliacionController::class, 'reporte'])->name('conciliacion.reporte');
    Route::get('getCreditos', [App\Http\Controllers\ConciliacionController::class, 'getCreditos'])->name('conciliacion.creditos');
    Route::get('comprobantes', [App\Http\Controllers\ConciliacionController::class, 'comprobantes'])->name('conciliacion.comprobantes');
    Route::get('multiple/{id}', [App\Http\Controllers\ConciliacionController::class, 'multiple'])->name('conciliacion.multiple');
    Route::get('resumen', [App\Http\Controllers\ConciliacionController::class, 'resumen'])->name('conciliacion.resumen');
    Route::get('resumenUsuario', [App\Http\Controllers\ConciliacionController::class, 'resumenUsuario'])->name('conciliacion.resumen.usuario');
    Route::get('construccion', [App\Http\Controllers\ConciliacionController::class, 'construccion'])->name('conciliacion.construccion');
    Route::get('debitos', [App\Http\Controllers\ConciliacionController::class, 'debitos'])->name('conciliacion.debitos');
    Route::get('debitosComprobantes', [App\Http\Controllers\ConciliacionController::class, 'debitosComprobantes'])->name('conciliacion.debitos.comprobantes');
});

Route::middleware(['auth:sanctum'])->prefix('pdf')->group(function () {
    Route::get('reporteCaja/{id}', [App\Http\Controllers\PdfController::class, 'reporteCaja'])->name('pdf.reporte.caja');
});

Route::middleware(['auth:sanctum'])->prefix('cajas')->group(function () {
    Route::get('/', [App\Http\Controllers\CajaController::class, 'index'])->name('cajas');
    Route::get('reporteCaja/{id}', [App\Http\Controllers\CajaController::class, 'reporteCaja'])->name('cajas.reporte');
    Route::get('abrir', [App\Http\Controllers\CajaController::class, 'abrir'])->name('cajas.abrir');
});

Route::middleware(['auth:sanctum'])->prefix('glosas')->group(function () {
    Route::get('/', [App\Http\Controllers\GlosaController::class, 'index'])->name('glosas');
});

Route::middleware(['auth:sanctum'])->prefix('emails')->group(function () {
    Route::get('subnomina/{id}', [App\Http\Controllers\EmailEnvioController::class, 'index'])->name('emails.subnomina');
});

Route::middleware(['auth:sanctum'])->prefix('importador')->group(function () {
    Route::get('/', [App\Http\Controllers\ImportadorController::class, 'index'])->name('importador');
    Route::get('importar/{id}', [App\Http\Controllers\ImportadorController::class, 'importar'])->name('importador.importar');
    Route::post('importarProceso', [App\Http\Controllers\ImportadorController::class, 'importarProceso'])->name('importador.importar.proceso');
    Route::get('respuestaEmail/{id}', [App\Http\Controllers\ImportadorController::class, 'respuestaEmail'])->name('importador.respuesta.email');
    Route::post('respuestaEmailCargar', [App\Http\Controllers\ImportadorController::class, 'respuestaEmailCargar'])->name('importador.respuesta.cargar');
    Route::get('importarMasivo', [App\Http\Controllers\ImportadorController::class, 'importarMasivo'])->name('importador.masivo');
    Route::get('formImportarDebito', [App\Http\Controllers\ImportadorController::class, 'formImportarDebito'])->name('importador.form.importar.debito');
    Route::post('agendarImportarDebito', [App\Http\Controllers\ImportadorController::class, 'agendarImportarDebito'])->name('importador.agendar.importar.debito');
    Route::get('formImportarRendicion', [App\Http\Controllers\ImportadorController::class, 'formImportarRendicion'])->name('importador.form.importar.rendicion');
    Route::post('agendarImportarRendicion', [App\Http\Controllers\ImportadorController::class, 'agendarImportarRendicion'])->name('importador.agendar.importar.rendicion');
    Route::get('formImportarUserCodigosFiltros', [App\Http\Controllers\ImportadorController::class, 'formUserCodigosFiltros'])->name('importador.form.importar.usercodigosfiltros');
    Route::post('agendarImportarUserCodigosFiltros', [App\Http\Controllers\ImportadorController::class, 'agendarImportarUserCodigosFiltros'])->name('importador.agendar.importar.usercodigosfiltros');
    Route::get('formImportarPolizas', [App\Http\Controllers\ImportadorController::class, 'formImportarPolizas'])->name('importador.form.importar.polizas');
    Route::post('agendarImportarPolizas', [App\Http\Controllers\ImportadorController::class, 'agendarImportarPolizas'])->name('importador.agendar.importar.polizas');
    Route::get('formImportarPolizasGrupos', [App\Http\Controllers\ImportadorController::class, 'formImportarPolizasGrupos'])->name('importador.form.importar.polizas.grupos');
    Route::post('agendarImportarPolizasGrupos', [App\Http\Controllers\ImportadorController::class, 'agendarImportarPolizasGrupos'])->name('importador.agendar.importar.polizas.grupos');
    Route::get('formImportarFormularios', [App\Http\Controllers\ImportadorController::class, 'formImportarFormularios'])->name('importador.form.importar.formularios');
    Route::post('agendarImportarFormularios', [App\Http\Controllers\ImportadorController::class, 'agendarImportarFormularios'])->name('importador.agendar.importar.formularios');
    Route::get('formImportarContactos', [App\Http\Controllers\ImportadorController::class, 'formImportarContactos'])->name('importador.form.importar.contactos');
    Route::post('agendarImportarContactos', [App\Http\Controllers\ImportadorController::class, 'agendarImportarContactos'])->name('importador.agendar.importar.contactos');
    Route::get('formImportarBases', [App\Http\Controllers\ImportadorController::class, 'formImportarBases'])->name('importador.form.importar.bases');
    Route::get('formImportarRespuestaRecaudacion', [App\Http\Controllers\ImportadorController::class, 'formImportarRespuestaRecaudacion'])->name('importador.form.importar.respuesta.recaudacion');
});

Route::middleware(['auth:sanctum'])->prefix('cartolas')->group(function () {
    Route::get('/', [App\Http\Controllers\CartolaController::class, 'index'])->name('cartolas');
    Route::get('show/{slug}', [App\Http\Controllers\CartolaController::class, 'show'])->name('cartolas.show');
    Route::get('edit/{slug}', [App\Http\Controllers\CartolaController::class, 'edit'])->name('cartolas.edit');
    Route::get('resumen', [App\Http\Controllers\CartolaController::class, 'resumen'])->name('cartolas.resumen');
    Route::get('exportar', [App\Http\Controllers\CartolaController::class, 'exportar'])->name('cartolas.exportar');
    Route::get('resumenTipo', [App\Http\Controllers\CartolaController::class, 'resumenTipo'])->name('cartolas.resumen.tipo');
    Route::get('resumenEstados', [App\Http\Controllers\CartolaController::class, 'resumenEstados'])->name('cartolas.resumen.estados');
    Route::get('resumenCtacte', [App\Http\Controllers\CartolaController::class, 'resumenCtacte'])->name('cartolas.resumen.ctacte');
    Route::post('update', [App\Http\Controllers\CartolaController::class, 'update'])->name('cartolas.update');
});

Route::middleware(['auth:sanctum'])->prefix('users')->group(function () {
    Route::get('/listado', [App\Http\Controllers\UserController::class, 'index'])->name('users');
    Route::get('show/{slug}', [App\Http\Controllers\UserController::class, 'show'])->name('users.show');
    Route::get('create', [App\Http\Controllers\UserController::class, 'create'])->name('users.create');
    Route::get('edit/{slug}', [App\Http\Controllers\UserController::class, 'edit'])->name('users.edit');
    Route::post('store', [App\Http\Controllers\UserController::class, 'store'])->name('users.store');
    Route::post('update', [App\Http\Controllers\UserController::class, 'update'])->name('users.update');
    Route::get('perfil', [App\Http\Controllers\UserController::class, 'perfil'])->name('users.perfil');
    Route::get('codigos/{slug}', [App\Http\Controllers\UserController::class, 'codigos'])->name('users.codigos');
    Route::post('storeCodigos', [App\Http\Controllers\UserController::class, 'storeCodigos'])->name('users.store.codigos');
    Route::get('/cambioPassword', [App\Http\Controllers\UserController::class, 'cambioPassword'])->name('users.cambio.password');
});

// RUTAS DEL MÓDULO PARA ADMINISTRAR DATOS DE EMPRESAS
Route::middleware(['auth:sanctum'])->prefix('empresas')->group(function () {
    Route::get('/', [App\Http\Controllers\EmpresaController::class, 'index'])->name('empresas');
    Route::get('show/{slug}', [App\Http\Controllers\EmpresaController::class, 'show'])->name('empresas.show');
    Route::get('create', [App\Http\Controllers\EmpresaController::class, 'create'])->name('empresas.create');
    Route::get('edit/{slug}', [App\Http\Controllers\EmpresaController::class, 'edit'])->name('empresas.edit');
    Route::post('store', [App\Http\Controllers\EmpresaController::class, 'store'])->name('empresas.store');
    Route::post('update', [App\Http\Controllers\EmpresaController::class, 'update'])->name('empresas.update');
});

// RUTAS DEL MÓDULO PARA ADMINISTRAR LA DIGITACIÓN
Route::middleware(['auth:sanctum'])->prefix('digitacion')->group(function () {
    Route::get('/', [App\Http\Controllers\DigitacionController::class, 'index'])->name('digitacion');
    Route::get('digitar/{id}/{proceso}/{rut?}', [App\Http\Controllers\DigitacionController::class, 'digitar'])->name('digitacion.digitar');
    Route::get('cerrarDigitacion/{id}/{estado}', [App\Http\Controllers\DigitacionController::class, 'cerrarDigitacion'])->name('digitacion.digitar.cerrar');
    Route::post('procesoDigitar', [App\Http\Controllers\DigitacionController::class, 'procesoDigitar'])->name('digitacion.proceso.digitar');

    Route::get('modificar', [App\Http\Controllers\DigitacionController::class, 'modificar'])->name('digitacion.modificar');
    Route::get('editar/{id}', [App\Http\Controllers\DigitacionController::class, 'modificarEditar'])->name('digitacion.modificar.editar');
    Route::post('procesoEditar', [App\Http\Controllers\DigitacionController::class, 'procesoEditar'])->name('digitacion.proceso.modificar.editar');

    Route::get('formUpload', [App\Http\Controllers\DigitacionController::class, 'formUpload'])->name('digitacion.form.upload');
    Route::post('procesoUpload', [App\Http\Controllers\DigitacionController::class, 'procesoUpload'])->name('digitacion.proceso.upload');
});

// RUTAS DEL MÓDULO PARA ADMINISTRAR DATOS DE COBROS
Route::middleware(['auth:sanctum'])->prefix('cobros')->group(function () {
    Route::get('nominas', [App\Http\Controllers\CobroController::class, 'nominas'])->name('cobros.nominas');
    Route::get('busqueda', [App\Http\Controllers\CobroController::class, 'busqueda'])->name('cobros.busqueda');
    Route::get('detalles/{rut}/{poliza}/{periodo}', [App\Http\Controllers\CobroController::class, 'detalles'])->name('cobros.detalles');
    Route::get('/{id}', [App\Http\Controllers\CobroController::class, 'index'])->name('cobros');
    Route::get('show/{id}', [App\Http\Controllers\CobroController::class, 'show'])->name('cobros.show');
    Route::get('create/{id}', [App\Http\Controllers\CobroController::class, 'create'])->name('cobros.create');
    Route::get('edit/{id}', [App\Http\Controllers\CobroController::class, 'edit'])->name('cobros.edit');
    Route::get('comunicaciones/{id}', [App\Http\Controllers\CobroController::class, 'comunicaciones'])->name('cobros.comunicaciones');
    Route::get('comunicacionesCiclos/{idComunicacion}/{cobroId}', [App\Http\Controllers\CobroController::class, 'comunicacionesCiclos'])->name('cobros.comunicaciones.ciclos');    
    Route::get('informeShow/{id}', [App\Http\Controllers\CobroController::class, 'informeShow'])->name('cobros.informe.show');
    Route::get('informe/{id}', [App\Http\Controllers\CobroController::class, 'informe'])->name('cobros.informe');
    Route::post('store', [App\Http\Controllers\CobroController::class, 'store'])->name('cobros.store');
    Route::post('update', [App\Http\Controllers\CobroController::class, 'update'])->name('cobros.update');
    Route::get('configuracion/{id}', [App\Http\Controllers\CobroController::class, 'configuracion'])->name('cobros.configuracion');
    Route::get('configuracionHojaListado/{informeId}', [App\Http\Controllers\CobroController::class, 'configuracionHojaListado'])->name('cobros.configuracion.hoja.listado');
    Route::get('configuracionHoja/{informeId}', [App\Http\Controllers\CobroController::class, 'configuracionHoja'])->name('cobros.configuracion.hoja');
    Route::post('configuracionHojaStore', [App\Http\Controllers\CobroController::class, 'configuracionHojaStore'])->name('cobros.configuracion.hoja.store');
    Route::get('configuracionHojaEditar/{informeId}/{hojaId}', [App\Http\Controllers\CobroController::class, 'configuracionHojaEditar'])->name('cobros.configuracion.hoja.editar');
    Route::post('configuracionHojaEditarUpdate', [App\Http\Controllers\CobroController::class, 'configuracionHojaEditarUpdate'])->name('cobros.configuracion.hoja.editar.update');
    Route::get('configuracionFiltroListado/{informeId}', [App\Http\Controllers\CobroController::class, 'configuracionFiltroListado'])->name('cobros.configuracion.filtro.listado');
    Route::get('configuracionFiltro/{informeId}', [App\Http\Controllers\CobroController::class, 'configuracionFiltro'])->name('cobros.configuracion.filtro');
    Route::post('configuracionFiltroStore', [App\Http\Controllers\CobroController::class, 'configuracionFiltroStore'])->name('cobros.configuracion.filtro.store');
    Route::get('configuracionFiltroEditar/{informeId}/{filtroId}', [App\Http\Controllers\CobroController::class, 'configuracionFiltroEditar'])->name('cobros.configuracion.filtro.editar');
    Route::post('configuracionFiltroEditarUpdate', [App\Http\Controllers\CobroController::class, 'configuracionFiltroEditarUpdate'])->name('cobros.configuracion.filtro.editar.update');
    Route::get('nominaClonar/{cobroId}', [App\Http\Controllers\CobroController::class, 'nominaClonar'])->name('cobros.nominas.clonar');
    Route::get('nominaConfiguracionClonar/{cobroId}', [App\Http\Controllers\CobroController::class, 'nominaConfiguracionClonar'])->name('cobros.nominas.configuracion.clonar');
});

// RUTAS DEL MÓDULO PARA ADMINISTRAR DATOS DE COBROS
Route::middleware(['auth:sanctum'])->prefix('campañas')->group(function () {
    Route::get('gestionCampaña', [App\Http\Controllers\CampañaController::class, 'gestionCampaña'])->name('cobros.gestion.campaña');
    Route::get('gestionCampañaAlertas', [App\Http\Controllers\CampañaController::class, 'gestionCampañaAlertas'])->name('cobros.gestion.campaña.alertas');
    Route::get('crearAlerta/{idDeuda}', [App\Http\Controllers\CampañaController::class, 'crearAlerta'])->name('campaña.crear.alerta');
    Route::post('procesoCrearAlerta', [App\Http\Controllers\CampañaController::class, 'procesoCrearAlerta'])->name('campaña.proceso.crear.alerta');
    Route::get('gestionarAlerta/{idAlerta}', [App\Http\Controllers\CampañaController::class, 'gestionarAlerta'])->name('campaña.gestionar.alerta');
    Route::post('procesoGestionarAlerta', [App\Http\Controllers\CampañaController::class, 'procesoGestionarAlerta'])->name('campaña.proceso.gestionar.alerta');
    Route::get('gestionCampañaEnvioEmail/{id}', [App\Http\Controllers\CampañaController::class, 'gestionCampañaEnvioEmail'])->name('cobros.gestion.campaña.envio.email');
    Route::post('procesoGestionCampañaEnvioEmail', [App\Http\Controllers\CampañaController::class, 'procesoGestionCampañaEnvioEmail'])->name('cobros.proceso.gestion.campaña.envio.email');
    Route::get('gestionCampañaTemplate/{idDeuda}/{idTemplate}', [App\Http\Controllers\CampañaController::class, 'gestionCampañaTemplate'])->name('cobros.gestion.campaña.envio.email.template');
    Route::post('procesoGestionCampañaTemplateEnvioEmail', [App\Http\Controllers\CampañaController::class, 'procesoGestionCampañaTemplateEnvioEmail'])->name('cobros.proceso.gestion.campaña.envio.email.template');

    Route::livewire('/gestionCasosGrilla', App\Livewire\Llamados\GestionCasosGrilla::class)->name('cobros.gestion.casos.grilla');
});

// RUTAS DEL MÓDULO PARA ADMINISTRAR DATOS DE COBROS
Route::middleware(['auth:sanctum'])->prefix('busquedas')->group(function () {
    Route::get('asegurados', [App\Http\Controllers\BusquedaController::class, 'asegurados'])->name('busquedas.asegurados');
    Route::get('debitos', [App\Http\Controllers\BusquedaController::class, 'debitos'])->name('busquedas.debitos');
    Route::get('creditos', [App\Http\Controllers\BusquedaController::class, 'creditos'])->name('busquedas.creditos');
});

// RUTAS DEL MÓDULO PARA ADMINISTRAR DATOS DE CLIENTES
Route::middleware(['auth:sanctum'])->prefix('clientes')->group(function () {
    Route::get('informacion', [App\Http\Controllers\ClienteController::class, 'informacion'])->name('clientes.informacion');
    Route::get('transbankInscripcion/{idMedioPago}', [App\Http\Controllers\ClienteController::class, 'transbankInscripcion'])->name('clientes.transbank.inscripcion');
    Route::get('/{id}', [App\Http\Controllers\ClienteController::class, 'index'])->name('clientes');
    Route::get('show/{id}', [App\Http\Controllers\ClienteController::class, 'show'])->name('clientes.show');
    Route::get('create{id}', [App\Http\Controllers\ClienteController::class, 'create'])->name('clientes.create');
    Route::get('edit/{id}', [App\Http\Controllers\ClienteController::class, 'edit'])->name('clientes.edit');
    Route::post('update', [App\Http\Controllers\ClienteController::class, 'update'])->name('clientes.update');
    Route::get('mediosPagos/{id}', [App\Http\Controllers\ClienteController::class, 'mediosPagos'])->name('clientes.mediospagos');
    Route::get('parametros/{id}', [App\Http\Controllers\ClienteController::class, 'parametros'])->name('clientes.parametros');
    Route::get('parametrosCodigos/{id}', [App\Http\Controllers\ClienteController::class, 'parametrosCodigos'])->name('clientes.parametros.codigos');
    Route::post('storeParametros', [App\Http\Controllers\ClienteController::class, 'storeParametros'])->name('clientes.store.parametros');
    Route::post('storeParametrosCodigos', [App\Http\Controllers\ClienteController::class, 'storeParametrosCodigos'])->name('clientes.store.parametros.codigos');
});

Route::get('registro/{uuid}', [App\Http\Controllers\ClienteController::class, 'registro'])->name('clientes.registro');

// RUTAS DEL MÓDULO PARA ADMINISTRAR DATOS DE SUBNÓMINAS
Route::middleware(['auth:sanctum'])->prefix('subnominas')->group(function () {
    Route::get('archivos', [App\Http\Controllers\SubnominaController::class, 'archivos'])->name('subnominas.archivos');
    Route::get('activas', [App\Http\Controllers\SubnominaController::class, 'activas'])->name('subnominas.activas');
    Route::get('/{id}', [App\Http\Controllers\SubnominaController::class, 'index'])->name('subnominas');
    Route::get('procesos/{idSubnomina}/{idNomina}', [App\Http\Controllers\SubnominaController::class, 'procesos'])->name('subnominas.procesos');
    Route::get('comparacion/{id}', [App\Http\Controllers\SubnominaController::class, 'comparacion'])->name('subnominas.comparacion');
    Route::get('sinenvios/{subnomina_id}', [App\Http\Controllers\SubnominaController::class, 'sinenvios'])->name('subnominas.sinenvios');
    Route::get('debitos/{subnomina_id}', [App\Http\Controllers\SubnominaController::class, 'debitos'])->name('subnominas.debitos');
    Route::get('debitoDetalle/{debito_id}', [App\Http\Controllers\SubnominaController::class, 'debitoDetalle'])->name('subnominas.debitos.detalle');
    Route::get('reenviar/{id}', [App\Http\Controllers\SubnominaController::class, 'reenviar'])->name('subnominas.reenviar');
    Route::get('descarga/{id}', [App\Http\Controllers\SubnominaController::class, 'descarga'])->name('subnominas.descarga');
});

Route::middleware(['auth:sanctum'])->prefix('agendaProcesos')->group(function () {
    Route::get('agendaReportesForm/{informeId}', [App\Http\Controllers\AgendaProcesoController::class, 'agendaReportesForm'])->name('agenda.reportes.form');
    Route::post('agendaReportesProceso', [App\Http\Controllers\AgendaProcesoController::class, 'agendaReportesProceso'])->name('agenda.reportes.form.proceso');
    Route::get('agendaReportesDefaultForm/{cobroId}', [App\Http\Controllers\AgendaProcesoController::class, 'agendaReportesDefaultForm'])->name('agenda.reportes.default.form');
    Route::post('agendaReportesDefaultProceso', [App\Http\Controllers\AgendaProcesoController::class, 'agendaReportesDefaultProceso'])->name('agenda.reportes.default.form.proceso');
    Route::get('agendaUpdateNominaForm', [App\Http\Controllers\AgendaProcesoController::class, 'agendaUpdateNominaForm'])->name('agenda.update.nomina.form');
    Route::post('agendaUpdateNominaProceso', [App\Http\Controllers\AgendaProcesoController::class, 'agendaUpdateNominaProceso'])->name('agenda.update.nomina.form.proceso');
    Route::get('agendaRendicionesForm/{idRendRecau}', [App\Http\Controllers\AgendaProcesoController::class, 'agendaRendicionesForm'])->name('agenda.rendiciones.form');
    Route::post('agendaRendicionesProceso', [App\Http\Controllers\AgendaProcesoController::class, 'agendaRendicionesProceso'])->name('agenda.rendiciones.form.proceso');
    Route::get('agendaRendicionesManualesForm/{idRendRecau}', [App\Http\Controllers\AgendaProcesoController::class, 'agendaRendicionesManualesForm'])->name('agenda.rendiciones.manuales.form');
    Route::post('agendaRendicionesManualesProceso', [App\Http\Controllers\AgendaProcesoController::class, 'agendaRendicionesManualesProceso'])->name('agenda.rendiciones.manuales.form.proceso');
    Route::post('agendaEnvioEmailsEmpleadorProceso', [App\Http\Controllers\AgendaProcesoController::class, 'agendaEnvioEmailsEmpleadorProceso'])->name('agenda.envio.emails.empleador.proceso');
    Route::get('agendaCartolaDiaForm', [App\Http\Controllers\AgendaProcesoController::class, 'agendaCartolaDiaForm'])->name('agenda.cartola.dia.form');
    Route::post('agendaCartolaDiaProceso', [App\Http\Controllers\AgendaProcesoController::class, 'agendaCartolaDiaProceso'])->name('agenda.cartola.dia.form.proceso');
    Route::get('agendaUnificadorForm', [App\Http\Controllers\AgendaProcesoController::class, 'agendaUnificadorForm'])->name('agenda.unificador.form');
    Route::get('agendaReporteSeguroForm', [App\Http\Controllers\AgendaProcesoController::class, 'agendaReporteSeguroForm'])->name('agenda.reporte.seguros.form');
    Route::get('agendaReporteSeguroCmfForm', [App\Http\Controllers\AgendaProcesoController::class, 'agendaReporteSeguroCmfForm'])->name('agenda.reporte.seguros.cmf.form');
    Route::get('agendaImportarUniversoMandatosForm', [App\Http\Controllers\AgendaProcesoController::class, 'agendaImportarUniversoMandatosForm'])->name('agenda.impotar.universo.mandatos.form');
    Route::get('agendaExportarUniversoMandatosForm', [App\Http\Controllers\AgendaProcesoController::class, 'agendaExportarUniversoMandatosForm'])->name('agenda.exportar.universo.mandatos.form');
});

Route::middleware(['auth:sanctum'])->prefix('exportar')->group(function () {
    Route::post('dudas', [App\Http\Controllers\ExportarExcelController::class, 'deudas'])->name('exportar.deudas');
    Route::get('descargaArchivoMail/{idArchivo}', [App\Http\Controllers\ExportarExcelController::class, 'descargaArchivoMail'])->name('exportar.descarga.archivo.mail');
    Route::get('reporteUserCodigosFiltros/{mostrando}/{tipoAcceso}/{UserId}', [App\Http\Controllers\ExportarExcelController::class, 'reporteUserCodigosFiltros'])->name('exportar.descarga.archivo.user.codigos.filtros');
    Route::get('reporteInformeDeuda/{informeId}', [App\Http\Controllers\ExportarExcelController::class, 'reporteInformeDeuda'])->name('exportar.reporte.informe.deuda');
    Route::get('descargarStorage', [App\Http\Controllers\ExportarExcelController::class, 'descargarStorage'])->name('descargas.storage');
});

// RUTAS DEL MÓDULO PARA ADMINISTRAR DATOS DE DEUDAS
Route::middleware(['auth:sanctum'])->prefix('deudas')->group(function(){
    Route::get('/{id}', [App\Http\Controllers\DeudaController::class, 'index'])->name('deudas');
    Route::get('detalle/{id}/{corredor}', [App\Http\Controllers\DeudaController::class, 'indexDashboard'])->name('deudas.detalle');
    Route::get('show/{id}', [App\Http\Controllers\DeudaController::class, 'show'])->name('deudas.show');
    Route::get('create', [App\Http\Controllers\DeudaController::class, 'create'])->name('deudas.create');
    Route::get('edit/{id}', [App\Http\Controllers\DeudaController::class, 'edit'])->name('deudas.edit');
    Route::post('store', [App\Http\Controllers\DeudaController::class, 'store'])->name('deudas.store');
    Route::post('update', [App\Http\Controllers\DeudaController::class, 'update'])->name('deudas.update');
    Route::post('generarImportar', [App\Http\Controllers\DeudaController::class, 'generarImportar'])->name('deudas.generar.importar');
    Route::get('exportar', [App\Http\Controllers\DeudaController::class, 'exportar'])->name('deudas.exportar');
    Route::get('importar/{id}', [App\Http\Controllers\DeudaController::class, 'importar'])->name('deudas.importar');
    Route::get('importarResultado/{id}', [App\Http\Controllers\DeudaController::class, 'importarResultado'])->name('deudas.importar.resultado');
    Route::get('exportarShow/{id}', [App\Http\Controllers\DeudaController::class, 'exportarShow'])->name('deudas.exportar.show');
    Route::get('archivoShow/{id}', [App\Http\Controllers\DeudaController::class, 'archivoShow'])->name('deudas.archivo.show');
    Route::post('archivoGenerar', [App\Http\Controllers\DeudaController::class, 'archivoGenerar'])->name('deudas.archivo.generar');
    Route::get('imagenes/{id}', [App\Http\Controllers\DeudaController::class, 'imagenes'])->name('deudas.imagenes');
    Route::get('descargar/{metodo}/{ruta}', [App\Http\Controllers\DeudaController::class, 'descargar'])->name('deudas.descargar');
    Route::get('descargarId/{idDeuda}/{nombreArchivo}', [App\Http\Controllers\DeudaController::class, 'descargarId'])->name('deudas.descargar.id');
    //variantes de envíos de comunicación EMAIL
    Route::get('emailLectura/{id}/{email}', [App\Http\Controllers\DeudaController::class, 'emailLectura'])->name('deudas.email.lectura');
    Route::post('emailProcesar/{masivo}/{cobroId}/{periodo}', [App\Http\Controllers\DeudaController::class, 'emailProcesar'])->name('deudas.email.procesar');
    Route::get('createMandatoBancario/{idDeuda}', [App\Http\Controllers\DeudaController::class, 'createMandatoBancario'])->name('deudas.create.mandato.bancario');
    Route::post('generarMandatoBancario', [App\Http\Controllers\DeudaController::class, 'generarMandatoBancario'])->name('deudas.generar.mandato.bancario');
});

// RUTAS DEL MÓDULO PARA ADMINISTRAR LAS COMUNICACIONES POR CORREO ELECTRÓNICO
Route::middleware(['auth:sanctum'])->prefix('comunicaciones')->group(function () {
    //variantes de envíos de comunicación EMAIL
    Route::post('emailCampana', [App\Http\Controllers\ComunicacionEmailController::class, 'emailCampana'])->name('comunicaciones.email.procesar.campana');

    //variantes de envíos de comunicación SMS
    Route::post('smsCampana', [App\Http\Controllers\ComunicacionSmsController::class, 'smsCampana'])->name('comunicaciones.sms.procesar.campana');
});

// RUTAS DEL MÓDULO PARA ADMINISTRAR DATOS DE COBRANZAS
Route::middleware(['auth:sanctum'])->prefix('cobranzas')->group(function () {
    Route::get('/{id}', [App\Http\Controllers\CobroController::class, 'index'])->name('cobranzas');
    Route::get('show/{id}', [App\Http\Controllers\CobroController::class, 'show'])->name('cobranzas.show');
    Route::get('create', [App\Http\Controllers\CobroController::class, 'create'])->name('cobranzas.create');
    Route::get('edit/{id}', [App\Http\Controllers\CobroController::class, 'edit'])->name('cobranzas.edit');
    Route::post('store', [App\Http\Controllers\CobroController::class, 'store'])->name('cobranzas.store');
    Route::post('update', [App\Http\Controllers\CobroController::class, 'update'])->name('cobranzas.update');
});

// RUTAS DEL MÓDULO PARA ADMINISTRAR DATOS DE CONTACTOS
Route::middleware(['auth:sanctum'])->prefix('contactos')->group(function () {
    Route::get('actualizar', [App\Http\Controllers\ContactoController::class, 'actualizar'])->name('contactos.actualizar');
    Route::get('show/{id}', [App\Http\Controllers\ContactoController::class, 'show'])->name('contactos.show');
    Route::get('create', [App\Http\Controllers\ContactoController::class, 'create'])->name('contactos.create');
    Route::get('edit/{id}', [App\Http\Controllers\ContactoController::class, 'edit'])->name('contactos.edit');
    Route::post('store', [App\Http\Controllers\ContactoController::class, 'store'])->name('contactos.store');
    Route::post('update', [App\Http\Controllers\ContactoController::class, 'update'])->name('contactos.update');
    Route::get('/{id}/{idEmp}', [App\Http\Controllers\ContactoController::class, 'index'])->name('contactos');
});

// RUTAS DEL MÓDULO PARA ADMINISTRAR DATOS DE COBRO_LOGICA
Route::middleware(['auth:sanctum'])->prefix('cobroLogica')->group(function () {
    Route::get('/{id}', [App\Http\Controllers\ContactoController::class, 'index'])->name('cobroLogica');
    Route::get('show/{id}', [App\Http\Controllers\ContactoController::class, 'show'])->name('cobroLogica.show');
    Route::get('create', [App\Http\Controllers\ContactoController::class, 'create'])->name('cobroLogica.create');
    Route::get('edit/{id}', [App\Http\Controllers\ContactoController::class, 'edit'])->name('cobroLogica.edit');
    Route::post('store', [App\Http\Controllers\ContactoController::class, 'store'])->name('cobroLogica.store');
    Route::post('update', [App\Http\Controllers\ContactoController::class, 'update'])->name('cobroLogica.update');
});

// RUTAS DEL MÓDULO PARA ADMINISTRAR DATOS DE CARGA
Route::middleware(['auth:sanctum'])->prefix('cargas')->group(function () {
    Route::get('/{id}', [App\Http\Controllers\ContactoController::class, 'index'])->name('cargas');
});

// RUTAS DEL MÓDULO PARA ADMINISTRAR COLUMNA_NOMINAS
Route::middleware(['auth:sanctum'])->prefix('columnanominas')->group(function () {
    Route::get('/{id}', [App\Http\Controllers\ColumnaNominaController::class, 'index'])->name('columnanominas.index');
    Route::get('editar/{tipo}/{id}', [App\Http\Controllers\ColumnaNominaController::class, 'editar'])->name('columnanominas.editar');
    Route::get('create/{tipo}/{id}', [App\Http\Controllers\ColumnaNominaController::class, 'create'])->name('columnanominas.create');
    Route::post('update', [App\Http\Controllers\ColumnaNominaController::class, 'update'])->name('columnanominas.update');
    Route::post('store', [App\Http\Controllers\ColumnaNominaController::class, 'store'])->name('columnanominas.store');
});

// RUTAS DEL MÓDULO PARA ADMINISTRAR COLUMNA_NOMINAS
Route::middleware(['auth:sanctum'])->prefix('procesos')->group(function () {
    Route::get('edit/{id}', [App\Http\Controllers\ProcesoController::class, 'edit'])->name('procesos.edit');
    Route::post('update', [App\Http\Controllers\ProcesoController::class, 'update'])->name('procesos.update');
    Route::get('editar/configuraciones/{procesoId}/{cobroId}', [App\Http\Controllers\ProcesoController::class, 'editarConfiguraciones'])->name('procesos.editar.configuraciones');
    Route::post('updateConfiguraciones', [App\Http\Controllers\ProcesoController::class, 'updateConfiguraciones'])->name('procesos.update.configuraciones');
});

// RUTAS DEL MÓDULO PARA ADMINISTRAR DATOS DE BITACORAS
Route::middleware(['auth:sanctum'])->prefix('bitacoras')->group(function () {
    Route::get('/{empresa_id}', [App\Http\Controllers\BitacoraController::class, 'index'])->name('bitacoras');
    Route::get('show/{id}', [App\Http\Controllers\BitacoraController::class, 'show'])->name('bitacoras.show');
    Route::get('create/{id}', [App\Http\Controllers\BitacoraController::class, 'create'])->name('bitacoras.create');
    Route::get('edit/{id}', [App\Http\Controllers\BitacoraController::class, 'edit'])->name('bitacoras.edit');
    Route::post('store', [App\Http\Controllers\BitacoraController::class, 'store'])->name('bitacoras.store');
    Route::post('storeDirect/{estado}/{idDeuda}/{texto}', [App\Http\Controllers\BitacoraController::class, 'storeDirect'])->name('bitacoras.store.direct');
    Route::post('update', [App\Http\Controllers\BitacoraController::class, 'update'])->name('bitacoras.update');
});

// RUTAS DEL MÓDULO PARA ADMINISTRAR DATOS DE BITACORAS PROCESOS
Route::middleware(['auth:sanctum'])->prefix('bitacoras/procesos')->group(function () {
    Route::get('lineatiempo', [App\Http\Controllers\BitacoraProcesoController::class, 'lineatiempo'])->name('bitacoras.linea.tiempo');
    Route::get('/{empresa_id}', [App\Http\Controllers\BitacoraProcesoController::class, 'index'])->name('bitacoras.procesos');
});

// RUTAS DEL MÓDULO PARA ADMINISTRAR DATOS DE CONTACTOS
Route::middleware(['auth:sanctum'])->prefix('configuracion')->group(function () {
    Route::get('columnaNominaListado/{cobro_id}', [App\Http\Controllers\ConfiguracionController::class, 'columnaNominaListado'])->name('configuracion.columna.nomina.listado');
    Route::get('columnaNomina/{tipo}/{cobro_id}', [App\Http\Controllers\ConfiguracionController::class, 'columnaNomina'])->name('configuracion.columna.nomina');
    Route::post('columnaNominaStore', [App\Http\Controllers\ConfiguracionController::class, 'columnaNominaStore'])->name('configuracion.columna.nomina.store');
    Route::get('columnaInforme/{tipo}/{cobro_id}/{informe_id}', [App\Http\Controllers\ConfiguracionController::class, 'columnaInforme'])->name('configuracion.columna.informe');
    Route::post('columnaInformeStore', [App\Http\Controllers\ConfiguracionController::class, 'columnaInformeStore'])->name('configuracion.columna.informe.store');
    Route::get('columnaNominaEdit/{idCol}/{tipo}/{cobroId}', [App\Http\Controllers\ConfiguracionController::class, 'columnaNominaEdit'])->name('configuracion.columna.nomina.edit');
    Route::post('columnaNominaEditStore', [App\Http\Controllers\ConfiguracionController::class, 'columnaNominaEditStore'])->name('configuracion.columna.nomina.edit.store');
    Route::get('columnaNominaCreate/{tipo}/{cobroId}', [App\Http\Controllers\ConfiguracionController::class, 'columnaNominaCreate'])->name('configuracion.columna.nomina.create');
    Route::post('columnaNominaCreateStore', [App\Http\Controllers\ConfiguracionController::class, 'columnaNominaCreateStore'])->name('configuracion.columna.nomina.create.store');
    Route::get('columnaClienteCrear/{clienteId}/{tipo}', [App\Http\Controllers\ConfiguracionController::class, 'columnaClienteCrear'])->name('configuracion.columna.cliente.crear');
    Route::post('columnaClienteCrearStore', [App\Http\Controllers\ConfiguracionController::class, 'columnaClienteCrearStore'])->name('configuracion.columna.cliente.crear.store');
    Route::get('graficoCreate/{cobroId}', [App\Http\Controllers\ConfiguracionController::class, 'graficoCreate'])->name('configuracion.grafico.create');
    Route::post('graficoCreateProceso', [App\Http\Controllers\ConfiguracionController::class, 'graficoCreateProceso'])->name('configuracion.grafico.create.proceso');
    Route::get('graficoEditar/{graficoId}', [App\Http\Controllers\ConfiguracionController::class, 'graficoEditar'])->name('configuracion.grafico.editar');
    Route::post('graficoEditarProceso', [App\Http\Controllers\ConfiguracionController::class, 'graficoEditarProceso'])->name('configuracion.grafico.editar.proceso');
    Route::get('graficoColumnaCreate/{graficoId}', [App\Http\Controllers\ConfiguracionController::class, 'graficoColumnaCreate'])->name('configuracion.grafico.columna.create');
    Route::post('graficoColumnaCreateProceso', [App\Http\Controllers\ConfiguracionController::class, 'graficoColumnaCreateProceso'])->name('configuracion.grafico.columna.create.proceso');
    Route::get('graficoColumnaEditar/{graficoId}', [App\Http\Controllers\ConfiguracionController::class, 'graficoColumnaEditar'])->name('configuracion.grafico.columna.editar');
    Route::post('graficoColumnaEditarProceso', [App\Http\Controllers\ConfiguracionController::class, 'graficoColumnaEditarProceso'])->name('configuracion.grafico.columna.editar.proceso');
    Route::get('columnaCuadratura/{RenRecId}', [App\Http\Controllers\ConfiguracionController::class, 'columnaCuadratura'])->name('configuracion.columna.cuadratura');
    Route::post('columnaCuadraturaStore', [App\Http\Controllers\ConfiguracionController::class, 'columnaCuadraturaStore'])->name('configuracion.columna.cuadratura.store');
});

// RUTAS DEL MÓDULO PARA ADMINISTRAR DATOS DE CONTACTOS
Route::middleware(['auth:sanctum'])->prefix('configuraciones')->group(function () {
    Route::get('bitacoratipos', [App\Http\Controllers\ConfiguracionController::class, 'bitacoratipos'])->name('configuraciones.bitacoratipos');
    Route::get('bandejas', [App\Http\Controllers\ConfiguracionController::class, 'bandejas'])->name('configuraciones.bandejas');
    Route::get('estados', [App\Http\Controllers\ConfiguracionController::class, 'estados'])->name('configuraciones.estados');
    Route::get('bancos', [App\Http\Controllers\ConfiguracionController::class, 'bancos'])->name('configuraciones.bancos');
    Route::get('tipopersonas', [App\Http\Controllers\ConfiguracionController::class, 'tipopersonas'])->name('configuraciones.tipopersonas');
    Route::get('requerimientos', [App\Http\Controllers\ConfiguracionController::class, 'requerimientos'])->name('configuraciones.requerimientos');
    Route::get('templates', [App\Http\Controllers\ConfiguracionController::class, 'templates'])->name('configuraciones.templates');
    Route::get('sucursales', [App\Http\Controllers\ConfiguracionController::class, 'sucursales'])->name('configuraciones.sucursales');
    Route::get('agrupadores', [App\Http\Controllers\ConfiguracionController::class, 'agrupadores'])->name('configuraciones.agrupadores');
    Route::get('previsiones', [App\Http\Controllers\ConfiguracionController::class, 'previsiones'])->name('configuraciones.previsiones');
    Route::get('parentescos', [App\Http\Controllers\ConfiguracionController::class, 'parentescos'])->name('configuraciones.parentescos');
    Route::get('discos', [App\Http\Controllers\ConfiguracionController::class, 'discos'])->name('configuraciones.discos');
    Route::get('destinatarios', [App\Http\Controllers\ConfiguracionController::class, 'destinatarios'])->name('configuraciones.destinatarios');
    Route::get('apps', [App\Http\Controllers\ConfiguracionController::class, 'apps'])->name('configuraciones.apps');
    Route::post('appsUpdate', [App\Http\Controllers\ConfiguracionController::class, 'appsUpdate'])->name('configuraciones.apps.update');
    Route::get('auxiliares', [App\Http\Controllers\ConfiguracionController::class, 'auxiliares'])->name('configuraciones.auxiliares');
    Route::get('columnas', [App\Http\Controllers\ConfiguracionController::class, 'columnas'])->name('configuraciones.columnas');
    Route::get('recaudadores', [App\Http\Controllers\ConfiguracionController::class, 'recaudadores'])->name('configuraciones.recaudadores');
    Route::get('polizas', [App\Http\Controllers\ConfiguracionController::class, 'polizas'])->name('configuraciones.polizas');
    Route::get('polizasGrupos/{idPol}', [App\Http\Controllers\ConfiguracionController::class, 'polizasGrupos'])->name('configuraciones.polizas.grupos');
    Route::get('procesosUsers', [App\Http\Controllers\ConfiguracionController::class, 'procesosUsers'])->name('configuraciones.procesos.users');
    Route::get('auditorias', [App\Http\Controllers\ConfiguracionController::class, 'auditorias'])->name('configuraciones.auditorias');
    Route::get('auditoriasConceptos/{idConcep}', [App\Http\Controllers\ConfiguracionController::class, 'auditoriasConceptos'])->name('configuraciones.auditorias.conceptos');
    Route::get('bovedas', [App\Http\Controllers\ConfiguracionController::class, 'bovedas'])->name('configuraciones.bovedas');
    Route::get('globales', [App\Http\Controllers\ConfiguracionController::class, 'globales'])->name('configuraciones.globales');    
    Route::get('tasasCambios', [App\Http\Controllers\ConfiguracionController::class, 'tasascambios'])->name('configuraciones.tasascambios');
    Route::get('tareasProgramadas', [App\Http\Controllers\ConfiguracionController::class, 'tareasProgramadas'])->name('configuraciones.tareas.programadas');
    Route::get('codigos', [App\Http\Controllers\ConfiguracionController::class, 'codigos'])->name('configuraciones.codigos');
    Route::get('codigosComprobantes', [App\Http\Controllers\ConfiguracionController::class, 'codigosComprobantes'])->name('configuraciones.codigos.comprobantes');        
});

// RUTAS DEL MÓDULO PARA ADMINISTRAR DATOS DE CONTACTOS
Route::middleware(['auth:sanctum'])->prefix('monitor')->group(function () {
    Route::get('/', [App\Http\Controllers\MonitorController::class, 'index'])->name('monitor.index');
    Route::get('malla', [App\Http\Controllers\MonitorController::class, 'malla'])->name('monitor.malla');    
});

// RUTAS DEL MÓDULO PARA ADMINISTRAR DATOS DE RECAUDADORES
Route::middleware(['auth:sanctum'])->prefix('recaudadores')->group(function () {
    Route::get('/', [App\Http\Controllers\RendicionRecaudadorController::class, 'index'])->name('recaudadores.rendiciones.index');
});

// RUTAS DEL MÓDULO PARA ADMINISTRAR DATOS DE RECAUDACIÓN
Route::middleware(['auth:sanctum'])->prefix('recaudacion')->group(function () {
    Route::get('principal', [App\Http\Controllers\RecaudacionController::class, 'principal'])->name('recaudacion.menu.principal');
    Route::get('socios', [App\Http\Controllers\RecaudacionController::class, 'socios'])->name('recaudacion.menu.socios');
    Route::get('recaudar', [App\Http\Controllers\RecaudacionController::class, 'recaudar'])->name('recaudacion.menu.recaudar');
    Route::get('seguimiento', [App\Http\Controllers\RecaudacionController::class, 'seguimiento'])->name('recaudacion.menu.seguimiento');
});

// RUTAS DEL MÓDULO PARA ADMINISTRAR MEDIOS DE PAGOS
Route::middleware(['auth:sanctum'])->prefix('mediopago')->group(function () {
    Route::get('inscribir', [App\Http\Controllers\MedioPagoController::class, 'inscribir'])->name('mediopago.inscribir');
    Route::get('inscribirEscaner', [App\Http\Controllers\MedioPagoController::class, 'inscribirEscaner'])->name('mediopago.inscribir.escaner');
    Route::get('listado', [App\Http\Controllers\MedioPagoController::class, 'listado'])->name('mediopago.listado');
    Route::get('detalleInscripcion/{clienteId}/{medioPagoClienteId}', [App\Http\Controllers\MedioPagoController::class, 'detalleInscripcion'])->name('mediopago.detalle.inscripcion');    
    Route::get('pagoUnicoForm', [App\Http\Controllers\MedioPagoController::class, 'pagoUnicoForm'])->name('mediopago.pago.unico');
    Route::get('detallePagoUnico/{deudaId}', [App\Http\Controllers\MedioPagoController::class, 'detallePagoUnico'])->name('mediopago.detalle.pago.unico');    
});

// RUTAS DEL MÓDULO PARA ADMINISTRAR MEDIOS DE PAGOS SIN ESTAR LOGUEADO (SIN AUTH)
Route::prefix('mediopago')->group(function () {
    Route::get('respuestas', [App\Http\Controllers\MedioPagoController::class, 'respuestas'])->name('mediopago.respuestas');
    Route::get('iniciaFlujoPago/{idDeuda}', [App\Http\Controllers\MedioPagoController::class, 'iniciaFlujoPago'])->name('mediopago.inicia.flujo.pago');
    Route::get('respuestaPagoUnico/{deudaId}', [App\Http\Controllers\MedioPagoController::class, 'respuestaPagoUnico'])->name('mediopago.respuesta.pago.unico');
    Route::get('comprobantePagoUnico/{deudaId}', [App\Http\Controllers\MedioPagoController::class, 'comprobantePagoUnico'])->name('mediopago.comprobante.pago.unico');
    Route::get('tokenizacion/{medioPagoClienteId}', [App\Http\Controllers\MedioPagoController::class, 'tokenizacion'])->name('mediopago.tokenizacion');
    Route::get('respuesta/{medioPagoClienteId}/{clienteId}/{suscripcionId}', [App\Http\Controllers\MedioPagoController::class, 'respuesta'])->name('mediopago.respuesta');
    Route::get('comprobante/{medioPagoClienteId}/{clienteId}/{suscripcionId}', [App\Http\Controllers\MedioPagoController::class, 'comprobante'])->name('mediopago.comprobante');
    Route::get('epacPaso1/{medioPagoClienteId}', [App\Http\Controllers\MedioPagoController::class, 'epacPaso1'])->name('mediopago.epac.paso1');//Fotos CI
    Route::get('epacPaso2/{medioPagoClienteId}', [App\Http\Controllers\MedioPagoController::class, 'epacPaso2'])->name('mediopago.epac.paso2');//Fotos Rostro
    Route::get('epacPaso3/{medioPagoClienteId}', [App\Http\Controllers\MedioPagoController::class, 'epacPaso3'])->name('mediopago.epac.paso3');//Preguntas
});

Route::middleware(['auth:sanctum'])->prefix('mandatos')->group(function () {
    Route::get('mandatosListado', [App\Http\Controllers\MandatosController::class, 'mandatosListado'])->name('mandatos.listado');
    Route::get('mandatosResumen', [App\Http\Controllers\MandatosController::class, 'mandatosResumen'])->name('mandatos.resumen');
    Route::get('novedadesImportar', [App\Http\Controllers\MandatosController::class, 'novedadesImportar'])->name('mandatos.novedades.importar');
});

Route::middleware(['auth:sanctum'])->prefix('onboarding')->group(function(){
    Route::get('/nominas', [\App\Http\Controllers\OnboardingController::class, 'nominas'])->name('onboarding.nominas');
});

Route::get('/auth/google', [\App\Http\Controllers\PublicoController::class, 'authGoogle'])->name('auth.google');
Route::get('/auth/google/respuesta', [\App\Http\Controllers\PublicoController::class, 'authGoogleRespuesta'])->name('auth.google.respuesta');

Route::middleware(['auth:sanctum'])->prefix('digitacion/formularios')->name('form-reader.')->group(function () {

        // Páginas Livewire (componentes de página completa)
        Route::livewire('/', App\Livewire\FormReader\FormDocumentsIndex::class)->name('index');
        Route::livewire('/cargar', App\Livewire\FormReader\UploadForms::class)->name('upload');
        
        Route::livewire('/generarDespacho', App\Livewire\Digitacion\DigitacionDespachoCreate::class)->name('generar.despacho');

        Route::livewire('/buscar', App\Livewire\FormReader\FormDocumentSearch::class)->name('search');
        Route::livewire('/importaciones', App\Livewire\FormReader\FormImportsIndex::class)->name('imports');
        
        Route::livewire('/relacion-deuda', App\Livewire\FormReader\FormMappingConfig::class)->name('mapping');

        // Seguimiento de los envíos a la API Emisión Póliza
        Route::livewire('/emision-poliza', App\Livewire\FormReader\FormEmisionPolizaIndex::class)->name('emision-poliza');


        Route::livewire('/consulta/{document}', App\Livewire\FormReader\FormDocumentView::class)->name('view')->whereUuid('document');

        Route::livewire('/{document}', App\Livewire\FormReader\FormDocumentShow::class)->name('show')->whereUuid('document');

        // Modo dos pantallas: formulario editable (esta ventana) + visor a pantalla completa (ventana nueva)
        Route::livewire('/{document}/formulario', App\Livewire\FormReader\FormDocumentEditor::class)->name('editor')->whereUuid('document');
        Route::livewire('/{document}/visor', App\Livewire\FormReader\FormDocumentViewer::class)->name('viewer')->whereUuid('document');

        // Archivos (transmitidos desde S3/SFTP)
        Route::get('/{document}/paginas/{page}/imagen', [\App\Http\Controllers\FormReaderFileController::class, 'page'])->name('page-image')->whereUuid('document')->whereNumber('page');
        Route::get('/{document}/original', [\App\Http\Controllers\FormReaderFileController::class, 'original'])->name('original')->whereUuid('document');
        Route::get('/{document}/json', [\App\Http\Controllers\FormReaderFileController::class, 'json'])->name('json')->whereUuid('document');
        Route::get('/{document}/csv', [\App\Http\Controllers\FormReaderFileController::class, 'csv'])->name('csv')->whereUuid('document');
        Route::get('/{document}/cotizacion', [\App\Http\Controllers\FormReaderFileController::class, 'cotizacion'])->name('cotizacion')->whereUuid('document');
        Route::get('/{document}/cotizacion-excel', [\App\Http\Controllers\FormReaderFileController::class, 'cotizacionExcel'])->name('cotizacion-excel')->whereUuid('document');

        // Reserva de edición: el navegador la libera al salir de la página (navigator.sendBeacon)
        Route::post('/{document}/liberar-reserva', [\App\Http\Controllers\FormReaderReservaController::class, 'liberar'])->name('liberar-reserva')->whereUuid('document');

});

Route::middleware(config('callbot.ui.middleware'))->prefix(config('callbot.ui.prefix'))->name('callbot.')->group(function () {
        Route::get('/', App\Livewire\Callbot\Cases\CaseIndex::class)->name('cases.index');
        Route::get('/casos/{case}', App\Livewire\Callbot\Cases\CaseShow::class)->name('cases.show');
        Route::get('/guiones', App\Livewire\Callbot\Scripts\ScriptIndex::class)->name('scripts.index');
        Route::get('/guiones/nuevo', App\Livewire\Callbot\Scripts\ScriptForm::class)->name('scripts.create');
        Route::get('/guiones/{script}/editar', App\Livewire\Callbot\Scripts\ScriptForm::class)->name('scripts.edit');
});