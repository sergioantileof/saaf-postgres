<?php

namespace App\Livewire\Auditorias;

use App\Models\Auditoria;
use App\Models\Cobro;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\Url;
use Livewire\Attributes\Locked;
use App\Livewire\Concerns\VerificaPermisos;

class AuditoriasListado extends Component
{
    use VerificaPermisos;

    #[Url(as: 't', except: '')]
    public $tituloF = '';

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
    public $datos = Auditoria::class;

    protected $rules = [
        'titulo' => ['required', 'min:5', 'max:100'],
        'tipo' => ['required'],
        'estado_id' => ['required'],
        'cobro_id' => ['required']      
    ];

    protected $listeners = [
        'actualizaTable' => 'mount'
    ];
    
    public function mount()
    {
        $this->user = Auth::user();
        $this->nominas = Cobro::all();
        $this->datos = Auditoria::when(!empty($this->titulo), fn ($query) => 
                        $query->where("auditorias.titulo", "LIKE", "%".$this->titulo."%")
                    )
                    ->get();

    }

    public function updated()
    {
        $this->mount();        
    }

    public function formActualizar($ide)
    {
        $this->exigirPermiso('configuracion.lateral.auditorias.modificar'); // SEGURIDAD: permiso verificado en el servidor

        $this->disabled = "";
        
        $select = Auditoria::find($ide);

        $this->id = $select->id;
        $this->titulo = $select->titulo;
        $this->tipo = $select->tipo;
        $this->estado_id = $select->estado_id;
        $this->cobro_id = $select->cobro_id;
        $this->user_id = $select->user_id;

        $this->dispatch('abrir-modal');

    }

    public function formVisualizar($ide)
    {

        $this->disabled = "disabled";
        
        $select = Auditoria::find($ide);

        $this->id = $select->id;
        $this->titulo = $select->titulo;
        $this->tipo = $select->tipo;
        $this->estado_id = $select->estado_id;
        $this->cobro_id = $select->cobro_id;
        $this->user_id = $select->user_id;

        $this->dispatch('abrir-modal');

    }

    public function actualizar()
    {
        $this->exigirPermiso('configuracion.lateral.auditorias.modificar'); // SEGURIDAD: permiso verificado en el servidor
        
        $this->validate($this->rules);

        Auditoria::where("id", "=", $this->id)
            ->update([
                'titulo' => $this->titulo,
                'tipo' => $this->tipo,
                'estado_id' => $this->estado_id,
                'cobro_id' => $this->cobro_id,  
                'updated_at' => NOW()
        ]);

        $this->reset([
            'titulo',
            'tipo',
            'estado_id', 
            'cobro_id'
        ]);

        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'La Auditoría se actualizó correctamente');
        $this->dispatch('actualizaTable');

    }

    public function render()
    {
        return view('livewire.auditorias.auditorias-listado');
    }
}
