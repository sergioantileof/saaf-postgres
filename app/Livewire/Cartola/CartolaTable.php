<?php

namespace App\Livewire\Cartola;

use App\Models\Banco;
use App\Models\Cartola;
use Livewire\Attributes\Url;
use Livewire\WithPagination;
use Livewire\Component;

class CartolaTable extends Component
{

    use WithPagination;

    public int $empresa_id;
    public int $registrosPaginas = 20;
    public object $bancos;
    
    #[Url(as: 'b', except: '')]
    public ?string $banco = '';

    #[Url(as: 'c', except: '')]
    public ?string $cuenta = '';  

    protected $listeners = [
        'actualizaUserTable' => 'mount'
    ];

    public function mount()
    {
        $this->bancos = Banco::orderBy("abreviado", "asc")->get();
    }

    public function render()
    {
        $cartolas = Cartola::where('empresa_id', $this->empresa_id)
                ->when(!empty($this->banco), fn ($query) => 
                    $query->where("banco_id", "=", $this->banco)
                )
                ->when(!empty($this->cuenta), fn ($query) => 
                    $query->where("cta_cte", "LIKE", "%{$this->cuenta}%")
                )
                ->orderBy("id", "ASC")
                ->paginate($this->registrosPaginas);

        return view('livewire.cartola.cartola-table', compact('cartolas'));
    }

}
