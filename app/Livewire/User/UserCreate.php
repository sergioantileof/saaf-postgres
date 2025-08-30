<?php

namespace App\Livewire\User;

use App\Models\Cargo;
use App\Models\Empresa;
use App\Models\TipoPersona;
use Livewire\Component;
use App\Models\User;

class UserCreate extends Component
{

    public $open = false;

    public $empresas;
    public $tipoPersonas;
    public $cargos;

    public $ide;
    public $name;
    public $lastname;
    public $rut;
    public $dv;
    public $email;
    public $celular;
    public $empresa_id;
    public $password;
    public $password_confirmation;
    public $tipo_persona_id;
    public $cargo_id;
    public $requiere_filtro = '0';

    protected $rules = [
                        'name' => 'required',
                        'lastname' => 'required',
                        'email' => 'required|email',
                        'celular' => 'required',
                        'empresa_id' => 'required',
                        'password' => 'required',
                        'password_confirmation' => 'required',
                        'tipo_persona_id' => 'required',
                        'cargo_id' => 'required',
                        'requiere_filtro' => 'required'
                        ];

    public function mount()
    {
        $this->empresas = Empresa::orderBy("empresas.razon_social", "ASC")->get();
        $this->tipoPersonas = TipoPersona::orderBy("tipo_personas.titulo", "ASC")->get();
        $this->cargos = Cargo::orderBy("cargos.titulo", "ASC")->get();
    }

    public function render()
    {
        return view('livewire.user.user-create');
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);    
    }

    public function createUser()
    {

        $this->validate($this->rules);

        User::create([
            'name' => $this->name,
            'lastname' => $this->lastname,
            'rut' => $this->rut,
            'dv' => $this->dv,
            'email' => $this->email,
            'celular' => $this->celular,
            'empresa_id' => $this->empresa_id,
            'tipo_persona_id' => $this->tipo_persona_id,
            'cargo_id' => $this->cargo_id,
            'requiere_filtro' => $this->requiere_filtro,
            'password' => bcrypt($this->password)
        ]);

        $this->reset(['open', 'name', 'lastname', 'rut', 'dv', 'email', 'celular', 'empresa_id', 'tipo_persona_id', 'cargo_id', 'password', 'password_confirmation', 'requiere_filtro']);
        $this->dispatch('actualizaUserTable');
        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'El usuario se agregó correctamente');
    }

}
