<?php

namespace App\Livewire\RendicionRecaudadores;

use App\Models\Cobro;
use App\Models\Disco;
use App\Models\Recaudador;
use App\Models\RendicionRecaudador;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class RendicionRecaudadorCreate extends Component
{
    public $open = false;

    public $user;
    public $recaudadores;
    public $discos;
    public $nominas;
    
    public $recaudador_id;
    public $disco_id;
    public $titulo;
    public $archivo;
    public $formato;
    public $delimitador;
    public $fila_inicio;
    public $observacion;
    public $estado_id;
    public $user_id;
    public $key_agenda_proceso;
    public $union;
    public $validacion;
    public $genera_rendicion;
    public $cobro_id;

    protected $rules = [
        'recaudador_id' => ['required'],
        'disco_id' => ['required'],
        'titulo' => ['required', 'max:100'],
        'observacion' => ['max:100'],
        'archivo' => ['required'],
        'formato' => ['required'],
        'delimitador' => ['required'],
        'fila_inicio' => ['required'],
        'cobro_id' => ['required'],
        'union' =>  ['required'],
        'validacion' =>  ['required'],
        'genera_rendicion' =>  ['required'],
        'key_agenda_proceso' =>  ['required'],
        ];

    public function mount()
    {
        $this->nominas = Cobro::where("estado_id", "=", 1)->orderBy("titulo", "asc")->get();
        $this->user = Auth::user();
        $this->recaudadores = Recaudador::all();
        $this->discos = Disco::all();
        $this->estado_id = 1;
        $this->user_id = $this->user->id;

    }

    public function render()
    {
        return view('livewire.rendicion-recaudadores.rendicion-recaudador-create');
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);    
    }

    public function createCobro()
    {

        $this->validate($this->rules);

        RendicionRecaudador::create([

            'recaudador_id' => $this->recaudador_id,
            'disco_id' => $this->disco_id,
            'titulo' => $this->titulo,
            'archivo' => ($this->archivo == '0') ? NULL : $this->archivo,
            'formato' => $this->formato,
            'delimitador' => $this->delimitador,
            'fila_inicio' => $this->fila_inicio,
            'observacion' => $this->observacion,
            'key_agenda_proceso' => $this->key_agenda_proceso,
            'union' => $this->union,
            'validacion' => $this->validacion,
            'genera_rendicion' => $this->genera_rendicion,
            'cobro_id' => $this->cobro_id,
            'estado_id' => $this->estado_id,
            'user_id' => $this->user_id,
            'created_at' => NOW(),
            'updated_at' => NOW(),
        ]);

        $this->reset(['recaudador_id', 'disco_id', 'titulo', 'archivo', 'formato', 'delimitador', 'fila_inicio', 'observacion', 'key_agenda_proceso', 'union', 'validacion', 'genera_rendicion', 'cobro_id']);
        $this->dispatch('actualizaCobroTable');
        $this->dispatch('cerrar-modal', 'mensaje');
        $this->dispatch('alerta', titulo:'La rendición para el recaudador se agregó correctamente', icono:'success');
    }
}
