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
use Livewire\Attributes\Locked;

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

    public $redireccion = 'dashboard';
    public $redireccion2FAGoogle = 'google2fa.2fa.form.validar';
    public $redireccionCambioPassword = 'users.cambio.password';

    public $codigo;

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

        $credentials = 
        [
            'email' => $this->email,
            'password' => $this->password,
        ];

        if(Auth::attempt($credentials))
        {
            $user = Auth::user();

            $this->userId = $user->id;
            $this->empresaId = $user->empresa_id;
            $this->userRut = $user->rut;
            $this->userCelular = $user->celular;
            $this->forzarPassword = $user->forzar_password;
            $dobleFactor = $user->doble_factor;
            $metodoDobleFactor = $user->metodo_doble_factor;

            $this->maskedEmail = Str::mask($this->email, '*', 2, 9);
            $this->maskedEmail = Str::mask($this->maskedEmail, '*', -6, 4);

            $this->maskedCelular = Str::mask($this->userCelular, '*', 2, 5);

            //Si no tiene habilitado el doble factor se redirecciona de inmediatamente
            if($dobleFactor == '0')
            {
                if($this->forzarPassword == '1')
                {
                    return redirect()->route($this->redireccionCambioPassword);

                }elseif(!empty(session('url.intended')))
                {
                    return redirect(session('url.intended'));                    
                }else
                {
                    return redirect()->route($this->redireccion);
                }

            }elseif($dobleFactor == '1')
            {

                if(($metodoDobleFactor == 'email') && (!empty($this->email)))
                {

                    $this->procesoOTPEMAIL();

                }elseif(($metodoDobleFactor == 'sms') && (!empty($this->userCelular)))
                {

                    $this->procesoOTPSMS();

                }elseif(($metodoDobleFactor == 'google'))
                {

                    return redirect()->route($this->redireccion2FAGoogle);                   
                
                }else
                {
                    $this->procesoOTPEMAIL();
                }
                
                $this->render();

            }

        }else
        {
            $this->mensajeError = 'Credenciales inválidas, no se pudo iniciar sesión';
        }
    }

    public function procesoOTPEMAIL()
    {

        $template = Template::where("proceso_id", "=", 7)->first();
        $this->templateId = $template->id;

        //Generar código OTP de SMS
        $this->codigo = rand($this->codigoMin, $this->codigoMax);
        $canal = 'email';
        $valor = $this->email;
        $fechaInicio = NOW();
        $fechaExpiracion = NOW()->addMinutes($this->tiempoOTP);

        $otp = OtpCodigo::createOtpCodigo($this->codigo, $canal, $valor, $fechaInicio, $fechaExpiracion, $this->empresaId);

        //Enviar Código OTP EMAIL
        $mail = new BrevoComunicacion();
        $mail->setTemplateHTML($this->templateId);
        $mail->setContenidoVariable(['{Cliente}', '{codigoOTP}', '{email}', '{UrlLogo}']);
        $mail->setTags(['OTP-EMAIL']);
        $mail->setAsunto('Código de verificación');
        $mail->setContenidoValores([$this->appName, $this->codigo, $this->email, $this->urlLogo]);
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

    public function procesoOTPSMS()
    {
        
        $template = Template::where("proceso_id", "=", 8)->first();

        //Generar código OTP de SMS
        $this->codigo = rand($this->codigoMin, $this->codigoMax);
        $canal = 'sms';
        $valor = $this->userCelular;
        $fechaInicio = NOW();
        $fechaExpiracion = NOW()->addMinutes($this->tiempoOTP);

        $otp = OtpCodigo::createOtpCodigo($this->codigo, $canal, $valor, $fechaInicio, $fechaExpiracion, $this->empresaId);

        $contenidoSMS = str_replace(["{codigoOTP}"], [$this->codigo], $template->texto);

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

        $otp = NULL;
        $estadoId = 28;
        $this->codigoOTP;
        $fechaExpiracion = NULL;
        $fechaActual = NOW();

        if($this->ciclo === 'otp-email')
        {
            $otp = OtpCodigo::where("codigo", "=", $this->codigoOTP)->where("valor", "=", $this->email)->where("estado_id", "=", 1)->orderBy("id", "desc")->first();

        }elseif($this->ciclo === 'otp-sms')
        {

            $otp = OtpCodigo::where("codigo", "=", $this->codigoOTP)->where("valor", "=", $this->userCelular)->where("estado_id", "=", 1)->orderBy("id", "desc")->first();

        }

        if(!empty($otp))
        {

            $fechaExpiracion = $otp->fecha_expiracion;

            if( $fechaActual > $fechaExpiracion)
            {
                
                $this->mensajeError = "El código expiró, genera un nuevo código.";
                $this->ciclo = $this->ciclo;

            }elseif( $fechaActual <= $fechaExpiracion)
            {

                $this->mensajeError = "Código validado con éxito.";

                OtpCodigo::validaOtpCodigo($this->codigoOTP, $this->email, $estadoId);

                $this->reset(['codigoOTP']);
                
                return redirect()->route($this->redireccion);

            }

        }else{

            $this->mensajeError = "Favor verifica el código ingresado, no coincide.";
            $this->reset(['codigoOTP']);
            $this->ciclo = $this->ciclo;
        
        }

        return $this->render();

    }

    public function reenviaCodigo()
    {


        if($this->ciclo == 'otp-sms')
        {

            $template = Template::where("proceso_id", "=", 8)->first();
            $contenidoSMS = str_replace(["{codigoOTP}"], [$this->codigo], $template->texto);

            //Enviar Código OTP SMS
            $sms = new ComunicacionSMS($this->driverSMS);
            $sms->setSender('56961598728');
            $sms->setReceptor("56" . $this->userCelular);
            $sms->setTag('OTP-SMS');
            $sms->setMensajeTexto($contenidoSMS);
            $sms->enviarSMS();

            $this->mensajeError = 'Código SMS reenviado.';

        }elseif($this->ciclo == 'otp-email')
        {
            
            $template = Template::where("proceso_id", "=", 7)->first();
            $this->templateId = $template->id;
            
            //Enviar Código OTP EMAIL
            $mail = new BrevoComunicacion();
            $mail->setTemplateHTML($this->templateId);
            $mail->setContenidoVariable(['{Cliente}', '{codigoOTP}', '{email}', '{UrlLogo}']);
            $mail->setTags(['OTP-EMAIL']);
            $mail->setAsunto('Código de verificación');
            $mail->setContenidoValores([$this->appName, $this->codigo, $this->email, $this->urlLogo]);
            $mail->setTo($this->email);
            $mail->enviarEmailBrevo();

            $this->mensajeError = 'Código Email reenviado.';
        }

        $this->render();

    }

    public function render()
    {
        return view('livewire.login.formulario');
    }
}
