<?php

namespace App\Livewire\Polizas;

use App\Models\PolizaGrupo;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class PolizasGruposCreate extends Component
{

    public $idPol;

    public $user;

    public $id;
    public $codigo;
	public $grupo;
	public $cobertura_codigo;
	public $cobertura_titulo;
	public $capital;
	public $prorrateo;
	public $edad_hijo_maxima;
    public $disabled;

    protected $rules = [
	    'codigo' => 'required|max:25',
	    'grupo' => 'required|max:30',
	    'cobertura_codigo' => 'required|min:3|max:30',
	    'cobertura_titulo' => 'required|min:3|max:70',
	    'capital' => 'required|numeric|min:0',
	    'prorrateo' => 'required|numeric|min:0.0001|max:100',
	    'edad_hijo_maxima' => 'required|numeric|min:1|max:99',
    ];

    public function mount()
    {
        $this->user = Auth::user();
        $this->resetValidation();
    }

    public function create()
    {
        $this->validate($this->rules);
        
        PolizaGrupo::create([
            'poliza_id' => $this->idPol,
            'codigo' => $this->codigo,
            'grupo' => $this->grupo,
            'cobertura_codigo' => $this->cobertura_codigo,
            'cobertura_titulo' => $this->cobertura_titulo,
            'capital' => $this->capital,
            'prorrateo' => $this->prorrateo,
            'edad_hijo_maxima' => $this->edad_hijo_maxima,
            'estado_id' => 1,
            'cobro_id' => 1,
            'created_at' => NOW(),
            'updated_at' => NOW()
        ]);

        $this->reset([
            'codigo',
            'grupo',
            'cobertura_codigo',
            'cobertura_titulo',
            'capital',
            'prorrateo',
            'edad_hijo_maxima',
        ]);

        $this->dispatch('actualizaTable');
        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'El nuevo Grupo Póliza se agregó correctamente');
    }

    public function render()
    {
        return view('livewire.polizas.polizas-grupos-create');
    }
}
