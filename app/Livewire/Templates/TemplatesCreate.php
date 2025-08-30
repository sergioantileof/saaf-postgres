<?php

namespace App\Livewire\Templates;

use App\Models\Cobro;
use App\Models\Template;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class TemplatesCreate extends Component
{
    public $nominas;

    public $tipo;
    public $nombre;
    public $observacion;
    public $origen_contenido;
    public $texto;
    public $cobro_id;
    public $user_id;
    public $estado_id;

    protected $rules = [
        'tipo' => 'required',
        'nombre' => 'required',
        'observacion' => 'required',
        'origen_contenido' => 'required',
        'texto' => 'required_if:origen_contenido,texto',
        'cobro_id' => 'required', 
    ];

    public function mount()
    {
        $user = Auth::user();
        $this->user_id = $user->id; 
        $this->nominas = Cobro::all();
        $this->estado_id = 1;
    }

    public function create()
    {
        $this->validate($this->rules);

        Template::create([
            'tipo' => $this->tipo,
            'nombre' => $this->nombre,
            'observacion' => $this->observacion,
            'origen_contenido' => $this->origen_contenido,
            'texto' => $this->texto,
            'cobro_id' => $this->cobro_id,
            'user_id' => $this->user_id,
            'estado_id' => $this->estado_id
        ]);

        $this->reset(['tipo', 'nombre', 'observacion', 'origen_contenido', 'texto', 'cobro_id']);
        $this->dispatch('actualizaTable');
        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'El nuevo Template se agregó correctamente.');

    }

    public function render()
    {
        return view('livewire.templates.templates-create');
    }
}
