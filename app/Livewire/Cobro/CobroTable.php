<?php

namespace App\Livewire\Cobro;

use App\Models\Cobro;
use Livewire\Attributes\Url;
use Livewire\WithPagination;
use Livewire\Component;

class CobroTable extends Component
{
    use WithPagination;

    public int $empresa_id;
    public int $registrosPaginas = 10;

    #[Url(as: 't', except: '')]
    public ?string $titulo = '';

    protected $listeners = [
        'actualizaUserTable' => 'mount'
    ];

    public function render()
    {
        $nominas = Cobro::when(!empty($this->titulo), fn ($query) => 
                    $query->where("titulo", "LIKE", "%{$this->titulo}%")
                )
                ->orderBy("id", "DESC")
                ->paginate($this->registrosPaginas);

        return view('livewire.cobro.cobro-table', compact('nominas'));
    }

}
