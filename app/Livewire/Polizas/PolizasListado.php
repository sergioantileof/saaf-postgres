<?php

namespace App\Livewire\Polizas;

use App\Helpers\Rut;
use App\Models\Columna;
use App\Models\Poliza;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\Url;
use Livewire\Attributes\Locked;
use App\Livewire\Concerns\VerificaPermisos;

class PolizasListado extends Component
{
    use VerificaPermisos;


    #[Url(as: 'c', except: '')]
    public $codigoF = '';
    #[Url(as: 'r', except: '')]
    public $contratante_rutF = '';
    #[Url(as: 'n', except: '')]
    public $contratante_nombreF = '';

    public $polizas;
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
    public $estado;
    public $grupo_principal;
    public $cobro_id;
    public $disabled;

    public int|null $edad_ingreso;
    public int|null $edad_permanencia;
    public int|null $edad_permanencia_dias;

    protected $rules = [
        //'codigo' => 'required',
        'contratante_rut' => 'required',
        //'contratante_dv' => 'required',
        'contratante_nombre' => 'required',
        //'contratante_holding' => 'required',
        //'intermediario_rut' => 'required',
        //'intermediario_dv' => 'required',
        'intermediario_nombre' => 'required',
        //'tipo' => 'required',
        //'poliza_origen' => 'required',
        //'segmento_1' => 'required',
	    //'segmento_2' => 'required',
	    'tipo_cobro' => 'required',
	    'tipo_facturacion' => 'required',
        'periodicidad' => 'required',
        'orden_compra' => 'required',
        'grupo_principal' => 'nullable|max:50',
        //'dia_frontera' => 'required',
        //'medio_pago' => 'required',
        //'forma_pago' => 'required',
        //'vigente' => 'required',
        //'estado' => 'required',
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
        $this->polizas = Poliza::when(!empty($this->codigoF), fn ($query) => 
                        $query->where("polizas.codigo", "=", $this->codigoF)
                    )
                    ->when(!empty($this->contratante_rutF), fn ($query) => 
                        $query->where("polizas.contratante_rut", "=", $this->contratante_rutF)
                    )
                    ->when(!empty($this->contratante_nombreF), fn ($query) => 
                        $query->where("polizas.contratante_nombre", "LIKE", '%'.$this->contratante_nombreF.'%')
                    )
                    ->get();

    }
    public function updated()
    {
        $this->mount();        
    }

    public function formActualizar($ide)
    {
        $this->exigirPermiso('configuracion.polizas.modificar'); // SEGURIDAD: permiso verificado en el servidor

        $this->disabled = "";
        $polizaSelect = Poliza::find($ide);
        
        $this->id = $polizaSelect->id;
        $this->codigo = $polizaSelect->codigo;
        $this->contratante_rut = $polizaSelect->contratante_rut;
        $this->contratante_dv = $polizaSelect->contratante_dv;
        $this->contratante_nombre = $polizaSelect->contratante_nombre;
        $this->contratante_apellido = $polizaSelect->contratante_apellido;
        $this->contratante_holding = $polizaSelect->contratante_holding;
        $this->intermediario_rut = $polizaSelect->intermediario_rut;
        $this->intermediario_dv = $polizaSelect->intermediario_dv;
        $this->intermediario_nombre = $polizaSelect->intermediario_nombre;
        $this->tipo = $polizaSelect->tipo;
        $this->poliza_origen = $polizaSelect->poliza_origen;
        $this->segmento_1 = $polizaSelect->segmento_1;
	    $this->segmento_2 = $polizaSelect->segmento_2;
	    $this->tipo_cobro = $polizaSelect->tipo_cobro;
	    $this->tipo_facturacion = $polizaSelect->tipo_facturacion;
        $this->periodicidad = $polizaSelect->periodicidad;
        $this->orden_compra = $polizaSelect->orden_compra;
        $this->dia_frontera = $polizaSelect->dia_frontera;
        $this->medio_pago = $polizaSelect->medio_pago;
        $this->forma_pago = $polizaSelect->forma_pago;
        $this->vigente = $polizaSelect->vigente;
        $this->estado = $polizaSelect->estado;
        $this->grupo_principal = $polizaSelect->grupo_principal;        
        $this->cobro_id = $polizaSelect->cobro_id;
        $this->edad_ingreso = $polizaSelect->edad_ingreso;
        $this->edad_permanencia = $polizaSelect->edad_permanencia;
        $this->edad_permanencia_dias = $polizaSelect->edad_permanencia_dias;        

        $this->dispatch('abrir-modal');

    }

    public function formVisualizar($ide)
    {

        $this->disabled = "disabled";
        $polizaSelect = Poliza::find($ide);
        
        $this->id = $polizaSelect->id;
        $this->codigo = $polizaSelect->codigo;
        $this->contratante_rut = $polizaSelect->contratante_rut;
        $this->contratante_dv = $polizaSelect->contratante_dv;
        $this->contratante_nombre = $polizaSelect->contratante_nombre;
        $this->contratante_apellido = $polizaSelect->contratante_apellido;
        $this->contratante_holding = $polizaSelect->contratante_holding;
        $this->intermediario_rut = $polizaSelect->intermediario_rut;
        $this->intermediario_dv = $polizaSelect->intermediario_dv;
        $this->intermediario_nombre = $polizaSelect->intermediario_nombre;
        $this->tipo = $polizaSelect->tipo;
        $this->poliza_origen = $polizaSelect->poliza_origen;
        $this->segmento_1 = $polizaSelect->segmento_1;
	    $this->segmento_2 = $polizaSelect->segmento_2;
	    $this->tipo_cobro = $polizaSelect->tipo_cobro;
	    $this->tipo_facturacion = $polizaSelect->tipo_facturacion;
        $this->periodicidad = $polizaSelect->periodicidad;
        $this->orden_compra = $polizaSelect->orden_compra;
        $this->dia_frontera = $polizaSelect->dia_frontera;
        $this->medio_pago = $polizaSelect->medio_pago;
        $this->forma_pago = $polizaSelect->forma_pago;
        $this->vigente = $polizaSelect->vigente;
        $this->estado = $polizaSelect->estado;
        $this->grupo_principal = $polizaSelect->grupo_principal;
        $this->cobro_id = $polizaSelect->cobro_id;
        $this->edad_ingreso = $polizaSelect->edad_ingreso;
        $this->edad_permanencia = $polizaSelect->edad_permanencia;
        $this->edad_permanencia_dias = $polizaSelect->edad_permanencia_dias;

        $this->dispatch('abrir-modal');

    }

    public function actualizar()
    {
        $this->exigirPermiso('configuracion.polizas.modificar'); // SEGURIDAD: permiso verificado en el servidor
        
        $this->validate($this->rules);

        Poliza::where("id", "=", $this->id)
            ->update([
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
                'edad_ingreso' => $this->edad_ingreso,
                'edad_permanencia' => $this->edad_permanencia,
                'edad_permanencia_dias' => $this->edad_permanencia_dias,
                'grupo_principal' => $this->grupo_principal,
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
            'grupo_principal',
            'edad_ingreso',
            'edad_permanencia',
            'edad_permanencia_dias',
        ]);

        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'La Póliza se actualizó correctamente');
        $this->dispatch('actualizaTable');

    }

    public function render()
    {
        return view('livewire.polizas.polizas-listado');
    }
}
