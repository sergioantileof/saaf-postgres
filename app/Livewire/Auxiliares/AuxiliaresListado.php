<?php

namespace App\Livewire\Auxiliares;

use App\Models\Auxiliar;
use App\Models\Cobro;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\Locked;
use App\Livewire\Concerns\VerificaPermisos;

class AuxiliaresListado extends Component
{
    use VerificaPermisos;


    public $auxiliares;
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
    public $nominaIdMod;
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

    protected $listeners = [
        'actualizaTable' => 'mount'
    ];
    
    public function mount()
    {
        $this->auxiliares = Auxiliar::all();
        $this->user = Auth::user();
        $this->nominas = Cobro::where("estado_id", "=", 1)->get();
    }

    public function formActualizar($ide)
    {
        $this->exigirPermiso('configuracion.columnas.modificar'); // SEGURIDAD: permiso verificado en el servidor

        $auxiliar = Auxiliar::find($ide);

        $this->id = $auxiliar->id;
        $this->grupo = $auxiliar->grupo;
        $this->titulo = $auxiliar->titulo;
        $this->key = $auxiliar->key;
        $this->valor_1 = $auxiliar->valor_1;
        $this->valor_2 = $auxiliar->valor_2;
        $this->valor_3 = $auxiliar->valor_3;
        $this->valor_4 = $auxiliar->valor_4;
        $this->nominaIdMod = $auxiliar->auxiliaresable_id;
        $this->estado_id = $auxiliar->estado_id;

        $this->dispatch('abrir-modal');

    }

    public function actualizar()
    {
        $this->exigirPermiso('configuracion.columnas.modificar'); // SEGURIDAD: permiso verificado en el servidor
        
        $this->validate($this->rules);

        Auxiliar::where("id", "=", $this->id)->update([
            'grupo' => $this->grupo,
            'titulo' => $this->titulo,
            'key' => $this->key,
            'valor_1' => $this->valor_1,
            'valor_2' => $this->valor_2,
            'valor_3' => $this->valor_3,
            'valor_4' => $this->valor_4,
            'auxiliaresable_id' => $this->nominaIdMod,
            'estado_id' => $this->estado_id,
            'created_at' => NOW(),
            'updated_at' => NOW()
        ]);

        $this->reset([
            'id',
            'grupo',
            'titulo',
            'key',
            'valor_1',
            'valor_2',
            'valor_3',
            'valor_4',
            'nominaIdMod',
            'estado_id'
        ]);

        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'El registro en Tabla Auxiliar se actualizó correctamente');
        $this->dispatch('actualizaTable');

    }

    public function render()
    {
        return view('livewire.auxiliares.auxiliares-listado');
    }
}
