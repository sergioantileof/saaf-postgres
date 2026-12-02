<?php

namespace App\Livewire\Cliente;

use App\Class\BrevoComunicacion;
use App\Class\ComunicacionSMS;
use App\Models\App;
use App\Models\Cliente;
use App\Models\Cobro;
use App\Models\Contacto;
use App\Models\EnvioEmail;
use App\Models\OtpCodigo;
use App\Models\Template;
use App\Models\User;
use App\Models\UserCobro;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Url;
use Livewire\Component;
use Illuminate\Validation\Rules\Password;
use PhpParser\Node\Expr\Empty_;
use Spatie\Permission\Models\Role;
use Livewire\Attributes\Locked;

class Registro extends Component
{

    //#[Url(as: 'ciclo', except: '')]
    public $ciclo = 'inicio';

    //#[Url(as: 'codResp', except: '')]
    public $codigoRespuesta;

    //#[Url(as: 'rutDv', except: '')]
    public $rutDv;

    //#[Url(as: 'rut', except: '')]
    public $rut;

    //#[Url(as: 'dv', except: '')]
    public $dv;

    //#[Url(as: 'celular', except: '')]
    public $celular;

    //#[Url(as: 'email', except: '')]
    public $email;

    public $labels;
    private $codigoMin = 100000;
    private $codigoMax = 999999;
    private $app;

    public $uuid;
    
    public $matrizCodigosRespuestas = [
        1 => 'Favor verifica el código ingresado, no coincide.',
        2 => 'El código se encuentra expirado, favor realiza un nuevo envío.',
        3 => 'El código se encuentra validado.',
        4 => 'El código fue enviado',
        5 => 'El proceso de enrolamiento ha finalizado.',
        6 => 'El proceso de enrolamiento ha finalizado, ahora debe esperar a que el administrador apruebe el enrolamiento, le llegará una notificación por correo electrónico.',
        7 => 'El email ya está registrado, debes iniciar sesión.',
        8 => 'Debes ingresar el Rut.',
        9 => 'Debes ingresar el Email.',
    ];
    
    public $driverSMS, $driverEMAIL;
    public $user;
    public $codigoOTP;
    public $codigoSms;
    public $clienteCount;

    public $nombres;
    public $apellidos;
    public $codigo;
    public $tipoPersona;
    public $password;
    public $password_confirm;
    public $estadoId;
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $empresaId;
    public $cobroId;
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $cargoId;
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $clienteId;

    public $respuesta;

    protected $rules = 
    [
        'nombres' => 'required',
        'apellidos' => 'required',
        'rut' => 'required',
        'dv' => 'required',
        'email' => 'required|email',
        'celular' => 'required',
        'password' => 'required|min:8|max:50',
        'password_confirm' => 'required|min:8|max:50|same:password'
    ];

    protected $rules2 = 
    [
        'rutDv' => 'required',
        'email' => 'required|email'
    ];

    protected $rules2Mensajes = 
    [
        'rutDv.required' => 'Rut es obligatorio',
        'email.required' => 'El email es obligatorio',
        'email.email' => 'Debes ingresar un email válido'
    ];    

    protected $rules3 = 
    [
        'codigoOTP' => ['required', 'numeric', 'min:6'],
    ];
    
    public function mount()
    {
        $this->estadoId = 1;

        $appC = App::where("apps.key", "=", "nombre-cliente")->first();
        $this->app = $appC->valor;

        $appP = App::where("apps.key", "=", "pagina-registro")->first();
        $this->labels = json_decode($appP->valor);

        $nomina = Cobro::select("id", "empresa_id", "driver_email", "driver_sms")->where("uuid", "=", $this->uuid)->first();

        if(!empty($nomina))
        {
            $this->cobroId = $nomina->id;
            $this->empresaId = $nomina->empresa_id;
            $this->driverSMS = $nomina->driver_sms;
            $this->driverEMAIL = $nomina->driver_email;
        }else{
            
            return redirect()->route('login');

        }

    }

    public function verificarRut()
    {
        $this->ciclo = "inicio";
        $this->validate($this->rules2, $this->rules2Mensajes);

        $r = str_replace(['.', '-'], ['', ''], $this->rutDv);
        $largo = strlen($r);
        $rut = substr($r, 0, ($largo-1));
        $dv = substr($r, ($largo-1), 1);
        $this->rut = $rut;
        $this->dv = $dv;
        $this->clienteCount = Cliente::where("rut", "=", $rut)->count();
        $userVerifica = User::where("email", "=", $this->email)->first();

        if(empty($userVerifica))
        {
            //Enviar OTP Email
            if(!empty($this->email))
            {
                $this->procesoOTPEMAIL();
            }

            $this->ciclo = "otp-email";

        }elseif(!empty($userVerifica)){

            $this->codigoRespuesta = 7;
            $this->reset(['rutDv', 'email']);

        }

        $this->render();
    }

    public function enviarCodigo()
    {

        //Enviar OTP EMAIL
        if(!empty($this->email) && (($this->ciclo === 'inicio') || ($this->ciclo === 'otp-email'))){
        
            $this->procesoOTPEMAIL();
        
        }

        //Enviar OTP SMS
        if(!empty($this->celular) && ($this->ciclo === 'valida-celular')){
        
             $this->validate(['celular' => ['required']]);

            $largo = strlen($this->celular);

            if($largo === 9)
            {
                $this->celular = '56' . $this->celular;
            }

            $this->procesoOTPSMS();
        
        }

        $this->render();

    }

    public function verificarCodigo()
    {
        $otp = NULL;
        $estadoId = 28;
        $this->codigoOTP;
        $fechaExpiracion = NULL;
        $fechaActual = NOW();

        $this->validate(['codigoOTP' => ['required', 'numeric', 'min:6']]);

        if($this->ciclo === 'otp-email')
        {
            $otp = OtpCodigo::where("codigo", "=", $this->codigoOTP)->where("valor", "=", $this->email)->where("estado_id", "=", 1)->orderBy("id", "desc")->first();

        }elseif($this->ciclo === 'otp-sms')
        {

            $otp = OtpCodigo::where("codigo", "=", $this->codigoOTP)->where("valor", "=", $this->celular)->where("estado_id", "=", 1)->orderBy("id", "desc")->first();

        }

        if(!empty($otp))
        {

            $fechaExpiracion = $otp->fecha_expiracion;

            if( $fechaActual > $fechaExpiracion)
            {
                
                $this->codigoRespuesta = 2;
                $this->ciclo = $this->ciclo;

            }elseif( $fechaActual <= $fechaExpiracion)
            {

                $this->codigoRespuesta = 3;

                if($this->ciclo === 'otp-email')
                {
                
                    $this->ciclo = "valida-celular";
                
                }elseif($this->ciclo === 'otp-sms'){

                    $this->ciclo = "datos-personales";
                
                }
                
                OtpCodigo::validaOtpCodigo($this->codigoOTP, $this->email, $estadoId);

                if($this->ciclo === 'otp-email')
                {
                    OtpCodigo::validaOtpCodigo($this->codigoOTP, $this->email, $estadoId);
        
                }elseif($this->ciclo === 'otp-sms')
                {
                    OtpCodigo::validaOtpCodigo($this->codigoOTP, $this->celular, $estadoId);
        
                }

                $this->reset(['codigoOTP']);
            }

        }else{

            $this->codigoRespuesta = 1;
            $this->ciclo = $this->ciclo;
        
        }

        return $this->render();

    }

    public function procesoOTPSMS()
    {
        
        $template = Template::where("proceso_id", "=", 8)->first();

        //Generar código OTP de SMS
        $codigo = rand($this->codigoMin, $this->codigoMax);
        $canal = 'sms';
        $valor = $this->celular;
        $fechaInicio = NOW();
        $fechaExpiracion = NOW()->addMinutes(5);

        $otp = OtpCodigo::createOtpCodigo($codigo, $canal, $valor, $fechaInicio, $fechaExpiracion);

        $contenidoSMS = str_replace(["{codigoOTP}"], [$codigo], $template->texto);

        //Enviar Código OTP SMS
        $sms = new ComunicacionSMS($this->driverSMS);
        $sms->setSender('56961598728');
        $sms->setReceptor($this->celular);
        $sms->setTag('OTP-SMS');
        $sms->setMensajeTexto($contenidoSMS);
        $sms->enviarSMS();

        $mensajeId = $sms->getMensajeId();

        // Enviar OTP SMS
        $periodo = date("Y-m-01");
        $email = $this->celular;
        $asunto = 'Validación de celular para registro en ' . $this->app;
        $fecha = date("Y-m-d");
        $cuerpo = $contenidoSMS;
        $parametro1 = $this->celular;
        $rut = $this->rut;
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
            'rut' => $rut,
            'mensaje_id' => $mensajeId,
            'tipo_envio' => 'individual',
            'evento' => 'enviado',
            'evento_fecha' => NOW(),
            'proveedor' => $proveedor,
            'modulo' => 'otp',
            'modulo_id' => $otp->id,
            'modulo_type' => 'App\Models\OtpCodigo',
            'user_id' => 1,//Siempre envía el administrador
            'cobro_id' => 1,
            'empresa_id' => $this->empresaId,
            'deuda_id' => 1,
            'created_at' => NOW(),
            'updated_at' => NOW()
        ]);

        $this->ciclo = 'otp-sms';
        $this->codigoRespuesta = 4;

    }

    public function procesoOTPEMAIL()
    {

        $template = Template::where("proceso_id", "=", 7)->first();
        $templateId = $template->id;

        //Generar código OTP de SMS
        $codigo = rand($this->codigoMin, $this->codigoMax);
        $canal = 'email';
        $valor = $this->email;
        $fechaInicio = NOW();
        $fechaExpiracion = NOW()->addMinutes(5);

        $otp = OtpCodigo::createOtpCodigo($codigo, $canal, $valor, $fechaInicio, $fechaExpiracion);

        //Enviar Código OTP EMAIL
        $mail = new BrevoComunicacion();
        $mail->setTemplateHTML($templateId);
        $mail->setContenidoVariable(['{Cliente}', '{codigoOTP}', '{email}']);
        $mail->setTags(['OTP-EMAIL', $this->app]);
        $mail->setAsunto('Código de verificación de: ' . $this->app);
        $mail->setContenidoValores([$this->app, $codigo, $this->email]);
        $mail->setTo($this->email);
        $mail->enviarEmailBrevo();

        $mensajeId = $mail->getMensajeId();
        $contenidoEMAIL = $mail->getContenidoCuerpo();

        // Enviar OTP SMS
        $periodo = date("Y-m-01");
        $email = $this->email;
        $asunto = 'Código de verificación de: ' . $this->app;
        $fecha = date("Y-m-d");
        $cuerpo = $contenidoEMAIL;
        $parametro1 = $this->email;
        $rut = $this->rut;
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
            'parametro2' => 'Template Id: ' . $templateId,
            'parametro3' => NULL,
            'parametro4' => NULL,
            'emails' => $parametro1,
            'rut' => $rut,
            'mensaje_id' => $mensajeId,
            'tipo_envio' => 'individual',
            'evento' => 'enviado',
            'evento_fecha' => NOW(),
            'proveedor' => $proveedor,
            'modulo' => 'otp',
            'modulo_id' => $otp->id,
            'modulo_type' => 'App\Models\OtpCodigo',
            'user_id' => 1,//Siempre envía el administrador
            'cobro_id' => 1,
            'empresa_id' => $this->empresaId,
            'deuda_id' => 1,
            'created_at' => NOW(),
            'updated_at' => NOW()
        ]);

        $this->ciclo = 'otp-email';
        $this->codigoRespuesta = 4;
    }
    
    public function finalizarSuscripcion()
    {
        $this->validate($this->rules);

        $apps = App::where("key", "=", "user-rol-default-suscripcion")->first();
        $idRolDefault = $apps->valor;

        $tiempoActual = NOW();

        $nombres = $this->nombres;
        $apellidos = $this->apellidos;
        $rut = $this->rut;
        $dv = $this->dv;
        $email = $this->email;
        $celular = $this->celular;

        $password = $this->password;
        $passwordEncriptada = bcrypt($password);

        $codigo = $rut;
        $estadoId = $this->estadoId;

        $estadoUserId = ($this->clienteCount == 0) ? 2 : 1;//Si no existe cliente debe quedar inactivo para ser activado

        $empresaId = $this->empresaId;
        $cobroId = $this->cobroId;
        $cargoId = 5;//Id de la tabla cargos, corresponde a Cliente
        $tipoPersonaId = 4;//Id de la tabla tipo_personas, corresponde a Cliente
        $tipoPersona = ($rut <= 35000000) ? 'natural' : 'juridica';//'natural','juridica'

        $insertUser['name'] = $nombres;
        $insertUser['lastname'] = $apellidos;
        $insertUser['rut'] = $rut;
        $insertUser['dv'] = $dv;
        $insertUser['email'] = $email;
        $insertUser['celular'] = $celular;
        $insertUser['email_verified_at'] = $tiempoActual;
        $insertUser['password'] = $passwordEncriptada;
        $insertUser['estado_id'] = $estadoUserId;
        $insertUser['empresa_id'] = $empresaId;
        $insertUser['tipo_persona_id'] = $tipoPersonaId;
        $insertUser['cargo_id'] = $cargoId;
        $insertUser['created_at'] = $tiempoActual;
        $insertUser['updated_at'] = $tiempoActual;

        $userNew = User::create($insertUser);

        if(!empty($userNew))
        {

            UserCobro::create(['user_id' => $userNew->id, 'cobro_id' => $this->cobroId, 'estado_id' => 1, 'created_at' => NOW(), 'updated_at' => NOW()]);

            $rol = Role::find($idRolDefault);
            $userNew->assignRole($rol);

            if($this->clienteCount === 0)
            {

                $insertCliente['nombres'] = $nombres;
                $insertCliente['apellidos'] = $apellidos;
                $insertCliente['rut'] = $rut;
                $insertCliente['dv'] = $dv;
                $insertCliente['codigo'] = $codigo;
                $insertCliente['tipo_persona'] = $tipoPersona;
                $insertCliente['estado_id'] = $estadoId;
                $insertCliente['empresa_id'] = $empresaId;
                $insertCliente['cobro_id'] = $cobroId;
                $insertCliente['created_at'] = $tiempoActual;
                $insertCliente['updated_at'] = $tiempoActual;

                $cliente = Cliente::create($insertCliente);
                $clienteId = $cliente->id;

            }elseif($this->clienteCount >= 0)
            {
                $cliente = Cliente::where("rut", "=", $rut)->first();
                $clienteId = $cliente->id;
            }

            if(!empty($this->email))
            {

                $insertContactoEmail['codigo'] = $codigo;
                $insertContactoEmail['nombre'] = $nombres . ' '. $apellidos;
                $insertContactoEmail['valor'] = $email;
                $insertContactoEmail['destino'] = 'para';//'para','copia'
                $insertContactoEmail['tipo'] = 'email';//'celular','teléfono','email','dirección'
                $insertContactoEmail['comuna'] = NULL;
                $insertContactoEmail['ciudad'] = NULL;
                $insertContactoEmail['validacion'] = 'validado con OTP';
                $insertContactoEmail['validacion_fecha'] = NOW();
                $insertContactoEmail['observacion'] = 'creado en flujo de enrolamiento';
                $insertContactoEmail['estado_id'] = $estadoId;
                $insertContactoEmail['cliente_id'] = $clienteId;
                $insertContactoEmail['cobro_id'] = $cobroId;
                $insertContactoEmail['empresa_id'] = $empresaId;
                $insertContactoEmail['created_at'] = $tiempoActual;
                $insertContactoEmail['updated_at'] = $tiempoActual;

                $contactoEmail = Contacto::create($insertContactoEmail);

            }

            if(!empty($this->celular))
            {

                $insertContactoCelular['codigo'] = $codigo;
                $insertContactoCelular['nombre'] = $nombres . ' '. $apellidos;
                $insertContactoCelular['valor'] = $email;
                $insertContactoCelular['destino'] = 'para';//'para','copia'
                $insertContactoCelular['tipo'] = 'celular';//'celular','teléfono','email','dirección'
                $insertContactoCelular['comuna'] = NULL;
                $insertContactoCelular['ciudad'] = NULL;
                $insertContactoCelular['validacion'] = 'validado con OTP';
                $insertContactoCelular['validacion_fecha'] = $tiempoActual;
                $insertContactoCelular['observacion'] = 'creado en flujo de enrolamiento';
                $insertContactoCelular['estado_id'] = $estadoId;
                $insertContactoCelular['cliente_id'] = $clienteId;
                $insertContactoCelular['cobro_id'] = $cobroId;
                $insertContactoCelular['empresa_id'] = $empresaId;
                $insertContactoCelular['created_at'] = $tiempoActual;
                $insertContactoCelular['updated_at'] = $tiempoActual;

                $contactoCelular = Contacto::create($insertContactoCelular);

            }

            if(!empty($userNew) && ($estadoUserId === 1) )
            {
                $this->user = $userNew;
                Auth::login($this->user);
                return redirect()->route('clientes.informacion');
            
            }elseif(!empty($userNew) && ($estadoUserId === 2) ){

                $this->codigoRespuesta = 6;
                return $this->render();

            }else{

                $this->codigoRespuesta = 5;
                return $this->render();
            
            }

            $this->ciclo = 'finalizado';
        
        }else{

            $this->ciclo = 'datos-personales';
        
        }
    }

    public function render()
    {
        return view('livewire.cliente.registro');
    }
}
