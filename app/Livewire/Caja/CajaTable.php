<?php

namespace App\Livewire\Caja;

use App\Models\Caja;
use Illuminate\Support\Facades\Auth;
use Livewire\WithPagination;
use Livewire\Component;

class CajaTable extends Component
{
    use WithPagination;

    public object $user;
    public int $empresa_id;
    public int $registrosPaginas = 20;

    protected $listeners = [
        'actualizaCajaTable' => 'mount'
    ];

    public function mount()
    {
        $this->user = Auth::user();
    }

    public function render()
    {
        $cajas = Caja::where('user_id', $this->user->id)->orderBy("id", "DESC")->paginate($this->registrosPaginas);
        return view('livewire.caja.caja-table', compact('cajas'));
    }

}
