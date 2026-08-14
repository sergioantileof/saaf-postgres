<?php

namespace App\Http\Controllers;

use App\Models\User;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PublicoController extends Controller
{
    
    public function productos()
    {
        return view('web.productos.productos');
    }

    public function detalle(string $slug)
    {
        return view('web.productos.detalles', compact('slug'));
    }

    public function contratar(string $slug)
    {
        return view('web.productos.contratar', compact('slug'));
    }

    public function contratarRegistroEmpresa(string $slug, int $userId)
    {
        return view('web.productos.contratar-registro-empresa', compact('slug', 'userId'));
    }
    
    public function contratarMedioPago(string $slug, int $userId)
    {
        return view('web.productos.contratar-medio-pago', compact('slug', 'userId'));
    }    

    public function planes()
    {
        return view('web.productos.planes');
    }
    
    public function authGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function authGoogleRespuesta()
    {
        
        $googleUser = Socialite::driver('google')->user();

        $email = $googleUser->getEmail();

        $user = User::where("email", "=", $email)->first();

        if($user)
        {

            Auth::login($user);
            return redirect()->route('users.perfil');            
        
        }elseif(!$user){

            return redirect()->route('login')->with('mensaje', 'No se encontró registrado el email ' . $email . ' debes realizar la contración de los servicios.')->with('alerta', 'danger');

        }
    }

}
