<?php

namespace App\Livewire\Auxiliares;

use App\Models\Auxiliar;
use App\Models\Cobro;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\Locked;

class AuxiliaresCreate extends Component
{

    public $user;

    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $id;
    public $grupo;
    public $titulo;
    public $key;
    public $valor_1;
    public $valor_2;
    public $valor_3;
    public $valor_4;
    public $nominaId;
    public $estado_id;

    public $nominas;

    protected $rules = [
        'grupo' => 'required',
        'titulo' => 'required',
    	'key' => 'required',
    	'valor_1' => 'required',
        //'valor_2' => 'required',
        //'valor_3' => 'required',
    	//'valor_4' => 'required',
        'estado_id' => 'required',
    ];

    public function mount()
    {
        $this->user = Auth::user();
        $this->estado_id = 1;
        $this->nominas = Cobro::where("estado_id", "=", 1)->get();        
    }

    public function create()
    {
        $this->validate($this->rules);

        Auxiliar::create([
            'grupo' => $this->grupo,
            'titulo' => $this->titulo,
            'key' => $this->key,
            'valor_1' => $this->valor_1,
            'valor_2' => $this->valor_2,
            'valor_3' => $this->valor_3,
            'valor_4' => $this->valor_4,
            'auxiliaresable_id' => $this->nominaId,
            'auxiliaresable_type' => 'App\\Models\\Cobro',
            'estado_id' => $this->estado_id,
            'created_at' => NOW(),
            'updated_at' => NOW()
        ]);

        $this->reset([
            'grupo',
            'titulo',
            'key',
            'valor_1',
            'valor_2',
            'valor_3',
            'valor_4',
            'nominaId'
        ]);

        $this->dispatch('actualizaTable');
        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'El nuevo registro de Tabla Auxiliar se agregó correctamente');
    }

    public function render()
    {
        return view('livewire.auxiliares.auxiliares-create');
    }
}
