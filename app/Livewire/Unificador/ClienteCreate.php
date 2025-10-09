<?php

namespace App\Livewire\Unificador;

use App\Models\Cobro;
use App\Models\UnificadoresCliente;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ClienteCreate extends Component
{
    public $nominas;

    public $titulo;
    public $user_id;
    public $cobro_id;

    protected $rules = [
        'titulo' => ['required', 'max:100'],
        'cobro_id' => ['required'],
    ];

    public function mount()
    {
        $user = Auth::user();
        $this->user_id = $user->id;
        $this->nominas = Cobro::all();
    }

    public function create()
    {

        $this->validate($this->rules);

        UnificadoresCliente::create([
            'titulo' => $this->titulo,
            'user_id' => $this->user_id,
            'cobro_id' => $this->cobro_id,
            'created_at' => NOW(),
            'updated_at' => NOW()
        ]);

        $this->reset(['titulo', 'cobro_id']);
        $this->dispatch('actualizaClienteListadoTable');
        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'El cliente se agregó correctamente', icono:'sucess');
    }

    public function render()
    {
        return view('livewire.unificador.cliente-create');
    }
}
