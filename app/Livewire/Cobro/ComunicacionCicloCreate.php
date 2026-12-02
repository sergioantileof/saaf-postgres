<?php

namespace App\Livewire\Cobro;

use App\Models\ComunicacionesCiclo;
use App\Models\Template;
use Livewire\Component;
use Livewire\Attributes\Locked;

class ComunicacionCicloCreate extends Component
{

    public $templates;
    public $comunicacionesCiclos;

    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $comunicacionId;
    public $metodo;
    public $accion;
    public $secuencia;
	public $evento;
    public $estados;
    public $espera_tipo;
 	public $espera_tiempo;
    public $template_id;
	public $asunto;
    public $envio_titulo;
	public $envio_nombre;
    public $respuesta_titulo;
	public $respuesta_nombre;
    public $proveedor;
    public $variables;
    public $variables_origen;
    public $variables_matriz;    
    public $estado_id;

    protected $rules = [
	    'comunicacionId' => ['required'],
        'metodo' => ['required'],
        'accion' => ['required'],
        'secuencia' => ['required'],
	    'evento' => ['required'],
        'estados' => ['required_if:evento,leído,"no leído",rebotes'],
        'espera_tipo' => ['required'],
 	    'espera_tiempo' => ['required_if:espera_tipo,dias,hora'],
        'template_id' => ['nullable'],
	    'asunto' => ['required'],
        'envio_titulo' => ['required'],
	    'envio_nombre' => ['required'],
        'respuesta_titulo' => ['required'],
	    'respuesta_nombre' => ['required'],
        'proveedor' => ['required'],
        'variables' => ['required'],
        'variables_origen' => ['required_if:variables,1'],        
        'estado_id' => ['required'],
    ];

    public function mount()
    {
        $this->comunicacionesCiclos = ComunicacionesCiclo::where("comunicacion_id", "=", $this->comunicacionId)->get();
        $this->templates = Template::where("estado_id", "=", 1)->get();
    }

    public function createComunicacionCiclo()
    {

        $this->validate($this->rules);

        ComunicacionesCiclo::create([
            'comunicacion_id' => $this->comunicacionId,
            'metodo' => $this->metodo,
            'accion' => $this->accion,
            'secuencia' => $this->secuencia,
            'evento' => $this->evento,
            'estados' => $this->estados,
            'espera_tipo' => $this->espera_tipo,
            'espera_tiempo' => $this->espera_tiempo,
            'template_id' => $this->template_id,
            'asunto' => $this->asunto,
            'envio_titulo' => $this->envio_titulo,
            'envio_nombre' => $this->envio_nombre,
            'respuesta_titulo' => $this->respuesta_titulo,
            'respuesta_nombre' => $this->respuesta_nombre,
            'proveedor' => $this->proveedor,
            'variables' => $this->variables,
            'variables_origen' => $this->variables_origen,  
            'estado_id' => $this->estado_id,
        ]);

        $this->reset([
            'comunicacionId',
            'metodo',
            'accion',
            'secuencia',
            'evento',
            'estados',
            'espera_tipo',
            'espera_tiempo',
            'template_id',
            'asunto',
            'envio_titulo',
            'envio_nombre',
            'respuesta_titulo',
            'respuesta_nombre',
            'proveedor',
            'variables',
            'variables_origen',
            'estado_id',            
        ]);

        $this->dispatch('actualizaComunicacionCicloTable');
        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo:'El ciclo para la comunicación se agregó correctamente.');

    }

    public function render()
    {
        return view('livewire.cobro.comunicacion-ciclo-create');
    }
}
