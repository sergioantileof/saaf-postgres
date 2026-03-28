<?php

namespace App\Livewire\Cobro;

use App\Models\Cobro;
use App\Models\Comunicacion;
use App\Models\Estado;
use App\Models\Template;
use Livewire\Component;

class ComunicacionTable extends Component
{
    public $cobroId;
    public $comunicaciones;
    public $nomina;

    public $idComunicacion;

    public $cobro_id;
    public $titulo;
    public $tipo;
    public $periodicidad;
    public $accion;    
    public $estado_id;

    protected $listeners = [
        'actualizaCobroComunicacionTable' => 'mount'
    ];

    protected $rules = [
        'titulo' => 'required',
        'tipo' => 'required',
        'periodicidad' => 'required',
        'accion' => 'required',
        'estado_id' => 'required'
    ];

    public function mount()
    {
        $this->comunicaciones = Comunicacion::where("cobro_id", "=", $this->cobroId)->get();
        $this->nomina = Cobro::where("id", "=", $this->cobroId)->first();
    }

    public function formActualizaMedioPago($idComunicacion)
    {

        $comunicacion = Comunicacion::find($idComunicacion);

        $this->idComunicacion = $idComunicacion;
        $this->cobro_id = $comunicacion->cobro_id;
        $this->titulo = $comunicacion->titulo;
        $this->tipo = $comunicacion->tipo;
        $this->periodicidad = $comunicacion->periodicidad;
        $this->accion = $comunicacion->accion;
        $this->estado_id = $comunicacion->estado_id;
        $this->dispatch('abrirModal', id:'modificarCobroComunicacionModal', estado:'show');

    }

    public function modificarCobroComunicacion()
    {

        $this->validate($this->rules);
        Comunicacion::where("id", "=", $this->idComunicacion)
            ->update([
                'cobro_id' => $this->cobro_id,
                'titulo' => $this->titulo,
                'tipo' => $this->tipo,
                'periodicidad' => $this->periodicidad,
                'accion' => $this->accion,
                'estado_id' => $this->estado_id,
            ]);

        $this->reset(['cobro_id', 'titulo', 'idComunicacion']);
        
        $this->dispatch('abrirModal', id:'modificarCobroComunicacionModal', estado:'hide');
        $this->dispatch('alerta', titulo:'La comunicación fue modificada correctamente.');
        $this->mount();

    }

    public function render()
    {
        return view('livewire.cobro.comunicacion-table');
    }
}
