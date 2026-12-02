<?php

namespace App\Livewire\Apps;

use App\Models\App;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\Locked;

class AppsCreate extends Component
{
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $id;
    public $titulo;
    public $key;
    public $valor;
    public $estadoId;

    public $user;

    protected $rules = [
        'titulo' => 'required',
        'key' => 'required',
        'valor' => 'required',
        'estadoId' => 'required'
    ];

    public function mount()
    {
        $this->user = Auth::user();
        $this->estadoId = 1;
    }

    public function create()
    {
        $this->validate($this->rules);

        App::create([
            'titulo' => trim($this->titulo),
            'key' => trim($this->key),
            'valor' => $this->valor,
            'estado_id' => trim($this->estadoId),
            'created_at' => NOW(),
            'updated_at' => NOW()
        ]);

        $this->reset(['id', 'titulo', 'key', 'valor', 'estadoId']);

        $this->dispatch('actualizaTable');
        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'La nueva parametrización se agregó correctamente');
    }

    public function render()
    {
        return view('livewire.apps.apps-create');
    }
}
