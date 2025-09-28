<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use OneLogin\Saml2\Auth;
use OneLogin\Saml2\Settings;
use OneLogin\Saml2\Error;

class SAMLController extends Controller
{
    public function login(\Illuminate\Http\Request $request)
    {
    	$auth = new \OneLogin\Saml2\Auth(config('php-saml'));

    	// Destino por defecto después del SSO (ajústalo al final a tu dashboard real)
    	//$defaultAfterLogin = url('/intranet');
        $defaultAfterLogin = url('/dashboard');

    	// Si viene ?returnTo=/algo lo respeta; si no, usa /intranet
    	$returnTo = $request->input('returnTo', $defaultAfterLogin);

    	// Lanza el AuthnRequest
    	$redirectUrl = $auth->login($returnTo, [], false, false, true);

    	// Guarda el RequestID para validar InResponseTo en el ACS
    	$request->session()->put('requestId', $auth->getLastRequestID());

    	return redirect($redirectUrl);
    }

    public function acs(\Illuminate\Http\Request $request)
    {
    	$auth = new \OneLogin\Saml2\Auth(config('php-saml'));

    	// Recupera el RequestID que guardamos en login()
    	$requestId = $request->session()->pull('requestId', null);
    	$auth->processResponse($requestId);

    	\Log::info('SAML ACS: isAuthenticated='.($auth->isAuthenticated() ? 'yes' : 'no'));

    	// --------- Resolver email de forma robusta ---------
    	$attrs  = $auth->getAttributes();
    	$email  = $auth->getNameId(); // con NameID = user.mail debería bastar
    	$keys   = [
        	'http://schemas.xmlsoap.org/ws/2005/05/identity/claims/emailaddress',
        	'http://schemas.xmlsoap.org/ws/2005/05/identity/claims/name',
        	'email','mail','upn'
    	];
    	foreach ($keys as $k) {
        	if (!empty($attrs[$k][0]) && filter_var($attrs[$k][0], FILTER_VALIDATE_EMAIL)) {
            		$email = $attrs[$k][0];
            		break;
        	}
    	}
    	\Log::notice('SAML resolved email='.$email);

    	if (!$auth->isAuthenticated() || empty($email)) {
        	\Log::error('SAML not authenticated or email empty. Reason: '.$auth->getLastErrorReason());
        	return redirect('/')->with('mensaje','Error de autenticación.');
    	}

    	// --------- Buscar usuario local y loguear ---------
    	$user = \App\Models\User::where('email', $email)->first();
    	if (!$user) {
        	\Log::warning('SAML user not found in DB: '.$email);
        	return response('User not found.', 404);
    	}

    	auth()->guard('web')->login($user);
    	$request->session()->regenerate(); // fija la sesión
    	\Log::notice('SAML login success for '.$email.' guard='.auth()->getDefaultDriver().' session_id='.session()->getId());

    	// --------- Redirección segura ---------
    	//$defaultAfterLogin = url('/intranet'); // la misma de login()
        $defaultAfterLogin = url('/dashboard');  // <-- antes /intranet
    	$RelayState = $request->input('RelayState');
 	
        $to = $defaultAfterLogin;
	if ($RelayState && parse_url($RelayState, PHP_URL_HOST) === null && str_starts_with($RelayState, '/')) {
    		$to = $RelayState;
	}


    	return redirect($to);
    }

    public function metadata()
    {
        try {
            $settings = new Settings(config('php-saml'), true);
            $metadata = $settings->getSPMetadata();
            $errors   = $settings->validateMetadata($metadata);
            if (!empty($errors)) {
                throw new Error('Invalid SP metadata: '.implode(', ', $errors), Error::METADATA_SP_INVALID);
            }
            return response($metadata, 200, ['Content-Type' => 'text/xml']);
        } catch (\Throwable $e) {
            Log::error('SAML metadata error: '.$e->getMessage());
            return response('Metadata error', 500);
        }
    }

    // (Opcional) SLO básico
    public function sls(Request $request)
    {
        $auth = new Auth(config('php-saml'));
        $redirectUrl = $auth->processSLO(true, null, false, null, true); // stay=true
        return $redirectUrl ? redirect($redirectUrl) : redirect('/');
    }

    // (Opcional) Logout local → inicia SLO
    public function logout(Request $request)
    {
        $auth = new Auth(config('php-saml'));
        $returnTo = url('/');
        return redirect($auth->logout($returnTo, [], null, null, true)); // stay=true
    }
}
