<?php

namespace App\Livewire\Auditorias;

use App\Models\Auditoria;
use App\Models\AuditoriasConcepto;
use App\Models\Cobro;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\Url;
use Livewire\Attributes\Locked;
use App\Livewire\Concerns\VerificaPermisos;

class AuditoriasConceptosListado extends Component
{
    use VerificaPermisos;

    #[Url(as: 't', except: '')]
    public $tituloF = '';

    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $id;
    public $titulo;
    public $tipo_valor;
    public $valores;
    public $valor_default;
    public $obligatorio;
    public $estado_id;
    public $cobro_id;
    public $user_id;

    #[Locked] // SEGURIDAD: no modificable desde el navegador
    public $auditoria_id;

    public $disabled;

    public $nominas = Cobro::class;
    public $user = Auth::class;
    public $auditoria = Auditoria::class;
    public $datos = AuditoriasConcepto::class;
    
    protected $rules = [
        'titulo' => ['required', 'min:5', 'max:100'],
        'tipo_valor' => ['required'],
        'valores' => ['required'],
        'obligatorio' => ['required'],
        'auditoria_id' => ['required'],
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
        $this->auditoria = Auditoria::find($this->auditoria_id);
        $this->datos = AuditoriasConcepto::where("auditorias_conceptos.auditoria_id", "=", $this->auditoria_id)
                                        ->when(!empty($this->titulo), fn ($query) => 
                                            $query->where("auditorias_conceptos.titulo", "LIKE", "%".$this->titulo."%")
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
        
        $select = AuditoriasConcepto::find($ide);

        $this->id = $select->id;
        $this->titulo = $select->titulo;
        $this->tipo_valor = $select->tipo_valor;
        $this->valores = $select->valores;
        $this->valor_default = $select->valor_default;
        $this->obligatorio = $select->obligatorio;
        $this->auditoria_id = $select->auditoria_id;                        
        $this->estado_id = $select->estado_id;
        $this->cobro_id = $select->cobro_id;
        $this->user_id = $select->user_id;

        $this->dispatch('abrir-modal');

    }

    public function formVisualizar($ide)
    {

        $this->disabled = "disabled";
        
        $select = AuditoriasConcepto::find($ide);

        $this->id = $select->id;
        $this->titulo = $select->titulo;
        $this->tipo_valor = $select->tipo_valor;
        $this->valores = $select->valores;
        $this->valor_default = $select->valor_default;
        $this->obligatorio = $select->obligatorio;
        $this->auditoria_id = $select->auditoria_id;                        
        $this->estado_id = $select->estado_id;
        $this->cobro_id = $select->cobro_id;
        $this->user_id = $select->user_id;

        $this->dispatch('abrir-modal');

    }

    public function actualizar()
    {
        $this->exigirPermiso('configuracion.lateral.auditorias.modificar'); // SEGURIDAD: permiso verificado en el servidor
        
        $this->validate($this->rules);

        AuditoriasConcepto::where("id", "=", $this->id)
            ->update([
                'titulo' => $this->titulo,
                'tipo_valor' => $this->tipo_valor,
                'valores' => $this->valores,
                'valor_default' => $this->valor_default,
                'obligatorio' => $this->obligatorio,
                'auditoria_id' => $this->auditoria_id,
                'estado_id' => $this->estado_id,
                'cobro_id' => $this->auditoria->cobro_id,
                'user_id' => $this->user->id,
                'updated_at' => NOW()
        ]);

        $this->reset([
            'titulo',
            'tipo_valor',
            'valores',
            'valor_default',
            'obligatorio',
            'estado_id',
            'cobro_id',
            'user_id'
        ]);

        $this->dispatch('cerrar-modal');
        $this->dispatch('alerta', titulo: 'El Concepto de Auditoría se actualizó correctamente');
        $this->dispatch('actualizaTable');

    }

    public function render()
    {
        return view('livewire.auditorias.auditorias-conceptos-listado');
    }
}
