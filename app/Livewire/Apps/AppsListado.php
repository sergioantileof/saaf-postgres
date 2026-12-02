<?php

namespace App\Livewire\Apps;

use App\Models\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;
use Livewire\Component;
use Livewire\Attributes\Locked;

class AppsListado extends Component
{

    public $appsLabels;
    public $user;

    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $id;
    public $titulo;
    public $tipo;
    public $campo_key;
    public $campo_valores;
    public $key;
    public $valor;
    public $url;
    public $estadoId;

    public $var0 = [];
    public $var1 = [];
    public $var2 = [];

    protected $rules = [
        'titulo' => 'required',
        'valor' => 'required',
        'campo_key' => 'required',
        'campo_valores' => 'required',
        'tipo' => 'required',
        'campos' => 'required',
        'estadoId' => 'required'
    ];

    protected $listeners = [
        'actualizaTable' => 'mount'
    ];
    
    public function mount()
    {
        $this->appsLabels = App::all();
        $this->user = Auth::user();
    }

    public function formActualizar($ide)
    {
        $appSelect = App::find($ide);
        $this->id = $appSelect->id;
        $this->titulo = $appSelect->titulo;
        $this->tipo = $appSelect->tipo;
        $this->url = $appSelect->url;
        $this->campo_valores = !empty($appSelect->campo_valores) ? explode(',', $appSelect->campo_valores) : NULL;

        if(($this->tipo == 'json-n-0') || ($this->tipo == 'json-n-1') || ($this->tipo == 'json-n-2')){

            $this->valor = json_decode($appSelect->valor);

        }if(($this->tipo == 'unico')){

            $this->valor = $appSelect->valor;
        
        }
        
        $this->dispatch('abrir-modal');
    }

    public function render()
    {
        return view('livewire.apps.apps-listado');
    }
}
