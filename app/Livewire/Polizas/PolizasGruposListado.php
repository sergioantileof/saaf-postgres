<?php

namespace App\Livewire\Polizas;

use App\Models\PolizaGrupo;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\Locked;
use App\Livewire\Concerns\VerificaPermisos;

class PolizasGruposListado extends Component
{
    use VerificaPermisos;


    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $idPol;
    public $polizasGrupos;
    public $user;
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $id;
    public $codigo;
  	public $codigo_fecu;
    public $plan;
	public $grupo;
	public $cobertura_codigo;
	public $cobertura_titulo;
	public $capital;
    public $capital_tope;
    public $prima;
	public $prorrateo;
    public $prorrateo_matriz;
    public $subgrupo;
	public $edad_hijo_maxima;
    public $disabled;

    public int|null $edad_ingreso;
    public int|null $edad_permanencia;
    public int|null $edad_permanencia_dias;    

    protected $rules = [
	    'codigo' => 'required',
	    'grupo' => 'required',
	    'cobertura_codigo' => 'required',
	    'cobertura_titulo' => 'required',
	    'capital' => 'required',
	    'prorrateo' => 'required',
	    'edad_hijo_maxima' => 'required',
        'edad_ingreso' => 'required|integer',
        'edad_permanencia' => 'required|integer',
        'edad_permanencia_dias' => 'required|integer',        
    ];

    protected $listeners = [
        'actualizaTable' => 'mount'
    ];
    
    public function mount()
    {
        $this->user = Auth::user();
        $this->polizasGrupos = PolizaGrupo::where("poliza_grupos.poliza_id", "=", $this->idPol)->get();
    }

    public function updated()
    {
        $this->mount();        
    }

    public function formActualizar($ide)
    {
        $this->exigirPermiso('configuracion.polizas.grupos.modificar'); // SEGURIDAD: permiso verificado en el servidor

        $this->disabled = "";
        $polizaGrupoSelect = PolizaGrupo::find($ide);
        
        $this->id = $polizaGrupoSelect->id;
        $this->codigo = $polizaGrupoSelect->codigo;
        $this->codigo_fecu = $polizaGrupoSelect->codigo_fecu;
        $this->plan = $polizaGrupoSelect->plan;
        $this->grupo = $polizaGrupoSelect->grupo;
        $this->cobertura_codigo = $polizaGrupoSelect->cobertura_codigo;
        $this->cobertura_titulo = $polizaGrupoSelect->cobertura_titulo;
        $this->capital = $polizaGrupoSelect->capital;
        $this->capital_tope = $polizaGrupoSelect->capital_tope;
        $this->prima = $polizaGrupoSelect->prima;
        $this->prorrateo = $polizaGrupoSelect->prorrateo;
        $this->prorrateo_matriz = $polizaGrupoSelect->prorrateo_matriz;
        $this->edad_hijo_maxima = $polizaGrupoSelect->edad_hijo_maxima;
        $this->subgrupo = $polizaGrupoSelect->subgrupo;
        $this->edad_ingreso = $polizaGrupoSelect->edad_ingreso;
        $this->edad_permanencia = $polizaGrupoSelect->edad_permanencia;
        $this->edad_permanencia_dias = $polizaGrupoSelect->edad_permanencia_dias;        

        $this->dispatch('abrir-modal');

    }

    public function formVisualizar($ide)
    {

        $this->disabled = "disabled";
        $polizaGrupoSelect = PolizaGrupo::find($ide);
        
        $this->id = $polizaGrupoSelect->id;
        $this->codigo = $polizaGrupoSelect->codigo;
        $this->codigo_fecu = $polizaGrupoSelect->codigo_fecu;
        $this->plan = $polizaGrupoSelect->plan;
        $this->grupo = $polizaGrupoSelect->grupo;
        $this->cobertura_codigo = $polizaGrupoSelect->cobertura_codigo;
        $this->cobertura_titulo = $polizaGrupoSelect->cobertura_titulo;
        $this->capital = $polizaGrupoSelect->capital;
        $this->capital_tope = $polizaGrupoSelect->capital_tope;
        $this->prima = $polizaGrupoSelect->prima;
        $this->prorrateo = $polizaGrupoSelect->prorrateo;
        $this->prorrateo_matriz = $polizaGrupoSelect->prorrateo_matriz;
        $this->edad_hijo_maxima = $polizaGrupoSelect->edad_hijo_maxima;
        $this->subgrupo = $polizaGrupoSelect->subgrupo;
        $this->edad_ingreso = $polizaGrupoSelect->edad_ingreso;
        $this->edad_permanencia = $polizaGrupoSelect->edad_permanencia;
        $this->edad_permanencia_dias = $polizaGrupoSelect->edad_permanencia_dias;        

        $this->dispatch('abrir-modal');

    }

    public function actualizar()
    {
        $this->exigirPermiso('configuracion.polizas.grupos.modificar'); // SEGURIDAD: permiso verificado en el servidor
        
        $this->validate($this->rules);

        PolizaGrupo::where("id", "=", $this->id)
            ->update([
            'codigo' => $this->codigo,
            'codigo_fecu' => $this->codigo_fecu,
            'plan' => $this->plan,
            'grupo' => $this->grupo,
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
            'subgrupo'
        ]);

        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'El Grupo de Póliza se actualizó correctamente');
        $this->dispatch('actualizaTable');

    }

    public function render()
    {
        return view('livewire.polizas.polizas-grupos-listado');
    }
}
