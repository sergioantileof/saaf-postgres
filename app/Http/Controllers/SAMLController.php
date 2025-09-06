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
    public function login(Request $request)
    {
        
        $auth = new Auth(config('php-saml'));
        $redirectUrl = $auth->login(null, [], false, false, true);
        $getLastRequestID = $auth->getLastRequestID();
        $request->session()->put('requestId', $getLastRequestID);
        return redirect($redirectUrl);
    }

    public function acs(Request $request)
    {
        $SAMLResponse = $request->input('SAMLResponse');
        $RelayState = $request->input('RelayState');
        $auth = new Auth(config('php-saml'));
        $auth->processResponse($request->get('requestId'));
        //dd($request->all(), $auth->isAuthenticated(), $auth->getErrors(), $auth->getNameId(), $auth->getAttributes(), $request->get('requestId'), $SAMLResponse, $RelayState);
        Log::info($request->all());
        Log::info('isAuthenticated: ' . $auth->isAuthenticated());
        Log::info(print_r($auth->getErrors()));
        Log::info('getNameId: ' . $auth->getNameId());
        Log::info('getAttributes: ' . print_r($auth->getAttributes()));
        Log::info('requestId: ' . $request->get('requestId'));
        Log::info('SAMLResponse:');
        Log::info(base64_decode($SAMLResponse));        
        Log::info('RelayState: ' . $RelayState);

        if (count($auth->getErrors()) > 0 || !$auth->isAuthenticated())
        {
            return redirect($RelayState)->with('mensaje', 'Hubo un error en el inicio de sesión, inténtelo más tarde.');
        }

        $user = User::query()->where('email', $auth->getNameId())->first();
        
        if(!$user)
        {
            return 'User not found.';
        }

        auth()->login($user);

        return redirect('/');
    }

    public function metadata()
    {

        try {
            $settings = new Settings(config('php-saml'), true);
            $metadata = $settings->getSPMetadata();
            $errors = $settings->validateMetadata($metadata);
            if (empty($errors))
            {
                header('Content-Type: text/xml');
                echo $metadata;
            }else
            {
                throw new Error('Invalid SP metadata: ' . implode(', ', $errors), Error::METADATA_SP_INVALID);
            }
        } catch (\Exception $e) {
            echo $e->getMessage();
        }

    }

    public function sls()
    {

    }

    public function logout()
    {

    }
}