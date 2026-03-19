<?php

namespace App\Livewire\TasasCambios;

use App\Models\Indicadore;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class TasasCambiosCreate extends Component
{

    public $user;

    public $codigo;   
    public $fecha;
    public $valor;

    protected $rules = [
        'codigo' => 'required',
        'fecha' => 'required',
        'valor' => 'required'
    ];

    public function mount()
    {
        $this->user = Auth::user();
        $this->resetValidation();
    }

    public function create()
    {
        $this->validate($this->rules);
        
        $indicador = Indicadore::where("codigo", "=", $this->codigo)->where("fecha", "=", $this->fecha)->first();

        if($indicador)
        {
            $this->dispatch('alerta', titulo: 'Ya existe una tasa de cambio para: Código <strong>' . strtoupper($this->codigo) . '</strong> Fecha <strong>' . $this->fecha .'</strong>', icono:'error');            
        }else
        {
            Indicadore::create(['codigo' => $this->codigo, 'fecha' => $this->fecha, 'valor' => $this->valor]);
            $this->reset(['codigo', 'fecha', 'valor']);
            $this->dispatch('cerrar-modal');
            $this->dispatch('alerta', titulo: 'La Tasa de Cambio se creó correctamente', icono:'success');
            $this->dispatch('actualizaTable');
        }
    }

    public function render()
    {
        return view('livewire.tasascambios.tasas-cambios-create');
    }
}
