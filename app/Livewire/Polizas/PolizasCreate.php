<?php

namespace App\Livewire\Polizas;

use App\Helpers\Rut;
use App\Models\Poliza;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\Locked;

class PolizasCreate extends Component
{

    public $user;

    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $id;
    public $codigo;
    public $contratante_rut;
    public $contratante_dv;
    public $contratante_nombre;
    public $contratante_apellido;
    public $contratante_holding;
    public $intermediario_rut;
    public $intermediario_dv;
    public $intermediario_nombre;
    public $tipo;
    public $poliza_origen;
    public $segmento_1;
	public $segmento_2;
	public $tipo_cobro;
	public $tipo_facturacion;
    public $periodicidad;
    public $orden_compra;
    public $dia_frontera;
    public $medio_pago;
    public $forma_pago;
    public $vigente;
    public $grupo_principal;
    public $estado;
    public $cobro_id;
    public $disabled;

    public int $edad_ingreso;
    public int $edad_permanencia;
    public int $edad_permanencia_dias;

    protected $rules = [
        'codigo' => 'required',
        'contratante_rut' => 'required|integer',
        //'contratante_dv' => 'nullable|max:1',
        'contratante_nombre' => 'required|max:150',
        'contratante_apellido' => 'nullable|max:150',
        'contratante_holding' => 'nullable|max:150',
        'intermediario_rut' => 'nullable|integer',
        //'intermediario_dv' => 'nullable|max:1',
        'intermediario_nombre' => 'nullable|max:150',
        'tipo' => 'nullable|max:1',
        'poliza_origen' => 'nullable|max:25',
        'segmento_1' => 'nullable|max:25',
	    'segmento_2' => 'nullable|max:25',
	    'tipo_cobro' => 'required',
	    'tipo_facturacion' => 'required',
        'periodicidad' => 'required',
        'orden_compra' => 'required',
        'dia_frontera' => 'nullable|integer|min:1|max:30',
        'medio_pago' => 'nullable|max:50',
        'forma_pago' => 'nullable|max:50',
        'vigente' => 'nullable|max:10',
        'estado' => 'nullable|max:50',
        'grupo_principal' => 'nullable|max:50',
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
        
        Poliza::create([
                'codigo' => $this->codigo,
                'contratante_rut' => $this->contratante_rut,
                'contratante_dv' => Rut::calcularDigitoVerificador($this->contratante_rut), 
                'contratante_nombre' => $this->contratante_nombre,
                'contratante_apellido' => $this->contratante_apellido,
                'contratante_holding' => $this->contratante_holding,
                'intermediario_rut' => $this->intermediario_rut,
                'intermediario_dv' => Rut::calcularDigitoVerificador($this->intermediario_rut), 
                'intermediario_nombre' => $this->intermediario_nombre,
                'tipo' => $this->tipo, 
                'poliza_origen' => $this->poliza_origen, 
                'segmento_1' => $this->segmento_1,
                'segmento_2' => $this->segmento_2,
                'tipo_cobro' => $this->tipo_cobro,
                'tipo_facturacion' => $this->tipo_facturacion,
                'periodicidad' => $this->periodicidad,
                'orden_compra' => $this->orden_compra,
                'dia_frontera' => $this->dia_frontera,
                'medio_pago' => $this->medio_pago,
                'forma_pago' => $this->forma_pago,
                'vigente' => $this->vigente,
                'estado' => $this->estado,
                'grupo_principal' => $this->grupo_principal,
                'edad_ingreso' => $this->edad_ingreso,
                'edad_permanencia' => $this->edad_permanencia,
                'edad_permanencia_dias' => $this->edad_permanencia_dias,
                'estado_id' => 1,
                'cobro_id' => 1,
                'created_at' => NOW(),
                'updated_at' => NOW()
        ]);

        $this->reset([
            'codigo',
            'contratante_rut',
            'contratante_dv', 
            'contratante_nombre',
            'contratante_apellido',
            'contratante_holding',
            'intermediario_rut',
            'intermediario_dv', 
            'intermediario_nombre',
            'tipo', 
            'poliza_origen', 
            'segmento_1',
            'segmento_2',
            'tipo_cobro',
            'tipo_facturacion',
            'periodicidad',
            'orden_compra',
            'dia_frontera',
            'medio_pago',
            'forma_pago',
            'vigente',
            'estado',
            'edad_ingreso',
            'edad_permanencia',
            'edad_permanencia_dias',            
        ]);

        $this->dispatch('actualizaTable');
        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'La Póliza se agregó correctamente');
    }

    public function render()
    {
        return view('livewire.polizas.polizas-create');
    }
}
