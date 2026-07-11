<?php

namespace App\Livewire\Contacto;

use App\Models\Contacto;
use Livewire\Attributes\Url;
use Livewire\WithPagination;
use Livewire\Component;

class ContactoActualizaTable extends Component
{
   
    use WithPagination;
   
    public int $empresa_id;
    public int $registrosPaginas = 10;

    #[Url(as: 'v', except: '')]
    public ?string $valor = '';
    #[Url(as: 'n', except: '')]
    public ?string $nombre = '';

    protected $listeners = [
        'actualizaContactoTable' => 'mount'
    ];

    public function filtrar()
    {
        $this->render();
    }

    public function borrarFiltro()
    {
        $this->reset(['valor', 'nombre']);
        $this->render();
    }

    public function render()
    {
        $contactos = Contacto::where("empresa_id", "=", $this->empresa_id)
                ->when(!empty($this->valor), fn ($query) => 
                    $query->where("valor", "LIKE", "%{$this->valor}%")
                )
                ->when(!empty($this->nombre), fn ($query) => 
                    $query->where("nombre", "LIKE", "%{$this->nombre}%")
                )
                ->when(empty($this->valor) && empty($this->nombre), fn ($query) => 
                    $query->where("id", "=", 0)
                )                
                ->orderBy("id", "DESC")
                ->paginate($this->registrosPaginas);

        return view('livewire.contacto.contacto-actualizar-table', compact('contactos'));
    }    

}
