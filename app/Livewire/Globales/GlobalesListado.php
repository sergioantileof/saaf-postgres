<?php

namespace App\Livewire\Globales;

use App\Models\ConfiguracionesGlobal;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\Locked;
use App\Livewire\Concerns\VerificaPermisos;

class GlobalesListado extends Component
{
    use VerificaPermisos;


    public $confiGlobales;
    public $user;

    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $id;
    public $grupo;
    public $subgrupo;
    public $tipo_dato;
    public $titulo;
    public $atributo;
    public $valor;
    public $valor_posible;

    protected $rules = [
        'tipo_dato' => ['required', 'in:text,number,array,date,boolean,textArray,keyArray'],
        'titulo' => ['required', 'max:100'],
        'valor' => ['required', 'max:255'],
        'valor_posible' => ['nullable', 'max:255']
    ];

    protected $listeners = [
        'actualizaTable' => 'mount'
    ];
    
    public function mount()
    {
        $this->user = Auth::user();
        $this->confiGlobales = ConfiguracionesGlobal::orderBy("id", "asc")->get();
    }

    public function formActualizar($ide)
    {
        $this->exigirPermiso('configuracion.lateral.globales.modificar'); // SEGURIDAD: permiso verificado en el servidor

        $ConfiGlobalSele = ConfiguracionesGlobal::find($ide);
        $this->id = $ConfiGlobalSele->id;
        $this->tipo_dato = $ConfiGlobalSele->tipo_dato;
        $this->titulo = $ConfiGlobalSele->titulo;
        $this->valor = $ConfiGlobalSele->valor;
        $this->valor_posible = $ConfiGlobalSele->valor_posible;

        $this->dispatch('abrir-modal');

    }

    public function formActualizarPassword($ide)
    {
        $this->id = $ide;
        $this->dispatch('abrir-modal-pass');
    }

    public function actualizar()
    {
        $this->exigirPermiso('configuracion.lateral.globales.modificar'); // SEGURIDAD: permiso verificado en el servidor
        
        $this->validate($this->rules);

        ConfiguracionesGlobal::where("id", "=", $this->id)->update([
            'tipo_dato' => trim($this->tipo_dato),
            'titulo' => trim($this->titulo),
            'valor' => trim($this->valor),
            'valor_posible' => trim($this->valor_posible)
        ]);

        $this->reset([
            'id',
            'tipo_dato',
            'titulo',
            'valor',
            'valor_posible'  
        ]);

        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'La Configuración Global se actualizó correctamente');
        $this->dispatch('actualizaTable');

    }

    public function render()
    {
        return view('livewire.globales.globales-listado');
    }
}
