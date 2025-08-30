<?php

namespace App\Livewire\Login;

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
use Livewire\Component;
use Livewire\Attributes\Url;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PrimerAcceso extends Component
{
    
    #[Url(as: 'c', except: '')]
    public $ciclo = '';

    public $email;
    public $password;
    public $password_actual;
    public $password_nueva;
    public $password_nueva_confirm;

    public $mensajeError;
    public $user;
    public $userId;
    public $userRut;
    public $userCelular;


    public $redireccion = 'dashboard';

    protected $reglas = 
    [
        'password_actual' => ['required'],
        'password_nueva' => ['required', 'min:8', 'max:20'],
        'password_nueva_confirm' => ['required', 'min:8', 'max:20', 'same:password_nueva']
    ];
      
    protected $mensajes = 
    [
        'password_actual.required' => 'Ingresa la contraseña actual.',
        'password_nueva.required' => 'Ingresa la nueva contraseña.',
        'password_nueva.min' => 'La contraseña debe tener mínimo 8 caracteres.',
        'password_nueva.max' => 'La contraseña debe tener máximo 20 caracteres.',
        'password_nueva_confirm.required' => 'Ingresa la nueva contraseña para confirmar.',
        'password_nueva_confirm.min' => 'La contraseña debe tener mínimo 8 caracteres.',
        'password_nueva_confirm.max' => 'La contraseña debe tener máximo 20 caracteres.',
        'password_nueva_confirm.same' => 'Las contraseñas no coinciden.'                
    ];    

    public function mount()
    {
        $this->user = Auth::user();
    }

    public function updatePassword()
    {

        $this->mensajeError = NULL;
        $this->validate($this->reglas, $this->mensajes);
        $comprobar = password_verify($this->password_actual, $this->user->password);

        if($comprobar)
        {
            
            $estado  = User::actualizarForzarPassword($this->user->id, $this->password_nueva);

            if($estado)
            {
                $this->mensajeError = 'La contraseña fue modificada con éxito.';
                return redirect()->route($this->redireccion);
            }else
            {
                $this->mensajeError = 'La contraseña no fue modificada.';
                $this->render();
            }

        }elseif(!$comprobar)
        {
            $this->mensajeError = 'La contraseña actual no coincide.';
            $this->render();
        }

    }

    public function render()
    {
        return view('livewire.login.primer-acceso');
    }
}
