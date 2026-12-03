<?php

namespace App\Livewire\RendicionRecaudadores;

use App\Models\Disco;
use App\Models\Recaudador;
use App\Models\RendicionRecaudador;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\Attributes\Locked;
use App\Livewire\Concerns\VerificaPermisos;

class RendicionRecaudadorTable extends Component
{
    use VerificaPermisos;


    public int $empresa_id;
    public object $recaudadores;
    public object $discos;
    
    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public int $id;
    public int $recaudador_id;
    public int $disco_id;
    public string $titulo;
    public string $archivo;
    public string $validacion;
    public string $formato;
    public string $delimitador;
    public int $fila_inicio;
    public string $observacion;
    public int $estado_id;
    public int $user_id;
    public string $key_agenda_proceso;

    public bool $disabled;

    #[Url(as: 'g', except: '')]
    public ?string $glosa = '';
    #[Url(as: 'r', except: '')]
    public ?string $rut = '';

    protected $listeners = [
        'actualizaCobroTable' => 'mount'
    ];

    protected $rules = [
        'recaudador_id' => 'required',
        'disco_id' => 'required',
        'titulo' => 'required',
        'archivo' => 'required',
        'validacion' => 'required',
        'formato' => 'required',
        'delimitador' => 'required',
        'fila_inicio' => 'required',
        'estado_id' => 'required'
    ];

    public function mount()
    {
        $this->recaudadores = Recaudador::all();
        $this->discos = Disco::all();

    }

    public function formEditar(int $id)
    {
        $this->exigirPermiso('recaudadores.editar'); // SEGURIDAD: permiso verificado en el servidor
        $this->disabled = "";
        $Select = RendicionRecaudador::find($id);

        $this->id = $Select->id;
        $this->recaudador_id = $Select->recaudador_id;
        $this->disco_id = $Select->disco_id;
        $this->titulo = $Select->titulo;
        $this->archivo = $Select->archivo;
        $this->validacion = $Select->validacion;
        $this->formato = $Select->formato;
        $this->delimitador = $Select->delimitador;
        $this->fila_inicio = $Select->fila_inicio;
        $this->observacion = $Select->observacion;
        $this->estado_id = $Select->estado_id;
        $this->user_id = $Select->user_id;
        $this->key_agenda_proceso = $Select->key_agenda_proceso;

        $this->dispatch('abrirModal');
    }

    public function formVisualizar(int $id)
    {
        $this->exigirPermiso('recaudadores.ver'); // SEGURIDAD: permiso verificado en el servidor
        $this->disabled = "disabled";
        $Select = RendicionRecaudador::find($id);

        $this->id = $Select->id;
        $this->recaudador_id = $Select->recaudador_id;
        $this->disco_id = $Select->disco_id;
        $this->titulo = $Select->titulo;
        $this->archivo = $Select->archivo;
        $this->validacion = $Select->validacion;
        $this->formato = $Select->formato;
        $this->delimitador = $Select->delimitador;
        $this->fila_inicio = $Select->fila_inicio;
        $this->observacion = $Select->observacion;
        $this->estado_id = $Select->estado_id;
        $this->user_id = $Select->user_id;
        $this->key_agenda_proceso = $Select->key_agenda_proceso;

        $this->dispatch('abrirModalVisualizar');
    }

    public function actualizar()
    {

        $this->validate($this->rules);

        RendicionRecaudador::where("id", "=", $this->id)
        ->update([
            'recaudador_id' => $this->recaudador_id,
            'disco_id' => $this->disco_id,
            'titulo' => $this->titulo,
            'archivo' => ($this->archivo == '0') ? NULL : $this->archivo,
            'validacion' => $this->validacion,
            'formato' => $this->formato,
            'delimitador' => $this->delimitador,
            'fila_inicio' => $this->fila_inicio,
            'observacion' => $this->observacion,
            'key_agenda_proceso' => $this->key_agenda_proceso,
            'estado_id' => $this->estado_id,
            'created_at' => NOW()
        ]);
        
        $this->reset(['recaudador_id', 'disco_id', 'titulo', 'archivo', 'validacion', 'formato', 'delimitador', 'fila_inicio', 'observacion', 'key_agenda_proceso']);
        $this->dispatch('actualizaCobroTable');
        $this->dispatch('cerrarModal');
        $this->dispatch('alert', ['titulo' => 'La rendición para el recaudador se modifcó correctamente', 'icono' => 'success']);        
    }

    public function render()
    {
        $rendicionesRecaudadores = RendicionRecaudador::orderBy("id", "DESC")->get();
        return view('livewire.rendicion-recaudadores.rendicion-recaudador-table', compact('rendicionesRecaudadores'));
    }

}
