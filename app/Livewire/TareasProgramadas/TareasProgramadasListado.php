<?php

namespace App\Livewire\TareasProgramadas;

use App\Models\TareasProgramada;
use Livewire\Component;
use Livewire\Attributes\Url;
use Livewire\Attributes\Locked;
use App\Livewire\Concerns\VerificaPermisos;

class TareasProgramadasListado extends Component
{
    use VerificaPermisos;


    #[Url(as: 'c', except: '')]
    public $grupoF = '';
    #[Url(as: 'g', except: '')]
    public $comandoF = '';
    #[Url(as: 'e', except: '')]
    public $estadoF = '';
    #[Url(as: 'p', except: '')]
    public $periodicidadF = '';    

    public $gruposExistentes;
    public $periodicidades;
    public $tareas;

    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $id;
    public $comando;
    public $cron;
    public $periodicidad;
    public $grupo;
    public $segundo_plano;
    public $descripcion;
    public $estado_id;
    public $grupo_registrado;
    public $disabled;

    protected $rules = [
        'comando' => ['required', 'max:250'],
        'cron' => ['required', 'max:80'],
        'periodicidad' => ['required', 'max:50'],        
        'segundo_plano' => ['required', 'in:0,1'],
        'grupo' => ['required', 'max:25'],
        'descripcion' => ['required', 'max:255'],
        'estado_id' => ['required'],
    ];

    protected $listeners = [
        'actualizaTable' => 'mount'
    ];
    
    public function mount()
    {
        $this->gruposExistentes = TareasProgramada::select('grupo')->distinct('grupo')->get();
        $this->periodicidades = TareasProgramada::select('periodicidad')->distinct('periodicidad')->get();

        $this->tareas = TareasProgramada::when(!empty($this->comandoF), fn ($query) => 
                        $query->where("tareas_programadas.comando", "LIKE", "%" . $this->comandoF . "%")
                    )
                    ->when(!empty($this->grupoF), fn ($query) => 
                        $query->where("tareas_programadas.grupo", "=", $this->grupoF)
                    )
                    ->when(!empty($this->periodicidadF), fn ($query) => 
                        $query->where("tareas_programadas.periodicidad", "=", $this->periodicidadF)
                    )                    
                    ->when(!empty($this->estadoF), fn ($query) => 
                        $query->where("tareas_programadas.estado_id", "=", $this->estadoF)
                    )
                    ->orderBy("tareas_programadas.id", "desc")
                    ->get();

    }

    public function updated()
    {
        $this->mount();        
    }

    public function borrarFiltros()
    {
        $this->reset(['comandoF', 'grupoF', 'estadoF']);
        $this->mount();
    }    

    public function formActualizar($ide)
    {
        $this->exigirPermiso('configuracion.lateral.tareas.programadas.modificar'); // SEGURIDAD: permiso verificado en el servidor

        $this->disabled = "";
        $Select = TareasProgramada::find($ide);
        $this->id = $Select->id;
        $this->comando = $Select->comando;
        $this->cron = $Select->cron;
        $this->periodicidad = $Select->periodicidad;
        $this->segundo_plano = $Select->segundo_plano;
        $this->grupo = $Select->grupo;
        $this->descripcion = $Select->descripcion;
        $this->estado_id = $Select->estado_id;
        $this->dispatch('abrir-modal');

    }

    public function formVisualizar($ide)
    {

        $this->disabled = "disabled";
        $Select = TareasProgramada::find($ide);
        $this->id = $Select->id;
        $this->comando = $Select->comando;
        $this->cron = $Select->cron;
        $this->periodicidad = $Select->periodicidad;
        $this->segundo_plano = $Select->segundo_plano;
        $this->grupo = $Select->grupo;
        $this->descripcion = $Select->descripcion;
        $this->estado_id = $Select->estado_id;
        $this->dispatch('abrir-modal');

    }

    public function actualizar()
    {
        $this->exigirPermiso('configuracion.lateral.tareas.programadas.modificar'); // SEGURIDAD: permiso verificado en el servidor
        
        $this->validate($this->rules);

        TareasProgramada::where("id", "=", $this->id)
            ->update([
                'comando' => trim($this->comando),
                'cron' => trim($this->cron),
                'periodicidad' => trim($this->periodicidad),
                'segundo_plano' => trim($this->segundo_plano),
                'grupo' => trim($this->grupo),
                'descripcion' => trim($this->descripcion),
                'estado_id' => trim($this->estado_id),
                'updated_at' => NOW()
        ]);

        $this->reset([
            'comando',
            'cron',
            'periodicidad',
            'segundo_plano',
            'grupo',
            'descripcion',
            'estado_id',
        ]);

        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'La tarea Programada se actualizó con éxito');
        $this->mount();        
    }

    public function render()
    {
        return view('livewire.tareas-programadas.tareas-programadas-listado');
    }
}
