<?php

namespace App\Livewire\Login;

use App\Class\BrevoComunicacion;
use App\Class\ComunicacionSMS;
use App\Models\EnvioEmail;
use App\Models\OtpCodigo;
use App\Models\Template;
use App\Models\User;
use Livewire\Component;
use Livewire\Attributes\Url;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use App\Support\LoginDobleFactor;
use Livewire\Attributes\Locked;
use Throwable;

class Formulario extends Component
{
    
    #[Url(as: 'c', except: '')]
    public $ciclo = '';

    public $appLogin;
    public $email;
    public $password;
    public $maskedEmail;
    public $maskedCelular;

    public $mensajeError;
    public $mensajeOTP = false;
    public $userId;
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $empresaId;
    public $userRut;
    public $userCelular;
    public $forzarPassword;

    private $codigoMin = 100000;
    private $codigoMax = 999999;    
    private $appName;
    
    public $codigoOTP;
    public $codigoSms;

    public $driverSMS; 
    public $driverEMAIL;

    public $tiempoOTP = 3;

    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $redireccion = 'dashboard';
    #[Locked]
    public $redireccion2FAGoogle = 'google2fa.2fa.form.validar';
    #[Locked]
    public $redireccionCambioPassword = 'users.cambio.password';

    // SEGURIDAD (H-04): el código OTP ya no es una propiedad pública (viajaba al navegador en el
    // estado de Livewire). Se genera, se envía y se verifica sólo en el servidor.

    /** Intentos de contraseña por minuto (por email + IP), como el login de Fortify. */
    private const MAX_INTENTOS_LOGIN = 5;

    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $templateId;

    public $urlLogo;

    public bool $loginGoogle;

    protected $reglas = 
    [
        'email' => ['required', 'email'],
        'password' => ['required']
    ];
    
    protected $mensajes = 
    [
        'email.required' => 'El correo electrónico es obligatorio',
        'email.email' => 'Debes ingresar un correo electrónico válido',
        'password.required' => 'La contraseña es obligatoria'
    ];

    protected $reglasCodigos = 
    [
        'codigoOTP' => ['required', 'numeric', 'min:6'],
    ];
    
    protected $mensajesCodigos = 
    [
        'codigoOTP.required' => 'Ingresa el código.',
        'codigoOTP.numeric' => 'El código sólo deben ser números.',        
        'codigoOTP.min' => 'El código debe tener 6 dígitos.'
    ];    

    public function mount()
    {
        $this->appLogin = config('app.app_login');
        $this->appName = config('app.cliente');
        $this->driverSMS = "sentraland";
        $this->driverEMAIL = "brevo";
        $this->urlLogo = asset('assets/images/brand-logos/'.config('app.logo_cliente'));
        
        //dd(session('url.intended'));

        $this->iniciaSesionAutomatica();
    }

    public function boot()
    {
        $this->loginGoogle = config('app.login_google');
    }

    public function iniciaSesionAutomatica()
    {
        
        $ide = (int) request()->input('ide');
        $cod = request()->input('cod');

        if(!empty($ide) && !empty($cod))
        {
            $existeUser = User::where("id", "=", $ide)->where("codigo_acceso", "=", $cod)->first();

            if(!empty($existeUser))
            {
                if($existeUser->id === $ide)
                {
                    Auth::login($existeUser);
                    session()->regenerate();
                    User::where("id", "=", $ide)->update(['codigo_acceso' => NULL]);
                    return redirect()->route('users.perfil');
                }else
                {
                    return redirect()->back();
                }
            }
        }
    }

    public function login()
    {

        $this->mensajeError = NULL;
        
        $this->validate($this->reglas, $this->mensajes);

        // SEGURIDAD (H-04/H-16): límite de intentos por email + IP.
        $claveIntentos = 'login:'.Str::lower(trim((string) $this->email)).'|'.request()->ip();
        if (RateLimiter::tooManyAttempts($claveIntentos, self::MAX_INTENTOS_LOGIN)) {
            $segundos = RateLimiter::availableIn($claveIntentos);
            $this->reset('password');
            $this->mensajeError = "Demasiados intentos. Vuelve a intentarlo en {$segundos} segundos.";
            return;
        }

        $credentials = 
        [
            'email' => $this->email,
            'password' => $this->password,
        ];

        // SEGURIDAD (H-04): se validan las credenciales SIN iniciar sesión. Antes Auth::attempt()
        // dejaba la sesión abierta antes del código y se podía ir directo a /dashboard.
        $user = Auth::getProvider()->retrieveByCredentials(['email' => $this->email]);
        $valido = $user instanceof User && Auth::getProvider()->validateCredentials($user, $credentials);

        // La contraseña no queda en el estado del componente (H-17).
        $this->reset('password');

        if(! $valido)
        {
            RateLimiter::hit($claveIntentos, 60);
            $this->mensajeError = 'Credenciales inválidas, no se pudo iniciar sesión';
            return;
        }

        RateLimiter::clear($claveIntentos);

        $this->userId = $user->id;
        $this->empresaId = $user->empresa_id;
        $this->userRut = $user->rut;
        $this->userCelular = $user->celular;
        $this->forzarPassword = $user->forzar_password;
        $dobleFactor = (string) $user->doble_factor;
        $metodoDobleFactor = $user->metodo_doble_factor;

        $this->maskedEmail = Str::mask((string) $user->email, '*', 2, 9);
        $this->maskedEmail = Str::mask($this->maskedEmail, '*', -6, 4);

        $this->maskedCelular = Str::mask((string) $this->userCelular, '*', 2, 5);

        //Si no tiene habilitado el doble factor se inicia sesión de inmediato
        if($dobleFactor !== '1')
        {
            return redirect()->to(LoginDobleFactor::iniciarSesion($user, $this->redireccion, $this->redireccionCambioPassword));
        }

        // Con doble factor: el usuario queda "pendiente" en la sesión, sin sesión iniciada.
        try
        {
            if(($metodoDobleFactor == 'sms') && (!empty($user->celular)))
            {
                LoginDobleFactor::iniciar($user, 'sms');
                $this->procesoOTPSMS();

            }elseif(($metodoDobleFactor == 'google') && (!empty($user->google2fa_secret)))
            {
                LoginDobleFactor::iniciar($user, 'google');
                return redirect()->route($this->redireccion2FAGoogle);

            }else
            {
                // email, o método sin datos (celular o secreto de Google vacíos)
                LoginDobleFactor::iniciar($user, 'email');
                $this->procesoOTPEMAIL();
            }

        }catch(Throwable $e)
        {
            LoginDobleFactor::limpiar();
            Log::error('Login: no se pudo enviar el código de verificación', ['user_id' => $user->id, 'error' => $e->getMessage()]);
            $this->ciclo = '';
            $this->mensajeError = 'No se pudo enviar el código de verificación. Inténtalo nuevamente.';
        }

        $this->render();
    }

    /** Genera y envía el código por correo al usuario pendiente (privado: no se llama desde el navegador). */
    private function procesoOTPEMAIL()
    {

        $user = LoginDobleFactor::pendiente('email');
        if (empty($user)) {
            $this->ciclo = '';
            $this->mensajeError = 'La verificación venció. Ingresa nuevamente tu correo y contraseña.';
            return;
        }
        // Datos del usuario desde la base de datos, no desde el navegador.
        $this->email = $user->email;
        $this->empresaId = $user->empresa_id;

        $template = Template::where("proceso_id", "=", 7)->first();
        $this->templateId = $template->id;

        //Generar código OTP (random_int: generador criptográfico)
        $codigo = random_int($this->codigoMin, $this->codigoMax);
        $canal = 'email';
        $valor = $this->email;
        $fechaInicio = NOW();
        $fechaExpiracion = NOW()->addMinutes($this->tiempoOTP);

        $otp = OtpCodigo::createOtpCodigo($codigo, $canal, $valor, $fechaInicio, $fechaExpiracion, (int) $this->empresaId);

        //Enviar Código OTP EMAIL
        $mail = new BrevoComunicacion();
        $mail->setTemplateHTML($this->templateId);
        $mail->setContenidoVariable(['{Cliente}', '{codigoOTP}', '{email}', '{UrlLogo}']);
        $mail->setTags(['OTP-EMAIL']);
        $mail->setAsunto('Código de verificación');
        $mail->setContenidoValores([$this->appName, $codigo, $this->email, $this->urlLogo]);
        $mail->setTo($this->email);
        $mail->enviarEmailBrevo();

        $mensajeId = $mail->getMensajeId();
        $contenidoEMAIL = $mail->getContenidoCuerpo();

        // Enviar OTP SMS
        $periodo = date("Y-m-01");
        $email = $this->email;
        $asunto = 'Código de verificación';
        $fecha = date("Y-m-d");
        $cuerpo = $contenidoEMAIL;
        $parametro1 = $this->email;
        $rut = $this->userRut;
        $proveedor = $this->driverEMAIL;

        $envio = EnvioEmail::create([
            'categoria' => 'envío otp email',
            'canal' => 'email',
            'periodo' => $periodo,
            'email' => $email,
            'asunto' => $asunto,
            'fecha' => $fecha,
            'cuerpo' => $cuerpo,
            'parametro1' => $parametro1,
            'parametro2' => 'Template Id: ' . $this->templateId,
            'parametro3' => NULL,
            'parametro4' => NULL,
            'emails' => $parametro1,
            'rut' => (empty($rut)) ? 99999999 : $rut,
            'mensaje_id' => $mensajeId,
            'tipo_envio' => 'individual',
            'evento' => 'enviado',
            'evento_fecha' => NOW(),
            'proveedor' => $proveedor,
            'modulo' => 'otp',
            'modulo_id' => $otp->id,
            'modulo_type' => 'App\Models\OtpCodigo',
            'user_id' => $this->userId,
            'cobro_id' => 1,
            'empresa_id' => $this->empresaId,
            'deuda_id' => 1,
            'created_at' => NOW(),
            'updated_at' => NOW()
        ]);

        $this->ciclo = 'otp-email';
        $this->mensajeOTP = true;
    }

    /** Genera y envía el código por SMS al usuario pendiente (privado: no se llama desde el navegador). */
    private function procesoOTPSMS()
    {

        $user = LoginDobleFactor::pendiente('sms');
        if (empty($user)) {
            $this->ciclo = '';
            $this->mensajeError = 'La verificación venció. Ingresa nuevamente tu correo y contraseña.';
            return;
        }
        $this->userCelular = $user->celular;
        $this->empresaId = $user->empresa_id;

        $template = Template::where("proceso_id", "=", 8)->first();

        //Generar código OTP de SMS (random_int: generador criptográfico)
        $codigo = random_int($this->codigoMin, $this->codigoMax);
        $canal = 'sms';
        $valor = $this->userCelular;
        $fechaInicio = NOW();
        $fechaExpiracion = NOW()->addMinutes($this->tiempoOTP);

        $otp = OtpCodigo::createOtpCodigo($codigo, $canal, $valor, $fechaInicio, $fechaExpiracion, (int) $this->empresaId);

        $contenidoSMS = str_replace(["{codigoOTP}"], [$codigo], $template->texto);

        //Enviar Código OTP SMS
        $sms = new ComunicacionSMS($this->driverSMS);
        $sms->setSender('56961598728');
        $sms->setReceptor("56" . $this->userCelular);
        $sms->setTag('OTP-SMS');
        $sms->setMensajeTexto($contenidoSMS);
        $sms->enviarSMS();

        $mensajeId = $sms->getMensajeId();

        // Enviar OTP SMS
        $periodo = date("Y-m-01");
        $email = $this->userCelular;
        $asunto = 'Código de verificación';
        $fecha = date("Y-m-d");
        $cuerpo = $contenidoSMS;
        $parametro1 = $this->userCelular;
        $rut = $this->userRut;
        $proveedor = $this->driverSMS;

        $envio = EnvioEmail::create([
            'categoria' => 'envío otp sms',
            'canal' => 'sms',
            'periodo' => $periodo,
            'email' => $email,
            'asunto' => $asunto,
            'fecha' => $fecha,
            'cuerpo' => $cuerpo,
            'parametro1' => $parametro1,
            'parametro2' => NULL,
            'parametro3' => NULL,
            'parametro4' => NULL,
            'emails' => $parametro1,
            'rut' => (empty($rut)) ? 99999999 : $rut,
            'mensaje_id' => $mensajeId,
            'tipo_envio' => 'individual',
            'evento' => 'enviado',
            'evento_fecha' => NOW(),
            'proveedor' => $proveedor,
            'modulo' => 'otp',
            'modulo_id' => $otp->id,
            'modulo_type' => 'App\Models\OtpCodigo',
            'user_id' => $this->userId,
            'cobro_id' => 1,
            'empresa_id' => $this->empresaId,
            'deuda_id' => 1,
            'created_at' => NOW(),
            'updated_at' => NOW()
        ]);

        $this->ciclo = 'otp-sms';
        $this->mensajeOTP = true;

    }
    
    public function verificarCodigo()
    {
        
        $this->mensajeError = NULL;

        $this->validate($this->reglasCodigos, $this->mensajesCodigos);

        $estadoId = 28;//validado
        $fechaActual = NOW();

        // SEGURIDAD (H-04): el usuario y el canal salen de la sesión (usuario pendiente), no de
        // propiedades del navegador ($ciclo, $email o $userCelular se pueden modificar).
        $metodo = LoginDobleFactor::metodo();
        $user = in_array($metodo, ['email', 'sms'], true) ? LoginDobleFactor::pendiente($metodo) : null;

        if (empty($user)) {
            $this->reset(['codigoOTP']);
            $this->ciclo = '';
            $this->mensajeError = 'La verificación venció. Ingresa nuevamente tu correo y contraseña.';
            return $this->render();
        }

        if (LoginDobleFactor::bloqueado($user)) {
            LoginDobleFactor::limpiar();
            $this->reset(['codigoOTP']);
            $this->ciclo = '';
            $this->mensajeError = 'Demasiados intentos. Ingresa nuevamente tu correo y contraseña.';
            return $this->render();
        }

        $valor = $metodo === 'sms' ? (string) $user->celular : (string) $user->email;
        $otp = OtpCodigo::where("codigo", "=", (int) $this->codigoOTP)
            ->where("canal", "=", $metodo)
            ->where("valor", "=", $valor)
            ->where("estado_id", "=", 1)
            ->orderBy("id", "desc")
            ->first();

        if(empty($otp))
        {
            $this->reset(['codigoOTP']);
            if (LoginDobleFactor::intentoFallido($user)) {
                $this->ciclo = '';
                $this->mensajeError = 'Demasiados intentos. Ingresa nuevamente tu correo y contraseña.';
            } else {
                $this->mensajeError = "Favor verifica el código ingresado, no coincide.";
                $this->ciclo = $metodo === 'sms' ? 'otp-sms' : 'otp-email';
            }
            return $this->render();
        }

        if($fechaActual > $otp->fecha_expiracion)
        {
            $this->reset(['codigoOTP']);
            $this->mensajeError = "El código expiró, genera un nuevo código.";
            $this->ciclo = $metodo === 'sms' ? 'otp-sms' : 'otp-email';
            return $this->render();
        }

        OtpCodigo::validaOtpCodigo((int) $this->codigoOTP, $valor, $estadoId);

        $this->reset(['codigoOTP']);

        // Recién ahora se inicia la sesión.
        return redirect()->to(LoginDobleFactor::completar($user, $this->redireccion, $this->redireccionCambioPassword));

    }

    /**
     * Reenvía un código NUEVO al usuario pendiente (antes reenviaba el mismo código, guardado en una
     * propiedad pública del componente).
     */
    public function reenviaCodigo()
    {
        $this->mensajeError = NULL;
        $metodo = LoginDobleFactor::metodo();

        if (! in_array($metodo, ['email', 'sms'], true) || empty(LoginDobleFactor::pendiente($metodo))) {
            $this->ciclo = '';
            $this->mensajeError = 'La verificación venció. Ingresa nuevamente tu correo y contraseña.';
            return $this->render();
        }

        // Máximo 3 reenvíos cada 10 minutos por usuario (evita el envío masivo de SMS o correos).
        $claveReenvio = 'login-2fa-reenvio:'.LoginDobleFactor::pendiente($metodo)->id;
        if (RateLimiter::tooManyAttempts($claveReenvio, 3)) {
            $this->mensajeError = 'Ya se reenviaron varios códigos. Espera unos minutos antes de pedir otro.';
            return $this->render();
        }
        RateLimiter::hit($claveReenvio, 600);

        try {
            if ($metodo === 'sms') {
                $this->procesoOTPSMS();
                $this->mensajeError = 'Código SMS reenviado.';
            } else {
                $this->procesoOTPEMAIL();
                $this->mensajeError = 'Código Email reenviado.';
            }
        } catch (Throwable $e) {
            Log::error('Login: no se pudo reenviar el código de verificación', ['error' => $e->getMessage()]);
            $this->mensajeError = 'No se pudo reenviar el código. Inténtalo nuevamente.';
        }

        $this->render();

    }

    public function render()
    {
        return view('livewire.login.formulario');
    }
}
