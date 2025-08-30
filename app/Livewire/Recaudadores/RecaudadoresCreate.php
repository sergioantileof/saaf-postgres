<?php

namespace App\Livewire\Recaudadores;

use App\Models\Recaudador;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class RecaudadoresCreate extends Component
{

    public $columnas;
    public $user;

    public $rut;
    public $dv;
    public $razon_social;
    public $tamano;
    public $region;
    public $ciudad;
    public $comuna;
    public $calle;
    public $numero;
    public $estado_id;

    protected $rules = [
        'rut' => ['required', 'unique:recaudadores,rut'],
        'dv' => ['required', 'max:1'],
        'razon_social' => ['required', 'max:150'],
        'tamano' => ['required'],
        'region' => ['nullable', 'min:3', 'max:80'],
        'ciudad' => ['nullable', 'min:3', 'max:80'],
        'comuna' => ['nullable', 'min:3', 'max:80'],
        'calle' => ['nullable', 'min:3', 'max:150'],
        'numero' => ['nullable', 'min:1', 'max:20']
     ];

    public function mount()
    {
        $this->estado_id = 1;
        $this->user = Auth::user();
        $this->resetValidation();
    }

    public function create()
    {
        $this->validate($this->rules);
        
        Recaudador::create([
            'rut' => trim($this->rut),
            'dv' => trim($this->dv),
            'razon_social' => trim($this->razon_social),
            'tamano' => trim($this->tamano),
            'region' => trim($this->region),
            'ciudad' => trim($this->ciudad),
            'comuna' => trim($this->comuna),
            'calle' => trim($this->calle),
            'numero' => trim($this->numero),
            'estado_id' => $this->estado_id,
            'created_at' => NOW(),
            'updated_at' => NOW(),
        ]);

        $this->reset([
            'rut',
            'dv',
            'razon_social',
            'tamano',
            'region',
            'ciudad',
            'comuna',
            'calle',
            'numero'
        ]);

        $this->dispatch('actualizaTable');
        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'El Recaudador se agregó correctamente');
    }

    public function render()
    {
        return view('livewire.recaudadores.recaudadores-create');
    }
}
