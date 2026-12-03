<?php

namespace App\Livewire\Glosa;

use App\Models\Cobro;
use App\Models\GlosaHistorico;
use App\Models\User;
use Livewire\Attributes\Url;
use Livewire\WithPagination;
use Livewire\Component;
use App\Livewire\Concerns\VerificaPermisos;

class GlosaTable extends Component
{

    use WithPagination, VerificaPermisos;

    public int $user_id;
    public int $empresa_id;

    public int $editId;
    public string $editGlosaHistorica;
    public string $editAccion;
    public int $editRut;
    public string $editPoliza;
    public string $editContrato;
    public string $editAgrupa;
    public int $editCobroIds;
    public string $editCobroAgrupa;
    public string $editDeriva;
    public string $editDerivaUserId;

    public object $nominas;
    public object $users;

    public int $registrosPaginas = 40;

    #[Url(as: 'g', except: '')]
    public ?string $glosa = '';
    #[Url(as: 'r', except: '')]
    public ?string $rut = '';

    protected $listeners = [
        'actualizaCajaTable' => 'mount'
    ];

    public function editGlosa(int $id)
    {
        $this->exigirPermiso('recaudacion.glosa.editar'); // SEGURIDAD: permiso verificado en el servidor

        $glosaEdit = GlosaHistorico::find($id);
        $this->editId = $glosaEdit->id;
        $this->editGlosaHistorica = $glosaEdit->glosa;
        $this->editAccion = $glosaEdit->accion;
        $this->editRut = $glosaEdit->rut;
        $this->editPoliza = $glosaEdit->poliza;
        $this->editContrato = $glosaEdit->contrato;
        $this->editAgrupa = $glosaEdit->agrupa;
        $this->editCobroIds = $glosaEdit->cobro_ids;
        $this->editCobroAgrupa = $glosaEdit->cobro_agrupa;
        $this->editDeriva = $glosaEdit->deriva;
        $this->editDerivaUserId = $glosaEdit->deriva_user_id;

        $this->dispatch('modal', id:'editarModal', estado:'show');
    }

    public function updateGlosaHistorico()
    {   


        GlosaHistorico::where("id", $this->editId)
            ->update([
                'accion' => $this->editAccion,
                'rut' =>$this->editRut, 
                'poliza' => $this->editPoliza, 
                'contrato' => $this->editContrato, 
                'agrupa' => $this->editAgrupa, 
                'cobro_ids' => $this->editCobroIds, 
                'cobro_agrupa' => $this->editCobroAgrupa, 
                'deriva' => $this->editDeriva, 
                'deriva_user_id' => $this->editDerivaUserId, 
                'updated_at' => now()
        ]);
        
        $this->reset(['editId', 'editGlosaHistorica', 'editAccion', 'editRut', 'editPoliza', 'editContrato', 'editAgrupa', 'editCobroIds', 'editCobroAgrupa', 'editDeriva', 'editDerivaUserId']);
        $this->dispatch('cerrarModal');
        $this->dispatch('alerta', titulo:'Se ha modificado correctamente.');
    }

    public function mount()
    {
        $this->nominas = Cobro::all();
        $this->users = User::all();
    }

    public function filtrar()
    {
        $this->mount();
        $this->render();
    }

    public function borrarFiltro()
    {
        $this->reset(['glosa', 'rut']);
        $this->mount();
        $this->render();
    }    

    public function render()
    {

        $glosasHistoricos = GlosaHistorico::where("empresa_id", $this->empresa_id)
                ->when(!empty($this->glosa), fn ($query) => 
                    $query->where("glosa", "LIKE", "%{$this->glosa}%")
                )
                ->when(!empty($this->rut), fn ($query) => 
                    $query->where("rut", "=", $this->rut)
                )
                ->orderBy("id", "DESC")
                ->paginate($this->registrosPaginas);

        return view('livewire.glosa.glosa-table', compact('glosasHistoricos'));
    }

}
