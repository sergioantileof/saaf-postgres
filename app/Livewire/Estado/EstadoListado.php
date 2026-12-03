<?php

namespace App\Livewire\Estado;

use App\Models\Estado;
use App\Models\EstadoModulo;
use Livewire\Component;
use Livewire\Attributes\Locked;
use App\Livewire\Concerns\VerificaPermisos;

class EstadoListado extends Component
{
    use VerificaPermisos;

    public $estados;
    public $estadoModulos;

    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $id;
    public $titulo;

    public $disabled;

    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $idEM;
    public $moduloEM;
    public $colorEM;
    public $estado_idEM;

    public $moduloFiltro;

    protected $rules = [
            'titulo' => 'required'
    ];

    protected $rulesME = [
                'estado_idEM' => 'required',
                'moduloEM' => 'required',
                'colorEM' => 'required'
    ];

    protected $mensajesME = [
        'estado_idEM.required' => 'Obligatorio',
        'moduloEM.required' => 'Obligatorio',
        'colorEM.required' => 'Obligatorio'
    ];

    protected $listeners = [
        'actualizaTable' => 'mount'
    ];
    
    public function mount()
    {
        $this->estados = Estado::all();
    }

    public function formActualizar($ide)
    {
        $this->exigirPermiso('configuracion.estados.editar'); // SEGURIDAD: permiso verificado en el servidor

        $this->resetValidation();
        $this->disabled = "";
        $Select = Estado::find($ide);

        $this->id = $Select->id;
        $this->titulo = $Select->titulo;
        
        $this->dispatch('abrir-modal');

    }

    public function formVisualizar($ide)
    {

        $this->disabled = "disabled";
        $Select = Estado::find($ide);

        $this->id = $Select->id;
        $this->titulo = $Select->titulo;    

        $this->dispatch('abrir-modal');

    }

    public function actualizar()
    {
        $this->exigirPermiso('configuracion.estados.editar'); // SEGURIDAD: permiso verificado en el servidor

        $this->validate($this->rules);

        Estado::where("id", "=", $this->id)
        ->update([
            'titulo' => $this->titulo,
        ]);

        $this->reset(['id', 'titulo']);

        $this->dispatch('actualizaTable');
        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'El Estado se actualizó correctamente');

    }

    public function formActualizarEstadoModulo($ide)
    {
        $this->exigirPermiso('configuracion.estados.modulos.editar'); // SEGURIDAD: permiso verificado en el servidor

        $this->resetValidation();
        $this->disabled = "";
        $Select = EstadoModulo::find($ide);

        $this->idEM = $Select->id;
        $this->estado_idEM = $Select->estado_id;
        $this->moduloEM = $Select->modulo;
        $this->colorEM = $Select->color;
        
        $this->dispatch('abrir-modal-em');

    }

    public function formVisualizarEstadoModulo($ide)
    {

        $this->disabled = "disabled";
        $Select = EstadoModulo::find($ide);

        $this->idEM = $Select->id;
        $this->estado_idEM = $Select->estado_id;
        $this->moduloEM = $Select->modulo;
        $this->colorEM = $Select->color;   

        $this->dispatch('abrir-modal-em');

    }

    public function actualizarEstadoModulo()
    {
        $this->exigirPermiso('configuracion.estados.modulos.editar'); // SEGURIDAD: permiso verificado en el servidor
        $this->validate($this->rulesME, $this->mensajesME);

        EstadoModulo::where("id", "=", $this->idEM)
        ->update([
            'estado_id' => $this->estado_idEM,
            'modulo' => $this->moduloEM,
            'color' => $this->colorEM
        ]);

        $this->reset(['idEM', 'estado_idEM', 'moduloEM', 'colorEM']);

        $this->dispatch('actualizaTable');
        $this->dispatch('cerrar-modal-em');
        $this->dispatch('alerta', titulo: 'El Estado Módulo se actualizó correctamente');

    }

    public function render()
    {
                $this->estadoModulos = EstadoModulo::when(!empty($this->moduloFiltro), fn ($query) => 
                                    $query->where("modulo", "=", $this->moduloFiltro)
                                )
                                ->get();
        return view('livewire.estado.estado-listado');
    }
}
