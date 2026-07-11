<?php

namespace App\Livewire\Contacto;

use App\Models\Contacto;
use Livewire\Attributes\Url;
use Livewire\WithPagination;
use Livewire\Component;

class ContactoTable extends Component
{

    use WithPagination;
   
    public int $cliente_id;
    public int $registrosPaginas = 10;

    #[Url(as: 'v', except: '')]
    public ?string $valor = '';

    protected $listeners = [
        'actualizaContactoTable' => 'mount'
    ];

    public function render()
    {
        $contactos = Contacto::where("cliente_id", "=", $this->cliente_id)
                ->when(!empty($this->valor), fn ($query) => 
                    $query->where("valor", "LIKE", "%{$this->valor}%")
                )
                ->orderBy("id", "DESC")
                ->paginate($this->registrosPaginas);

        return view('livewire.contacto.contacto-table', compact('contactos'));
    }

}
