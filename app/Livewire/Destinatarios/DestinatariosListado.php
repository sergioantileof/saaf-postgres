<?php

namespace App\Livewire\Destinatarios;

use App\Models\Destinatario;
use App\Models\Proceso;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\Locked;

class DestinatariosListado extends Component
{

    public $destinatarios;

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
        'estadoId' => 'required'
    ];

    protected $listeners = [
        'actualizaTable' => 'mount'
    ];
    
    public function mount()
    {
        $this->destinatarios = Destinatario::all();
        $this->procesos = Proceso::where("modulo", "=", "notificaciones")->orderBy("modulo", "asc")->orderBy("titulo", "asc")->get();
        $this->user = Auth::user();
    }

    public function formActualizar($ide)
    {

        $destinatarioSele = Destinatario::find($ide);
        $this->id = $destinatarioSele->id;
        $this->procesoId = $destinatarioSele->proceso_id;
        $this->nombre = $destinatarioSele->nombre;
        $this->email = $destinatarioSele->email;
        $this->estadoId = $destinatarioSele->estado_id;

        $this->dispatch('abrir-modal');

    }

    public function actualizar()
    {
        
        $this->validate($this->rules);

        Destinatario::where("id", "=", $this->id)->update([
            'proceso_id' => $this->procesoId,
            'nombre' => trim($this->nombre),
            'email' => trim($this->email),
            'estado_id' => trim($this->estadoId),
            'updated_at' => NOW()
        ]);

        $this->reset([
            'id',
            'procesoId',
            'nombre',
            'email',
            'estadoId'    
        ]);

        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'El Destinatario se actualizó correctamente');
        $this->dispatch('actualizaTable');

    }

    public function render()
    {
        return view('livewire.destinatarios.destinatarios-listado');
    }
}
