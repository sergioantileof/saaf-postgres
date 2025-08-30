<?php

namespace App\Livewire\Requerimientos;

use App\Models\EmailBandeja;
use App\Models\RequerimientoCategoria;
use Livewire\Component;

class RequerimientoAdminCreate extends Component
{
    public $titulo;
    public $bandeja_email_id;
    public $estado_id = 1;

    public $bandejas;

    protected $rules = [
            'titulo' => 'required',
            'bandeja_email_id' => 'required'
    ];

    public function create()
    {
        $this->validate($this->rules);

        RequerimientoCategoria::create([
            'titulo' => $this->titulo,
            'bandeja_email_id' => $this->bandeja_email_id,
            'estado_id' => $this->estado_id
        ]);

        $this->reset(['titulo', 'bandeja_email_id']);

        $this->dispatch('actualizaTable');
        $this->dispatch('actualizaSub');
        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'La nueva Categoría fue registrada con éxito.');
    }

    public function mount()
    {
        $this->bandejas = EmailBandeja::all();
    }

    public function render()
    {
        return view('livewire.requerimientos.requerimiento-admin-create');
    }
}
