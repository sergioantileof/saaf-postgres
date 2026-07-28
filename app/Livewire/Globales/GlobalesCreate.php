<?php

namespace App\Livewire\Globales;

use App\Models\ConfiguracionesGlobal;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class GlobalesCreate extends Component
{

    public $user;
    public $grupo;
    public $subgrupo;
    public $tipo_dato;
    public $titulo;
    public $atributo;
    public $valor;
    public $valor_posible;

    protected $rules = [
        'grupo' => ['required', 'max:100'],
        'subgrupo' => ['required', 'max:30'],
        'tipo_dato' => ['required', 'in:text,number,array,date,boolean,textArray,keyArray'],
        'titulo' => ['required', 'max:100'],
        'valor' => ['required', 'max:255'],
        'valor_posible' => ['nullable', 'max:255']
    ];

    public function mount()
    {
        $this->user = Auth::user();
    }

    public function create()
    {
        $this->validate($this->rules);

        ConfiguracionesGlobal::create([
            'grupo' => $this->grupo,
            'subgrupo' => trim($this->subgrupo),
            'tipo_dato' => trim($this->tipo_dato),
            'titulo' => trim($this->titulo),
            'atributo' => $this->atributo,
            'valor' => trim($this->valor),
            'valor_posible' => trim($this->valor_posible)
        ]);

        $this->reset([
            'grupo',
            'subgrupo',
            'tipo_dato',
            'titulo',
            'atributo',
            'valor',
            'valor_posible',
        ]);

        $this->dispatch('actualizaTable');
        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'La Configuración Global se agregó correctamente');
    }

    public function render()
    {
        return view('livewire.globales.globales-create');
    }
}
