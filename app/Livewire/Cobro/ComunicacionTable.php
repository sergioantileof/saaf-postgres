<?php

namespace App\Livewire\Cobro;

use App\Models\Cobro;
use App\Models\CobroComunicacion;
use App\Models\Estado;
use App\Models\Template;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ComunicacionTable extends Component
{
    public $cobroId;
    public $nomina;
    public $nominas;
    public $templates;
    public $comunicaciones;
    public $estados;

    public $idComunicacion;
    public $cobro_id;
    public $template_id;
    public $tipo;
    public $evento;
    public $secuencia;
    public $tiempo;
    public $observacion;
    public $estado_id;
    public $user_id;

    protected $listeners = [
        'actualizaCobroComunicacionTable' => 'mount'
    ];

    protected $rules = [
        'cobro_id' => 'required',
        'template_id' => 'required',
        'tipo' => 'required',
        'evento' => 'required',
        'secuencia' => 'required',
        'tiempo' => 'required'
    ];

    public function mount()
    {

        $user = Auth::user();
        $this->user_id = $user->id;
        $this->estado_id = 1;
        $this->nomina = Cobro::find($this->cobroId);
        $this->nominas = Cobro::all();
        $this->comunicaciones = CobroComunicacion::where("cobro_id", "=", $this->cobroId)->get();
        $this->templates = Template::where("estado_id", "=", 1)->get();
        $this->estados = Estado::leftJoin("estado_modulos", "estado_modulos.estado_id", "estados.id")->select("estados.id", "estados.titulo")
                                ->where("estado_modulos.modulo", "general")->get();

    }

    public function formActualizaMedioPago($idComunicacion)
    {
        $comunicacion = CobroComunicacion::find($idComunicacion);

        $this->idComunicacion = $idComunicacion;

        $this->cobro_id = $comunicacion->cobro_id;
        $this->template_id = $comunicacion->template_id;
        $this->tipo = $comunicacion->tipo;
        $this->evento = $comunicacion->evento;
        $this->secuencia = $comunicacion->secuencia;
        $this->tiempo = $comunicacion->tiempo;
        $this->observacion = $comunicacion->observacion;
        $this->estado_id = $comunicacion->estado_id;

        $this->dispatch('abrirModal', id:'modificarCobroComunicacionModal', estado:'show');
    }

    public function modificarCobroComunicacion()
    {

        $this->validate($this->rules);
        /*
        $medioPagoA = ClienteMedioPago::where("id", "<>", $this->idMedioPago)
                                        ->where("cliente_id", "=", $this->cliente_id)
                                        ->where("medio_pago_id", "=", $this->medio_pago_id)
                                        ->count();

        $medioPagoB = ClienteMedioPago::where("id", "<>", $this->idMedioPago)
                                        ->where("cliente_id", "=", $this->cliente_id)
                                        ->where("secuencia", "=", $this->secuencia)
                                        ->count();

        if($medioPagoA >= 1){

            $this->dispatch('alerta', titulo:'Ya existe el medio de pago, favor selecciona otro.');

        }elseif($medioPagoB >= 1){

            $this->dispatch('alerta', titulo:'Ya existe la secuencia, favor selecciona otra.');

        }elseif(($medioPagoA == 0) && ($medioPagoB == 0)){
        */
            CobroComunicacion::where("id", "=", $this->idComunicacion)
                ->update([
                    'cobro_id' => $this->cobro_id,
                    'template_id' => $this->template_id,
                    'tipo' => $this->tipo,
                    'evento' => $this->evento,
                    'secuencia' => $this->secuencia,
                    'tiempo' => $this->tiempo,
                    'observacion' => $this->observacion,
                    'estado_id' => $this->estado_id,
                    'updated_at' => NOW()
                ]);

            $this->reset(['cobro_id', 'template_id', 'tipo', 'evento', 'secuencia', 'tiempo', 'observacion']);
            
            $this->dispatch('abrirModal', id:'modificarCobroComunicacionModal', estado:'hide');
            $this->dispatch('alerta', titulo:'La comunicación fue modificada correctamente.');
            $this->mount();

        //}

    }

    public function render()
    {
        return view('livewire.cobro.comunicacion-table');
    }
}
