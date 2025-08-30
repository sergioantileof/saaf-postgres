<?php

namespace App\Livewire\Glosa;

use App\Models\Cobro;
use App\Models\GlosaHistorico;
use App\Models\User;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\Views\Filters\TextFilter;

class GlosaTable extends DataTableComponent
{
    public $user_id, $empresa_id;

    public $editId, $editGlosaHistorica, $editAccion, $editRut, $editPoliza, $editContrato, $editAgrupa, $editCobroIds, $editCobroAgrupa, $editDeriva, $editDerivaUserId;
    public $nominas, $users;

    protected $listeners = [
        'actualizaCajaTable' => 'mount'
    ];

    public function editGlosa($id)
    {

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

        $this->dispatch('abrirModal');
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
        
        $this->reset(['editId', 'editGlosaHistorica', 'editAccion', 'editRut', 'editPoliza', 'editContrato', 'editAgrupa', 
        'editCobroIds', 'editCobroAgrupa', 'editDeriva', 'editDerivaUserId']);
        $this->dispatch('cerrarModal');
        $this->dispatch('alerta', titulo:'Se ha modificado correctamente.');
    }

    public function mount()
    {
        $this->nominas = Cobro::all();
        $this->users = User::all();
    }

    public function configure(): void
    {
        // Define el mensaje que muestra si la tabla no tiene resultados
        $this->setEmptyMessage('No existen registros para mostrar');
        $this->setTableWrapperAttributes([
            'class' => 'border border-gray-100 px-1 py-1',
          ]);
        $this->setPrimaryKey('id');
        $this->setSingleSortingDisabled();
        $this->setDefaultSort('id', 'desc');
        $this->setPageName('page');
        $this->setPaginationStatus(true);
        $this->setPerPageAccepted([20, 40, 60, 100]);
        $this->setPerPage(20);
        $this->setColumnSelectStatus(false);
        $this->setConfigurableAreas([
            'after-pagination' => [
                'livewire.glosa.modal-edit-glosa', [
                    'nominas' => $this->nominas,
                    'users' => $this->users
                ]
            ]
          ]);

    }

    public function filters(): array
    {
        return [
            TextFilter::make('Glosa')
                ->config([
                    'placeholder' => 'Buscar Glosa',
                    'maxlength' => '25',
                ])->filter(function(Builder $builder, string $value) {
                    $builder->where('glosa_historicos.glosa', 'like', '%'.$value.'%');
                }),
            TextFilter::make('Rut')
                ->config([
                    'placeholder' => 'Buscar Rut',
                    'maxlength' => '25',
                ])->filter(function(Builder $builder, string $value) {
                    $builder->where('glosa_historicos.rut', 'like', '%'.$value.'%');
                }),
        ];
    }

    public function columns(): array
    {
        return [
            Column::make("Id", "id")->sortable(),
            Column::make("Glosa", "glosa")->searchable()->excludeFromColumnSelect()->format(fn($value) => strtoupper($value)),
            Column::make("Acción", "accion")->searchable()->excludeFromColumnSelect()->format(fn($value) => ucwords($value)),
            Column::make("Rut", "rut")->searchable()->collapseOnTablet(),
            Column::make("Póliza", "poliza")->searchable()->collapseOnTablet(),
            Column::make("Contrato", "contrato")->searchable()->collapseOnTablet(),
            Column::make("Acciones", "id")->format(function ($value) {
                return view('web.glosas.btn-glosa')->with('value', $value);
            }),
        ];
    }

    function builder(): Builder
    {
        return GlosaHistorico::query()->where("glosa_historicos.empresa_id", "=", $this->empresa_id);
    }

}
