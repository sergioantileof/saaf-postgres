<?php

use App\Http\Middleware\LogApiConsumo;
use Illuminate\Support\Facades\Route;
use Laravel\Passport\Http\Middleware\EnsureClientIsResourceOwner;

/*
GET|HEAD  oauth/authorize ..................................................................................................... passport.authorizations.authorize › Laravel\Passport › AuthorizationController@authorize
POST      oauth/authorize .................................................................................................. passport.authorizations.approve › Laravel\Passport › ApproveAuthorizationController@approve
DELETE    oauth/authorize ........................................................................................................... passport.authorizations.deny › Laravel\Passport › DenyAuthorizationController@deny
GET|HEAD  oauth/clients ........................................................................................................................... passport.clients.index › Laravel\Passport › ClientController@forUser  
POST      oauth/clients ............................................................................................................................. passport.clients.store › Laravel\Passport › ClientController@store  
PUT       oauth/clients/{client_id} ............................................................................................................... passport.clients.update › Laravel\Passport › ClientController@update  
DELETE    oauth/clients/{client_id} ............................................................................................................. passport.clients.destroy › Laravel\Passport › ClientController@destroy  
GET|HEAD  oauth/personal-access-tokens ....................................................................................... passport.personal.tokens.index › Laravel\Passport › PersonalAccessTokenController@forUser  
POST      oauth/personal-access-tokens ......................................................................................... passport.personal.tokens.store › Laravel\Passport › PersonalAccessTokenController@store  
DELETE    oauth/personal-access-tokens/{token_id} .......................................................................... passport.personal.tokens.destroy › Laravel\Passport › PersonalAccessTokenController@destroy  
GET|HEAD  oauth/scopes .................................................................................................................................. passport.scopes.index › Laravel\Passport › ScopeController@all  
POST      oauth/token ............................................................................................................................. passport.token › Laravel\Passport › AccessTokenController@issueToken  
POST      oauth/token/refresh ............................................................................................................. passport.token.refresh › Laravel\Passport › TransientTokenController@refresh  
GET|HEAD  oauth/tokens .............................................................................................................. passport.tokens.index › Laravel\Passport › AuthorizedAccessTokenController@forUser  
DELETE    oauth/tokens/{token_id} ................................................................................................. passport.tokens.destroy › Laravel\Passport › AuthorizedAccessTokenController@destroy  
*/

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

Route::middleware([EnsureClientIsResourceOwner::class, LogApiConsumo::class, 'throttle:api/v1'])->prefix('v1')->group(function () {

    Route::prefix('users')->group(function(){
        Route::get('/', [App\Http\Controllers\Api\Users\UserController::class, 'index']);
        Route::get('/{id}', [App\Http\Controllers\Api\Users\UserController::class, 'show']);
        Route::post('/', [App\Http\Controllers\Api\Users\UserController::class, 'store']);
        Route::put('/{id}', [App\Http\Controllers\Api\Users\UserController::class, 'update']);
        Route::delete('/{id}', [App\Http\Controllers\Api\Users\UserController::class, 'destroy']);
    });

    Route::prefix('cobranzas')->group(function(){
        Route::get('/{id}', [App\Http\Controllers\Api\Deuda\DeudaController::class, 'show']);
        Route::get('/{periodo}/{nominaId?}', [App\Http\Controllers\Api\Deuda\DeudaController::class, 'index']);
    });

    Route::prefix('rendiciones')->group(function(){
        Route::get('/{fecha}', [App\Http\Controllers\Api\Rendicion\RendicionController::class, 'index']);
        Route::get('/show/{id}', [App\Http\Controllers\Api\Rendicion\RendicionController::class, 'show']);
    });    

    Route::prefix('documentos')->group(function(){
        Route::get('/{rut?}', [App\Http\Controllers\Api\Documento\DocumentoController::class, 'show']);
        Route::post('/download/{idDocumento}', [App\Http\Controllers\Api\Documento\DocumentoController::class, 'download']);
    });

    Route::get('/form-documents', [App\Http\Controllers\Api\FormDocumentApiController::class, 'index'])->name('documents.index');
    Route::get('/form-documents/{document}', [App\Http\Controllers\Api\FormDocumentApiController::class, 'show'])->name('documents.show')->whereUuid('document');
    Route::get('/form-documents/{document}/fields', [App\Http\Controllers\Api\FormDocumentApiController::class, 'fields'])->name('documents.fields')->whereUuid('document');
    Route::get('/form-documents/{document}/pages/{page}/image', [App\Http\Controllers\Api\FormDocumentApiController::class, 'pageImage'])->name('documents.page-image')->whereUuid('document')->whereNumber('page');
    Route::get('/form-documents/{document}/original', [App\Http\Controllers\Api\FormDocumentApiController::class, 'original'])->name('documents.original')->whereUuid('document');
    Route::get('/form-documents/{document}/json', [App\Http\Controllers\Api\FormDocumentApiController::class, 'json'])->name('documents.json')->whereUuid('document');
    Route::get('/form-documents/{document}/cotizacion', [App\Http\Controllers\Api\FormDocumentApiController::class, 'cotizacion'])->name('documents.cotizacion')->whereUuid('document');
    Route::get('/form-batches/{batch}', [App\Http\Controllers\Api\FormBatchApiController::class, 'show'])->name('batches.show')->whereUuid('batch');
    Route::get('/form-batches/{batch}/json', [App\Http\Controllers\Api\FormBatchApiController::class, 'json'])->name('batches.json')->whereUuid('batch');

});