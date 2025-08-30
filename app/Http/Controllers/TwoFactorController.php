<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

class TwoFactorController extends Controller
{
    public function setup()
    {
        $google2fa = app('pragmarx.google2fa');

        $user = Auth::user();

        if ($user->google2fa_secret)
        {
            return redirect()->route('users.perfil')->with('mensaje', '2FA ya está habilitado.');
        }

        $secret = $google2fa->generateSecretKey();

        $qrUrl = $google2fa->getQRCodeUrl(config('app.name'), $user->email, $secret);

        $writer = new Writer(new ImageRenderer(new RendererStyle(200), new SvgImageBackEnd()));

        $qrCodeSvg = base64_encode($writer->writeString($qrUrl));

        session(['2fa_secret' => $secret]);

        return view('web.login.2fa_google_setup', compact('qrCodeSvg', 'secret'));

    }

    public function enable(Request $request)
    {
        $request->validate([
            'otp' => ['required', 'digits:6']
        ]);

        $user = Auth::user();

        $secret = session('2fa_secret');
        
        $google2fa = app('pragmarx.google2fa');

        if ($google2fa->verifyKey($secret, $request->otp))
        {
            User::where("id", "=", $user->id)->update(['google2fa_secret' => $secret, 'doble_factor' => '1', 'metodo_doble_factor' => 'google', 'updated_at' => NOW()]);

            return redirect()->route('users.perfil')->with('mensaje', '2FA habilitada!');
        
        }

        return redirect()->route('users.perfil')->with('mensaje', 'OTP no válido, inténtelo de nuevo.');
    }

    public function showDisableForm()
    {
        $user = Auth::user();

        if (!$user->google2fa_secret)
        {
        
            return redirect()->route('users.perfil')->with('mensaje', '2FA no está habilitada.');
        
        }

        return view('web.login.2fa_google_disabled');
    }

    public function disable(Request $request)
    {
        $request->validate([
            'otp' => ['required', 'digits:6']
        ]);

        $user = Auth::user();

        if (!$user->google2fa_secret)
        {
        
            return redirect()->route('users.perfil')->with('mensaje', '2FA is not enabled.');
        
        }

        $google2fa = app('pragmarx.google2fa');

        $otpValid = $google2fa->verifyKey($user->google2fa_secret, $request->input('otp'));

        if (!$otpValid)
        {
        
            return back()->with('error', 'Contraseña de un solo uso no válida. Inténtalo de nuevo.');
        
        }

        User::where("id", "=", $user->id)->update(['google2fa_secret' => NULL, 'doble_factor' => '0', 'metodo_doble_factor' => 'na', 'updated_at' => NOW()]);

        session()->forget('google2fa_passed');

        return redirect()->route('users.perfil')->with('mensaje', '2FA ha sido deshabilitada.');
    }

    public function validar()
    {
         return redirect()->intended('/dashboard');
    }

    public function formValidar()
    {
        return view('web.login.2fa_google_verificar');
    }
}