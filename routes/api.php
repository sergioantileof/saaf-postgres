<?php
use Illuminate\Support\Facades\Route;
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

Route::middleware('auth:api')->prefix('users')->group(function () {
    Route::get('/list', [App\Http\Controllers\Api\Users\UserController::class, 'index'])->name('api.users.list');
    Route::get('/show/{id?}', [App\Http\Controllers\Api\Users\UserController::class, 'show'])->name('api.users.show');
    Route::post('/store', [App\Http\Controllers\Api\Users\UserController::class, 'store'])->name('api.users.store');
    Route::post('/update', [App\Http\Controllers\Api\Users\UserController::class, 'update'])->name('api.users.update');
    Route::delete('/destroy/{id?}', [App\Http\Controllers\Api\Users\UserController::class, 'destroy'])->name('api.users.destroy');
});

Route::middleware('auth:api')->prefix('documentos')->group(function () {
    Route::get('/show/{rut?}', [App\Http\Controllers\Api\Documento\DocumentoController::class, 'show'])->name('api.documentos.show');
    Route::post('/download', [App\Http\Controllers\Api\Documento\DocumentoController::class, 'download'])->name('api.documentos.download');
});