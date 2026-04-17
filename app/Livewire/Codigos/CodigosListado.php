<?php

namespace App\Livewire\Codigos;

use App\Models\Codigo;
use Livewire\Component;

class CodigosListado extends Component
{

    public object $codigos;

    public string $codigo;
    public string $titulo;
    public string $grupo;
    public string $final;

    protected $rules = [
        'codigo' => 'required',
        'titulo' => 'required',
        'grupo' => 'required',
        'final' => 'required'
    ];

    protected $listeners = [
        'actualizaTable' => 'mount'
    ];
    
    public function mount()
    {
        $this->codigos = Codigo::get();

    }

    public function formActualizar($codigo, $grupo)
    {

        $codigoSele = Codigo::where("codigos.codigo", "=", $codigo)->where("codigos.grupo", "=", $grupo)->first();

        $this->codigo = $codigoSele->codigo;
        $this->titulo = $codigoSele->titulo;
        $this->grupo = $codigoSele->grupo;
        $this->final = $codigoSele->final;

        $this->dispatch('abrir-modal');

    }

    public function actualizar()
    {
        
        $this->validate($this->rules);

        Codigo::where("codigo", "=", $this->codigo)->where("grupo", "=", $this->grupo)
            ->update([
                'titulo' => trim($this->titulo), 
                'final' => ($this->final == 'Si') ? true : false 
            ]);

        $this->reset([
            'codigo',
            'titulo',
            'grupo',
            'final'
        ]);

        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'El Código se actualizó correctamente');
        $this->dispatch('actualizaTable');

    }

    public function eliminar($codigo, $grupo)
    {
        
        Codigo::where("codigo", "=", $codigo)->where("grupo", "=", $grupo)->delete();
        $this->dispatch('alerta', titulo: 'El Código se eliminó correctamente');
        $this->dispatch('actualizaTable');

    }    

    public function render()
    {
        return view('livewire.codigos.codigos-listado');
    }
}
