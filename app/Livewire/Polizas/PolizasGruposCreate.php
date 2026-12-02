<?php

namespace App\Livewire\Polizas;

use App\Models\PolizaGrupo;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\Locked;

class PolizasGruposCreate extends Component
{

    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $idPol;
    public $user;
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $id;
    public $codigo;
    public $plan;
	public $grupo;
	public $codigo_fecu;
    public $cobertura_codigo;
	public $cobertura_titulo;
	public $capital;
    public $capital_tope;
    public $prima;
	public $prorrateo;
    public $prorrateo_matriz;
	public $edad_hijo_maxima;
    public $subgrupo;
    public $disabled;

    public int $edad_ingreso;
    public int $edad_permanencia;
    public int $edad_permanencia_dias;

    protected $rules = [
	    'codigo' => 'required|max:25',
	    'grupo' => 'required|max:30',
	    'cobertura_codigo' => 'required|min:3|max:30',
	    'cobertura_titulo' => 'required|min:3|max:70',
	    'capital' => 'required|numeric|min:0',
	    'prorrateo' => 'required|numeric|min:0.0001|max:100',
	    'edad_hijo_maxima' => 'required|numeric|min:1|max:99',
        'edad_ingreso' => 'required|integer',
        'edad_permanencia' => 'required|integer',
        'edad_permanencia_dias' => 'required|integer',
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
            'plan' => $this->plan,
            'grupo' => $this->grupo,
            'codigo_fecu' => $this->codigo_fecu,
            'cobertura_codigo' => $this->cobertura_codigo,
            'cobertura_titulo' => $this->cobertura_titulo,
            'capital' => $this->capital,
            'capital_tope' => $this->capital_tope,
            'prima' => $this->prima,
            'prorrateo' => $this->prorrateo,
            'prorrateo_matriz' => $this->prorrateo_matriz,
            'edad_hijo_maxima' => $this->edad_hijo_maxima,
            'edad_ingreso' => $this->edad_ingreso,
            'edad_permanencia' => $this->edad_permanencia,
            'edad_permanencia_dias' => $this->edad_permanencia_dias,            
            'subgrupo' => $this->subgrupo,
            'estado_id' => 1,
            'cobro_id' => 1,
            'created_at' => NOW(),
            'updated_at' => NOW()
        ]);

        $this->reset([
            'codigo',
            'codigo_fecu',
            'plan',
            'grupo',
            'cobertura_codigo',
            'cobertura_titulo',
            'capital',
            'capital_tope',
            'prima',
            'prorrateo',
            'prorrateo_matriz',
            'edad_hijo_maxima',
            'edad_ingreso',
            'edad_permanencia',
            'edad_permanencia_dias',
            'subgrupo',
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
