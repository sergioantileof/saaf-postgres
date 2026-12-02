<?php

namespace App\Livewire\Destinatarios;

use App\Models\Destinatario;
use App\Models\Proceso;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\Locked;

class DestinatariosCreate extends Component
{

    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $id;
    public $procesoId;
    public $nombre;
    public $email;
    public $estadoId;
    public $user;
    public $procesos;

    protected $rules = [
            'procesoId' => 'required',
            'nombre' => 'required',
            'email' => 'required',
    ];

    public function mount()
    {
        $this->procesos = Proceso::where("modulo", "=", "notificaciones")->orderBy("modulo", "asc")->orderBy("titulo", "asc")->get();
        $this->user = Auth::user();
        $this->estadoId = 1;
    }

    public function create()
    {
        $this->validate($this->rules);

        Destinatario::create([
            'proceso_id' => $this->procesoId,
            'nombre' => trim($this->nombre),
            'email' => trim($this->email),
            'estado_id' => trim($this->estadoId),
            'user_id' => $this->user->id,
            'created_at' => NOW(),
            'updated_at' => NOW()
        ]);

        $this->reset([
            'procesoId',
            'nombre',
            'email',
            'estadoId'    
        ]);

        $this->dispatch('actualizaTable');
        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'El nuevo Destinatario se agregó correctamente');
    }

    public function render()
    {
        return view('livewire.destinatarios.destinatarios-create');
    }
}
