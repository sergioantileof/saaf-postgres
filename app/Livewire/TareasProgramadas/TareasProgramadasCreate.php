<?php

namespace App\Livewire\TareasProgramadas;

use App\Models\TareasProgramada;
use Livewire\Component;

class TareasProgramadasCreate extends Component
{

    public $gruposExistentes;
    public $comando;
    public $cron;
    public $periodicidad;
    public $grupo;
    public $segundo_plano;
    public $descripcion;
    public $estado_id;
    public $grupo_registrado;

    protected $rules = [
        'comando' => ['required', 'max:250'],
        'cron' => ['required', 'max:80'],
        'periodicidad' => ['required', 'max:50'],        
        'segundo_plano' => ['required', 'in:0,1'],
        'grupo' => ['required_if:grupo_registrado,null', 'max:25'],
        'descripcion' => ['required', 'max:255'],
        'estado_id' => ['required'],
    ];

    public function mount()
    {
        $this->estado_id = 2;
        $this->gruposExistentes = TareasProgramada::select('grupo')->distinct('grupo')->get();
        $this->resetValidation();
    }

    public function create()
    {
        $this->validate($this->rules);

        TareasProgramada::create([
            'comando' => trim($this->comando),
            'cron' => trim($this->cron),
            'periodicidad' => trim($this->periodicidad),
            'segundo_plano' => trim($this->segundo_plano),
            'grupo' => (!empty($this->grupo)) ? trim($this->grupo) : trim($this->grupo_registrado),
            'descripcion' => trim($this->descripcion),
            'estado_id' => trim($this->estado_id),
            'created_at' => NOW(),
            'updated_at' => NOW()
        ]);

        $this->reset([
            'comando',
            'cron',
            'periodicidad',
            'segundo_plano',
            'grupo',
            'descripcion'
        ]);

        $this->dispatch('actualizaTable');
        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'La tarea Programada se creó con éxito');
        $this->mount();  
    }

    public function render()
    {
        return view('livewire.tareas-programadas.tareas-programadas-create');
    }
}
