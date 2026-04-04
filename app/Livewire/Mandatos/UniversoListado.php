<?php

namespace App\Livewire\Mandatos;

use App\Models\UniversoMandato;
use Livewire\Attributes\Url;
use Livewire\Component;

class UniversoListado extends Component
{
    #[Url(as: 'i', except: NULL)]
    public string|null $identificador = NULL;

    protected $rules = [
        'identificador' => 'required'
    ];

    public function filtrarMandato()
    {
        $this->validate($this->rules);

        $this->identificador = ltrim($this->identificador, "0");
    
        $this->render();
    
    }

    public function resetearFiltro()
    {

        $this->reset(['identificador']);

        $this->render();

    }

    public function render()
    {
        $universos = UniversoMandato::when(!empty($this->identificador), fn ($query) => 
                                    $query->where("identificador", "LIKE", "%". $this->identificador . "%")
                                )
                                ->when(empty($this->identificador), fn ($query) => 
                                    $query->where("id", "=", "0")
                                )
                                ->orderBy("fecha_activacion", "desc")
                                ->get();
        $totalRegistros = $universos->count();

        return view('livewire.mandatos.universo-listado', compact('universos', 'totalRegistros'));
    }
}
