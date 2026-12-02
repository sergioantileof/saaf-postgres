<?php

namespace App\Livewire\Auditorias;

use App\Models\Auditoria;
use App\Models\AuditoriasConcepto;
use App\Models\Cobro;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\Locked;

class AuditoriasConceptosCreate extends Component
{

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

    protected $rules = [
        'titulo' => ['required', 'min:3', 'max:100'],
        'tipo_valor' => ['required'],
        'valores' => ['required'],
        //'valor_default' => ['required'],
        'obligatorio' => ['required'],
        'auditoria_id' => ['required'],
        'estado_id' => ['required']     
    ];

    public function mount()
    {
        $this->user = Auth::user();
        $this->nominas = Cobro::all();
        $this->auditoria = Auditoria::find($this->auditoria_id);
    }

    public function create()
    {
        
        $this->validate($this->rules);

        AuditoriasConcepto::create([
                'titulo' => $this->titulo,
                'tipo_valor' => $this->tipo_valor,
                'valores' => $this->valores,
                'valor_default' => $this->valor_default,
                'obligatorio' => $this->obligatorio,
                'auditoria_id' => $this->auditoria_id,
                'estado_id' => $this->estado_id,
                'cobro_id' => $this->auditoria->cobro_id,
                'user_id' => $this->user->id,
                'created_at' => NOW(),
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
        $this->dispatch('alerta', titulo: 'El Concepto de Auditoría se creó correctamente');
        $this->dispatch('actualizaTable');

    }

    public function render()
    {
        return view('livewire.auditorias.auditorias-conceptos-create');
    }
}
