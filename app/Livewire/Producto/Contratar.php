<?php

namespace App\Livewire\Producto;

use App\Class\CodigoOtpClass;
use App\Jobs\EnvioEmailOTPContratar;
use App\Jobs\EnvioEmailOTPContratarReenvio;
use App\Models\Empresa;
use App\Models\Flujo;
use App\Models\ProductosPlan;
use App\Models\User;
use Livewire\Component;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Str;
use Livewire\Attributes\Locked;

class Contratar extends Component
{
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public int $idRolDefault = 2;
    public object $productoPlan;
    public string $slug;
    public int $userId;
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public int $flujoId;
    public int $codigoOTP;
    public bool $verificar = false;
    public string $name;
    public string $lastname;
    public string $email;
    public string $password;
    public string $confirmpassword;
    public bool $verificacion = false;
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public int $empresaId;

    protected $rules = [
        'name' => ['required', 'max:50'],
        'lastname' => ['required', 'max:100'],
        'email' => ['required', 'email'],
        'password' => ['required', 'min:8'],
        'confirmpassword' => ['required', 'min:8', 'same:password']
    ];

    protected $mensajes = [
        'confirmpassword.same' => 'Las contraseñas no coinciden'
    ];
    
    protected $rules2 = [
        'codigoOTP' => ['required', 'numeric', 'digits:6'],
    ];

    protected $mensajes2 = [
        'codigoOTP.required' => 'El código OTP es obligatorio',
        'codigoOTP.numeric' => 'El código debe ser numérico',
        'codigoOTP.digits' => 'El código debe ser de 6 dígitos',
    ];    

    public function mount()
    {
        $this->productoPlan = ProductosPlan::where("slug", "=", $this->slug)->first();
    }

    public function createUser()
    {
        $this->validate($this->rules, $this->mensajes);

        if($this->verificar === false)
        {

            $userQuery = User::where("email", "=", $this->email)->first();
            $userExiste = (int) (!empty($userQuery)) ? 1 : 0;
            $userEstado = (int) ($userExiste == 0) ? 0 : $userQuery->estado_id;
            $this->userId = (int) ($userExiste == 0) ? 0 : $userQuery->id;

            $flujoUser = Flujo::select("ciclo")->where("user_id", "=", $this->userId)->where("titulo", "=", "contratación")->first();
            $userCiclo = (int) (!empty($flujoUser)) ? $flujoUser->ciclo : 0;

            //dd($userQuery, $userExiste, $userEstado);

            //Si tiene el ciclo 2, entonces se redirige a la creación de la empresa
            if($userCiclo == 2)
            {
                return redirect()->route('productos.contratar.registro.empresa', [$this->slug, $this->userId]);

            //Si tiene el ciclo 3, entonces se redirige a la selección del medio de pago
            }elseif($userCiclo == 3)
            {
                redirect()->route('productos.contratar.medio.pago', ['slug' => $this->slug, 'userId' => $this->userId]);

            }elseif($userCiclo == 4 || $userCiclo == 5)
            {
                redirect()->route('productos.contratar.medio.pago', ['slug' => $this->slug, 'userId' => $this->userId]);                
            }

            if(($userExiste === 0) &&  ($userEstado === 0))
            {

                $status = false;

                //CREA EMPRESA 3 = bloqueado
                $empresa = Empresa::create(['estado_id' => 3, 'created_at' => NOW(), 'updated_at' => NOW()]);

                if(!empty($empresa))
                {

                    $empresaId = $empresa->id;
                    $this->empresaId = $empresa->id;
                    $randomString = Str::random(35);

                    //CREA USUARIO
                    $user = User::create([
                        'name' => $this->name,
                        'lastname' => $this->lastname,
                        'email' => $this->email,
                        'empresa_id' => $empresaId,
                        'tipo_persona_id' => 4,//4 = cliente
                        'cargo_id' => 1,//1 = administrador
                        'requiere_filtro' => 1,
                        'password' => bcrypt($this->password),
                        'estado_id' => 3, // 3 = bloqueado
                        'codigo_acceso' => $randomString,
                        'forzar_password' => '0'
                    ]);

                    if(!empty($user))
                    {
                        
                        $rol = Role::find($this->idRolDefault);
                        $user->assignRole($rol);

                        $this->userId = $user->id;

                        $flujo = Flujo::create(['titulo' => 'contratación', 'ciclo' => 1, 'user_id' => $this->userId, 'estado_id' => 1, 'created_at' => NOW(), 'updated_at' => NOW()]);

                        $this->flujoId = $flujo->id; 
                        //ENVIA OTP
                        $email = $this->email;
                        $userRut = NULL;
                        $empresaId = $empresaId;
                        EnvioEmailOTPContratar::dispatch($email, $this->userId, $userRut, $empresaId);
                        // $enviarOtp = new CodigoOtpClass($email, $this->userId, $userRut, $empresaId);
                        // $status = $enviarOtp->enviarOtpEmail();
                        $status = true;

                    }
                }

                if($status == true)
                {
                    $this->verificacion = true;
                    $this->verificar = true;
                }

            }elseif(($userExiste === 1) && ($userEstado === 3))
            {

                $this->dispatch('alerta', titulo: 'El email está registrado y falta la validación', icono:'error');

            }elseif(($userExiste === 1) && ($userEstado === 1))
            {

                $this->dispatch('alerta', titulo: 'El email está registrado y validado, debes iniciar sesión en la zona de clientes', icono:'error');                

            }

        }

    }

    public function verificarCodigo()
    {

        $this->validate($this->rules2, $this->mensajes2);

        $resp = CodigoOtpClass::verificarCodigo($this->codigoOTP, $this->email);

        if($resp['estado'] === true)
        {

            Flujo::where("id", "=", $this->flujoId)->update(['ciclo' => 2, 'updated_at' => NOW()]);
            $this->verificacion = false;
            return redirect()->route('productos.contratar.registro.empresa', [$this->slug, $this->userId]);

        }elseif($resp['estado'] === false)
        {
            $this->verificacion = true;
            $this->dispatch('alerta', titulo: $resp['mensaje'], icono:'error');
        
        }

    }

    public function reenviarCodigo()
    {

        $this->verificacion = true;

        EnvioEmailOTPContratarReenvio::dispatch($this->email, $this->empresaId);
        $resp['estado'] = true;
        $resp['mensaje'] = "Se ha reenviado el código OTP a tu correo electrónico, por favor revisa tu bandeja de entrada y spam";

        if($resp['estado'] === true)
        {

            $this->dispatch('alerta', titulo: $resp['mensaje'], icono:'success');

            $this->reset(['codigoOTP']);

        }elseif($resp['estado'] === false)
        {
        
            $this->dispatch('alerta', titulo: $resp['mensaje'], icono:'error');
        
        }
       
    }    

    public function render()
    {
        return view('livewire.producto.contratar');
    }
}
