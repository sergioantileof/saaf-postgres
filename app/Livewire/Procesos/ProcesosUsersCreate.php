<?php

namespace App\Livewire\Procesos;

use App\Models\Cobro;
use App\Models\EmailBandeja;
use App\Models\Proceso;
use App\Models\ProcesoUser;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\Locked;

class ProcesosUsersCreate extends Component
{

    public $user;

    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $id;
    public $procesoId;
    public $emailBandejaId;
    public $userId;
    public $estadoId;
    public $disabled;

    public $nominaId;
    public $nominas;
    
    public $procesos;
    public $users;
    public $emailsBandejas;

    protected $rules = [
        'procesoId' => 'required',
        'userId' => 'required',
        'estadoId' => 'required'
    ];

    public function mount()
    {
        $this->user = Auth::user();
        $this->resetValidation();
        $this->procesos = Proceso::orderByRaw('LOWER(titulo)')->get(); // orden alfabético
        $this->nominas = Cobro::orderByRaw('LOWER(titulo)')->get(); // orden alfabético
        $this->users = User::orderByRaw('LOWER(name)')->orderByRaw('LOWER(lastname)')->get(); // orden alfabético
        $this->emailsBandejas = EmailBandeja::orderByRaw('LOWER(titulo)')->get(); // orden alfabético

        //Inicializo en 1 = activo
        $this->estadoId = 1;
    }

    public function create()
    {
        $this->validate($this->rules);

        ProcesoUser::create([
                'proceso_id' => $this->procesoId,
                'email_bandeja_id' => $this->emailBandejaId,
                'user_id' => $this->userId,
                'procesousersable_id' => $this->nominaId,
                'procesousersable_type' => 'App\\Models\\Cobro',
                'estado_id' => $this->estadoId,
                'created_at' => NOW(),
                'updated_at' => NOW()
        ]);

        $this->reset([
            'procesoId',
            'emailBandejaId',
            'nominaId',
            'userId'
        ]);

        $this->dispatch('actualizaTable');
        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'La Asociación del usuario al proceso se agregó correctamente');
    }

    public function render()
    {
        return view('livewire.procesos.procesos-users-create');
    }
}
