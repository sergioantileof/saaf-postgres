<?php

namespace App\Livewire\Bitacora;

use App\Models\BitacoraProceso;
use Illuminate\Support\Facades\Auth;
use Livewire\WithPagination;
use Livewire\Component;

class BitacoraProcesoTable extends Component
{
  
    use WithPagination;

    public object $user;
    public int $empresa_id;
    public int $registrosPaginas = 30;

    protected $listeners = [
        'actualizaUserTable' => 'mount'
    ];

    public function mount()
    {
        $this->user = Auth::user();
    }

    public function render()
    {
        $bitacoraProcesos = BitacoraProceso::orderBy("id", "DESC")->paginate($this->registrosPaginas);
        return view('livewire.bitacora_proceso.bitacora-proceso-table', compact('bitacoraProcesos'));
    }        

}
