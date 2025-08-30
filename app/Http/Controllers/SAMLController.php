<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use OneLogin\Saml2\Auth;

class SAMLController extends Controller
{
    public function login(Request $request)
    {
        
        $auth = new Auth(config('php-saml'));
        
        $redirectUrl = $auth->login(null, [], false, false, true);
        
        $request->session()->put('requestId', $auth->getLastRequestID());

        return redirect($redirectUrl);
    }

    public function acs(Request $request)
    {
        
        $auth = new Auth(config('php-saml'));
        
        $auth->processResponse($request->get('requestId'));

        if (count($auth->getErrors()) > 0 || !$auth->isAuthenticated())
        {
            return 'An error occurred processing SAML response';
        }

        $user = User::query()->where('email', $auth->getNameId())->first();
        
        if(!$user)
        {
            return 'User not found.';
        }

        auth()->login($user);

        return redirect('/');
    }

}