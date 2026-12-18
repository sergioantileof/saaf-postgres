<?php

namespace App\Livewire\User;

use App\Helpers\Rut;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\WithFileUploads;
use Livewire\Component;
use Livewire\Attributes\Locked;

class UserPerfil extends Component
{
    use WithFileUploads;

    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $id;
    public $celular;
    public $email;
    public $lastname;
    public $name;
    public $rut;
    public $profile_photo_path;
    public $imagen;
    public $password_actual;
    public $password_nueva;
    public $password_confirmar;

    public $doble_factor;
    public $metodo_doble_factor;
    public $google2fa_secret;

    public $patronEmail;
    public $patronCelular;
    public $patronRut;

    public $disk;
    public $rutaFotoPerfil;

    public function mount()
    {
        $this->patronEmail = "/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/";
        $this->patronCelular = "/^(\+?56)?(\s?)(0?9)(\s?)[98765432]\d{7}$/";
        $this->patronRut = "/^[0-9]+-[0-9kK]{1}$/";

        $user = Auth::user();

        $this->id = $user->id;
        $this->celular = $user->celular;
        $this->email = $user->email;
        $this->lastname = $user->lastname;
        $this->name = $user->name;
        $this->rut = (!empty($user->rut)) ? $user->rut.'-'.$user->dv : NULL;
        $this->profile_photo_path = $user->profile_photo_path;
        // doble_factor llega de la base como texto '0'/'1'. Se convierte a booleano: el checkbox
        // con wire:model marca cualquier valor "verdadero" en JavaScript, y el texto '0' lo es,
        // por eso el switch aparecía activo aunque el doble factor estuviera desactivado.
        $this->doble_factor = ((string) $user->doble_factor === '1');
        $this->metodo_doble_factor = $user->metodo_doble_factor;
        $this->google2fa_secret = $user->google2fa_secret;

        $existeFoto = file_exists(public_path($this->profile_photo_path));
        $this->rutaFotoPerfil = asset($this->profile_photo_path);
        if($existeFoto == true)
        {
            $this->rutaFotoPerfil = asset($this->profile_photo_path);
        }
    }

    public function actualizarImagen()
    {

        if($this->imagen)
        {
            $ruta = $this->imagen->store('users', 'raiz');

            //dd($ruta);

            $foto = User::actualizarImagen($this->id,  $ruta);

            //Storage::disk('raiz')->move(Storage::disk('public')->path($ruta), $ruta);

            if($foto)
            {

                $this->dispatch('alerta', titulo:'La foto de perfil fue actualizada con éxito.', icono:'success');

            }else
            {

                $this->dispatch('alerta', titulo:'La foto de perfil no fue actualizada.', icono:'error');

            }

        }else
        {
                
            $this->dispatch('alerta', titulo:'Debes seleccionar una fotografía.', icono:'error');

        }

        $this->mount();
    }

    public function actualizaPerfil()
    {

        $formatoEmail = preg_match($this->patronEmail, $this->email);
        $formatoCelular = preg_match($this->patronCelular, $this->celular);
        $formatoRut = preg_match($this->patronRut, $this->rut);     

        if(!empty($this->rut) && ($formatoRut == 0))
        {
            $this->dispatch('alerta', titulo:'El Rut ingresado debe ser con formato 11222333-1, favor verifíquelo.', icono:'error');

        }elseif(!empty($this->celular) && ($formatoCelular == 0))
        {
            $this->dispatch('alerta', titulo:'El Celular no cumple con el formato 912345678, favor verifíquelo.', icono:'error');

        }else
        {

            $this->celular;
            $this->email;
            $this->lastname;
            $this->name;
            $ruts = Rut::getRutFormato($this->rut, '9999999-9');
            $rut = (empty($ruts['rut'])) ? NULL : $ruts['rut'];
            $dv = (empty($ruts['dv'])) ? NULL : $ruts['dv'];

            $estado  = User::actualizar($this->id, $this->name, $this->lastname, $this->celular, $rut, $dv);

            if($estado)
            {
                $this->dispatch('alerta', titulo:'El perfil ha sido actualizado con éxito', icono:'success');

            }else{
                $this->dispatch('alerta',  titulo:'El perfil no ha sido actualizado', icono:'error');
            }
        }

        $this->mount();
    }

    public function actualizaPassword()
    {
        $this->password_actual;
        $this->password_nueva;
        $this->password_confirmar;
        $valida_actual = Hash::check($this->password_actual, Auth::user()->password);

        if(!$valida_actual)
        {
            $this->dispatch('alerta', titulo:'La contraseña actual no es correcta.', icono:'error');

        }elseif($this->password_nueva != $this->password_confirmar)
        {
        
            $this->dispatch('alerta',  titulo:'La contraseña nueva no coincide con la confirmación.', icono:'error');   
        
        }elseif($this->password_nueva === $this->password_confirmar)
        {
        
            $estado  = User::actualizarPassword($this->id, $this->password_nueva);
            if($estado)
            {
        
                $this->dispatch('alerta',  titulo:'La contraseña fue modificada con éxito.', icono:'success');
        
            }else
            {
        
                $this->dispatch('alerta',  titulo:'La contraseña no fue modificada.', icono:'error');
        
            }
        }

        $this->mount();
    }

    public function actualizaDobleFactor()
    {

        $doble_factor = ($this->doble_factor == true) ? '1' : '0';
        
        if($doble_factor == '0')
        {
            $metodo_doble_factor = 'na';
        }else{
            $metodo_doble_factor = $this->metodo_doble_factor;
        }

        if(($doble_factor == '1') && ($metodo_doble_factor == 'google') && (empty($this->google2fa_secret)))
        {
            return redirect()->route('google2fa.2fa.setup');
        }

        if(($doble_factor == '0') && ($metodo_doble_factor == 'na') && ($this->metodo_doble_factor == 'google') && (!empty($this->google2fa_secret)))
        {
            return redirect()->route('google2fa.2fa.form.disabled');
        }

        $estado  = User::actualizarDobleFactor($this->id, $doble_factor, $metodo_doble_factor);

        $this->metodo_doble_factor = $this->metodo_doble_factor;

        if($estado)
        {
            $this->dispatch('alerta',  titulo:'La configiración del doble factor se realizó con éxito.', icono:'success');

        }else
        {
            $this->dispatch('alerta',  titulo:'La configiración del doble factor no se pudo realizar, favor inténtelo nuevamente.', icono:'error');
        }

        $this->metodo_doble_factor = $metodo_doble_factor;
        $this->render();

    }

    public function render()
    {
        return view('livewire.user.user-perfil');
    }
}
