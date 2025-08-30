<?php

namespace App\Livewire\Templates;

use App\Models\Cobro;
use App\Models\Template;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class TemplatesListado extends Component
{
    public $id;

    public $templates;
    public $nominas;

    public $tipo;
    public $nombre;
    public $observacion;
    public $origen_contenido;
    public $texto;
    public $cobro_id;
    public $user_id;
    public $estado_id;

    protected $rules = [
        'tipo' => 'required',
        'nombre' => 'required',
        'observacion' => 'required',
        'origen_contenido' => 'required',
        'texto' => 'required',
        'cobro_id' => 'required', 
        'estado_id' => 'required',
    ];

    protected $listeners = [
        'actualizaTable' => 'mount'
    ];
    
    public function mount()
    {
        $this->templates = Template::all();
        $user = Auth::user();
        $this->user_id = $user->id; 
        $this->nominas = Cobro::all();
        $this->estado_id = 1;
    }

    public function formActualizar($id)
    {

        $template = Template::find($id);

        $this->id = $id;
        $this->tipo = $template->tipo;
        $this->nombre = $template->nombre;
        $this->observacion = $template->observacion;
        $this->origen_contenido = $template->origen_contenido;
        $this->texto = $template->texto;
        $this->cobro_id = $template->cobro_id;
        $this->estado_id = $template->estado_id;

        $this->dispatch('modal', id:'formModificarModal', estado:'show');

    }

    public function procesoActualizar()
    {

        $this->validate($this->rules);

        Template::where("id", "=", $this->id)
            ->update([
                'tipo' => $this->tipo,
                'nombre' => $this->nombre,
                'observacion' => $this->observacion,
                'origen_contenido' => $this->origen_contenido,
                'texto' => $this->texto,
                'cobro_id' => $this->cobro_id,
                'user_id' => $this->user_id,
                'estado_id' => $this->estado_id
            ]);

        $this->reset(['tipo', 'nombre', 'observacion', 'origen_contenido', 'texto', 'cobro_id', 'user_id', 'estado_id']);
        $this->dispatch('modal', id:'formModificarModal', estado:'hide');
        $this->dispatch('alerta', titulo: 'El Template fue actualizado correctamente.');
        $this->mount();

    }

    public function render()
    {
        return view('livewire.templates.templates-listado');
    }

}
