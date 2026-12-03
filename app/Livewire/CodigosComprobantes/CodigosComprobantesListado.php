<?php

namespace App\Livewire\CodigosComprobantes;

use App\Models\ComprobanteConcepto;
use App\Models\ComprobanteConceptosGrupo;
use App\Models\Estado;
use App\Models\EstadoModulo;
use Livewire\Component;
use Livewire\Attributes\Locked;
use App\Livewire\Concerns\VerificaPermisos;

class CodigosComprobantesListado extends Component
{
    use VerificaPermisos;


    public $comprobantesConceptos;
    public $comprobantesConceptosGrupos;

    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $id;
    public $codigo;
    public $titulo;
    public $estado_id;
    public $cuenta_contable;
    public $cuenta_origen;

    public $disabled;

    public $conceptoIdGrupo;
    public $tituloGrupo;
    public $estadoIdGrupo;

    public $conceptoId;

    protected $rules = [
            'codigo' => 'required',
            'titulo' => 'required',
            'estado_id' => 'required',
            'cuenta_contable' => 'required',
            'cuenta_origen' => 'required'
    ];

    protected $listeners = [
        'actualizaTable' => 'mount'
    ];
    
    public function mount()
    {
        $this->comprobantesConceptos = ComprobanteConcepto::all();
        $this->comprobantesConceptosGrupos = ComprobanteConceptosGrupo::when(!empty($this->conceptoId), fn ($query) => 
                            $query->where("concepto_id", "=", $this->conceptoId)
                        )
                        ->get();        
    }

    public function formActualizar($ide)
    {
        $this->exigirPermiso('configuracion.codigos.comprobantes.modificar'); // SEGURIDAD: permiso verificado en el servidor

        $this->resetValidation();
        $this->disabled = "";

        $Select = ComprobanteConcepto::find($ide);

        $this->id = $Select->id;
        $this->codigo = $Select->codigo;
        $this->titulo = $Select->titulo;
        $this->estado_id = $Select->estado_id;
        $this->cuenta_contable = $Select->cuenta_contable;
        $this->cuenta_origen = $Select->cuenta_origen;
        
        $this->dispatch('abrir-modal');

    }

    public function formVisualizar($ide)
    {

        $this->disabled = "disabled";

        $Select = ComprobanteConcepto::find($ide);

        $this->id = $Select->id;
        $this->codigo = $Select->codigo;
        $this->titulo = $Select->titulo;
        $this->estado_id = $Select->estado_id;
        $this->cuenta_contable = $Select->cuenta_contable;
        $this->cuenta_origen = $Select->cuenta_origen;    

        $this->dispatch('abrir-modal');

    }

    public function actualizar()
    {
        $this->exigirPermiso('configuracion.codigos.comprobantes.modificar'); // SEGURIDAD: permiso verificado en el servidor

        $this->validate($this->rules);

        ComprobanteConcepto::where("id", "=", $this->id)
        ->update([
            'codigo' => $this->codigo,
            'titulo' => $this->titulo,
            'estado_id' => $this->estado_id,
            'cuenta_contable' => $this->cuenta_contable,
            'cuenta_origen' => $this->cuenta_origen,
        ]);

        $this->reset(['id', 'codigo', 'titulo', 'estado_id', 'cuenta_contable', 'cuenta_origen']);

        $this->dispatch('actualizaTable');
        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'El Concepto de Comprobante se actualizó correctamente');

    }

    //Comprobantes Conceptos Grupos

    public function createGrupo()
    {

        ComprobanteConceptosGrupo::create([
            'concepto_id' => $this->conceptoIdGrupo,
            'titulo' => $this->tituloGrupo,
            'estado_id' => $this->estadoIdGrupo,
        ]);

        $this->reset(['conceptoIdGrupo', 'tituloGrupo', 'estadoIdGrupo']);

        $this->dispatch('actualizaTable');
        $this->dispatch('cerrar-modal-em');
        $this->dispatch('alerta', titulo: 'El Grupo de Concepto se creó correctamente');

    }

    public function eliminarGrupo($conceptoId, $titulo, $estadoId)
    {

        ComprobanteConceptosGrupo::where("concepto_id", "=", $conceptoId)->where("titulo", "=", $titulo)->where("estado_id", "=", $estadoId)->delete();

        $this->dispatch('actualizaTable');
        $this->dispatch('cerrar-modal-em');
        $this->dispatch('alerta', titulo: 'El Grupo de Concepto se eliminó correctamente');

    }    

    public function render()
    {
        return view('livewire.codigos-comprobantes.codigos-comprobantes-listado');
    }
}
