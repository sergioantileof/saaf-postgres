<?php

namespace App\Livewire\Empresa;

use App\Models\Empresa;
use Livewire\Attributes\Url;
use Livewire\WithPagination;
use Livewire\Component;

class EmpresaTable extends Component
{

    use WithPagination;

    public int $registrosPaginas = 30;

    #[Url(as: 'rz', except: '')]
    public ?string $razon_social = '';

    #[Url(as: 'r', except: NULL)]
    public ?int $rut = NULL;

    protected $listeners = [
        'actualizaTable' => 'mount'
    ];

    public function render()
    {
        $empresas = Empresa::when(!empty($this->razon_social), fn ($query) => 
                    $query->where("razon_social", "LIKE", "%{$this->razon_social}%")
                )
                ->when(!empty($this->descripcion), fn ($query) => 
                    $query->where("descripcion", "LIKE", "%{$this->descripcion}%")
                )
                ->when(!empty($this->modulo), fn ($query) => 
                    $query->where("modulo", "LIKE", "%{$this->modulo}%")
                )
                ->orderBy("id", "ASC")
                ->paginate($this->registrosPaginas);

        return view('livewire.empresa.empresa-table', compact('empresas'));
    }

}
