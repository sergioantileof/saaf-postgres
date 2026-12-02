<?php

namespace App\Livewire\Auditorias;

use App\Models\Auditoria;
use App\Models\Cobro;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\Locked;

class AuditoriasCreate extends Component
{

    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $id;
    public $titulo;
    public $tipo;
    public $estado_id;
    public $cobro_id;
    public $user_id;
    public $created_at;
    public $updated_at;

    public $disabled;

    public $nominas = Cobro::class;
    public $user = Auth::class;

    protected $rules = [
        'titulo' => ['required', 'min:5', 'max:100'],
        'tipo' => ['required'],
        'estado_id' => ['required'],
        'cobro_id' => ['required']      
    ];

    public function mount()
    {
        $this->user = Auth::user();
        $this->nominas = Cobro::all();
    }

    public function create()
    {
        
        $this->validate($this->rules);

        Auditoria::create([
                'titulo' => $this->titulo,
                'tipo' => $this->tipo,
                'estado_id' => $this->estado_id,
                'cobro_id' => $this->cobro_id,
                'user_id' => $this->user->id,  
                'created_at' => NOW(),
                'updated_at' => NOW()
        ]);

        $this->reset([
            'titulo',
            'tipo',
            'estado_id', 
            'cobro_id'
        ]);

        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'La Auditoría se creó correctamente');
        $this->dispatch('actualizaTable');

    }

    public function render()
    {
        return view('livewire.auditorias.auditorias-create');
    }
}
